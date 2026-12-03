<x-layouts::public :title="__('Purecipe — Регистрация')">
<div class="wrapper">
<div class="auth-container">
<h1>Регистрация</h1>
<div class="auth-form-wrapper">
<div class="auth-tabs">
<a href="{{ route('login') }}" class="tab">Вход</a>
<a href="{{ route('register') }}" class="tab active">Регистрация</a>
</div>
<form method="POST" action="{{ route('register.store') }}">
@csrf
<div class="auth-form">
<div class="form-group">
<label for="reg-login">Логин</label>
<input type="text" id="reg-login" name="login" value="{{ old('login') }}" required>
<span class="hint">Логин должен иметь только латинские буквы, цифры и не иметь пробелов</span>
@error('login')<span class="hint" style="color:#b00020">{{ $message }}</span>@enderror
</div>
<div class="form-group">
<label for="reg-username">Имя пользователя</label>
<input type="text" id="reg-username" name="name" value="{{ old('name') }}" required>
<span class="hint">Имя пользователя может содержать только кириллические и латинские буквы, и цифры</span>
@error('name')<span class="hint" style="color:#b00020">{{ $message }}</span>@enderror
</div>
<div class="form-group">
<label for="reg-email">Email</label>
<input type="email" id="reg-email" name="email" value="{{ old('email') }}" required>
<span class="hint">После регистрации вам необходимо будет подтвердить свой email</span>
@error('email')<span class="hint" style="color:#b00020">{{ $message }}</span>@enderror
</div>
<div class="form-group">
<label for="reg-password">Пароль</label>
<input type="password" id="reg-password" name="password" required>
<span class="hint">Пароль должен состоять из 8 цифр, латинских букв и хотя бы одной цифры/специального символа !#-_()&?</span>
@error('password')<span class="hint" style="color:#b00020">{{ $message }}</span>@enderror
</div>
<div class="form-group">
<label for="reg-confirm-password">Повтор пароля</label>
<input type="password" id="reg-confirm-password" name="password_confirmation" required>
<span class="hint">Пароли должны совпадать</span>
</div>
</div>
<button type="submit" class="submit-button">Регистрация</button>
</form>
</div>
</div>
</div>
</x-layouts::public>