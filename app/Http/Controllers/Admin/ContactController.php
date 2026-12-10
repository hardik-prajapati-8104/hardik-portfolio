<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreContactRequest;
use App\Models\ActivityLog;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ContactController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:contacts.view', only: ['index', 'show']),
            new Middleware('can:contacts.create', only: ['create', 'store']),
            new Middleware('can:contacts.edit', only: ['updateStatus', 'updateNotes']),
            new Middleware('can:contacts.delete', only: ['destroy']),
            new Middleware('can:contacts.export', only: ['export']),
            // "bulk" authorises per action inside the method
        ];
    }

    private function filters(Request $request): array
    {
        return $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_keys(Contact::STATUSES))],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
    }

    public function index(Request $request): View
    {
        $filters = $this->filters($request);

        $contacts = Contact::query()
            ->filter($filters)
            ->latest()
            ->paginate($request->user()->per_page)
            ->withQueryString();

        // status chips with counts (single grouped query)
        $counts = Contact::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status');

        return view('admin.contacts.index', compact('contacts', 'filters', 'counts'));
    }

    public function create(): View
    {
        return view('admin.contacts.create');
    }

    public function store(StoreContactRequest $request): RedirectResponse
    {
        $contact = Contact::create($request->validated() + ['status' => 'new']);
        ActivityLog::record('created.contact', "Added enquiry #{$contact->id} from {$contact->name}", $contact);

        return redirect()->route('admin.contacts.show', $contact)->with('success', 'Enquiry created successfully.');
    }

    public function show(Contact $contact): View
    {
        Gate::authorize('view', $contact);

        $contact->load('handler:id,name');
        $activities = $contact->activities()->with('user:id,name')->latest()->limit(15)->get();

        return view('admin.contacts.show', compact('contact', 'activities'));
    }

    public function updateStatus(Request $request, Contact $contact): RedirectResponse
    {
        Gate::authorize('update', $contact);

        $data = $request->validate(['status' => ['required', Rule::in(array_keys(Contact::STATUSES))]]);

        if ($data['status'] === $contact->status) {
            return back()->with('info', 'The status was already set to that value.');
        }

        $old = $contact->status;
        $contact->update($data + ['handled_by' => $request->user()->id, 'handled_at' => now()]);

        ActivityLog::record('status.contact', "Changed enquiry #{$contact->id} status: ".Contact::STATUSES[$old].' → '.Contact::STATUSES[$data['status']], $contact, ['from' => $old, 'to' => $data['status']]);

        return back()->with('success', 'Status updated to "'.Contact::STATUSES[$data['status']].'".');
    }

    public function updateNotes(Request $request, Contact $contact): RedirectResponse
    {
        Gate::authorize('update', $contact);

        $data = $request->validate(['admin_notes' => ['nullable', 'string', 'max:5000']]);
        $contact->update($data);
        ActivityLog::record('note.contact', "Updated internal notes on enquiry #{$contact->id}", $contact);

        return back()->with('success', 'Internal notes saved.');
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        Gate::authorize('delete', $contact);

        $label = "#{$contact->id} ({$contact->name})";
        DB::transaction(function () use ($contact) {
            $contact->activities()->delete();
            $contact->delete();
        });
        ActivityLog::record('deleted.contact', "Deleted enquiry {$label}");

        return redirect()->route('admin.contacts.index')->with('success', 'Enquiry deleted.');
    }

    /** Bulk delete / bulk status change for the ticked rows. */
    public function bulk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', Rule::in(['delete', 'status'])],
            'status' => ['required_if:action,status', 'nullable', Rule::in(array_keys(Contact::STATUSES))],
            'ids' => ['required', 'array', 'min:1', 'max:200'],
            'ids.*' => ['integer', 'exists:contacts,id'],
        ]);

        if ($data['action'] === 'delete') {
            abort_unless($request->user()->can('contacts.delete'), 403);
            DB::transaction(fn () => Contact::whereIn('id', $data['ids'])->each(fn (Contact $c) => $c->delete()));
            ActivityLog::record('deleted.contact', 'Bulk deleted '.count($data['ids']).' enquiries', null, ['ids' => $data['ids']]);

            return back()->with('success', count($data['ids']).' enquiries deleted.');
        }

        abort_unless($request->user()->can('contacts.edit'), 403);
        Contact::whereIn('id', $data['ids'])->each(fn (Contact $c) => $c->update([
            'status' => $data['status'], 'handled_by' => $request->user()->id, 'handled_at' => now(),
        ]));
        ActivityLog::record('status.contact', 'Bulk set '.count($data['ids']).' enquiries to "'.Contact::STATUSES[$data['status']].'"', null, ['ids' => $data['ids']]);

        return back()->with('success', count($data['ids']).' enquiries updated.');
    }

    /** Streams the (filtered) enquiries as a UTF-8 CSV that opens directly in Excel. */
    public function export(Request $request): StreamedResponse
    {
        $filters = $this->filters($request);
        $query = Contact::query()->filter($filters)->latest()->with('handler:id,name');

        ActivityLog::record('export.contact', 'Exported enquiries to CSV', null, $filters);

        $filename = 'enquiries-'.now()->format('Y-m-d_His').'.csv';

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel detects the encoding
            fputcsv($out, ['ID', 'Name', 'Email', 'Phone', 'Subject', 'Message', 'Status', 'Internal Notes', 'Handled By', 'Submitted At']);

            // Neutralise spreadsheet formula injection (=, +, -, @ at the start of a cell).
            $safe = fn ($v) => is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'".$v : $v;

            $query->chunk(500, function ($rows) use ($out, $safe) {
                foreach ($rows as $c) {
                    fputcsv($out, array_map($safe, [
                        $c->id, $c->name, $c->email, $c->phone, $c->subject, $c->message,
                        $c->status_label, $c->admin_notes, $c->handler?->name, $c->created_at->format('Y-m-d H:i'),
                    ]));
                }
            });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
