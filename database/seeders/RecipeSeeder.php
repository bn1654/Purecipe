<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Commentary;
use App\Models\CommentaryStatus;
use App\Models\Image;
use App\Models\Ingredient;
use App\Models\Note;
use App\Models\Recipe;
use App\Models\RecipeStatus;
use App\Models\Role;
use App\Models\Step;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class RecipeSeeder extends Seeder
{
    /**
     * Demo recipes with all related records, so pages render with real data.
     */
    public function run(): void
    {
        $publishedId = RecipeStatus::where('name', RecipeStatus::PUBLISHED)->value('id');
        $commentStatusId = CommentaryStatus::where('name', CommentaryStatus::PUBLISHED)->value('id');
        $userRoleId = Role::where('name', Role::USER)->value('id');
        $gramUnitId = Unit::where('name', 'гр.')->value('id');

        if (! $publishedId) {
            return;
        }

        $author = User::firstOrCreate(
            ['email' => 'author@purecipe.local'],
            [
                'name' => 'Рыба',
                'login' => 'author',
                'password' => 'password',
                'role_id' => $userRoleId,
                'registration_date' => Carbon::now()->subYear()->toDateString(),
            ]
        );

        $commenter = User::firstOrCreate(
            ['email' => 'natalya@purecipe.local'],
            [
                'name' => 'Наталья',
                'login' => 'natalya',
                'password' => 'password',
                'role_id' => $userRoleId,
                'registration_date' => Carbon::now()->subMonths(6)->toDateString(),
            ]
        );

        // Give demo users avatars (template images are allowed to live in public/media).
        $author->update([
            'avatar_id' => Image::firstOrCreate(['path' => 'media/images/user-avatar.png'])->id,
        ]);

        $commenter->update([
            'avatar_id' => Image::firstOrCreate(['path' => 'media/images/comment-author-img.png'])->id,
        ]);

        foreach ($this->recipesData() as $index => $data) {
            $this->seedRecipe($data, $index, $author, $commenter, $publishedId, $commentStatusId, $gramUnitId);
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function recipesData(): array
    {
        return [
            ['name' => 'Свинина кусочками на сковородке', 'description' => 'Оригинально и вкусно!', 'time' => 30,
                'categories' => ['Ужин', 'Основное'],
                'ingredients' => [['Свинина', 400, 250], ['Помидоры', 2, 20], ['Лук репчатый', 1, 40]],
                'steps' => ['Обжарьте мясо на разогретой сковороде.', 'Добавьте лук и помидоры.', 'Тушите 15 минут под крышкой.', 'Подавайте горячим.'],
                'notes' => ['Можно добавить чеснок для аромата.', 'Солите в конце приготовления.']],
            ['name' => 'Куриный суп с лапшой', 'description' => 'Домашний суп согреет в любой день.', 'time' => 45,
                'categories' => ['Обед', 'Суп'],
                'ingredients' => [['Курица', 500, 190], ['Лапша', 100, 350], ['Морковь', 2, 41]],
                'steps' => ['Сварите бульон из курицы.', 'Добавьте нарезанную морковь.', 'Всыпьте лапшу и варите 5 минут.', 'Дайте настояться.'],
                'notes' => ['Лапшу лучше добавлять в конце.']],
            ['name' => 'Овсяная каша с ягодами', 'description' => 'Полезный завтрак на каждый день.', 'time' => 15,
                'categories' => ['Завтрак'],
                'ingredients' => [['Овсяные хлопья', 80, 380], ['Молоко', 200, 60], ['Ягоды', 50, 50]],
                'steps' => ['Залейте хлопья молоком.', 'Варите 5-7 минут.', 'Добавьте ягоды перед подачей.'],
                'notes' => ['Используйте молоко любой жирности.']],
            ['name' => 'Шоколадный торт', 'description' => 'Нежный и насыщенный вкус.', 'time' => 90,
                'categories' => ['Десерт'],
                'ingredients' => [['Мука', 300, 340], ['Какао', 60, 380], ['Сахар', 200, 400], ['Яйца', 3, 70]],
                'steps' => ['Смешайте сухие ингредиенты.', 'Добавьте яйца и замесите тесто.', 'Выпекайте 40 минут при 180 градусах.', 'Украсьте кремом.'],
                'notes' => ['Дайте коржам остыть перед сборкой.']],
            ['name' => 'Греческий салат', 'description' => 'Свежий и лёгкий салат.', 'time' => 20,
                'categories' => ['Салат', 'Закуска'],
                'ingredients' => [['Огурец', 2, 15], ['Помидоры', 3, 20], ['Сыр фета', 100, 260], ['Оливки', 50, 115]],
                'steps' => ['Нарежьте овощи крупными кусками.', 'Добавьте фету и оливки.', 'Заправьте оливковым маслом.'],
                'notes' => ['Подавайте сразу после приготовления.']],
            ['name' => 'Жареная картошка с грибами', 'description' => 'Сытное блюдо для всей семьи.', 'time' => 40,
                'categories' => ['Ужин', 'Основное'],
                'ingredients' => [['Картофель', 600, 77], ['Грибы', 300, 22], ['Лук репчатый', 1, 40]],
                'steps' => ['Нарежьте картофель и обжарьте.', 'Добавьте грибы и лук.', 'Готовьте до золотистой корочки.'],
                'notes' => ['Не накрывайте крышкой для корочки.']],
            ['name' => 'Тыквенный крем-суп', 'description' => 'Тёплый осенний суп.', 'time' => 50,
                'categories' => ['Обед', 'Суп'],
                'ingredients' => [['Тыква', 700, 26], ['Сливки', 150, 200], ['Лук репчатый', 1, 40]],
                'steps' => ['Обжарьте лук.', 'Добавьте тыкву и воду.', 'Пюрируйте и влейте сливки.'],
                'notes' => ['Семечки тыквы — отличный топпинг.']],
            ['name' => 'Паста с томатным соусом', 'description' => 'Классика итальянской кухни.', 'time' => 25,
                'categories' => ['Обед', 'Основное'],
                'ingredients' => [['Паста', 300, 350], ['Помидоры', 4, 20], ['Чеснок', 2, 149]],
                'steps' => ['Отварите пасту.', 'Приготовьте томатный соус.', 'Смешайте и подавайте.'],
                'notes' => ['Добавьте базилик для аромата.']],
            ['name' => 'Блинчики с творогом', 'description' => 'Любимый десерт на завтрак.', 'time' => 30,
                'categories' => ['Завтрак', 'Десерт'],
                'ingredients' => [['Мука', 200, 340], ['Молоко', 300, 60], ['Творог', 200, 120], ['Яйца', 2, 70]],
                'steps' => ['Замесите жидкое тесто.', 'Обжарьте блины.', 'Заверните начинку из творога.'],
                'notes' => ['Тесто должно постоять 15 минут.']],
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function seedRecipe(array $data, int $index, User $author, User $commenter, int $publishedId, ?int $commentStatusId, ?int $gramUnitId): void
    {
        $recipe = Recipe::updateOrCreate(
            ['name' => $data['name']],
            [
                'description' => $data['description'],
                'author_id' => $author->id,
                'creation_date' => Carbon::now()->subDays($index + 1)->toDateString(),
                'cooking_time' => $data['time'],
                'likes' => rand(4, 120),
                'status_id' => $publishedId,
            ]
        );

        // Categories
        $recipe->categories()->sync(
            Category::whereIn('name', $data['categories'])->pluck('id')->all()
        );

        // Images (unique image_id => own rows per recipe, so always create new rows)
        $imageIds = [Image::create(['path' => 'media/images/preview.png'])->id];
        foreach (['media/images/preview-detail.png', 'media/images/preview-detail2.png'] as $extraPath) {
            $imageIds[] = Image::create(['path' => $extraPath])->id;
        }
        $recipe->images()->sync($imageIds);

        // Ingredients with quantities
        $ingredientSync = [];
        foreach ($data['ingredients'] as [$ingName, $qty, $calories]) {
            $ingredient = Ingredient::firstOrCreate(
                ['name' => $ingName],
                ['default_unit_id' => $gramUnitId, 'calories' => $calories]
            );
            $ingredientSync[$ingredient->id] = ['quantity' => $qty];
        }
        $recipe->ingredients()->sync($ingredientSync);

        // Steps
        $recipe->steps()->delete();
        foreach ($data['steps'] as $stepIndex => $text) {
            $stepImage = Image::create(['path' => 'media/images/step-image'.(($stepIndex % 4) + 1).'.png']);
            Step::create([
                'description' => $text,
                'step_image_id' => $stepImage->id,
                'recipe_id' => $recipe->id,
            ]);
        }

        // Notes
        $recipe->notes()->delete();
        foreach ($data['notes'] as $noteText) {
            Note::create(['text' => $noteText, 'recipe_id' => $recipe->id]);
        }

        // Commentaries
        if ($recipe->commentaries()->count() === 0) {
            $comments = [
                'Очень вкусно, спасибо!',
                'Обязательно попробую приготовить.',
                'А я добавила немного специй — вышло отлично.',
            ];
            foreach ($comments as $j => $text) {
                Commentary::create([
                    'author_id' => $j % 2 === 0 ? $commenter->id : $author->id,
                    'recipe_id' => $recipe->id,
                    'publish_date' => Carbon::now()->subDays($j + 1)->toDateString(),
                    'text' => $text,
                    'likes' => rand(0, 10),
                    'dislikes' => rand(0, 2),
                    'status_id' => $commentStatusId,
                ]);
            }
        }
    }
}