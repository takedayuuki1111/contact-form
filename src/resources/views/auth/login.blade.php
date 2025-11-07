@extends('layouts.app')

@section('title', 'ログイン')

@section('content')
<div class="auth-card">
  <div class="auth-card__heading">
    <h2>Login</h2>
  </div>

  <form class="form" action="{{ route('login') }}" method="POST" novalidate>
    @csrf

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

    <div class="form__button">
      <button class="form__button-submit" type="submit">ログイン</button>
    </div>
  </form>

  <div class="auth-card__link">
    <a href="{{ route('register') }}">会員登録はこちら</a>
  </div>
</div>
@endsection