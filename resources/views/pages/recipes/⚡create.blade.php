<?php
use App\Actions\Recipes\CreateRecipe;
use App\Models\Category;
use App\Models\Unit;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
new #[Title('Purecipe — Создать рецепт')] #[Layout('layouts::public')] class extends Component {
public string $name = '';
public string $description = '';
public int $cookingTime = 0;
public array $categories = [];
public int $servings = 4;
public array $ingredients = [['name' => '', 'amount' => '', 'unit' => 'шт.']];
public array $steps = [['title' => '', 'description' => '']];
public array $notes = [''];
public string $season = 'Круглый год';
public array $categoryOptions = [];
public array $unitOptions = [];

public function mount(): void
{
    $this->categoryOptions = Category::orderBy('id')->pluck('name')->all();
    $this->unitOptions = Unit::orderBy('id')->pluck('name')->all();
}

public function addIngredient(): void {
$this->ingredients[] = ['name' => '', 'amount' => '', 'unit' => 'шт.'];
}
public function removeIngredient(int $index): void {
if (count($this->ingredients) > 1) { unset($this->ingredients[$index]); $this->ingredients = array_values($this->ingredients); }
}
public function addStep(): void {
$this->steps[] = ['title' => '', 'description' => ''];
}
public function addNote(): void {
$this->notes[] = '';
}

public function save(): void
{
    $this->validate([
        'name' => ['required', 'string', 'max:255'],
        'description' => ['nullable', 'string', 'max:2000'],
        'cookingTime' => ['nullable', 'integer', 'min:0'],
    ]);

    if (! auth()->check()) {
        $this->redirectRoute('login');
        return;
    }

    $recipe = app(CreateRecipe::class)->execute([
        'name' => $this->name,
        'description' => $this->description,
        'cooking_time' => $this->cookingTime ?: null,
        'categories' => $this->categories,
        'ingredients' => $this->ingredients,
        'steps' => $this->steps,
        'notes' => $this->notes,
    ], auth()->id());

    $this->redirectRoute('recipes.detail', ['recipe' => $recipe->id]);
}
}; ?>
<div class="recipe-form-container">
<h1 class="recipe-form-page-title">Добавление рецепта</h1>
<form class="recipe-create-form" wire:submit="save">
<div class="card-form">
<div class="form-group"><label class="form-label">Название рецепта</label>
<input type="text" class="form-input" wire:model="name" placeholder="Введите название блюда" required></div>
<div class="form-group"><label class="form-label">Описание</label>
<textarea class="form-textarea" wire:model="description" placeholder="Краткое описание блюда..." required></textarea></div>
<div class="form-group"><label class="form-label">Время приготовления</label>
<div class="cooking-time-input">
<input type="number" class="time-number-input" wire:model="cookingTime" placeholder="0" min="0"> минут</div></div>
<div class="form-group"><label class="form-label">Категории</label>
<div class="categories-list">
@foreach(($categoryOptions ?: ['Завтрак','Обед','Ужин','Десерт','Закуска','Суп','Салат','Основное']) as $cat)
<label class="category-checkbox">
<input type="checkbox" wire:model="categories" value="{{ $cat }}"><span>{{ $cat }}</span>
</label>
@endforeach</div></div></div>
<div class="card-form">
<div class="card-title">Фото готового блюда</div>
<div class="photo-upload-area">
<div class="upload-icon">&#128247;</div>
<div class="upload-text">Нажмите или перетащите фото</div>
<div class="upload-hint">JPG, PNG до 10MB</div></div>
<div class="card-title">Ингредиенты</div>
<div class="servings-info">На <input type="number" wire:model="servings" value="4" min="1"> порций</div>
<div class="ingredients-list-form">
@foreach($ingredients as $idx => $ing)
<div class="ingredient-item" wire:key="ing-{{ $idx }}">
<input type="text" class="ingredient-name-input" wire:model="ingredients.{{ $idx }}.name" placeholder="Название">
<input type="number" class="ingredient-amount-input" wire:model="ingredients.{{ $idx }}.amount" placeholder="Кол-во" min="0" step="0.1">
<select class="unit-select" wire:model="ingredients.{{ $idx }}.unit">
@foreach(($unitOptions ?: ['шт.','гр.','кг.','мл.','л.','ст.л.','ч.л.','щепотка','по вкусу']) as $u)
<option>{{ $u }}</option>
@endforeach
</select>
<button type="button" class="btn-remove" wire:click="removeIngredient({{ $idx }})">x</button>
</div>
@endforeach</div>
<button type="button" class="btn" wire:click="addIngredient" style="width:100%;margin-top:10px;">+ Добавить ингредиент</button>
<div class="total-weight">Итого: <span>0</span> гр.</div>
<div class="season-select-form"><label class="form-label">Сезон:</label>
<select wire:model="season">
<option>Круглый год</option><option>Весна</option><option>Лето</option><option>Осень</option><option>Зима</option>
</select></div></div>
<div class="card-form">
<div class="card-title">Шаги приготовления</div>
<div class="steps-container">
@foreach($steps as $idx => $step)
<div class="step-item" wire:key="step-{{ $idx }}">
<input type="text" class="step-title-input" wire:model="steps.{{ $idx }}.title" placeholder="Название шага">
<textarea class="step-textarea" wire:model="steps.{{ $idx }}.description" placeholder="Опишите этот шаг..."></textarea>
</div>
@endforeach</div>
<button type="button" class="btn btn-secondary" wire:click="addStep" style="width:100%;margin-top:15px;">+ Добавить шаг</button>
<div class="card-title" style="margin-top:30px;">Примечания</div>
<div class="notes-container">
@foreach($notes as $idx => $note)
<div class="note-item">
<textarea rows="2" wire:model="notes.{{ $idx }}" placeholder="Добавьте примечание..."></textarea>
</div>
@endforeach</div>
<button type="button" class="btn btn-secondary" wire:click="addNote" style="width:100%;margin-top:15px;">+ Добавить примечание</button>
</div>
<div class="form-actions">
<button type="submit" class="btn btn-large">&#10003; Опубликовать рецепт</button>
</div>
</form>
</div>