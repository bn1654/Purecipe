<?php
use App\Models\Commentary;
use App\Models\CommentaryReport;
use App\Models\CommentaryStatus;
use App\Models\Recipe;
use App\Models\RecipeReport;
use App\Models\RecipeStatus;
use App\Models\ReportStatus;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
new #[Title('Purecipe — Рецепт')] #[Layout('layouts::public')] class extends Component {
public Recipe $recipe;
public int $servings = 1;
public bool $showCommentForm = false;
public string $newCommentText = '';
public string $nutritionMode = 'total';
public bool $ratingSubmitted = false;
public bool $showReportForm = false;
public string $reportType = 'recipe';
public ?int $reportCommentId = null;
public string $reportReason = '';
public bool $reportSent = false;

public function mount(Recipe $recipe): void
{
    $this->servings = 1;
    $this->loadRecipe($recipe->id);
}

private function loadRecipe(int $id): void
{
    $this->recipe = Recipe::query()
        ->with(['author.avatar', 'images', 'ingredients.defaultUnit', 'categories', 'steps.stepImage', 'notes'])
        ->withCount([
            'commentaries',
            'likes as likes_up_count' => fn ($q) => $q->where('likes.is_like', true),
            'likes as likes_down_count' => fn ($q) => $q->where('likes.is_like', false),
        ])
        ->findOrFail($id);
}

#[Computed]
public function commentaries()
{
    return Commentary::query()
        ->where('recipe_id', $this->recipe->id)
        ->whereHas('status', fn ($q) => $q->where('name', CommentaryStatus::PUBLISHED))
        ->with(['author.avatar'])
        ->withCount([
            'likes as likes_up_count' => fn ($q) => $q->where('commentary_likes.is_like', true),
            'likes as likes_down_count' => fn ($q) => $q->where('commentary_likes.is_like', false),
        ])
        ->orderByDesc('publish_date')
        ->get();
}

#[Computed]
public function nutrition(): array
{
    $total = ['carbohydrates' => 0.0, 'proteins' => 0.0, 'lipids' => 0.0, 'calories' => 0.0];
    $weight = 0.0;

    foreach ($this->recipe->ingredients as $ingredient) {
        $qty = (float) ($ingredient->pivot->quantity ?? 0);
        $unit = mb_strtolower((string) ($ingredient->defaultUnit?->name ?? ''));

        $grams = match ($unit) {
            'кг.', 'кг', 'л.', 'л' => $qty * 1000,
            'гр.', 'гр', 'г', 'мл.', 'мл' => $qty,
            default => null,
        };

        if ($grams !== null) {
            $weight += $grams;
            $factor = $grams / 100;
        } else {
            $factor = $qty;
        }

        $total['carbohydrates'] += (float) ($ingredient->carbohydrates ?? 0) * $factor;
        $total['proteins'] += (float) ($ingredient->proteins ?? 0) * $factor;
        $total['lipids'] += (float) ($ingredient->lipids ?? 0) * $factor;
        $total['calories'] += (float) ($ingredient->calories ?? 0) * $factor;
    }

    $servings = max(1, $this->servings);

    $factor = match ($this->nutritionMode) {
        'total' => $servings,
        '100' => $weight > 0 ? 1 / ($weight / 100) : 1,
        default => 1,
    };

    return [
        'carbohydrates' => (int) round($total['carbohydrates'] * $factor),
        'proteins' => (int) round($total['proteins'] * $factor),
        'lipids' => (int) round($total['lipids'] * $factor),
        'calories' => (int) round($total['calories'] * $factor),
    ];
}

#[Computed]
public function isOwner(): bool
{
    return auth()->check() && auth()->id() === $this->recipe->author_id;
}

#[Computed]
public function hasRated(): bool
{
    if (! auth()->check()) {
        return false;
    }

    return DB::table('likes')
        ->where('user_id', auth()->id())
        ->where('recipe_id', $this->recipe->id)
        ->exists();
}

public function incrementServings(): void { $this->servings++; }
public function decrementServings(): void { if ($this->servings > 1) $this->servings--; }

public function likeRecipe(): void { $this->vote(true); }
public function dislikeRecipe(): void { $this->vote(false); }

private function vote(bool $isLike): void
{
    if (! auth()->check()) { $this->redirectRoute('login'); return; }

    if ($this->hasRated) {
        $this->ratingSubmitted = false;

        return;
    }

    DB::table('likes')->insertOrIgnore([
        'user_id' => auth()->id(),
        'recipe_id' => $this->recipe->id,
        'is_like' => $isLike ? 1 : 0,
    ]);

    unset($this->hasRated);

    $this->ratingSubmitted = true;
    $this->loadRecipe($this->recipe->id);
}

public function likeComment(int $id): void { $this->voteComment($id, true); }
public function dislikeComment(int $id): void { $this->voteComment($id, false); }

private function voteComment(int $id, bool $isLike): void
{
    if (! auth()->check()) { $this->redirectRoute('login'); return; }

    DB::table('commentary_likes')->updateOrInsert(
        ['user_id' => auth()->id(), 'commentary_id' => $id],
        ['is_like' => $isLike]
    );

    unset($this->commentaries);
    $this->loadRecipe($this->recipe->id);
}

public function openReport(string $type, ?int $commentId = null): void
{
    if (! auth()->check()) { $this->redirectRoute('login'); return; }

    $this->reportType = $type;
    $this->reportCommentId = $commentId;
    $this->reportReason = '';
    $this->reportSent = false;
    $this->showReportForm = true;
    $this->dispatch('open-report');
}

public function submitReport(): void
{
    $this->validate(['reportReason' => ['required', 'string', 'max:255']]);

    if (! auth()->check()) { $this->redirectRoute('login'); return; }

    $pendingId = ReportStatus::where('name', ReportStatus::PENDING)->value('id');

    if ($this->reportType === 'recipe') {
        RecipeReport::create([
            'recipe_id' => $this->recipe->id,
            'author_id' => auth()->id(),
            'reason' => $this->reportReason,
            'status_id' => $pendingId,
            'report_date' => now()->toDateString(),
        ]);
    } else {
        CommentaryReport::create([
            'commentary_id' => $this->reportCommentId,
            'author_id' => auth()->id(),
            'reason' => $this->reportReason,
            'status_id' => $pendingId,
            'report_date' => now()->toDateString(),
        ]);
    }

    $this->showReportForm = false;
    $this->reportReason = '';
    $this->reportSent = true;
    $this->dispatch('report-sent');
}

public function deleteRecipe(): void
{
    if (! $this->isOwner && (! auth()->check() || ! auth()->user()->isAdmin())) {
        abort(403);
    }

    DB::table('recipes')
        ->where('id', $this->recipe->id)
        ->update(['status_id' => RecipeStatus::where('name', RecipeStatus::DELETED)->value('id')]);

    $this->redirectRoute('home');
}

public function deleteComment(int $id): void
{
    $comment = Commentary::findOrFail($id);

    if (auth()->id() !== $comment->author_id && (! auth()->check() || ! auth()->user()->isAdmin())) {
        abort(403);
    }

    Commentary::whereKey($id)->update([
        'status_id' => CommentaryStatus::where('name', CommentaryStatus::HIDDEN)->value('id'),
    ]);

    unset($this->commentaries);
    $this->loadRecipe($this->recipe->id);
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
$mainImageUrl = $mainImage?->url ?? asset('media/images/preview.png');
$authorAvatarUrl = $recipe->author?->avatar?->url ?? asset('media/images/user-avatar.png');
@endphp
<div class="recipe-info-title">
<span>{{ $recipe->name }}</span>
@auth
<div class="profile-menu-wrap" id="recipe-menu-wrap">
<button type="button" class="more-button" onclick="document.getElementById('recipe-menu-wrap').classList.toggle('open')"><img src="{{ asset('media/images/more-img.png') }}" alt="more"></button>
<div class="profile-menu">
@if($this->isOwner || auth()->user()->isAdmin())
<button type="button" class="profile-menu-item" wire:click="deleteRecipe" wire:confirm="Удалить рецепт?">Удалить</button>
@else
<button type="button" class="profile-menu-item" wire:click="openReport('recipe')">Пожаловаться</button>
@endif
</div>
</div>
@endauth
</div>
<div class="recipe-info-second">
<div class="recipe-author-detail">
<span class="author-name">Автор: @if($recipe->author)<a class="author-link" href="{{ route('user.profile', $recipe->author_id) }}">{{ $recipe->author->name }}</a>@else Неизвестный автор @endif</span>
<div class="author-avatar"><img src="{{ $authorAvatarUrl }}" alt="author"></div>
</div>
<div class="detail-description">{{ $recipe->description }}</div>
</div>
</div>
<div class="recipe-media">
@php $recipeImageUrls = $recipe->images->pluck('url')->values()->all(); @endphp
<div class="recipe-gallery">
<div class="main-image"><img src="{{ $mainImageUrl }}" alt="main" class="clickable-image" onclick="Purecipe.openLightbox(@js($recipeImageUrls), 0)"></div>
<div class="thumbnail-list">
@foreach($recipe->images as $img)
<div class="thumbnail-item"><img src="{{ $img->url }}" alt="thumb" class="clickable-image" onclick="Purecipe.openLightbox(@js($recipeImageUrls), {{ $loop->index }})"></div>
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
<input type="number" class="servings-input-detail" wire:model.live.debounce.300ms="servings" min="1">
<div class="servings-buttons">
<button type="button" onclick="Purecipe.stepServings(this, 1)"><img src="{{ asset('media/images/+.png') }}" alt="+"></button>
<button type="button" onclick="Purecipe.stepServings(this, -1)"><img src="{{ asset('media/images/-.png') }}" alt="-"></button>
</div>
</div>
</div>
<div class="ingredients-detail-list">
@forelse($recipe->ingredients as $ingredient)
<div class="ingredient-row">
<span>{{ $ingredient->name }}</span>
<div class="ingredient-quantity">
<span>{{ (int) round($ingredient->pivot->quantity * $servings) }}</span>
@if($ingredient->defaultUnit)<span class="unit-label">{{ $ingredient->defaultUnit->name }}</span>@endif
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
<div class="nutrition-select-wrapper">На вес состава
<select class="unit-select-detail nutrition-select" wire:model.live="nutritionMode">
<option value="100">в 100 гр.</option>
<option value="portion">в порции</option>
<option value="total">всего</option>
</select></div>
</div>
@php $n = $this->nutrition; @endphp
<div class="nutrition-values">
<div class="macros">
<div class="macro-item"><span>Углеводы</span><span>{{ $n['carbohydrates'] }}г</span></div>
<div class="macro-item"><span>Белки</span><span>{{ $n['proteins'] }}г</span></div>
<div class="macro-item"><span>Жиры</span><span>{{ $n['lipids'] }}г</span></div>
</div>
<div class="calories-circle"><div class="calories-total">Итого {{ $n['calories'] }} ккал</div></div>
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
<div class="step-image"><img src="{{ $step->stepImage->url }}" alt="step {{ $i + 1 }}" class="clickable-image" onclick="Purecipe.openLightbox([@js($step->stepImage->url)], 0)"></div>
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
@if($ratingSubmitted)
<div class="rating-thanks" wire:key="rating-thanks">Благодарим за ваш отзыв!</div>
@elseif($this->hasRated)
<div class="rating-already" wire:key="rating-already">Вы уже оценили данный рецепт</div>
@else
<div class="rating-buttons">
<button class="rating-like" wire:click="likeRecipe">Да!</button>
<button class="rating-dislike" wire:click="dislikeRecipe">Нет</button>
</div>
@endif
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
$cAvatar = $comment->author?->avatar?->url ?? asset('media/images/comment-author-img.png');
@endphp
<div class="comment-item">
<div class="comment-meta">
<div class="comment-author">
<div class="author-avatar"><img src="{{ $cAvatar }}" alt="author"></div>
<span class="author-name">@if($comment->author)<a class="author-link" href="{{ route('user.profile', $comment->author_id) }}">{{ $comment->author->name }}</a>@else Пользователь @endif</span>
<span class="comment-date">{{ $comment->publish_date?->format('d-m-Y') }}</span>
</div>
<div class="comment-actions">
@auth
<div class="profile-menu-wrap" id="comment-menu-{{ $comment->id }}">
<button type="button" class="more-button" onclick="document.getElementById('comment-menu-{{ $comment->id }}').classList.toggle('open')"><img src="{{ asset('media/images/more-img.png') }}" alt="more"></button>
<div class="profile-menu">
@if(auth()->id() === $comment->author_id || auth()->user()->isAdmin())
<button type="button" class="profile-menu-item" wire:click="deleteComment({{ $comment->id }})" wire:confirm="Удалить комментарий?">Удалить</button>
@else
<button type="button" class="profile-menu-item" wire:click="openReport('comment', {{ $comment->id }})">Пожаловаться</button>
@endif
</div>
</div>
@endauth
</div>
</div>
<div class="comment-text">{{ $comment->text }}</div>
<div class="comment-votes">
<span class="votes-count">{{ $comment->likes_balance }}</span>
<button class="vote-up" wire:click="likeComment({{ $comment->id }})"><img src="{{ asset('media/images/upvote.png') }}" alt="upvote"></button>
<button class="vote-down" wire:click="dislikeComment({{ $comment->id }})"><img src="{{ asset('media/images/downvote.png') }}" alt="downvote"></button>
</div>
</div>
@empty
<div class="comment-item"><div class="comment-text">Комментариев пока нет. Будьте первым!</div></div>
@endforelse
</div>
</div>
@include('pages::recipes.report-modal')

@if($reportSent)
<div class="app-toast" id="report-success-toast" wire:key="report-success-toast" role="status" aria-live="polite">
<span class="app-toast-text">Жалоба успешно отправлена.</span>
<button type="button" class="app-toast-close" aria-label="Закрыть"
onclick="var t=document.getElementById('report-success-toast'); if(t){t.remove();}">&times;</button>
</div>
@endif
</div>