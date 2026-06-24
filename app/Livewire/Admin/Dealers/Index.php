<?php

namespace App\Livewire\Admin\Dealers;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('Admin.layouts.app')]
class Index extends Component
{
    public string $activeTab = 'all';

    public string $search = '';
    public string $dateFrom = '';
    public string $dateTo = '';
    public string $sort = 'desc';

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['all', 'pending', 'approved', 'rejected'], true)) {
            $this->activeTab = $tab;
        }
    }

    protected function dealerQuery(): Builder
    {
        return User::query()
            ->where('group_id', 3)
            ->withCount('warranties')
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
                        ->orWhere('mobile', 'like', $term)
                        ->orWhere('business_name', 'like', $term);
                });
            })
            ->when($this->dateFrom !== '', fn (Builder $query) => $query->whereDate('created_at', '>=', $this->dateFrom))
            ->when($this->dateTo !== '', fn (Builder $query) => $query->whereDate('created_at', '<=', $this->dateTo))
            ->orderByRaw('CASE WHEN activation = "pending" THEN 0 WHEN is_active = 1 THEN 1 WHEN activation = "rejected" THEN 2 ELSE 3 END')
            ->orderBy('created_at', $this->sort === 'asc' ? 'asc' : 'desc');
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
        return view('Admin.dealers.index', [
            'admin' => Auth::user(),
            'dealers' => $this->dealerQuery()->get(),
            'counts' => $this->dealerCounts(),
            'pageTitle' => 'Dealers',
            'pageSubtitle' => 'approval and management',
            'statusResolver' => fn (User $dealer): string => $this->statusFor($dealer),
        ]);
    }
}
