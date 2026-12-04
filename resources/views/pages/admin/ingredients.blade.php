<?php

use App\Models\Ingredient;
use App\Models\Unit;
use Illuminate\Validation\Rule;
use Livewire\Component;

new class extends Component {
    
    public array $items = [];

    public array $units = [];

    public ?int $editingId = null;

    public bool $creating = false;

    public array $form = [
        'name' => '',
        'calories' => '',
        'proteins' => '',
        'lipids' => '',
        'carbohydrates' => '',
        'default_unit_id' => '',
    ];

    public function mount(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $this->units = Unit::orderBy('name')
            ->get()
            ->map(fn (Unit $unit) => ['id' => $unit->id, 'name' => $unit->name])
            ->all();

        $this->loadIngredients();
    }

    private function loadIngredients(): void
    {
        $this->items = Ingredient::with('defaultUnit')
            ->orderBy('name')
            ->get()
            ->map(fn (Ingredient $ingredient) => [
                'id' => $ingredient->id,
                'name' => $ingredient->name,
                'unit' => $ingredient->defaultUnit?->name ?? '—',
            ])
            ->all();
    }

    private function emptyForm(): array
    {
        return [
            'name' => '',
            'calories' => '',
            'proteins' => '',
            'lipids' => '',
            'carbohydrates' => '',
            'default_unit_id' => '',
        ];
    }

    public function select(int $id): void
    {
        $ingredient = Ingredient::find($id);

        if (! $ingredient) {
            return;
        }

        $this->resetErrorBag();
        $this->creating = false;
        $this->editingId = $ingredient->id;
        $this->form = [
            'name' => (string) $ingredient->name,
            'calories' => (string) ($ingredient->calories ?? ''),
            'proteins' => (string) ($ingredient->proteins ?? ''),
            'lipids' => (string) ($ingredient->lipids ?? ''),
            'carbohydrates' => (string) ($ingredient->carbohydrates ?? ''),
            'default_unit_id' => (string) ($ingredient->default_unit_id ?? ''),
        ];
    }

    public function startCreate(): void
    {
        $this->resetErrorBag();
        $this->editingId = null;
        $this->creating = true;
        $this->form = $this->emptyForm();
    }

    public function cancel(): void
    {
        $this->resetErrorBag();
        $this->editingId = null;
        $this->creating = false;
        $this->form = $this->emptyForm();
    }

    public function save(): void
    {
        $validated = $this->validate([
            'form.name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('ingredients', 'name')->ignore($this->editingId),
            ],
            'form.calories' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'form.proteins' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'form.lipids' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'form.carbohydrates' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'form.default_unit_id' => ['required', 'integer', 'exists:units,id'],
        ], [
            'form.name.required' => 'Укажите название ингредиента.',
            'form.name.unique' => 'Такой ингредиент уже есть.',
            'form.default_unit_id.required' => 'Выберите единицу измерения.',
        ])['form'];

        $payload = [
            'name' => trim((string) $validated['name']),
            'calories' => $this->nullableInt($validated['calories']),
            'proteins' => $this->nullableInt($validated['proteins']),
            'lipids' => $this->nullableInt($validated['lipids']),
            'carbohydrates' => $this->nullableInt($validated['carbohydrates']),
            'default_unit_id' => (int) $validated['default_unit_id'],
        ];

        if ($this->editingId !== null) {
            Ingredient::whereKey($this->editingId)->update($payload);
        } else {
            Ingredient::create($payload);
        }

        $this->cancel();
        $this->loadIngredients();
    }

    public function delete(int $id): void
    {
        Ingredient::whereKey($id)->delete();

        if ($this->editingId === $id) {
            $this->cancel();
        }

        $this->loadIngredients();
    }

    private function nullableInt(mixed $value): ?int
    {
        $value = trim((string) $value);

        return $value === '' ? null : (int) $value;
    }
};
?>
<div>
    <h3>Ингредиенты на сайте</h3>

    <div class="ingredients-edit-form">
        <div class="tags-list">
            <div class="tags-container">
                @forelse($items as $item)
                    <button type="button"
                            class="tag tag-button @if($editingId === $item['id']) is-active @endif"
                            wire:key="ing-{{ $item['id'] }}"
                            wire:click="select({{ $item['id'] }})">
                        {{ $item['name'] }}
                    </button>
                @empty
                    <p class="admin-empty">Ингредиентов пока нет.</p>
                @endforelse
            </div>
        </div>

        <button type="button" class="add-button" wire:click="startCreate">Добавить ингредиент</button>

        @if($creating || $editingId !== null)
            <form class="admin-edit-form" wire:submit="save">
                <div class="form-group form-group--wide">
                    <label class="form-label">Название</label>
                    <input type="text" class="form-input" wire:model="form.name">
                    @error('form.name')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Калорийность (ккал / 100 г)</label>
                    <input type="number" class="form-input" min="0" step="1" wire:model="form.calories">
                    @error('form.calories')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Базовая единица измерения</label>
                    <select class="form-select" wire:model="form.default_unit_id">
                        <option value="">— выберите —</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit['id'] }}">{{ $unit['name'] }}</option>
                        @endforeach
                    </select>
                    @error('form.default_unit_id')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Белки (г / 100 г)</label>
                    <input type="number" class="form-input" min="0" step="1" wire:model="form.proteins">
                    @error('form.proteins')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Жиры (г / 100 г)</label>
                    <input type="number" class="form-input" min="0" step="1" wire:model="form.lipids">
                    @error('form.lipids')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Углеводы (г / 100 г)</label>
                    <input type="number" class="form-input" min="0" step="1" wire:model="form.carbohydrates">
                    @error('form.carbohydrates')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="admin-form-actions">
                    <button type="submit" class="btn">{{ $editingId !== null ? 'Изменить' : 'Сохранить' }}</button>
                    <button type="button" class="btn btn-secondary" wire:click="cancel">Отменить</button>
                    @if($editingId !== null)
                        <button type="button" class="btn btn-delete" wire:click="delete({{ $editingId }})">Удалить</button>
                    @endif
                </div>
            </form>
        @endif
    </div>
</div>