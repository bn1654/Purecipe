<x-layouts::public :title="__('Purecipe — Сезонное')">
<div class="wrapper">
<section class="recommendations">
<div class="season-title">
<h2>Лучшие рецепты на сезон</h2>
<form method="get">
<label for="sort">Сортировать по</label>
<select name="sort" id="sort">
<option value="p">Популярное</option>
<option value="l">Самое залайканное</option>
</select>
</form>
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