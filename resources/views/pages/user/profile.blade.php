<x-layouts::public :title="__('Purecipe — Профиль')">
<section class="wrapper">
<div class="user-information">
<div class="user-avatar-large">
<img src="{{ !empty($user?->avatar?->path) ? asset($user->avatar->path) : asset('media/images/user-avatar.png') }}" alt="avatar">
</div>
<div class="user-data">
<div>{{ $username ?? $user?->name ?? 'Пользователь' }}</div>
<div>Зарегистрирован {{ $registeredAt ?? '—' }}</div>
</div>
</div>
</section>
<section class="wrapper user-recipes-section">
<div class="user-recipes-count">
<h1>Рецепты</h1>
<span class="recipes-count-number">{{ $recipesCount ?? 0 }}</span>
</div>
<div class="cards-grid">
@forelse($recipes ?? [] as $recipe)
<x-recipe-card :recipe="$recipe" />
@empty
<x-recipe-card />
@endforelse
</div>
</section>
</x-layouts::public>