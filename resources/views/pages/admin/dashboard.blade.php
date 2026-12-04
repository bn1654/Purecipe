<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Purecipe — Админ-панель')] #[Layout('layouts::public')] class extends Component {
    public function mount(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
    }
};
?>
<div class="wrapper">
    <h1 class="admin-page-title">Административная панель Purecipe</h1>

    <div class="admin-page-content">
        <div class="edit-forms-grid">
            <livewire:pages::admin.ingredients />
            <livewire:pages::admin.categories />
        </div>

        <livewire:pages::admin.reports />
    </div>
</div>