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

<div class="card">
    <div class="preview">
        <a href="{{ $recipe ? route('recipes.detail', $recipe) : '#' }}">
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
                <a href="{{ $recipe ? route('recipes.detail', $recipe) : '#' }}">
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