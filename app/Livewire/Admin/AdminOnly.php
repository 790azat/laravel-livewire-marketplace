<?php

namespace App\Livewire\Admin;

use App\Support\Admin;

/** Guards every Livewire request of an admin component, not only the first page load. */
trait AdminOnly
{
    public function bootAdminOnly(): void
    {
        abort_unless(Admin::check(), 403);
    }
}
