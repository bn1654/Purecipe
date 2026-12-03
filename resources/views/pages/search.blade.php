<x-layouts::public :title="__('Purecipe — Поиск')">
<div class="wrapper">
<section class="filter-search-section" id="search-filters">
<h1>Puresipe — чистейшие рецепты на всё</h1>
<form method="get" action="{{ route('search') }}">
<div class="search-filter-form">
<h2>Выберите наиболее подходящий рецепт</h2>
<div class="filter-form">
<input type="text" class="search-input" name="q" placeholder="Поиск..." value="{{ $q ?? '' }}">
<div class="filter-columns">
<div class="filter-block" data-type="category">
<div class="filter-block-title">Предпочитаемые блюда</div>
<div class="filter-chips">
@forelse($categories as $category)
<label class="filter-chip">
<input type="checkbox" name="categories[]" value="{{ $category->id }}" @checked(in_array($category->id, $selectedCategories ?? []))>
<span>{{ $category->name }}</span>
</label>
@empty
@include('partials.filter-empty')
@endforelse
</div>
<div class="filter-input-wrap">
<input type="text" class="category-input" name="category" list="search-categories" placeholder="Введите категорию" value="{{ $categoryInput ?? '' }}">
<datalist id="search-categories">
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
<input type="checkbox" name="ingredients[]" value="{{ $ingredient->id }}" @checked(in_array($ingredient->id, $selectedIngredients ?? []))>
<span>{{ $ingredient->name }}</span>
</label>
@empty
@include('partials.filter-empty')
@endforelse
</div>
<div class="filter-input-wrap">
<input type="text" class="category-input" name="ingredient" list="search-ingredients" placeholder="Введите ингредиент" value="{{ $ingredientInput ?? '' }}">
<datalist id="search-ingredients">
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
<h2>Результаты по вашему запросу</h2>
<form method="get">
@if(!empty($q))<input type="hidden" name="q" value="{{ $q }}">@endif
@if(!empty($categoryInput))<input type="hidden" name="category" value="{{ $categoryInput }}">@endif
@if(!empty($ingredientInput))<input type="hidden" name="ingredient" value="{{ $ingredientInput }}">@endif
@foreach(($selectedCategories ?? []) as $cid)<input type="hidden" name="categories[]" value="{{ $cid }}">@endforeach
@foreach(($selectedIngredients ?? []) as $iid)<input type="hidden" name="ingredients[]" value="{{ $iid }}">@endforeach
<label for="sort">Сортировать по</label>
<select name="sort" id="sort" onchange="this.form.submit()">
<option value="p" @selected(($sort ?? 'p') === 'p')>Популярное</option>
<option value="l" @selected(($sort ?? 'p') === 'l')>Самое залайканное</option>
</select>
</form>
</div>
<livewire:pages::search-feed :selected-categories="$selectedCategories" :selected-ingredients="$selectedIngredients" :q="$q" :sort="$sort" />
</section>
</div>
</x-layouts::public>