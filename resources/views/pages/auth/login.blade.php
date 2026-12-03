<x-layouts::public :title="__('Purecipe — Вход')">
<div class="wrapper">
<div class="auth-container">
<h1>Вход</h1>
<div class="auth-form-wrapper">
<div class="auth-tabs">
<a href="{{ route('login') }}" class="tab active">Вход</a>
<a href="{{ route('register') }}" class="tab">Регистрация</a>
</div>
<form method="POST" action="{{ route('login.store') }}">
@csrf
<div class="auth-form">
<div class="form-group">
<label for="login">Логин</label>
<input type="text" id="login" name="login" value="{{ old('login') }}" required autofocus>
@error('login')<span class="hint" style="color:#b00020">{{ $message }}</span>@enderror
</div>
<div class="form-group">
<label for="password">Пароль</label>
<input type="password" id="password" name="password" required>
@error('password')<span class="hint" style="color:#b00020">{{ $message }}</span>@enderror
</div>
</div>
<button type="submit" class="submit-button">Войти</button>
</form>
</div>
</div>
</div>
</x-layouts::public>
