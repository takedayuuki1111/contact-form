@extends('layouts.app')

@section('title', '会員登録')

@section('content')
<div class="auth-card">
  <div class="auth-card__heading">
    <h2>Register</h2>
  </div>

  <form class="form" action="{{ route('register') }}" method="POST" novalidate>
    @csrf

    <div class="form__group">
      <div class="form__input--text">
        <input type="text" name="name" placeholder="お名前" value="{{ old('name') }}" required>
      </div>
      @error('name')
        <div class="form__error">{{ $message }}</div>
      @enderror
    </div>

    <div class="form__group">
      <div class="form__input--text">
        <input type="email" name="email" placeholder="メールアドレス" value="{{ old('email') }}" required>
      </div>
      @error('email')
        <div class="form__error">{{ $message }}</div>
      @enderror
    </div>

    <div class="form__group">
      <div class="form__input--text">
        <input type="password" name="password" placeholder="パスワード" required>
      </div>
      @error('password')
        <div class="form__error">{{ $message }}</div>
      @enderror
    </div>

    <div class="form__group">
      <div class="form__input--text">
        <input type="password" name="password_confirmation" placeholder="確認用パスワード" required>
      </div>
       @error('password_confirmation')
        <div class="form__error">{{ $message }}</div>
      @enderror
    </div>

    <div class="form__button">
      <button class="form__button-submit" type="submit">登録</button>
    </div>
  </form>

  <div class="auth-card__link">
    <a href="{{ route('login') }}">ログインはこちら</a>
  </div>
</div>
@endsection