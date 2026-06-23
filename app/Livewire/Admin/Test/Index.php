<?php

namespace App\Livewire\Admin\Test;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.admin-blank')]
class Index extends Component
{
    public int $count = 0;

    public string $message = 'Livewire is loaded.';

    public function increment(): void
    {
        $this->count++;
        $this->message = 'Button click received by Livewire.';
    }

    public function resetCounter(): void
    {
        $this->count = 0;
        $this->message = 'Counter reset through Livewire.';
    }

    public function render()
    {
        return view('Admin.test.index');
    }
}
