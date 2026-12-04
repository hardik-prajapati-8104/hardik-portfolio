<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('frontend.contact');
    }

    /**
     * Receives the project enquiry form of the Contact page.
     * Always answers JSON (the page sends it with fetch). Validation errors come back as HTTP 422.
     */
    public function store(Request $request): JsonResponse
    {
        // Hidden "website" field is a honeypot: real visitors never fill it, bots do.
        if (filled($request->input('website'))) {
            return response()->json(['ok' => true, 'message' => 'Thank you! Your message has been sent.']);
        }

        $data = $request->validate([
            'name'           => ['required', 'string', 'min:2', 'max:100'],
            'email'          => ['required', 'email', 'max:150'],
            'phone_code'     => ['nullable', 'string', 'max:8'],
            'phone'          => ['required', 'string', 'regex:/^[0-9\-\s\(\)]{6,18}$/'],
            'company'        => ['nullable', 'string', 'max:120'],
            'current_site'   => ['nullable', 'string', 'max:200'],
            'project_type'   => ['required', 'string', 'max:100'],
            'budget'         => ['nullable', 'string', 'max:60'],
            'timeline'       => ['nullable', 'string', 'max:60'],
            'contact_method' => ['nullable', 'string', 'max:30'],
            'message'        => ['required', 'string', 'min:10', 'max:2000'],
            'nda'            => ['nullable', 'boolean'],
            'consent'        => ['accepted'],
            'attachment'     => ['nullable', 'file', 'mimes:pdf,doc,docx,png,jpg,jpeg,txt', 'max:5120'],
        ], [
            'consent.accepted'    => 'Please tick the consent box so I can reply to you.',
            'project_type.required' => 'Please choose what you need.',
            'attachment.max'      => 'The file is too large. Please keep it under 5 MB.',
            'attachment.mimes'    => 'Please attach a PDF, DOC, DOCX, JPG, PNG or TXT file.',
            'phone.regex'         => 'Please enter a valid phone number.',
        ]);

        $phone = trim(($data['phone_code'] ?? '') . ' ' . $data['phone']);
        $dash  = fn ($v) => filled($v) ? $v : '-';

        $subject = 'Project enquiry: ' . $data['project_type'] . ' - ' . $data['name'];
        $lines = [
            'New project enquiry from the website',
            '',
            'Name:              ' . $data['name'],
            'Email:             ' . $data['email'],
            'Phone / WhatsApp:  ' . $phone,
            'Company:           ' . $dash($data['company'] ?? null),
            'Current website:   ' . $dash($data['current_site'] ?? null),
            'Project type:      ' . $data['project_type'],
            'Budget:            ' . $dash($data['budget'] ?? null),
            'Timeline:          ' . $dash($data['timeline'] ?? null),
            'Preferred contact: ' . $dash($data['contact_method'] ?? null),
            'NDA requested:     ' . (! empty($data['nda']) ? 'Yes' : 'No'),
            '',
            'Project details:',
            $data['message'],
        ];

        $file = $request->file('attachment');

        try {
            Mail::raw(implode("\n", $lines), function ($mail) use ($data, $subject, $file) {
                $mail->to(config('mail.contact_to'))
                    ->replyTo($data['email'], $data['name'])
                    ->subject($subject);

                if ($file) {
                    $mail->attach($file->getRealPath(), [
                        'as'   => $file->getClientOriginalName(),
                        'mime' => $file->getMimeType(),
                    ]);
                }
            });
        } catch (\Throwable $e) {
            Log::error('Contact form mail failed: ' . $e->getMessage());

            return response()->json([
                'ok'      => false,
                'message' => 'Sorry, your message could not be sent right now. Please email me directly.',
            ], 500);
        }

        return response()->json([
            'ok'      => true,
            'name'    => $data['name'],
            'message' => 'Thank you! Your message has been sent. I aim to reply within one business day.',
        ]);
    }
}
