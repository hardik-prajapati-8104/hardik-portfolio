<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

/** Database-backed notifications for the signed-in administrator (own notifications only). */
class NotificationController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [new Middleware('can:notifications.view')];
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $filter = $request->query('filter') === 'unread' ? 'unread' : 'all';

        $notifications = ($filter === 'unread' ? $user->unreadNotifications() : $user->notifications())
            ->latest()->paginate($user->per_page)->withQueryString();

        return view('admin.notifications.index', [
            'notifications' => $notifications,
            'filter' => $filter,
            'unread' => $user->unreadNotifications()->count(),
            'total' => $user->notifications()->count(),
        ]);
    }

    /** Marks as read, then jumps to the related page. */
    public function open(Request $request, string $id): RedirectResponse
    {
        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        $url = $notification->data['url'] ?? null;
        $safe = $url && str_starts_with($url, url('/')) ? $url : route('admin.notifications.index');

        return redirect()->to($safe);
    }

    public function readAll(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }

    public function destroy(Request $request, string $id): RedirectResponse
    {
        $request->user()->notifications()->findOrFail($id)->delete();

        return back()->with('success', 'Notification removed.');
    }

    public function clearRead(Request $request): RedirectResponse
    {
        $request->user()->readNotifications()->delete();

        return back()->with('success', 'Read notifications cleared.');
    }
}
