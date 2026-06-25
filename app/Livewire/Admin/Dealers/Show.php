<?php

namespace App\Livewire\Admin\Dealers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('Admin.layouts.app')]
class Show extends Component
{
    public User $dealer;

    public bool $isEditing = false;
    public string $activeSection = 'details';

    public string $title = '';
    public string $firstname = '';
    public string $middlename = '';
    public string $lastname = '';
    public string $username = '';
    public string $email = '';
    public string $mobile = '';
    public string $telephone = '';
    public ?string $gender = null;
    public ?string $date_of_birth = null;

    public function mount(int $dealerId): void
    {
        $this->dealer = $this->findDealerOrFail($dealerId);
        $this->fillForm($this->dealer);
    }

    public function editDealer(): void
    {
        $this->isEditing = true;
        $this->activeSection = 'details';
    }

    public function setSection(string $section): void
    {
        if (in_array($section, ['details', 'warranties'], true)) {
            $this->activeSection = $section;
            $this->isEditing = false;
        }
    }

    public function cancelEdit(): void
    {
        $this->isEditing = false;
        $this->fillForm($this->dealer->fresh());
    }

    public function approveDealer(): void
    {
        if ($this->statusFor($this->dealer) !== 'Pending') {
            return;
        }

        $adminId = Auth::id();

        $this->dealer->update([
            'is_active' => 1,
            'activation' => 'approved',
            'activated_by' => $adminId,
            'updated_by' => $adminId,
        ]);

        $this->dealer = $this->dealer->fresh();
        session()->flash('message', 'Dealer approved successfully.');
    }

    public function rejectDealer(): void
    {
        if ($this->statusFor($this->dealer) !== 'Pending') {
            return;
        }

        $adminId = Auth::id();

        $this->dealer->update([
            'is_active' => 0,
            'activation' => 'rejected',
            'updated_by' => $adminId,
        ]);

        $this->dealer = $this->dealer->fresh();
        session()->flash('message', 'Dealer rejected successfully.');
    }

    public function saveDealer(): void
    {
        $validated = $this->validate([
            'title' => ['nullable', 'string', 'max:45'],
            'firstname' => ['required', 'string', 'max:255'],
            'middlename' => ['nullable', 'string', 'max:45'],
            'lastname' => ['nullable', 'string', 'max:45'],
            'username' => ['required', 'string', 'max:100', Rule::unique('users', 'username')->ignore($this->dealer->id)],
            'email' => ['nullable', 'email', 'max:45', Rule::unique('users', 'email')->ignore($this->dealer->id)],
            'mobile' => ['nullable', 'string', 'max:45'],
            'telephone' => ['nullable', 'string', 'max:45'],
            'gender' => ['nullable', 'string', 'max:45'],
            'date_of_birth' => ['nullable', 'date'],
        ]);

        $this->dealer->update($validated + [
            'updated_by' => Auth::id(),
        ]);

        $this->dealer = $this->dealer->fresh();
        $this->isEditing = false;
        $this->fillForm($this->dealer);

        session()->flash('message', 'Dealer details updated successfully.');
    }

    protected function findDealerOrFail(int $dealerId): User
    {
        return User::query()->where('group_id', 3)->withCount('warranties')->findOrFail($dealerId);
    }

    protected function fillForm(User $dealer): void
    {
        $this->title = (string) ($dealer->title ?? '');
        $this->firstname = (string) ($dealer->firstname ?? '');
        $this->middlename = (string) ($dealer->middlename ?? '');
        $this->lastname = (string) ($dealer->lastname ?? '');
        $this->username = (string) ($dealer->username ?? '');
        $this->email = (string) ($dealer->email ?? '');
        $this->mobile = (string) ($dealer->mobile ?? '');
        $this->telephone = (string) ($dealer->telephone ?? '');
        $this->gender = $dealer->gender;
        $this->date_of_birth = optional($dealer->date_of_birth)->format('Y-m-d');
        $this->resetErrorBag();
    }

    protected function statusFor(User $dealer): string
    {
        if ($dealer->activation === 'rejected') {
            return 'Rejected';
        }

        if ((bool) $dealer->is_active) {
            return 'Approved';
        }

        return 'Pending';
    }

    public function render()
    {
        $status = $this->statusFor($this->dealer);
        $warranties = $this->dealer->warranties()
            ->latest()
            ->get();

        return view('Admin.dealers.show', [
            'admin' => Auth::user(),
            'dealer' => $this->dealer,
            'warranties' => $warranties,
            'warrantyCount' => $warranties->count(),
            'statusLabel' => $status,
            'statusClass' => strtolower($status),
            'pageTitle' => 'Dealer Details',
            'pageSubtitle' => $this->dealer->name,
        ]);
    }
}
