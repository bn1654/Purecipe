<?php

use App\Models\CommentaryReport;
use App\Models\CommentaryStatus;
use App\Models\Recipe;
use App\Models\RecipeReport;
use App\Models\RecipeStatus;
use App\Models\ReportStatus;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {
    
    public array $recipeReports = [];

    public array $commentaryReports = [];

    public function mount(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $this->loadReports();
    }

    private function statusId(string $name): ?int
    {
        $id = ReportStatus::where('name', $name)->value('id');

        return $id === null ? null : (int) $id;
    }

    private function loadReports(): void
    {
        $pendingId = $this->statusId(ReportStatus::PENDING);

        $this->recipeReports = RecipeReport::with(['author.avatar'])
            ->when($pendingId !== null, fn ($query) => $query->where('status_id', $pendingId))
            ->orderByDesc('report_date')
            ->orderByDesc('id')
            ->get()
            ->map(fn (RecipeReport $report) => [
                'id' => $report->id,
                'sender' => $report->author?->name ?? 'Неизвестно',
                'sender_id' => $report->author_id,
                'sender_avatar' => $report->author?->avatar?->url ?? asset('media/images/user-avatar.png'),
                'reason' => $report->reason,
                'recipe_id' => $report->recipe_id,
            ])
            ->all();

        $this->commentaryReports = CommentaryReport::with(['commentary.author.avatar', 'author.avatar'])
            ->when($pendingId !== null, fn ($query) => $query->where('status_id', $pendingId))
            ->orderByDesc('report_date')
            ->orderByDesc('id')
            ->get()
            ->map(fn (CommentaryReport $report) => [
                'id' => $report->id,
                'sender' => $report->author?->name ?? 'Неизвестно',
                'sender_id' => $report->author_id,
                'sender_avatar' => $report->author?->avatar?->url ?? asset('media/images/user-avatar.png'),
                'reason' => $report->reason,
                'comment_text' => $report->commentary?->text ?? 'Комментарий удалён',
                'comment_author' => $report->commentary?->author?->name ?? 'Неизвестно',
                'comment_author_id' => $report->commentary?->author_id,
                'comment_author_avatar' => $report->commentary?->author?->avatar?->url ?? asset('media/images/comment-author-img.png'),
            ])
            ->all();

        unset($this->recipes);
    }

    #[Computed]
    public function recipes(): array
    {
        $ids = array_values(array_filter(array_column($this->recipeReports, 'recipe_id')));

        if ($ids === []) {
            return [];
        }

        return Recipe::query()
            ->with(['author', 'images', 'ingredients', 'categories'])
            ->withCount([
                'commentaries',
                'likes as likes_up_count' => fn ($q) => $q->where('likes.is_like', true),
                'likes as likes_down_count' => fn ($q) => $q->where('likes.is_like', false),
            ])
            ->findMany($ids)
            ->keyBy('id')
            ->all();
    }

    public function dismissRecipeReport(int $id): void
    {
        $this->updateReportStatus(RecipeReport::class, $id, ReportStatus::DISMISSED);
    }

    public function resolveRecipeReport(int $id): void
    {
        $report = RecipeReport::with('recipe')->find($id);

        if ($report?->recipe) {
            $recipeStatusId = RecipeStatus::where('name', RecipeStatus::DELETED)->value('id');

            if ($recipeStatusId !== null) {
                $report->recipe->update(['status_id' => (int) $recipeStatusId]);
            }
        }

        $this->updateReportStatus(RecipeReport::class, $id, ReportStatus::RESOLVED);
    }

    public function dismissCommentaryReport(int $id): void
    {
        $this->updateReportStatus(CommentaryReport::class, $id, ReportStatus::DISMISSED);
    }

    public function resolveCommentaryReport(int $id): void
    {
        $report = CommentaryReport::with('commentary')->find($id);

        if ($report?->commentary) {
            $statusId = CommentaryStatus::where('name', CommentaryStatus::HIDDEN)->value('id');

            if ($statusId !== null) {
                $report->commentary->update(['status_id' => (int) $statusId]);
            }
        }

        $this->updateReportStatus(CommentaryReport::class, $id, ReportStatus::RESOLVED);
    }

    private function updateReportStatus(string $model, int $id, string $statusName): void
    {
        $statusId = $this->statusId($statusName);

        if ($statusId !== null) {
            $model::whereKey($id)->update(['status_id' => $statusId]);
        }

        $this->loadReports();
    }
};
?>
<div class="reports-section">
    <h2>Жалобы пользователей</h2>

    <div class="reports-container">
        <div class="reports-column">
            @forelse($recipeReports as $report)
                <div class="report-card recipe-card" wire:key="rr-{{ $report['id'] }}">
                    <h3>Рецепт</h3>
                    <div class="card-content">
                        <div class="user-info-text">
                            Отправитель:
                            <a class="author-link report-user" href="{{ route('user.profile', $report['sender_id']) }}">
                                <span class="report-avatar"><img src="{{ $report['sender_avatar'] }}" alt="avatar"></span>{{ $report['sender'] }}
                            </a>
                        </div>

                        <span>Причина жалобы:</span>
                        <p class="report-reason">{{ $report['reason'] }}</p>

                        @php($recipe = $this->recipes[$report['recipe_id']] ?? null)
                        @if($recipe)
                            <div class="report-recipe-card">
                                <x-recipe-card :recipe="$recipe" />
                            </div>
                        @else
                            <p class="report-reason">Рецепт недоступен.</p>
                        @endif

                        <div class="card-actions">
                            <button type="button" class="btn-warning" wire:click="dismissRecipeReport({{ $report['id'] }})">Отклонить жалобу</button>
                            <button type="button" class="btn-danger" wire:click="resolveRecipeReport({{ $report['id'] }})">Удалить рецепт</button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="report-card recipe-card">
                    <h3>Рецепт</h3>
                    <div class="card-content">
                        <p class="report-empty">Жалоб на рецепты нет.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="reports-column">
            @forelse($commentaryReports as $report)
                <div class="report-card comment-card" wire:key="cr-{{ $report['id'] }}">
                    <h3>Комментарий</h3>
                    <div class="card-content">
                        <div class="user-info-text">
                            Отправитель:
                            <a class="author-link report-user" href="{{ route('user.profile', $report['sender_id']) }}">
                                <span class="report-avatar"><img src="{{ $report['sender_avatar'] }}" alt="avatar"></span>{{ $report['sender'] }}
                            </a>
                        </div>

                        <span>Причина жалобы:</span>
                        <p class="report-reason">{{ $report['reason'] }}</p>

                        <span>
                            Комментарий (от
                            <a class="author-link report-user" href="{{ route('user.profile', $report['comment_author_id']) }}">
                                <span class="report-avatar"><img src="{{ $report['comment_author_avatar'] }}" alt="avatar"></span>{{ $report['comment_author'] }}
                            </a>)
                        </span>
                        <div class="comment-text-block"><p>{{ $report['comment_text'] }}</p></div>

                        <div class="card-actions">
                            <button type="button" class="btn-warning" wire:click="dismissCommentaryReport({{ $report['id'] }})">Отклонить жалобу</button>
                            <button type="button" class="btn-danger" wire:click="resolveCommentaryReport({{ $report['id'] }})">Удалить комментарий</button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="report-card comment-card">
                    <h3>Комментарий</h3>
                    <div class="card-content">
                        <p class="report-empty">Жалоб на комментарии нет.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>