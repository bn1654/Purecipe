<x-layouts::public :title="__('Purecipe — Главная')">
<div class="wrapper">
<section class="filter-search-section">
<h1>Puresipe — чистейшие рецепты на всё</h1>
<form method="get" action="{{ route('search') }}">
<div class="search-filter-form">
<h2>Выберите наиболее подходящий рецепт</h2>
<div class="filter-form">
<input type="text" class="search-input" name="q" placeholder="Поиск...">
<div>
<div class="filter-section">
ЧТО?
<div>
<div>
<button type="button" class="filter-tag">Торт +</button>
<button type="button" class="filter-tag">Суп +</button>
<button type="button" class="filter-tag">Каша +</button>
<button type="button" class="filter-tag">Ужин +</button>
</div>
<div>
<input type="text" class="category-input" list="categories-1" placeholder="Введите категорию">
<datalist id="categories-1">
<option value="Ужин"></option>
<option value="Суп"></option>
<option value="Каша"></option>
<option value="Торт"></option>
</datalist>
</div>
</div>
</div>
<div class="filter-section">
КАКОЙ?
<div>
<div>
<button type="button" class="filter-tag">Торт +</button>
<button type="button" class="filter-tag">Суп +</button>
<button type="button" class="filter-tag">Каша +</button>
<button type="button" class="filter-tag">Ужин +</button>
</div>
<div>
<input type="text" class="category-input" list="categories-2" placeholder="Введите категорию">
<datalist id="categories-2">
<option value="Ужин"></option>
<option value="Суп"></option>
<option value="Каша"></option>
<option value="Торт"></option>
</datalist>
</div>
</div>
</div>
<div class="filter-section">
ИЗ ЧЕГО?
<div>
<div>
<button type="button" class="filter-tag">Торт +</button>
<button type="button" class="filter-tag">Суп +</button>
<button type="button" class="filter-tag">Каша +</button>
<button type="button" class="filter-tag">Ужин +</button>
</div>
<div>
<input type="text" class="category-input" list="categories-3" placeholder="Введите категорию">
<datalist id="categories-3">
<option value="Ужин"></option>
<option value="Суп"></option>
<option value="Каша"></option>
<option value="Торт"></option>
</datalist>
</div>
</div>
</div>
<div class="filter-section">
КАК?
<div>
<div>
<button type="button" class="filter-tag">Торт +</button>
<button type="button" class="filter-tag">Суп +</button>
<button type="button" class="filter-tag">Каша +</button>
<button type="button" class="filter-tag">Ужин +</button>
</div>
<div>
<input type="text" class="category-input" list="categories-4" placeholder="Введите категорию">
<datalist id="categories-4">
<option value="Ужин"></option>
<option value="Суп"></option>
<option value="Каша"></option>
<option value="Торт"></option>
</datalist>
</div>
</div>
</div>
</div>
</div>
<button type="submit" class="filter-search-button">Найти</button>
</div>
</form>
</section>
<section class="recommendations">
<div class="title">
<h2>Результаты по вашему запросу</h2>
</div>
<div class="cards-grid">
@forelse($recipes ?? [] as $recipe)
<x-recipe-card :recipe="$recipe" />
@empty
@for($i = 0; $i < 9; $i++)
<x-recipe-card />
@endfor
@endforelse
</div>
<a href="{{ route('search') }}">Еще рецепты &#709;</a>
</section>
</div>
</x-layouts::public>