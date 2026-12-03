<x-layouts::public :title="__('Purecipe — Профиль')">
<section class="wrapper">
<div class="user-information">
<div class="user-avatar-large">
<img src="{{ asset('media/images/user-avatar.png') }}" alt="avatar">
</div>
<div class="user-data">
<div>{{ $username ?? 'Рыба' }}</div>
<div>Зарегистрирован {{ $registeredAt ?? '01-01-2025' }}</div>
</div>
</div>
</section>
<section class="wrapper user-recipes-section">
<div class="user-recipes-count">
<h1>Рецепты</h1>
<span class="recipes-count-number">{{ $recipesCount ?? 1 }}</span>
</div>
<div class="cards-grid">
<x-recipe-card />
</div>
</section>
</x-layouts::public>