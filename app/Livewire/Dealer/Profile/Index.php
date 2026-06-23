<?php

namespace App\Livewire\Dealer\Profile;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('Dealer.layouts.app')]
class Index extends Component
{
    use WithFileUploads;

    public string $activeTab = 'profile';
    public ?string $title = null;
    public string $firstname = '';
    public string $middlename = '';
    public string $lastname = '';
    public string $username = '';
    public string $email = '';
    public string $mobile = '';
    public string $telephone = '';
    public ?string $gender = null;
    public ?string $date_of_birth = null;
    public string $business_name = '';
    public string $business_code = '';
    public string $business_email = '';
    public string $business_mobile = '';
    public string $business_address = '';
    public string $city = '';
    public string $state = '';
    public string $postal_code = '';
    public string $gst_number = '';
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
            'username' => ['required', 'string', 'max:100', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['nullable', 'email', 'max:45', Rule::unique('users', 'email')->ignore($user->id)],
            'mobile' => ['nullable', 'string', 'max:45'],
            'telephone' => ['nullable', 'string', 'max:45'],
            'gender' => ['nullable', 'string', 'max:45'],
            'date_of_birth' => ['nullable', 'date'],
            'business_name' => ['nullable', 'string', 'max:150'],
            'business_code' => ['nullable', 'string', 'max:80'],
            'business_email' => ['nullable', 'email', 'max:120'],
            'business_mobile' => ['nullable', 'string', 'max:45'],
            'business_address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:80'],
            'state' => ['nullable', 'string', 'max:80'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'gst_number' => ['nullable', 'string', 'max:50'],
        ]);

        $user->update($validated + ['updated_by' => $user->id]);

        $this->fillFromUser();
        session()->flash('message', 'Dealer profile updated successfully.');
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

        $storedPath = $this->avatarFile->store('dealer/avatars', 'public');

        $user->update([
            'avatar' => basename($storedPath),
            'avatar_path' => $storedPath,
            'updated_by' => $user->id,
        ]);

        $this->avatarFile = null;
        session()->flash('message', 'Dealer logo updated successfully.');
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

        if (! Hash::check($this->currentPassword, $user->password) && ! $this->passwordMatches($user->password, $this->currentPassword)) {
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

        return $this->redirectRoute('dealer.login', navigate: true);
    }

    protected function fillFromUser(): void
    {
        $user = Auth::user();

        $this->title = $user->title;
        $this->firstname = (string) ($user->firstname ?? '');
        $this->middlename = (string) ($user->middlename ?? '');
        $this->lastname = (string) ($user->lastname ?? '');
        $this->username = (string) ($user->username ?? '');
        $this->email = (string) ($user->email ?? '');
        $this->mobile = (string) ($user->mobile ?? '');
        $this->telephone = (string) ($user->telephone ?? '');
        $this->gender = $user->gender;
        $this->date_of_birth = optional($user->date_of_birth)->format('Y-m-d');
        $this->business_name = (string) ($user->business_name ?? '');
        $this->business_code = (string) ($user->business_code ?? '');
        $this->business_email = (string) ($user->business_email ?? '');
        $this->business_mobile = (string) ($user->business_mobile ?? '');
        $this->business_address = (string) ($user->business_address ?? '');
        $this->city = (string) ($user->city ?? '');
        $this->state = (string) ($user->state ?? '');
        $this->postal_code = (string) ($user->postal_code ?? '');
        $this->gst_number = (string) ($user->gst_number ?? '');
    }

    protected function passwordMatches(?string $storedPassword, string $plainPassword): bool
    {
        if (! $storedPassword) {
            return false;
        }

        return hash('sha256', $plainPassword) === $storedPassword
            || md5($plainPassword) === $storedPassword
            || hash('sha1', $plainPassword) === $storedPassword
            || $plainPassword === $storedPassword;
    }

    public function render()
    {
        return view('Dealer.profile.index', [
            'dealer' => Auth::user(),
            'pageTitle' => 'Dealer Profile',
            'pageSubtitle' => 'account settings',
        ]);
    }
}
