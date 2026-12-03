@props([
    'recipe' => null,
    'preview' => null,
    'calories' => '235',
    'time' => '30',
    'title' => 'Свинина кусочками на сковородке',
    'ingredients' => ['Свинина', 'Помидоры', 'Лук репчатый'],
    'description' => 'Оригинально и вкусно!',
    'comments' => 0,
    'likes' => 0,
])

@php
    $url = '#';

    if ($recipe) {
        $title = $recipe->name;
        $url = route('recipes.detail', $recipe);
        $firstImage = $recipe->images->first();
        $preview = $firstImage
            ? (\Illuminate\Support\Str::startsWith($firstImage->path, ['http://', 'https://'])
                ? $firstImage->path
                : asset($firstImage->path))
            : asset('media/images/preview.png');
        $time = $recipe->cooking_time ?? '—';
        $ingredientNames = $recipe->ingredients->take(3)->pluck('name')->all();
        $ingredients = $ingredientNames !== [] ? $ingredientNames : ['—'];
        $description = $recipe->description ?? '';
        $comments = $recipe->commentaries_count ?? $recipe->commentaries->count();
        $likes = $recipe->likes ?? 0;
        $caloriesSum = (int) $recipe->ingredients->sum(fn ($i) => (int) ($i->calories ?? 0));
        $calories = $caloriesSum > 0 ? $caloriesSum : '—';
    }
@endphp

<div class="card">
    <div class="preview">
        <a href="{{ $url }}">
            <img src="{{ $preview ?? asset('media/images/preview.png') }}" alt="{{ $title }}">
        </a>
    </div>
    <div class="recipe-card-content">
        <div class="recipe-stats">
            <div class="stat">
                <div class="energy-image">
                    <img src="{{ asset('media/images/energe-image.svg') }}" alt="calories">
                </div>
                {{ $calories }} ккал/порция
            </div>
            <div class="stat">
                <div class="clock-image">
                    <img src="{{ asset('media/images/clock-image.svg') }}" alt="time">
                </div>
                {{ $time }} минут
            </div>
        </div>
        <div class="recipe-description">
            <h3>
                <a href="{{ $url }}">
                    {{ $title }}
                </a>
            </h3>
            <div class="ingredients-tags">
                @foreach($ingredients as $i => $ingredient)
                    <span class="ingredient-tag">{{ $ingredient }}</span>
                @endforeach
            </div>
            <div class="short-description">{{ $description }}</div>
        </div>
        <div class="card-stats">
            <div class="stat">
                <div class="comment-image">
                    <img src="{{ asset('media/images/commentary-image.svg') }}" alt="comments">
                </div>
                {{ $comments }}
            </div>
            <div class="stat">
                <div class="like-image">
                    <img src="{{ asset('media/images/like-image.svg') }}" alt="likes">
                </div>
                {{ $likes }}
            </div>
        </div>
    </div>
</div>