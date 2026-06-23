<?php

namespace App\Livewire\Admin\Profile;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('Admin.layouts.app')]
class Index extends Component
{
    use WithFileUploads;

    public string $activeTab = 'profile';

    public ?string $title = null;

    public string $firstname = '';

    public string $middlename = '';

    public string $lastname = '';

    public ?string $gender = null;

    public ?string $date_of_birth = null;

    public string $email = '';

    public string $mobile = '';

    public string $telephone = '';

    public string $username = '';

    public $avatarFile = null;

    public string $currentPassword = '';

    public string $newPassword = '';

    public string $newPasswordConfirmation = '';

    public function mount(): void
    {
        $this->fillFromUser();
    }

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['profile', 'image', 'password'], true)) {
            $this->activeTab = $tab;
        }
    }

    public function saveProfile(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'title' => ['nullable', 'string', 'max:45'],
            'firstname' => ['required', 'string', 'max:255'],
            'middlename' => ['nullable', 'string', 'max:45'],
            'lastname' => ['nullable', 'string', 'max:45'],
            'gender' => ['nullable', 'string', 'max:45'],
            'date_of_birth' => ['nullable', 'date'],
            'email' => ['nullable', 'email', 'max:45', Rule::unique('users', 'email')->ignore($user->id)],
            'mobile' => ['nullable', 'string', 'max:45'],
            'telephone' => ['nullable', 'string', 'max:45'],
            'username' => ['required', 'string', 'max:100', Rule::unique('users', 'username')->ignore($user->id)],
        ]);

        $user->update($validated + ['updated_by' => $user->id]);

        $this->fillFromUser();
        session()->flash('message', 'Profile details updated successfully.');
        $this->activeTab = 'profile';
    }

    public function saveImage(): void
    {
        $user = Auth::user();

        $this->validate([
            'avatarFile' => ['required', 'image', 'max:2048'],
        ]);

        if ($user->avatar_path && Storage::disk('public')->exists($user->avatar_path)) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        $storedPath = $this->avatarFile->store('admin/avatars', 'public');

        $user->update([
            'avatar' => basename($storedPath),
            'avatar_path' => $storedPath,
            'updated_by' => $user->id,
        ]);

        $this->avatarFile = null;
        session()->flash('message', 'Profile image updated successfully.');
        $this->activeTab = 'image';
    }

    public function changePassword(): void
    {
        $user = Auth::user();

        $this->validate([
            'currentPassword' => ['required', 'string'],
            'newPassword' => ['required', 'string', 'min:8', 'same:newPasswordConfirmation'],
            'newPasswordConfirmation' => ['required', 'string'],
        ], [
            'newPassword.same' => 'New password confirmation does not match.',
        ]);

        if (! $this->passwordMatches($user->password, $this->currentPassword)) {
            $this->addError('currentPassword', 'Current password is incorrect.');

            return;
        }

        $user->update([
            'password' => Hash::make($this->newPassword),
            'updated_by' => $user->id,
        ]);

        $this->reset(['currentPassword', 'newPassword', 'newPasswordConfirmation']);
        session()->flash('message', 'Password changed successfully.');
        $this->activeTab = 'password';
    }

    public function logout(): mixed
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return $this->redirectRoute('admin.login', navigate: true);
    }

    protected function fillFromUser(): void
    {
        $user = Auth::user();

        $this->title = $user->title;
        $this->firstname = (string) ($user->firstname ?? '');
        $this->middlename = (string) ($user->middlename ?? '');
        $this->lastname = (string) ($user->lastname ?? '');
        $this->gender = $user->gender;
        $this->date_of_birth = optional($user->date_of_birth)->format('Y-m-d');
        $this->email = (string) ($user->email ?? '');
        $this->mobile = (string) ($user->mobile ?? '');
        $this->telephone = (string) ($user->telephone ?? '');
        $this->username = (string) ($user->username ?? '');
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
        return view('Admin.profile.index', [
            'admin' => Auth::user(),
            'pageTitle' => 'Profile',
            'pageSubtitle' => 'account settings',
        ]);
    }
}
