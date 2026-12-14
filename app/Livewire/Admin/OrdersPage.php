<?php

namespace App\Livewire\Admin;

use App\Support\Orders;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::admin')]
#[Title('Заказы — Админ-панель')]
class OrdersPage extends Component
{
    use AdminOnly;

    #[Url(except: '')]
    public string $status = '';

    public function setStatus(int $id, string $status): void
    {
        Orders::setStatus($id, $status);
        $this->dispatch('toast', message: 'Статус заказа обновлён');
    }

    public function render()
    {
        $all = Orders::all();

        return view('livewire.admin.orders', [
            'orders' => $this->status === '' ? $all : $all->where('status', $this->status)->values(),
            'counts' => $all->countBy('status'),
            'total' => $all->count(),
        ]);
    }
}
