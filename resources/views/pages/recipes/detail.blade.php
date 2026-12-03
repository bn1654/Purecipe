<x-layouts::public :title="__('Purecipe — Рецепт')">
<div class="recipe-detail-container wrapper">
<div class="recipe-info-detail">
<div class="recipe-info-title">
Свинина кусочками на сковородке
<button type="button" class="more-button"><img src="{{ asset('media/images/more-img.png') }}" alt="more"></button>
</div>
<div class="recipe-info-second">
<div class="recipe-author-detail">
<span class="author-name">Автор: Рыба</span>
<div class="author-avatar"><img src="{{ asset('media/images/user-avatar.png') }}" alt="author"></div>
</div>
<div class="detail-description">Оригинально и вкусно!</div>
</div>
</div>

<div class="recipe-media">
<div class="recipe-gallery">
<div class="main-image"><img src="{{ asset('media/images/preview.png') }}" alt="main"></div>
<div class="thumbnail-list">
<div class="thumbnail-item"><img src="{{ asset('media/images/preview.png') }}" alt="t1"></div>
<div class="thumbnail-item"><img src="{{ asset('media/images/preview-detail.png') }}" alt="t2"></div>
<div class="thumbnail-item"><img src="{{ asset('media/images/preview-detail2.png') }}" alt="t3"></div>
</div>
</div>

<div class="recipe-composition">
<div class="ingredients-section">
<h2 class="section-title">СОСТАВ/ИНГРЕДИЕНТЫ</h2>
<div class="ingredients-wrapper">
<div class="servings-control">
<span class="servings-label">Порций: </span>
<div class="servings-wrapper-detail">
<input type="number" class="servings-input-detail" value="1" wire:model="servings">
<div class="servings-buttons">
<button class="servings-incr" type="button" wire:click="incrementServings"><img src="{{ asset('media/images/+.png') }}" alt="+"></button>
<button class="servings-decr" type="button" wire:click="decrementServings"><img src="{{ asset('media/images/-.png') }}" alt="-"></button>
</div>
</div>
</div>
<div class="ingredients-detail-list">
@foreach([['Свинина','2'],['Лук','1'],['Помидоры','2'],['Масло','2'],['Соль','по вкусу']] as $ing)
<div class="ingredient-row">
<span class="ingredient-detail-name">{{ $ing[0] }}</span>
<div class="ingredient-quantity">
<span class="quantity-value">{{ $ing[1] }}</span>
@if($ing[1] !== 'по вкусу')
<select class="unit-select-detail">
<option>шт.</option><option>гр.</option><option>кг.</option>
<option>мл.</option><option>л.</option><option>ст.л.</option><option>ч.л.</option>
</select>
@endif
</div>
</div>
@endforeach
</div>
</div>
</div>

<div class="nutrition-section">
<div class="nutrition-header">
<span class="nutrition-title">Нутриенты и калорийность</span>
<div class="nutrition-select-wrapper">На вес состава
<select class="unit-select-detail nutrition-select">
<option>в 100 гр.</option><option>в порции</option><option>всего</option>
</select>
</div>
</div>
<div class="nutrition-values">
<div class="macros">
<div class="macro-item"><span class="macro-name">Углеводы</span><span class="macro-value">25г</span></div>
<div class="macro-item"><span class="macro-name">Белки</span><span class="macro-value">35г</span></div>
<div class="macro-item"><span class="macro-name">Жиры</span><span class="macro-value">15г</span></div>
</div>
<div class="calories-circle"><div class="calories-total">Итого 256 ккал</div></div>
</div>
</div>
</div>
</div>

<div class="preparation-section">
<div class="preparation-header">
Приготовление
<div class="total-time"><img src="{{ asset('media/images/clock-img.png') }}" alt="clock"><span>Общее время: 30 мин</span></div>
</div>
<div class="steps-list">
@foreach(range(1,4) as $stepNum)
<div class="step">
<h3 class="step-number">ШАГ {{ $stepNum }}:</h3>
<div class="step-content">
<div class="step-image"><img src="{{ asset('media/images/step-image' . $stepNum . '.png') }}" alt="step {{ $stepNum }}"></div>
<div class="step-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</div>
</div>
</div>
@endforeach
</div>

<div class="notes-section">
Примечания
<ul class="notes-list">
<li>Lorem ipsum dolor sit amet.</li>
<li>Lorem ipsum dolor sit amet.</li>
<li>Lorem ipsum dolor sit amet.</li>
<li>Lorem ipsum dolor sit amet.</li>
</ul>
</div>
</div>

<div class="rating-section">
<h3 class="rating-title">Понравился ли вам рецепт?</h3>
<div class="rating-buttons">
<button class="rating-like" wire:click="like">Да!</button>
<button class="rating-dislike" wire:click="dislike">Нет</button>
</div>
</div>

<div class="comments-section">
<div class="comments-header">
<span class="comments-title">Комментарии</span>
<button class="add-comment-button" wire:click="$toggle('showCommentForm')">Добавить</button>
</div>
@if($showCommentForm ?? false)
<form wire:submit="addComment">
<div class="form-group">
<textarea class="form-textarea" wire:model="newCommentText" placeholder="Комментарий..." style="width:100%"></textarea>
</div>
<button type="submit" class="btn">Отправить</button>
</form>
@endif
<div class="comments-list">
@for($i = 0; $i < 3; $i++)
<div class="comment-item">
<div class="comment-meta">
<div class="comment-author">
<div class="author-avatar"><img src="{{ asset('media/images/comment-author-img.png') }}" alt="author"></div>
<span class="author-name">Наталья</span>
<span class="comment-date">01-01-2026</span>
</div>
<div class="comment-actions">
<button type="button" class="more-button"><img src="{{ asset('media/images/more-img.png') }}" alt="more"></button>
</div>
</div>
<div class="comment-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</div>
<div class="comment-votes">
<span class="votes-count">4</span>
<button class="vote-up"><img src="{{ asset('media/images/upvote.png') }}" alt="upvote"></button>
<button class="vote-down"><img src="{{ asset('media/images/downvote.png') }}" alt="downvote"></button>
</div>
</div>
@endfor
</div>
</div>
</div>
</x-layouts::public>