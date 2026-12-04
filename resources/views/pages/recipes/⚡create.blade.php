<?php

use App\Actions\Recipes\CreateRecipe;
use App\Models\Category;
use App\Models\Ingredient;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('Purecipe — Создать рецепт')] #[Layout('layouts::public')] class extends Component {
    use WithFileUploads;

    public const MAX_PHOTOS = 4;

    public string $name = '';
    public string $description = '';
    public int $cookingTime = 0;
    public array $categories = [];
    public int $servings = 4;

    /** Already stored paths of the dish photos (max 4). */
    public array $photos = [];

    /** Multiple file input binding; the files are stored immediately. */
    public array $photoUpload = [];

    /** @var array<int, array{name: string, amount: string}> */
    public array $ingredients = [['name' => '', 'amount' => '']];

    /** @var array<int, array{title: string, description: string, image_path: string|null, upload: mixed}> */
    public array $steps = [['title' => '', 'description' => '', 'image_path' => null, 'upload' => null]];

    /** @var array<int, string> */
    public array $notes = [''];

    /** @var array<int, string> */
    public array $categoryOptions = [];

    /** @var array<int, string> */
    public array $ingredientNames = [];

    /** @var array<string, array{unit: string, calories: int}> */
    public array $ingredientData = [];

    public function mount(): void
    {
        $this->categoryOptions = Category::orderBy('name')->pluck('name')->all();

        $ingredients = Ingredient::with('defaultUnit')->orderBy('name')->get();

        $this->ingredientNames = $ingredients->pluck('name')->all();
        $this->ingredientData = $ingredients->mapWithKeys(fn (Ingredient $item) => [
            $item->name => [
                'unit' => $item->defaultUnit?->name ?? 'гр.',
                'calories' => (int) ($item->calories ?? 0),
            ],
        ])->all();
    }

    /**
     * Store the freshly selected photos right away so they survive further
     * Livewire requests without keeping temporary files in the state.
     */
    public function updatedPhotoUpload(): void
    {
        foreach ((array) $this->photoUpload as $file) {
            if ($file === null || count($this->photos) >= self::MAX_PHOTOS) {
                continue;
            }

            $path = $this->storeImage($file, 'recipes');

            if ($path === null) {
                $this->addError('photoUpload', 'Файл должен быть изображением (JPG, PNG, WEBP, GIF) до 10 МБ.');

                continue;
            }

            $this->photos[] = $path;
        }

        $this->photoUpload = [];
    }

    public function removePhoto(int $index): void
    {
        $path = $this->photos[$index] ?? null;

        if ($path !== null) {
            Storage::disk('uploads')->delete($path);
        }

        unset($this->photos[$index]);
        $this->photos = array_values($this->photos);
    }

    /**
     * Step images are stored immediately as well: the temporary upload is
     * replaced by the stored path on the same request.
     */
    public function updated(string $property): void
    {
        if (preg_match('/^steps\.(\d+)\.upload$/', $property, $matches) !== 1) {
            return;
        }

        $index = (int) $matches[1];
        $file = $this->steps[$index]['upload'] ?? null;

        if ($file === null) {
            return;
        }

        $imagePath = $this->storeImage($file, 'steps');

        if ($imagePath === null) {
            $this->addError("steps.{$index}.upload", 'Файл должен быть изображением (JPG, PNG, WEBP, GIF) до 10 МБ.');
        }

        $this->steps[$index]['image_path'] = $imagePath;
        $this->steps[$index]['upload'] = null;
    }

    /**
     * Validate and store an uploaded image, returning its stored path.
     */
    private function storeImage(\Illuminate\Http\UploadedFile $file, string $folder): ?string
    {
        $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

        if (! in_array($file->getMimeType(), $allowed, true) || $file->getSize() > 10 * 1024 * 1024) {
            return null;
        }

        return $file->store($folder, 'uploads');
    }

    public function removeStepImage(int $index): void
    {
        $path = $this->steps[$index]['image_path'] ?? null;

        if ($path !== null) {
            Storage::disk('uploads')->delete($path);
        }

        $this->steps[$index]['image_path'] = null;
    }
public function addIngredient(): void
    {
        $this->ingredients[] = ['name' => '', 'amount' => ''];
    }

    public function removeIngredient(int $index): void
    {
        if (count($this->ingredients) > 1) {
            unset($this->ingredients[$index]);
            $this->ingredients = array_values($this->ingredients);
        }
    }

    public function addStep(): void
    {
        $this->steps[] = ['title' => '', 'description' => '', 'image_path' => null, 'upload' => null];
    }

    public function removeStep(int $index): void
    {
        if (count($this->steps) > 1) {
            $path = $this->steps[$index]['image_path'] ?? null;

            if ($path !== null) {
                Storage::disk('uploads')->delete($path);
            }

            unset($this->steps[$index]);
            $this->steps = array_values($this->steps);
        }
    }

    public function addNote(): void
    {
        $this->notes[] = '';
    }

    public function removeNote(int $index): void
    {
        if (count($this->notes) > 1) {
            unset($this->notes[$index]);
            $this->notes = array_values($this->notes);
        }
    }

    public function save(): void
    {
        if (! auth()->check()) {
            $this->redirectRoute('login');

            return;
        }

        $this->servings = max(1, (int) $this->servings);

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'cookingTime' => ['nullable', 'integer', 'min:0'],
            'servings' => ['required', 'integer', 'min:1'],
            'photos' => ['array', 'max:'.self::MAX_PHOTOS],
            'steps.*.title' => ['nullable', 'string', 'max:255'],
            'steps.*.description' => ['nullable', 'string', 'max:2000'],
            'notes.*' => ['nullable', 'string', 'max:1000'],
        ], [
            'cookingTime.min' => 'Время приготовления не может быть отрицательным.',
        ]);

        $ingredientRows = $this->validateIngredients();

        if ($this->getErrorBag()->isNotEmpty()) {
            return;
        }

        $recipe = app(CreateRecipe::class)->execute([
            'name' => $this->name,
            'description' => $this->description,
            'cooking_time' => $this->cookingTime ?: null,
            'categories' => $this->categories,
            'image_paths' => $this->photos,
            'ingredients' => $ingredientRows,
            'steps' => $this->steps,
            'notes' => $this->notes,
        ], auth()->id());

        $this->redirectRoute('recipes.detail', ['recipe' => $recipe->id]);
    }

    /**
     * Approximate calories of the entered ingredients (shown in "Итого").
     */
    #[Computed]
    public function totalCalories(): int
    {
        $total = 0.0;

        foreach ($this->ingredients as $row) {
            $name = trim((string) ($row['name'] ?? ''));
            $amount = (int) ($row['amount'] ?? 0);

            if ($name === '' || $amount <= 0 || ! isset($this->ingredientData[$name])) {
                continue;
            }

            $data = $this->ingredientData[$name];

            $total += (float) $data['calories'] * $this->gramsFactor($data['unit']) * $amount / 100;
        }

        return (int) round($total);
    }

    /**
     * Approximate grams per one unit of measurement.
     */
    private function gramsFactor(string $unit): float
    {
        return match (mb_strtolower($unit)) {
            'кг.', 'кг', 'л.', 'л' => 1000.0,
            'гр.', 'гр', 'мл.', 'мл' => 1.0,
            'шт.', 'шт' => 50.0,
            'ст.л.' => 20.0,
            'ч.л.' => 7.0,
            'щепотка' => 2.0,
            'по вкусу' => 0.0,
            default => 1.0,
        };
    }

    /**
     * Validate the ingredient rows and turn them into persistence-ready data.
     *
     * @return array<int, array{id: int, quantity: int}>
     */
    private function validateIngredients(): array
    {
        $names = [];

        foreach ($this->ingredients as $row) {
            $name = trim((string) ($row['name'] ?? ''));

            if ($name !== '') {
                $names[] = $name;
            }
        }

        $existing = Ingredient::whereIn('name', array_values(array_unique($names)))->pluck('id', 'name');

        $rows = [];

        foreach ($this->ingredients as $index => $row) {
            $name = trim((string) ($row['name'] ?? ''));
            $amount = trim((string) ($row['amount'] ?? ''));

            if ($name === '' && $amount === '') {
                continue;
            }

            if (! $existing->has($name)) {
                $this->addError("ingredients.{$index}.name", 'Выберите ингредиент из списка.');

                continue;
            }

            if (! ctype_digit($amount) || (int) $amount <= 0) {
                $this->addError("ingredients.{$index}.amount", 'Укажите целое количество больше нуля.');

                continue;
            }

            $amountValue = (int) $amount;

            if ($amountValue % $this->servings !== 0) {
                $this->addError(
                    "ingredients.{$index}.amount",
                    "Количество должно делиться на {$this->servings} порц. без остатка."
                );

                continue;
            }

            $rows[] = [
                'id' => (int) $existing[$name],
                'quantity' => intdiv($amountValue, $this->servings),
            ];
        }

        return $rows;
    }
};
?>
<div class="recipe-form-container">
    <h1 class="recipe-form-page-title">Добавление рецепта</h1>

    <script>
        window.PurecipeIngredients = @json($ingredientData);
    </script>

    <form class="recipe-create-form" wire:submit="save">
        <div class="card-form">
            <div class="form-group">
                <label class="form-label">Название рецепта</label>
                <input type="text" class="form-input" wire:model="name" placeholder="Введите название блюда" required>
                @error('name')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Описание</label>
                <textarea class="form-textarea" wire:model="description" placeholder="Краткое описание блюда..."></textarea>
                @error('description')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Время приготовления</label>
                <div class="cooking-time-input">
                    <input type="number" class="time-number-input" wire:model="cookingTime" placeholder="0" min="0" step="1">
                    <span>минут</span>
                </div>
                @error('cookingTime')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Категории</label>
                <div class="categories-list">
                    @forelse($categoryOptions as $cat)
                        <label class="category-checkbox">
                            <input type="checkbox" wire:model="categories" value="{{ $cat }}">
                            <span>{{ $cat }}</span>
                        </label>
                    @empty
                        <div class="upload-hint">Категории ещё не добавлены.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="card-form">
            <div class="card-title">Фото готового блюда</div>

            @if(count($photos) > 0)
                <div class="photo-preview-grid">
                    @foreach($photos as $index => $path)
                        <div class="photo-preview" wire:key="photo-{{ $index }}">
                            <img src="{{ route('media.show', $path) }}" alt="Фото {{ $index + 1 }}">
                            <button type="button" class="photo-remove" wire:click="removePhoto({{ $index }})" title="Удалить фото">&times;</button>
                        </div>
                    @endforeach
                </div>
            @endif

            @if(count($photos) < 4)
                <label class="photo-upload-area">
                    <input type="file" class="photo-input" wire:model="photoUpload" multiple accept="image/*">
                    <div class="upload-icon">&#128247;</div>
                    <div class="upload-text">Нажмите или перетащите фото</div>
                    <div class="upload-hint">JPG, PNG до 10MB &middot; можно добавить ещё {{ 4 - count($photos) }} из 4</div>
                    <div wire:loading wire:target="photoUpload" class="upload-hint">Загрузка...</div>
                </label>
            @endif

            @error('photos')<div class="form-error">{{ $message }}</div>@enderror
            @error('photos.*')<div class="form-error">{{ $message }}</div>@enderror
            @error('photoUpload')<div class="form-error">{{ $message }}</div>@enderror
            @error('photoUpload.*')<div class="form-error">{{ $message }}</div>@enderror

            <div class="card-title" style="margin-top:25px;">Ингредиенты</div>

            <div class="servings-info">
                На <input type="number" wire:model.live.debounce.500ms="servings" min="1" step="1"> порций
            </div>
            @error('servings')<div class="form-error">{{ $message }}</div>@enderror

            <div class="ingredients-list-form">
                @foreach($ingredients as $index => $ingredient)
                    <div class="ingredient-item" wire:key="ingredient-{{ $index }}">
                        <input type="text" class="ingredient-name-input" list="ingredient-names" placeholder="Название"
                               wire:model="ingredients.{{ $index }}.name"
                               oninput="window.Purecipe && window.Purecipe.updateIngredientRow(this)">
                        <input type="number" class="ingredient-amount-input" placeholder="Кол-во" min="1" step="1"
                               wire:model="ingredients.{{ $index }}.amount"
                               oninput="window.Purecipe && window.Purecipe.updateRecipeTotals()">
                        <span class="ingredient-unit">{{ $ingredientData[$ingredient['name'] ?? '']['unit'] ?? '—' }}</span>
                        <button type="button" class="btn-remove" wire:click="removeIngredient({{ $index }})" title="Удалить ингредиент">&times;</button>
                    </div>
                    @error("ingredients.{$index}.name")<div class="form-error">{{ $message }}</div>@enderror
                    @error("ingredients.{$index}.amount")<div class="form-error">{{ $message }}</div>@enderror
                @endforeach
            </div>

            <datalist id="ingredient-names">
                @foreach($ingredientNames as $ingredientName)
                    <option value="{{ $ingredientName }}"></option>
                @endforeach
            </datalist>

            <button type="button" class="btn" wire:click="addIngredient" style="width:100%;margin-top:10px;">+ Добавить ингредиент</button>

            <div class="total-weight">Итого: <span id="recipe-total-kcal">{{ $this->totalCalories }}</span> ккал</div>
        </div>
<div class="card-form">
            <div class="card-title">Шаги приготовления</div>

            <div class="steps-container">
                @foreach($steps as $index => $step)
                    <div class="step-item" wire:key="step-{{ $index }}">
                        <div class="step-item-head">
                            <span class="step-number">Шаг {{ $index + 1 }}</span>
                            <button type="button" class="btn-remove" wire:click="removeStep({{ $index }})" title="Удалить шаг">&times;</button>
                        </div>

                        <input type="text" class="step-title-input" wire:model="steps.{{ $index }}.title" placeholder="Название шага">
                        <textarea class="step-textarea" wire:model="steps.{{ $index }}.description" placeholder="Опишите этот шаг..."></textarea>
                        @error("steps.{$index}.title")<div class="form-error">{{ $message }}</div>@enderror
                        @error("steps.{$index}.description")<div class="form-error">{{ $message }}</div>@enderror

                        <div class="step-image-block">
                            @if(!empty($step['image_path']))
                                <div class="step-image-preview">
                                    <img src="{{ route('media.show', $step['image_path']) }}" alt="Фото шага {{ $index + 1 }}">
                                    <button type="button" class="photo-remove" wire:click="removeStepImage({{ $index }})" title="Удалить фото шага">&times;</button>
                                </div>
                            @else
                                <label class="step-image-upload">
                                    <input type="file" class="photo-input" accept="image/*" wire:model="steps.{{ $index }}.upload">
                                    <span>&#128247; Добавить изображение шага</span>
                                </label>
                                <div wire:loading wire:target="steps.{{ $index }}.upload" class="upload-hint">Загрузка...</div>
                            @endif
                            @error("steps.{$index}.upload")<div class="form-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
                @endforeach
            </div>

            <button type="button" class="btn btn-secondary" wire:click="addStep" style="width:100%;margin-top:15px;">+ Добавить шаг</button>

            <div class="card-title" style="margin-top:30px;">Примечания</div>

            <div class="notes-container">
                @foreach($notes as $index => $note)
                    <div class="note-item" wire:key="note-{{ $index }}">
                        <textarea rows="2" wire:model="notes.{{ $index }}" placeholder="Добавьте примечание..."></textarea>
                        <button type="button" class="btn-remove" wire:click="removeNote({{ $index }})" title="Удалить примечание">&times;</button>
                    </div>
                    @error("notes.{$index}")<div class="form-error">{{ $message }}</div>@enderror
                @endforeach
            </div>

            <button type="button" class="btn btn-secondary" wire:click="addNote" style="width:100%;margin-top:15px;">+ Добавить примечание</button>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-large">&#10003; Опубликовать рецепт</button>
        </div>
    </form>
</div>