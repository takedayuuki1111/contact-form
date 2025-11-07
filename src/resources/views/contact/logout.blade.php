<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Form | FashionablyLate</title>
  <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}">
  <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>

<body>
  <header class="header">
    <a href="/" class="header__logo">FashionablyLate</a>
  </header>

  <main class="main">
    <p style="margin-top:40px;">ログアウトしました</p>

    <h2>お問い合わせフォーム</h2>
    <p>ご意見・ご質問などございましたら、<br>下記フォームよりお気軽にお問い合わせください。</p>

    <a href="{{ route('contact.index') }}" class="button">お問い合わせはこちら</a>

    <p style="margin-top:40px;">管理者の方はこちらからログインしてください。</p>
    <a href="{{ route('login') }}" class="button button--outline">管理者ログイン</a>
  </main>
</body>
</html>
