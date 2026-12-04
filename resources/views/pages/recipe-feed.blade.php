<?php
use App\Models\Recipe;
use Livewire\Attributes\Computed;
use Livewire\Component;
new class extends Component {
public int $limit = 9;
public int $perPage = 9;
public int $max = 40;

public function loadMore(): void
{
    if ($this->limit < $this->max) {
        $this->limit = min($this->limit + $this->perPage, $this->max);
    }
}

#[Computed]
public function recipes()
{
    return Recipe::query()
        ->published()
        ->with(['author', 'images', 'ingredients', 'categories'])
        ->withCount([
            'commentaries',
            'likes as likes_up_count' => fn ($q) => $q->where('likes.is_like', true),
            'likes as likes_down_count' => fn ($q) => $q->where('likes.is_like', false),
        ])
        ->orderByDesc('creation_date')
        ->orderByDesc('id')
        ->take($this->limit)
        ->get();
}

#[Computed]
public function total(): int
{
    return Recipe::query()->published()->count();
}

#[Computed]
public function hasMore(): bool
{
    return $this->recipes->count() < $this->total && $this->limit < $this->max;
}
}; ?>
<div class="recipe-feed">
@if($this->recipes->isNotEmpty())
<div class="cards-grid">
@foreach($this->recipes as $recipe)
<x-recipe-card :recipe="$recipe" wire:key="feed-{{ $recipe->id }}" />
@endforeach
</div>
@else
<div class="cards-grid">
@for($i = 0; $i < 9; $i++)
<x-recipe-card />
@endfor
</div>
@endif

@if($this->hasMore)
<div class="feed-sentinel" x-intersect="$wire.loadMore()">
<button type="button" class="load-more-button" wire:click="loadMore">Показать ещё</button>
</div>
@else
<div class="feed-end">
На этом все! Если вы хотите найти более подходящий рецепт — вам <a href="#home-filters">сюда</a>.
</div>
@endif
</div>