<?php
use Livewire\Attributes\Title;
use Livewire\Component;
new #[Title('Purecipe — Админ-панель')] class extends Component {
public function dismissReport(int $id): void {}
public function deleteRecipe(int $id): void {}
public function deleteComment(int $id): void {}
}; ?>
<x-layouts::public :title="__('Purecipe — Админ-панель')">
<div class="wrapper">
<h1 class="admin-page-title">Административная панель Purecipe</h1>
<div class="admin-page-content">
<div class="edit-forms-grid">
<div><h3>Ингредиенты на сайте</h3>
<div class="ingredients-edit-form">
<div class="tags-list">
<div class="tags-container">
@foreach(['Закуски','Запек','Обед','Ужин','Десерт','Суп','Салат','Основные'] as $tag)
<div class="tag">{{ $tag }} <button type="button" class="delete-tag-button">X</button></div>
@endforeach
</div></div>
<button type="button" class="add-button">Добавить ингредиент</button>
</div></div>
<div><h3>Категория</h3>
<div class="categories-edit-form">
<div class="tags-list">
<div class="tags-container">
@foreach(['Закуски','Запек','Обед','Ужин','Десерт','Суп','Салат','Основные'] as $cat)
<div class="tag">{{ $cat }} <button type="button" class="delete-tag-button">X</button></div>
@endforeach
</div></div>
<button type="button" class="add-button">Добавить категорию</button>
</div></div></div>
<div class="reports-section">
<h2>Жалобы пользователей</h2>
<div class="reports-container">
<div class="report-card recipe-card">
<h3>Рецепт</h3>
<div class="card-content">
<div class="user-info-text">Отправитель: <span>Рыба</span></div>
<span>Причина жалобы:</span>
<p class="report-reason">Я очень хочу, чтобы это удалили</p>
<div class="recipe-report-info">
<img src="{{ asset('media/images/preview.png') }}" alt="recipe">
<div class="recipe-info-text">
<h4>Свинина с овощами на сковородке</h4>
<div><span>&#128338; 45 мин</span> <span>&#128100; 4 порции</span></div>
<div>&#11088;&#11088;&#11088;&#11088;&#11088; 4.8 (128 оценок)</div>
</div></div>
<div class="card-actions">
<button class="btn-warning" wire:click="dismissReport(1)">Отклонить жалобу</button>
<button class="btn-danger" wire:click="deleteRecipe(1)">Удалить рецепт</button>
</div></div></div>
<div class="report-card comment-card">
<h3>Комментарий</h3>
<div class="card-content">
<div class="user-info-text">Отправитель: <span>Рыба</span></div>
<span>Причина жалобы:</span>
<p class="report-reason">Я очень хочу, чтобы это удалили</p>
<span>Комментарий (от Наталья)</span>
<div class="comment-text-block"><p>Lorem ipsum dolor sit amet.</p></div>
<div class="card-actions">
<button class="btn-warning" wire:click="dismissReport(2)">Отклонить жалобу</button>
<button class="btn-danger" wire:click="deleteComment(1)">Удалить комментарий</button>
</div></div></div></div></div></div></div>
</x-layouts::public>