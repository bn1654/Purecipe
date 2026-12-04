<?php
use App\Models\Recipe;
use Livewire\Attributes\Computed;
use Livewire\Component;
new class extends Component {
public array $selectedCategories = [];
public array $selectedIngredients = [];
public string $q = '';
public string $sort = 'p';
public int $limit = 9;
public int $perPage = 9;
public int $max = 40;

public function mount(array $selectedCategories = [], array $selectedIngredients = [], string $q = '', string $sort = 'p'): void
{
    $this->selectedCategories = array_map('intval', $selectedCategories);
    $this->selectedIngredients = array_map('intval', $selectedIngredients);
    $this->q = $q;
    $this->sort = $sort !== '' ? $sort : 'p';
}

public function loadMore(): void
{
    if ($this->limit < $this->max) {
        $this->limit = min($this->limit + $this->perPage, $this->max);
    }
}

private function baseQuery()
{
    return Recipe::query()
        ->published()
        ->search($this->q)
        ->inCategories($this->selectedCategories)
        ->inIngredients($this->selectedIngredients);
}

#[Computed]
public function recipes()
{
    return $this->baseQuery()
        ->sortBy($this->sort)
        ->with(['author', 'images', 'ingredients', 'categories'])
        ->withCount([
            'commentaries',
            'likes as likes_up_count' => fn ($q) => $q->where('likes.is_like', true),
            'likes as likes_down_count' => fn ($q) => $q->where('likes.is_like', false),
        ])
        ->take($this->limit)
        ->get();
}

#[Computed]
public function total(): int
{
    return $this->baseQuery()->count();
}

#[Computed]
public function hasMore(): bool
{
    return $this->recipes->count() < $this->total && $this->limit < $this->max;
}
}; ?>
<div class="recipe-feed">
@if($this->recipes->isEmpty())
<div class="search-empty">По вашему запросу ничего не найдено. Попробуйте изменить фильтры.</div>
@else
<div class="cards-grid">
@foreach($this->recipes as $recipe)
<x-recipe-card :recipe="$recipe" wire:key="search-feed-{{ $recipe->id }}" />
@endforeach
</div>

@if($this->hasMore)
<div class="feed-sentinel" x-intersect="$wire.loadMore()">
<button type="button" class="load-more-button" wire:click="loadMore">Показать ещё</button>
</div>
@else
<div class="feed-end">На этом все! Если хотите найти другой рецепт — измените фильтры выше.</div>
@endif
@endif
</div>