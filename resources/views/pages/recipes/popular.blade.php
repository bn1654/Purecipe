<x-layouts::public :title="__('Purecipe — Популярное')">
<div class="wrapper">
<section class="recommendations">
<div class="season-title">
<h2>Популярные рецепты на сайте</h2>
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