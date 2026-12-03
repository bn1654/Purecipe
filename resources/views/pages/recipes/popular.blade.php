<x-layouts::public :title="__('Purecipe — Популярное')">
<div class="wrapper">
<section class="recommendations">
<div class="season-title">
<h2>Популярные рецепты на сайте</h2>
</div>
<div class="cards-grid">
@for($i = 0; $i < 9; $i++)
<x-recipe-card />
@endfor
</div>
<a href="#">Еще рецепты &#709;</a>
</section>
</div>
</x-layouts::public>