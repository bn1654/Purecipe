<x-layouts::public :title="__('Purecipe — Админ-панель')">
<div class="wrapper">
<h1 class="admin-page-title">Административная панель Purecipe</h1>
<div class="admin-page-content">
<div class="edit-forms-grid">
<div>
<h3>Ингредиенты на сайте</h3>
<div class="ingredients-edit-form">
<div class="tags-list">
<div class="tags-container">
<div class="tag">Закуски <button type="button" class="delete-tag-button">X</button></div>
<div class="tag">Запек <button type="button" class="delete-tag-button">X</button></div>
<div class="tag">Обед <button type="button" class="delete-tag-button">X</button></div>
<div class="tag">Ужин <button type="button" class="delete-tag-button">X</button></div>
<div class="tag">Десерт <button type="button" class="delete-tag-button">X</button></div>
<div class="tag">Суп <button type="button" class="delete-tag-button">X</button></div>
<div class="tag">Салат <button type="button" class="delete-tag-button">X</button></div>
<div class="tag">Основные <button type="button" class="delete-tag-button">X</button></div>
</div>
</div>
<button type="button" class="add-button">Добавить ингредиент</button>
</div>
</div>
<div>
<h3>Категория</h3>
<div class="categories-edit-form">
<div class="tags-list">
<div class="tags-container">
<div class="tag">Закуски <button type="button" class="delete-tag-button">X</button></div>
<div class="tag">Запек <button type="button" class="delete-tag-button">X</button></div>
<div class="tag">Обед <button type="button" class="delete-tag-button">X</button></div>
<div class="tag">Ужин <button type="button" class="delete-tag-button">X</button></div>
<div class="tag">Десерт <button type="button" class="delete-tag-button">X</button></div>
<div class="tag">Суп <button type="button" class="delete-tag-button">X</button></div>
<div class="tag">Салат <button type="button" class="delete-tag-button">X</button></div>
<div class="tag">Основные <button type="button" class="delete-tag-button">X</button></div>
</div>
</div>
<button type="button" class="add-button">Добавить категорию</button>
</div>
</div>
</div>

<div class="reports-section">
<h2 id="reports-title">Жалобы пользователей</h2>
<div class="reports-container">
<div class="report-card recipe-card">
<h3>Рецепт</h3>
<div class="card-content">
<div class="user-info-text">
Отправитель: <span>Рыба</span>
</div>
<span>Причина жалобы:</span>
<p class="report-reason">Я очень хочу, чтобы это удалили</p>
<div class="recipe-report-info">
<img src="{{ asset('media/images/preview.png') }}" alt="recipe">
<div class="recipe-info-text">
<h4>Свинина с овощами на сковородке</h4>
<div class="rating"><span>&#128338; 45 мин</span> <span>&#128100; 4 порции</span></div>
<div class="rating">&#11088;&#11088;&#11088;&#11088;&#11088; 4.8 (128 оценок)</div>
</div>
</div>
<div class="card-actions">
<button class="btn-warning">Отклонить жалобу</button>
<button class="btn-danger">Удалить рецепт</button>
</div>
</div>
</div>

<div class="report-card comment-card">
<h3>Комментарий</h3>
<div class="card-content">
<div class="user-info-text">
Отправитель: <span>Рыба</span>
</div>
<span>Причина жалобы:</span>
<p class="report-reason">Я очень хочу, чтобы это удалили</p>
<span>Комментарий (от Наталья)</span>
<div class="comment-text-block">
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
</div>
<div class="card-actions">
<button class="btn-warning">Отклонить жалобу</button>
<button class="btn-danger">Удалить комментарий</button>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</x-layouts::public>