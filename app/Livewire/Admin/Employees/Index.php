<?php

namespace App\Livewire\Admin\Employees;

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
        if (in_array($tab, ['all', 'active', 'inactive'], true)) {
            $this->activeTab = $tab;
        }
    }

    protected function employeeQuery(): Builder
    {
        return User::query()
            ->where('group_id', 2)
            ->when($this->activeTab === 'active', fn (Builder $query) => $query->where('is_active', 1))
            ->when($this->activeTab === 'inactive', fn (Builder $query) => $query->where(function (Builder $inner): void {
                $inner->whereNull('is_active')->orWhere('is_active', 0);
            }))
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
            ->when($this->dateFrom !== '', fn (Builder $query) => $query->whereDate('created_at', '>=', $this->dateFrom))
            ->when($this->dateTo !== '', fn (Builder $query) => $query->whereDate('created_at', '<=', $this->dateTo))
            ->orderBy('created_at', $this->sort === 'asc' ? 'asc' : 'desc');
    }

    protected function employeeCounts(): array
    {
        return [
            'all' => User::query()->where('group_id', 2)->count(),
            'active' => User::query()->where('group_id', 2)->where('is_active', 1)->count(),
            'inactive' => User::query()->where('group_id', 2)->where(function (Builder $query): void {
                $query->whereNull('is_active')->orWhere('is_active', 0);
            })->count(),
        ];
    }

    public function render()
    {
        return view('Admin.employees.index', [
            'admin' => Auth::user(),
            'employees' => $this->employeeQuery()->get(),
            'counts' => $this->employeeCounts(),
            'pageTitle' => 'Employees',
            'pageSubtitle' => 'permissions and management',
        ]);
    }
}
