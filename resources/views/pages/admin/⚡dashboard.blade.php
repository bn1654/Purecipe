<?php
use App\Models\CommentaryReport;
use App\Models\RecipeReport;
use App\Models\ReportStatus;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
new #[Title('Purecipe — Админ-панель')] #[Layout('layouts::public')] class extends Component {
public array $recipeReports = [];
public array $commentaryReports = [];

public function mount(): void
{
    $this->recipeReports = RecipeReport::with(['recipe', 'author'])
        ->latest('report_date')
        ->get()
        ->map(fn ($r) => [
            'id' => $r->id,
            'sender' => $r->author?->name ?? 'Неизвестно',
            'sender_id' => $r->author_id,
            'sender_avatar' => $r->author?->avatar?->url ?? asset('media/images/user-avatar.png'),
            'reason' => $r->reason,
            'recipe' => $r->recipe?->name ?? 'Рецепт удалён',
            'time' => $r->recipe?->cooking_time,
        ])
        ->toArray();

    $this->commentaryReports = CommentaryReport::with(['commentary.author', 'author'])
        ->latest('report_date')
        ->get()
        ->map(fn ($r) => [
            'id' => $r->id,
            'sender' => $r->author?->name ?? 'Неизвестно',
            'sender_id' => $r->author_id,
            'sender_avatar' => $r->author?->avatar?->url ?? asset('media/images/user-avatar.png'),
            'reason' => $r->reason,
            'comment_text' => $r->commentary?->text ?? 'Комментарий удалён',
            'comment_author' => $r->commentary?->author?->name ?? 'Неизвестно',
            'comment_author_id' => $r->commentary?->author_id,
            'comment_author_avatar' => $r->commentary?->author?->avatar?->url ?? asset('media/images/comment-author-img.png'),
        ])
        ->toArray();
}

public function dismissReport(int $id): void
{
    $statusId = ReportStatus::where('name', ReportStatus::DISMISSED)->value('id');

    RecipeReport::whereKey($id)->update(['status_id' => $statusId]);
    CommentaryReport::whereKey($id)->update(['status_id' => $statusId]);

    $this->mount();
}

public function deleteRecipe(int $id): void
{
    RecipeReport::whereKey($id)->first()?->recipe?->delete();

    $this->mount();
}

public function deleteComment(int $id): void
{
    CommentaryReport::whereKey($id)->first()?->commentary?->delete();

    $this->mount();
}
}; ?>
<div class="wrapper">
<h1 class="admin-page-title">Административная панель Purecipe</h1>
<div class="admin-page-content">
<div class="edit-forms-grid">
<div><h3>Ингредиенты на сайте</h3>
<div class="ingredients-edit-form">
<div class="tags-list">
<div class="tags-container">
@foreach(['Закуски','Запек','Обед','Ужин','Десерт','Суп','Салат','Основные'] as $tag)
<div class="tag">{{ $tag }} <button type="button" class="delete-tag-button">X</button></div>
@endforeach
</div></div>
<button type="button" class="add-button">Добавить ингредиент</button>
</div></div>
<div><h3>Категория</h3>
<div class="categories-edit-form">
<div class="tags-list">
<div class="tags-container">
@foreach(['Закуски','Запек','Обед','Ужин','Десерт','Суп','Салат','Основные'] as $cat)
<div class="tag">{{ $cat }} <button type="button" class="delete-tag-button">X</button></div>
@endforeach
</div></div>
<button type="button" class="add-button">Добавить категорию</button>
</div></div></div>
<div class="reports-section">
<h2>Жалобы пользователей</h2>
<div class="reports-container">
@forelse($recipeReports as $report)
<div class="report-card recipe-card" wire:key="rr-{{ $report['id'] }}">
<h3>Рецепт</h3>
<div class="card-content">
<div class="user-info-text">Отправитель: <a class="author-link report-user" href="{{ route('user.profile', $report['sender_id']) }}"><span class="report-avatar"><img src="{{ $report['sender_avatar'] }}" alt="avatar"></span>{{ $report['sender'] }}</a></div>
<span>Причина жалобы:</span>
<p class="report-reason">{{ $report['reason'] }}</p>
<div class="recipe-report-info">
<img src="{{ asset('media/images/preview.png') }}" alt="recipe">
<div class="recipe-info-text">
<h4>{{ $report['recipe'] }}</h4>
<div><span>&#128338; {{ $report['time'] ?? '—' }} мин</span></div>
</div></div>
<div class="card-actions">
<button class="btn-warning" wire:click="dismissReport({{ $report['id'] }})">Отклонить жалобу</button>
<button class="btn-danger" wire:click="deleteRecipe({{ $report['id'] }})">Удалить рецепт</button>
</div></div></div>
@empty
<div class="report-card recipe-card">
<h3>Рецепт</h3>
<div class="card-content"><div class="comment-text-block"><p>Жалоб на рецепты нет.</p></div></div>
</div>
@endforelse

@forelse($commentaryReports as $report)
<div class="report-card comment-card" wire:key="cr-{{ $report['id'] }}">
<h3>Комментарий</h3>
<div class="card-content">
<div class="user-info-text">Отправитель: <a class="author-link report-user" href="{{ route('user.profile', $report['sender_id']) }}"><span class="report-avatar"><img src="{{ $report['sender_avatar'] }}" alt="avatar"></span>{{ $report['sender'] }}</a></div>
<span>Причина жалобы:</span>
<p class="report-reason">{{ $report['reason'] }}</p>
<span>Комментарий (от @if($report['comment_author_id'])<a class="author-link report-user" href="{{ route('user.profile', $report['comment_author_id']) }}"><span class="report-avatar"><img src="{{ $report['comment_author_avatar'] }}" alt="avatar"></span>{{ $report['comment_author'] }}</a>@else {{ $report['comment_author'] }} @endif)</span>
<div class="comment-text-block"><p>{{ $report['comment_text'] }}</p></div>
<div class="card-actions">
<button class="btn-warning" wire:click="dismissReport({{ $report['id'] }})">Отклонить жалобу</button>
<button class="btn-danger" wire:click="deleteComment({{ $report['id'] }})">Удалить комментарий</button>
</div></div></div>
@empty
<div class="report-card comment-card">
<h3>Комментарий</h3>
<div class="card-content"><div class="comment-text-block"><p>Жалоб на комментарии нет.</p></div></div>
</div>
@endforelse
</div></div></div></div>