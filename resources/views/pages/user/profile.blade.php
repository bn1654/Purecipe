<?php
use App\Models\Image;
use App\Models\RecipeStatus;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
new #[Title('Purecipe — Профиль')] #[Layout('layouts::public')] class extends Component {
use WithFileUploads;

public User $user;
public string $name = '';
public $newAvatar = null;

public function mount(User $user): void
{
    $this->user = $user->load('avatar');
    $this->name = $user->name;
}

#[Computed]
public function isOwner(): bool
{
    return auth()->id() === $this->user->id;
}

#[Computed]
public function avatarUrl(): string
{
    return $this->user->avatar?->url ?? asset('media/images/user-avatar.png');
}

#[Computed]
public function registeredAt(): string
{
    return $this->user->registration_date?->format('d-m-Y')
        ?? $this->user->created_at?->format('d-m-Y')
        ?? '—';
}

#[Computed]
public function recipes()
{
    return $this->user->recipes()
        ->when(
            $this->isOwner,
            fn ($query) => $query->whereHas('status', fn ($q) => $q->where('name', '!=', RecipeStatus::DELETED)),
            fn ($query) => $query->published()
        )
        ->with(['author', 'status', 'images', 'ingredients', 'categories'])
        ->withCount([
            'commentaries',
            'likes as likes_up_count' => fn ($q) => $q->where('likes.is_like', true),
            'likes as likes_down_count' => fn ($q) => $q->where('likes.is_like', false),
        ])
        ->orderByDesc('creation_date')
        ->orderByDesc('id')
        ->get();
}

public function saveProfile(): void
{
    if (auth()->id() !== $this->user->id) {
        abort(403);
    }

    $this->validate([
        'name' => ['required', 'string', 'max:255'],
        'newAvatar' => ['nullable', 'image', 'max:2048'],
    ]);

    if ($this->newAvatar) {
        $filename = uniqid('avatar_', true).'.'.$this->newAvatar->getClientOriginalExtension();
        $this->newAvatar->storeAs('avatars', $filename, 'uploads');

        $image = Image::create(['path' => 'avatars/'.$filename]);
        $this->user->avatar_id = $image->id;
    }

    $this->user->name = $this->name;
    $this->user->save();
    $this->user->refresh()->load('avatar');

    $this->name = $this->user->name;
    $this->newAvatar = null;

    $this->dispatch('profile-saved');
}
}; ?>
<div class="profile-page">
<section class="wrapper">
<div class="user-information">
<div class="user-avatar-large">
<img src="{{ $this->avatarUrl }}" alt="avatar">
</div>
<div class="user-data">
<div class="profile-name-row">
<span class="profile-name">{{ $this->user->name }}</span>
@if($this->isOwner)
<div class="profile-menu-wrap" id="profile-menu-wrap">
<button type="button" class="more-button" onclick="document.getElementById('profile-menu-wrap').classList.toggle('open')">
<img src="{{ asset('media/images/more-img.png') }}" alt="more">
</button>
<div class="profile-menu">
<button type="button" class="profile-menu-item" onclick="document.getElementById('profile-menu-wrap').classList.remove('open'); document.getElementById('profile-edit-modal').classList.add('open')">Изменить профиль</button>
</div>
</div>
@endif
</div>
@if($this->user->isAdmin())
<div class="profile-role">Администратор</div>
@endif
<div>Зарегистрирован {{ $this->registeredAt }}</div>
</div>
</div>
</section>

@if($this->recipes->isNotEmpty())
<section class="wrapper user-recipes-section">
<div class="user-recipes-count">
<h1>Рецепты</h1>
<span class="recipes-count-number">{{ $this->recipes->count() }}</span>
</div>
<div class="cards-grid">
@foreach($this->recipes as $recipe)
@if($this->isOwner && $recipe->status?->name !== \App\Models\RecipeStatus::PUBLISHED)
<div class="profile-recipe-item">
<x-recipe-card :recipe="$recipe" wire:key="profile-{{ $recipe->id }}" />
<span class="profile-recipe-badge">{{ $recipe->status?->name === \App\Models\RecipeStatus::REJECTED ? 'Отклонён' : 'На модерации' }}</span>
</div>
@else
<x-recipe-card :recipe="$recipe" wire:key="profile-{{ $recipe->id }}" />
@endif
@endforeach
</div>
</section>
@endif

@if($this->isOwner)
<div class="profile-modal" id="profile-edit-modal">
<div class="profile-modal-backdrop" onclick="document.getElementById('profile-edit-modal').classList.remove('open')"></div>
<div class="profile-modal-box">
<h2>Изменить профиль</h2>
<form wire:submit="saveProfile" class="profile-edit-form" enctype="multipart/form-data">
<div class="profile-edit-row">
<div class="profile-avatar-col">
<label for="profile-avatar-input" class="profile-avatar-edit" title="Изменить аватар">
<img id="profile-avatar-image" src="{{ $newAvatar ? $newAvatar->temporaryUrl() : $this->avatarUrl }}" alt="avatar">
<span class="profile-avatar-edit-hint">Изменить</span>
</label>
<span class="profile-hint">Нажмите на аватар, чтобы изменить. Только изображения (JPG, PNG), до 2 МБ.</span>
</div>
<div class="profile-edit-fields">
<div class="form-group">
<label class="form-label" for="profile-name">Имя пользователя</label>
<input type="text" id="profile-name" class="form-input" wire:model="name" value="{{ $name }}" autocomplete="name">
@error('name')<span class="profile-error">{{ $message }}</span>@enderror
</div>
@error('newAvatar')<span class="profile-error">{{ $message }}</span>@enderror
<div wire:loading wire:target="newAvatar" class="profile-hint">Загрузка…</div>
</div>
</div>
<input type="file" id="profile-avatar-input" class="profile-file-input" accept="image/*" wire:model.live="newAvatar">
<div class="profile-modal-actions">
<button type="button" class="btn btn-secondary" onclick="document.getElementById('profile-edit-modal').classList.remove('open')">Отмена</button>
<button type="submit" class="btn">Сохранить</button>
</div>
</form>
</div>
</div>
@endif
</div>