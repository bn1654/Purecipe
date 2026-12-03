<x-layouts::public :title="__('Purecipe — Главная')">
<div class="wrapper">
<section class="filter-search-section" id="home-filters">
<h1>Puresipe — чистейшие рецепты на всё</h1>
<form method="get" action="{{ route('search') }}">
<div class="search-filter-form">
<h2>Выберите наиболее подходящий рецепт</h2>
<div class="filter-form">
<input type="text" class="search-input" name="q" placeholder="Поиск...">
<div class="filter-columns">
<div class="filter-block" data-type="category">
<div class="filter-block-title">Предпочитаемые блюда</div>
<div class="filter-chips">
@forelse($categories as $category)
<label class="filter-chip">
<input type="checkbox" name="categories[]" value="{{ $category->id }}">
<span>{{ $category->name }}</span>
</label>
@empty
@include('partials.filter-empty')
@endforelse
</div>
<div class="filter-input-wrap">
<input type="text" class="category-input" name="category" list="home-categories" placeholder="Введите категорию">
<datalist id="home-categories">
@foreach($categories as $category)
<option value="{{ $category->name }}"></option>
@endforeach
</datalist>
</div>
</div>
<div class="filter-block" data-type="ingredient">
<div class="filter-block-title">Из ингредиентов...</div>
<div class="filter-chips">
@forelse($ingredientSuggestions as $ingredient)
<label class="filter-chip">
<input type="checkbox" name="ingredients[]" value="{{ $ingredient->id }}">
<span>{{ $ingredient->name }}</span>
</label>
@empty
@include('partials.filter-empty')
@endforelse
</div>
<div class="filter-input-wrap">
<input type="text" class="category-input" name="ingredient" list="home-ingredients" placeholder="Введите ингредиент">
<datalist id="home-ingredients">
@foreach($allIngredients as $allIngredient)
<option value="{{ $allIngredient->name }}"></option>
@endforeach
</datalist>
</div>
</div>
</div>
</div>
<button type="submit" class="filter-search-button">Найти</button>
</div>
</form>
@include('partials.filter-scripts')
</section>
<section class="recommendations">
<div class="title">
<h2>Свежие популярные рецепты на сайте</h2>
</div>
<livewire:pages::recipe-feed />
</section>
</div>
</x-layouts::public>