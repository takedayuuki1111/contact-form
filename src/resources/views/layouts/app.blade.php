<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'FashionablyLate')</title>

  <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}">
  <link rel="stylesheet" href="{{ asset('css/input.css') }}">
  <link rel="stylesheet" href="{{ asset('css/index.css') }}">
  <link rel="stylesheet" href="{{ asset('css/confirm.css') }}">
  <link rel="stylesheet" href="{{ asset('css/thanks.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
  <link rel="stylesheet" href="{{ asset('css/login.css') }}">
  <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>

<body>
  <header class="header">
    <div class="header__inner">
      <a href="/" class="header__logo">FashionablyLate</a>
    </div>

    @if(Auth::check() && \Illuminate\Support\Str::startsWith(Route::currentRouteName(), 'admin.'))
        <nav class="header__nav">
          <form class="form" action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="header__logout-button" type="submit">ログアウト</button>
          </form>
        </nav>
    @endif

  </header>

  <main>
    @yield('content')
  </main>
</body>
</html>
