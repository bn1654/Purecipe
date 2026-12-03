<x-layouts::public :title="__('Purecipe — Поиск')">
<div class="wrapper">
<section class="filter-search-section">
<h1>Puresipe — чистейшие рецепты на всё</h1>
<form method="get" action="{{ route('search') }}">
<div class="search-filter-form">
<h2>Выберите наиболее подходящий рецепт</h2>
<div class="filter-form">
<input type="text" class="search-input" name="q" placeholder="Поиск..." value="{{ $q ?? '' }}">
<div>
<div class="filter-section">
ЧТО?
<div>
<div>
<button type="button" class="filter-tag">Суп +</button>
<button type="button" class="filter-tag">Каша +</button>
<button type="button" class="filter-tag">Ужин +</button>
</div>
<div class="searched-categories">
<button type="button">Торт<span>x</span></button>
</div>
<div>
<input type="text" class="category-input" list="cat-1" placeholder="Введите категорию">
<datalist id="cat-1">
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
<input type="text" class="category-input" list="cat-2" placeholder="Введите категорию">
<datalist id="cat-2">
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
<input type="text" class="category-input" list="cat-3" placeholder="Введите категорию">
<datalist id="cat-3">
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
<input type="text" class="category-input" list="cat-4" placeholder="Введите категорию">
<datalist id="cat-4">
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
<form method="get">
@if(!empty($q))<input type="hidden" name="q" value="{{ $q }}">@endif
<label for="sort">Сортировать по</label>
<select name="sort" id="sort" onchange="this.form.submit()">
<option value="p" @selected(($sort ?? 'p') === 'p')>Популярное</option>
<option value="l" @selected(($sort ?? 'p') === 'l')>Самое залайканное</option>
</select>
</form>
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
@if(isset($recipes) && method_exists($recipes, 'links'))
{{ $recipes->links() }}
@else
<a href="#">Еще рецепты &#709;</a>
@endif
</section>
</div>
</x-layouts::public>