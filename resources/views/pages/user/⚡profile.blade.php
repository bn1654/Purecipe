<?php
use Livewire\Attributes\Title;
use Livewire\Component;
new #[Title('Purecipe — Профиль')] class extends Component {
public int $id = 0;
public string $username = 'Рыба';
public string $registeredAt = '01-01-2025';
public int $recipesCount = 1;
}; ?>
<x-layouts::public :title="__('Purecipe — Профиль')">
<section class="wrapper">
<div class="user-information">
<div class="user-avatar-large">
<img src="{{ asset('media/images/user-avatar.png') }}" alt="avatar">
</div>
<div class="user-data">
<div>{{ $username }}</div>
<div>Зарегистрирован {{ $registeredAt }}</div>
</div>
</div>
</section>
<section class="wrapper user-recipes-section">
<div class="user-recipes-count">
<h1>Рецепты</h1>
<span class="recipes-count-number">{{ $recipesCount }}</span>
</div>
<div class="cards-grid">
<x-recipe-card />
</div>
</section>
</x-layouts::public>