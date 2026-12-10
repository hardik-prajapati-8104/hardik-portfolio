<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PasswordChangeRequest;
use App\Http\Requests\Admin\ProfileUpdateRequest;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller implements HasMiddleware
{
    private const TABS = ['overview', 'edit', 'settings', 'password', 'timeline'];

    public static function middleware(): array
    {
        return [
            new Middleware('can:profile.view', only: ['show']),
            new Middleware('can:profile.edit', except: ['show']),
        ];
    }

    public function show(Request $request): View
    {
        $user = $request->user();
        $tab = in_array($request->query('tab'), self::TABS, true) ? $request->query('tab') : 'overview';

        return view('admin.profile.show', [
            'user' => $user->load('roles:id,name'),
            'tab' => $tab,
            'stats' => [
                'handled' => $user->handledContacts()->count(),
                'completed' => $user->handledContacts()->where('status', 'completed')->count(),
                'activities' => $user->activityLogs()->count(),
            ],
            'activities' => $tab === 'timeline'
                ? $user->activityLogs()->latest()->paginate(15, ['*'], 'page')->withQueryString()
                : collect(),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->safe()->except('avatar');

        if ($request->hasFile('avatar')) {
            $this->deleteAvatarFile($user->avatar);
            // store() generates a random hashed file name - the client name is never used
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);
        ActivityLog::record('updated.profile', 'Updated profile information', $user);

        return redirect()->route('admin.profile.show', ['tab' => 'edit'])->with('success', 'Profile updated successfully.');
    }

    public function destroyAvatar(Request $request): RedirectResponse
    {
        $user = $request->user();
        $this->deleteAvatarFile($user->avatar);
        $user->update(['avatar' => null]);
        ActivityLog::record('updated.profile', 'Removed profile picture', $user);

        return redirect()->route('admin.profile.show', ['tab' => 'edit'])->with('success', 'Profile picture removed.');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'per_page' => ['required', Rule::in([10, 15, 25, 50, 100])],
            'notify_new_enquiries' => ['sometimes', 'boolean'],
        ]);

        $user = $request->user();
        $user->update(['settings' => array_merge($user->settings ?? [], [
            'per_page' => (int) $data['per_page'],
            'notify_new_enquiries' => $request->boolean('notify_new_enquiries'),
        ])]);
        ActivityLog::record('updated.profile', 'Updated account settings', $user);

        return redirect()->route('admin.profile.show', ['tab' => 'settings'])->with('success', 'Account settings saved.');
    }

    public function updatePassword(PasswordChangeRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->update(['password' => $request->validated('password')]); // hashed by cast
        $request->session()->regenerate();
        ActivityLog::record('password', 'Changed account password', $user);

        return redirect()->route('admin.profile.show', ['tab' => 'password'])->with('success', 'Password changed successfully.');
    }

    private function deleteAvatarFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
