<?php

namespace App\Livewire\Admin\Dealers;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('Admin.layouts.app')]
class Index extends Component
{
    public string $activeTab = 'all';

    public string $search = '';

    public ?int $selectedDealerId = null;

    public string $panelMode = 'details';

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

    public function mount(): void
    {
        $firstDealerId = User::query()
            ->where('group_id', 3)
            ->orderByDesc('id')
            ->value('id');

        if ($firstDealerId) {
            $this->loadDealer((int) $firstDealerId, 'details');
        }
    }

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['all', 'pending', 'approved', 'rejected'], true)) {
            $this->activeTab = $tab;
        }
    }

    public function viewDealer(int $dealerId): void
    {
        $this->loadDealer($dealerId, 'details');
    }

    public function editDealer(int $dealerId): void
    {
        $this->loadDealer($dealerId, 'edit');
    }

    public function approveDealer(int $dealerId): void
    {
        $dealer = $this->findDealerOrFail($dealerId);
        $adminId = Auth::id();

        $dealer->update([
            'is_active' => 1,
            'activation' => 'approved',
            'activated_by' => $adminId,
            'updated_by' => $adminId,
        ]);

        $this->loadDealer($dealerId, $this->selectedDealerId === $dealerId ? $this->panelMode : 'details');
        session()->flash('message', 'Dealer approved successfully.');
    }

    public function rejectDealer(int $dealerId): void
    {
        $dealer = $this->findDealerOrFail($dealerId);
        $adminId = Auth::id();

        $dealer->update([
            'is_active' => 0,
            'activation' => 'rejected',
            'updated_by' => $adminId,
        ]);

        $this->loadDealer($dealerId, $this->selectedDealerId === $dealerId ? $this->panelMode : 'details');
        session()->flash('message', 'Dealer rejected successfully.');
    }

    public function markPending(int $dealerId): void
    {
        $dealer = $this->findDealerOrFail($dealerId);
        $adminId = Auth::id();

        $dealer->update([
            'is_active' => 0,
            'activation' => 'pending',
            'updated_by' => $adminId,
        ]);

        $this->loadDealer($dealerId, $this->selectedDealerId === $dealerId ? $this->panelMode : 'details');
        session()->flash('message', 'Dealer moved to pending.');
    }

    public function saveDealer(): void
    {
        $dealer = $this->findDealerOrFail((int) $this->selectedDealerId);
        $adminId = Auth::id();

        $validated = $this->validate([
            'title' => ['nullable', 'string', 'max:45'],
            'firstname' => ['required', 'string', 'max:255'],
            'middlename' => ['nullable', 'string', 'max:45'],
            'lastname' => ['nullable', 'string', 'max:45'],
            'username' => ['required', 'string', 'max:100', Rule::unique('users', 'username')->ignore($dealer->id)],
            'email' => ['nullable', 'email', 'max:45', Rule::unique('users', 'email')->ignore($dealer->id)],
            'mobile' => ['nullable', 'string', 'max:45'],
            'telephone' => ['nullable', 'string', 'max:45'],
            'gender' => ['nullable', 'string', 'max:45'],
            'date_of_birth' => ['nullable', 'date'],
        ]);

        $dealer->update($validated + [
            'updated_by' => $adminId,
        ]);

        $this->loadDealer($dealer->id, 'details');
        session()->flash('message', 'Dealer details updated successfully.');
    }

    protected function dealerQuery(): Builder
    {
        return User::query()
            ->where('group_id', 3)
            ->when($this->activeTab === 'pending', function (Builder $query): void {
                $query->where(function (Builder $pendingQuery): void {
                    $pendingQuery->where('activation', 'pending')
                        ->orWhere(function (Builder $fallbackQuery): void {
                            $fallbackQuery->where(function (Builder $inactiveQuery): void {
                                $inactiveQuery->whereNull('activation')
                                    ->orWhere('activation', '');
                            })->where(function (Builder $stateQuery): void {
                                $stateQuery->whereNull('is_active')
                                    ->orWhere('is_active', 0);
                            });
                        });
                });
            })
            ->when($this->activeTab === 'approved', function (Builder $query): void {
                $query->where('is_active', 1)
                    ->where(function (Builder $statusQuery): void {
                        $statusQuery->whereNull('activation')
                            ->orWhere('activation', '')
                            ->orWhere('activation', 'approved');
                    });
            })
            ->when($this->activeTab === 'rejected', fn (Builder $query) => $query->where('activation', 'rejected'))
            ->when($this->search !== '', function (Builder $query): void {
                $term = '%' . trim($this->search) . '%';
                $query->where(function (Builder $searchQuery) use ($term): void {
                    $searchQuery->where('firstname', 'like', $term)
                        ->orWhere('lastname', 'like', $term)
                        ->orWhere('username', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('mobile', 'like', $term);
                });
            })
            ->orderByRaw('CASE WHEN activation = "pending" THEN 0 WHEN is_active = 1 THEN 1 WHEN activation = "rejected" THEN 2 ELSE 3 END')
            ->orderByDesc('id');
    }

    protected function dealerCounts(): array
    {
        return [
            'all' => User::query()->where('group_id', 3)->count(),
            'pending' => User::query()->where('group_id', 3)
                ->where(function (Builder $query): void {
                    $query->where('activation', 'pending')
                        ->orWhere(function (Builder $fallbackQuery): void {
                            $fallbackQuery->where(function (Builder $emptyQuery): void {
                                $emptyQuery->whereNull('activation')
                                    ->orWhere('activation', '');
                            })->where(function (Builder $inactiveQuery): void {
                                $inactiveQuery->whereNull('is_active')
                                    ->orWhere('is_active', 0);
                            });
                        });
                })->count(),
            'approved' => User::query()->where('group_id', 3)->where('is_active', 1)
                ->where(function (Builder $query): void {
                    $query->whereNull('activation')
                        ->orWhere('activation', '')
                        ->orWhere('activation', 'approved');
                })->count(),
            'rejected' => User::query()->where('group_id', 3)->where('activation', 'rejected')->count(),
        ];
    }

    protected function loadDealer(int $dealerId, string $mode = 'details'): void
    {
        $dealer = $this->findDealerOrFail($dealerId);

        $this->selectedDealerId = $dealer->id;
        $this->panelMode = $mode;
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

    protected function findDealerOrFail(int $dealerId): User
    {
        return User::query()
            ->where('group_id', 3)
            ->findOrFail($dealerId);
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
        $dealers = $this->dealerQuery()->get();

        $selectedDealer = $this->selectedDealerId
            ? $dealers->firstWhere('id', $this->selectedDealerId) ?? $this->findDealerOrFail($this->selectedDealerId)
            : $dealers->first();

        return view('Admin.dealers.index', [
            'admin' => Auth::user(),
            'dealers' => $dealers,
            'counts' => $this->dealerCounts(),
            'selectedDealer' => $selectedDealer,
            'pageTitle' => 'Dealers',
            'pageSubtitle' => 'approval and management',
            'statusResolver' => fn (User $dealer): string => $this->statusFor($dealer),
        ]);
    }
}
