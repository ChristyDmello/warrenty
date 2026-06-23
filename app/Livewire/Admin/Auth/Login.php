<?php

namespace App\Livewire\Admin\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.admin-blank')]
class Login extends Component
{
    public string $loginValue = '';

    public string $password = '';

    public bool $remember = true;

    public function login(): mixed
    {
        $credentials = $this->validate([
            'loginValue' => ['required', 'string'],
            'password' => ['required', 'string'],
            'remember' => ['boolean'],
        ], [
            'loginValue.required' => 'Email or username is required.',
            'password.required' => 'Password is required.',
        ]);

        $this->validateLoginField($credentials['loginValue']);

        $user = User::query()
            ->where('group_id', 1)
            ->where(function ($query) use ($credentials): void {
                $query->where('email', $credentials['loginValue'])
                    ->orWhere('username', $credentials['loginValue']);
            })
            ->first();

        if (! $user || ! $this->passwordMatches($user->password, $credentials['password']) || ! $user->is_active) {
            $this->addError('loginValue', 'Invalid admin credentials.');

            return null;
        }

        Auth::login($user, $this->remember);
        request()->session()->regenerate();

        session()->flash('message', 'Login successful.');

        return redirect()->route('admin.dashboard');
    }

    protected function validateLoginField(string $login): void
    {
        if (str_contains($login, '@') && ! filter_var($login, FILTER_VALIDATE_EMAIL)) {
            throw ValidationException::withMessages([
                'loginValue' => 'Please enter a valid email address.',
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

    public function render()
    {
        return view('Admin.auth.login');
    }
}
