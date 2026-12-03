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
    $ingredientList = [];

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
        $description = $recipe->description ?? '';
        $comments = $recipe->commentaries_count ?? $recipe->commentaries->count();
        $likes = $recipe->likes ?? 0;
        $caloriesSum = (int) $recipe->ingredients->sum(fn ($i) => (int) ($i->calories ?? 0));
        $calories = $caloriesSum > 0 ? $caloriesSum : '—';

        // Ingredient tags act like a progress bar: the filled part reflects the
        // ingredient's share of the recipe (by quantity).
        $totalQty = (int) $recipe->ingredients->sum(fn ($i) => (int) ($i->pivot->quantity ?? 0));

        foreach ($recipe->ingredients->take(4) as $ingredient) {
            $qty = (int) ($ingredient->pivot->quantity ?? 0);
            $pct = $totalQty > 0 ? (int) round($qty / $totalQty * 100) : 100;
            $pct = max(8, min(100, $pct));

            $ingredientList[] = ['name' => $ingredient->name, 'pct' => $pct];
        }

        if ($ingredientList === []) {
            $ingredientList[] = ['name' => '—', 'pct' => 100];
        }
    } else {
        $demoNames = ['Свинина', 'Помидоры', 'Лук репчатый', 'Масло'];
        $demoPct = [60, 45, 30, 18];

        foreach ($demoNames as $k => $demoName) {
            $ingredientList[] = ['name' => $demoName, 'pct' => $demoPct[$k]];
        }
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
                @foreach($ingredientList as $item)
                    <span class="ingredient-tag" style="background: linear-gradient(to right, #734836 {{ $item['pct'] }}%, #F0ECDF {{ $item['pct'] }}%);">{{ $item['name'] }}</span>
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