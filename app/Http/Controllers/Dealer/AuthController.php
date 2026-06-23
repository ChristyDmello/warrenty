<?php

namespace App\Http\Controllers\Dealer;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('Dealer.auth.login');
    }

    public function showRegister(): View
    {
        return view('Dealer.auth.register');
    }

    public function dashboard(): View
    {
        return view('Dealer.dashboard', [
            'dealer' => request()->user(),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ], [
            'login.required' => 'Email or username is required.',
            'password.required' => 'Password is required.',
        ]);

        $this->validateLoginField($credentials['login']);

        $dealer = User::query()
            ->where('group_id', 3)
            ->where(function ($query) use ($credentials): void {
                $query->where('email', $credentials['login'])
                    ->orWhere('username', $credentials['login']);
            })
            ->first();

        if (! $dealer || ! $this->passwordMatches($dealer->password, $credentials['password'])) {
            return back()
                ->withInput($request->only('login', 'remember'))
                ->withErrors([
                    'login' => 'Invalid dealer credentials.',
                ]);
        }

        if (! $dealer->is_active) {
            return back()
                ->withInput($request->only('login', 'remember'))
                ->withErrors([
                    'login' => 'Your dealer account is pending approval.',
                ]);
        }

        Auth::login($dealer, (bool) ($credentials['remember'] ?? false));
        $request->session()->regenerate();

        return redirect()
            ->route('dealer.dashboard')
            ->with('message', 'Login successful.');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'firstname' => ['required', 'string', 'max:255'],
            'lastname' => ['nullable', 'string', 'max:45'],
            'username' => ['required', 'string', 'max:100', Rule::unique('users', 'username')],
            'email' => ['required', 'email', 'max:45', Rule::unique('users', 'email')],
            'mobile' => ['required', 'string', 'max:45'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'firstname.required' => 'First name is required.',
            'username.required' => 'Username is required.',
            'email.required' => 'Email is required.',
            'mobile.required' => 'Mobile number is required.',
            'password.required' => 'Password is required.',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);

        User::query()->create([
            'group_id' => 3,
            'firstname' => $data['firstname'],
            'lastname' => $data['lastname'] ?: null,
            'username' => $data['username'],
            'email' => $data['email'],
            'mobile' => $data['mobile'],
            'password' => Hash::make($data['password']),
            'is_active' => 0,
            'activation' => 'pending',
            'email_verified' => 0,
            'sms_verified' => 0,
        ]);

        return redirect()
            ->route('dealer.login')
            ->with('message', 'Registration submitted. Your dealer account is pending approval.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('dealer.login')
            ->with('message', 'You have been logged out.');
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
