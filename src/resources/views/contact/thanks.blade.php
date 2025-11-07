@extends('layouts.app')

@section('title', '送信完了')

@section('content')
<div class="thanks__content">
  <div class="thanks__heading">
    <h2>お問い合わせありがとうございました。</h2>
    <p>送信が完了しました。担当者よりご連絡いたします。</p>
  </div>

  <div class="thanks__button">
    <a href="{{ route('contact.index') }}" class="thanks__link">HOMEへ戻る</a>
  </div>
</div>
@endsection
