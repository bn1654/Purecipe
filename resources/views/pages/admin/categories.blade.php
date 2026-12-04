<?php

use App\Models\Category;
use Illuminate\Validation\Rule;
use Livewire\Component;

new class extends Component {
    
    public array $items = [];

    public ?int $editingId = null;

    public bool $creating = false;

    public string $name = '';

    public function mount(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $this->loadCategories();
    }

    private function loadCategories(): void
    {
        $this->items = Category::orderBy('name')
            ->get()
            ->map(fn (Category $category) => ['id' => $category->id, 'name' => $category->name])
            ->all();
    }

    public function select(int $id): void
    {
        $category = Category::find($id);

        if (! $category) {
            return;
        }

        $this->resetErrorBag();
        $this->creating = false;
        $this->editingId = $category->id;
        $this->name = (string) $category->name;
    }

    public function startCreate(): void
    {
        $this->resetErrorBag();
        $this->editingId = null;
        $this->creating = true;
        $this->name = '';
    }

    public function cancel(): void
    {
        $this->resetErrorBag();
        $this->editingId = null;
        $this->creating = false;
        $this->name = '';
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')->ignore($this->editingId),
            ],
        ], [
            'name.required' => 'Укажите название категории.',
            'name.unique' => 'Такая категория уже есть.',
        ]);

        if ($this->editingId !== null) {
            Category::whereKey($this->editingId)->update(['name' => trim($validated['name'])]);
        } else {
            Category::create(['name' => trim($validated['name'])]);
        }

        $this->cancel();
        $this->loadCategories();
    }

    public function delete(int $id): void
    {
        Category::whereKey($id)->delete();

        if ($this->editingId === $id) {
            $this->cancel();
        }

        $this->loadCategories();
    }
};
?>
<div>
    <h3>Категории</h3>

    <div class="categories-edit-form">
        <div class="tags-list">
            <div class="tags-container">
                @forelse($items as $item)
                    <button type="button"
                            class="tag tag-button @if($editingId === $item['id']) is-active @endif"
                            wire:key="cat-{{ $item['id'] }}"
                            wire:click="select({{ $item['id'] }})">
                        {{ $item['name'] }}
                    </button>
                @empty
                    <p class="admin-empty">Категорий пока нет.</p>
                @endforelse
            </div>
        </div>

        <button type="button" class="add-button" wire:click="startCreate">Добавить категорию</button>

        @if($creating || $editingId !== null)
            <form class="admin-edit-form admin-edit-form--single" wire:submit="save">
                <div class="form-group form-group--wide">
                    <label class="form-label">Название категории</label>
                    <input type="text" class="form-input" wire:model="name">
                    @error('name')<div class="form-error">{{ $message }}</div>@enderror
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