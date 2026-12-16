<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class FacultyAccountController extends Controller
{
    public function index(): View
    {
        return view('staff.faculty.index', [
            'facultyAccounts' => User::query()
                ->where('role', 'faculty')
                ->latest()
                ->paginate(10),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
        ]);

        $faculty = User::create([
            'name' => trim($data['name']),
            'email' => $data['email'],
            'password' => Str::random(64),
            'role' => 'faculty',
        ]);

        return $this->sendSetupLink($faculty, 'Faculty account created. A secure password setup link was sent to '.$faculty->email.'.');
    }

    public function resendSetupLink(User $faculty): RedirectResponse
    {
        abort_unless($faculty->role === 'faculty' && ! $faculty->hasVerifiedEmail(), 404);

        return $this->sendSetupLink($faculty, 'A new password setup link was sent to '.$faculty->email.'.');
    }

    private function sendSetupLink(User $faculty, string $successMessage): RedirectResponse
    {
        try {
            $status = Password::sendResetLink(['email' => $faculty->email]);
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('admin.faculty.index')->withErrors([
                'setup_link' => 'The faculty account is saved, but we could not send its password setup email. Try sending the setup link again.',
            ]);
        }

        if ($status !== Password::RESET_LINK_SENT) {
            return redirect()->route('admin.faculty.index')->withErrors([
                'setup_link' => 'The faculty account is saved, but the setup email could not be sent. Try again shortly.',
            ]);
        }

        return redirect()->route('admin.faculty.index')->with('success', $successMessage);
    }
}
