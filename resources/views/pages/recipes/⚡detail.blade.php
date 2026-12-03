<?php
use App\Models\Commentary;
use App\Models\CommentaryStatus;
use App\Models\Recipe;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
new #[Title('Purecipe — Рецепт')] #[Layout('layouts::public')] class extends Component {
public Recipe $recipe;
public int $servings = 1;
public bool $showCommentForm = false;
public string $newCommentText = '';

public function mount(Recipe $recipe): void
{
    $this->recipe = $recipe->load([
        'author.avatar',
        'images',
        'ingredients.defaultUnit',
        'categories',
        'steps.stepImage',
        'notes',
        'commentaries.author.avatar',
    ]);
}

public function incrementServings(): void { $this->servings++; }
public function decrementServings(): void { if ($this->servings > 1) $this->servings--; }

public function like(): void
{
    $this->recipe->increment('likes');
}

public function dislike(): void
{
    // TODO: track dislikes (no column yet)
}

public function addComment(): void
{
    $this->validate(['newCommentText' => ['required', 'string', 'max:2000']]);

    if (! auth()->check()) {
        $this->redirectRoute('login');
        return;
    }

    $statusId = CommentaryStatus::where('name', CommentaryStatus::PUBLISHED)->value('id');

    Commentary::create([
        'author_id' => auth()->id(),
        'recipe_id' => $this->recipe->id,
        'publish_date' => now()->toDateString(),
        'text' => $this->newCommentText,
        'status_id' => $statusId,
    ]);

    $this->newCommentText = '';
    $this->showCommentForm = false;

    $this->recipe->load('commentaries.author.avatar');
}
}; ?>
<div class="recipe-detail-container wrapper">
<div class="recipe-info-detail">
@php
$mainImage = $recipe->images->first();
$mainImageUrl = $mainImage
? (\Illuminate\Support\Str::startsWith($mainImage->path, ['http://', 'https://']) ? $mainImage->path : asset($mainImage->path))
: asset('media/images/preview.png');
$authorAvatarUrl = $recipe->author?->avatar?->path
? asset($recipe->author->avatar->path)
: asset('media/images/user-avatar.png');
@endphp
<div class="recipe-info-title">
<span>{{ $recipe->name }}</span>
<button type="button" class="more-button"><img src="{{ asset('media/images/more-img.png') }}" alt="more"></button>
</div>
<div class="recipe-info-second">
<div class="recipe-author-detail">
<span class="author-name">Автор: {{ $recipe->author?->name ?? 'Неизвестный автор' }}</span>
<div class="author-avatar"><img src="{{ $authorAvatarUrl }}" alt="author"></div>
</div>
<div class="detail-description">{{ $recipe->description }}</div>
</div>
</div>
<div class="recipe-media">
<div class="recipe-gallery">
<div class="main-image"><img src="{{ $mainImageUrl }}" alt="main"></div>
<div class="thumbnail-list">
@foreach($recipe->images as $img)
<div class="thumbnail-item"><img src="{{ \Illuminate\Support\Str::startsWith($img->path, ['http://', 'https://']) ? $img->path : asset($img->path) }}" alt="thumb"></div>
@endforeach
</div>
</div>
<div class="recipe-composition">
<div class="ingredients-section">
<h2 class="section-title">СОСТАВ/ИНГРЕДИЕНТЫ</h2>
<div class="ingredients-wrapper">
<div class="servings-control">
<span>Порций: </span>
<div class="servings-wrapper-detail">
<input type="number" class="servings-input-detail" wire:model.live="servings" min="1">
<div class="servings-buttons">
<button type="button" wire:click="incrementServings"><img src="{{ asset('media/images/+.png') }}" alt="+"></button>
<button type="button" wire:click="decrementServings"><img src="{{ asset('media/images/-.png') }}" alt="-"></button>
</div>
</div>
</div>
<div class="ingredients-detail-list">
@forelse($recipe->ingredients as $ingredient)
<div class="ingredient-row">
<span>{{ $ingredient->name }}</span>
<div class="ingredient-quantity">
<span>{{ $ingredient->pivot->quantity * $servings }}</span>
@if($ingredient->defaultUnit)<select class="unit-select-detail"><option selected>{{ $ingredient->defaultUnit->name }}</option></select>@endif
</div>
</div>
@empty
<div class="ingredient-row"><span>Ингредиенты не указаны</span></div>
@endforelse
</div>
</div>
</div>
<div class="nutrition-section">
<div class="nutrition-header">
<span>Нутриенты и калорийность</span>
<div>На вес состава
<select class="unit-select-detail"><option>в 100 гр.</option><option>в порции</option><option>всего</option></select></div>
</div>
<div class="nutrition-values">
@php
$carbs = (int) $recipe->ingredients->sum(fn ($i) => (int) ($i->carbohydrates ?? 0));
$proteins = (int) $recipe->ingredients->sum(fn ($i) => (int) ($i->proteins ?? 0));
$lipids = (int) $recipe->ingredients->sum(fn ($i) => (int) ($i->lipids ?? 0));
$calories = (int) $recipe->ingredients->sum(fn ($i) => (int) ($i->calories ?? 0));
@endphp
<div class="macros">
<div><span>Углеводы</span><span>{{ $carbs }}г</span></div>
<div><span>Белки</span><span>{{ $proteins }}г</span></div>
<div><span>Жиры</span><span>{{ $lipids }}г</span></div>
</div>
<div class="calories-circle"><div class="calories-total">Итого {{ $calories }} ккал</div></div>
</div>
</div>
</div>
</div>
<div class="preparation-section">
<div class="preparation-header">Приготовление
<div class="total-time"><img src="{{ asset('media/images/clock-img.png') }}" alt="clock"><span>Общее время: {{ $recipe->cooking_time ?? '—' }} мин</span></div>
</div>
<div class="steps-list">
@forelse($recipe->steps as $i => $step)
<div class="step"><h3 class="step-number">ШАГ {{ $i + 1 }}:</h3>
<div class="step-content">
@if($step->stepImage)
<div class="step-image"><img src="{{ \Illuminate\Support\Str::startsWith($step->stepImage->path, ['http://', 'https://']) ? $step->stepImage->path : asset($step->stepImage->path) }}" alt="step {{ $i + 1 }}"></div>
@endif
<div class="step-description">{{ $step->description }}</div>
</div></div>
@empty
<div class="step"><div class="step-description">Шаги приготовления не добавлены.</div></div>
@endforelse
</div>
<div class="notes-section">Примечания
<ul class="notes-list">
@forelse($recipe->notes as $note)
<li>{{ $note->text }}</li>
@empty
<li>Примечаний нет.</li>
@endforelse
</ul>
</div>
</div>
<div class="rating-section">
<h3>Понравился ли вам рецепт?</h3>
<div class="rating-buttons">
<button class="rating-like" wire:click="like">Да!</button>
<button class="rating-dislike" wire:click="dislike">Нет</button>
</div>
</div>
<div class="comments-section">
<div class="comments-header">
<span class="comments-title">Комментарии</span>
<button class="add-comment-button" wire:click="$toggle('showCommentForm')">Добавить</button>
</div>
@if($showCommentForm)
<form wire:submit="addComment">
<div class="form-group">
<textarea class="form-textarea" wire:model="newCommentText" placeholder="Комментарий..." style="width:100%"></textarea>
</div>
<button type="submit" class="btn">Отправить</button>
</form>
@endif
<div class="comments-list">
@forelse($recipe->commentaries as $comment)
@php
$cAvatar = $comment->author?->avatar?->path ? asset($comment->author->avatar->path) : asset('media/images/comment-author-img.png');
@endphp
<div class="comment-item">
<div class="comment-meta">
<div class="comment-author">
<div class="author-avatar"><img src="{{ $cAvatar }}" alt="author"></div>
<span class="author-name">{{ $comment->author?->name ?? 'Пользователь' }}</span>
<span class="comment-date">{{ $comment->publish_date?->format('d-m-Y') }}</span>
</div>
<div class="comment-actions"><button type="button" class="more-button"><img src="{{ asset('media/images/more-img.png') }}" alt="more"></button></div>
</div>
<div class="comment-text">{{ $comment->text }}</div>
<div class="comment-votes">
<span class="votes-count">{{ $comment->likes }}</span>
<button class="vote-up"><img src="{{ asset('media/images/upvote.png') }}" alt="upvote"></button>
<button class="vote-down"><img src="{{ asset('media/images/downvote.png') }}" alt="downvote"></button>
</div>
</div>
@empty
<div class="comment-item"><div class="comment-text">Комментариев пока нет. Будьте первым!</div></div>
@endforelse
</div>
</div>
</div>