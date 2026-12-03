<x-layouts::public :title="__('Purecipe — Сезонное')">
<div class="wrapper">
<section class="recommendations">
<div class="season-title">
<h2>Лучшие рецепты на сезон</h2>
<form method="get">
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