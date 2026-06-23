<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('Employee.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $this->validateLoginField($credentials['login']);

        $employee = User::query()
            ->where('group_id', 2)
            ->where(function ($query) use ($credentials): void {
                $query->where('email', $credentials['login'])
                    ->orWhere('username', $credentials['login']);
            })
            ->first();

        if (! $employee || ! $this->passwordMatches($employee->password, $credentials['password']) || ! $employee->is_active) {
            return back()
                ->withInput($request->only('login', 'remember'))
                ->withErrors([
                    'login' => 'Invalid employee credentials.',
                ]);
        }

        Auth::login($employee, (bool) ($credentials['remember'] ?? false));
        $request->session()->regenerate();

        return redirect()->route('employee.dashboard')->with('message', 'Login successful.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('employee.login')->with('message', 'You have been logged out.');
    }

    protected function validateLoginField(string $login): void
    {
        if (str_contains($login, '@') && ! filter_var($login, FILTER_VALIDATE_EMAIL)) {
            throw ValidationException::withMessages([
                'login' => 'Please enter a valid email address.',
            ]);
        }
    }

    protected function passwordMatches(?string $storedPassword, string $plainPassword): bool
    {
        if (! $storedPassword) {
            return false;
        }

        if (str_starts_with($storedPassword, '$2y$') || str_starts_with($storedPassword, '$2b$')) {
            return Hash::check($plainPassword, $storedPassword);
        }

        return hash('sha256', $plainPassword) === $storedPassword
            || md5($plainPassword) === $storedPassword
            || hash('sha1', $plainPassword) === $storedPassword
            || $plainPassword === $storedPassword;
    }
}
