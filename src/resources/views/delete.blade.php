@extends('layouts.app')

@section('title', '削除確認')

@section('content')
<div class="auth-card">
  <div class="auth-card__heading">
    <h2>Delete</h2>
  </div>
  
  <p style="text-align: center; margin-bottom: 30px; line-height: 1.6;">
    以下のお問い合わせを削除してもよろしいですか？
    <br>
    (ID: {{ $contact->id }} / お名前: {{ $contact->first_name }} {{ $contact->last_name }})
  </p>

  <form class="form" action="{{ route('admin.destroy', $contact->id) }}" method="POST">
    @csrf
    @method('DELETE')
    
    <div class="form__button">
      <button type="submit" class="form__button-submit" style="background-color: #c0392b;">
        削除する
      </button>
    </div>
  </form>

  <div class="auth-card__link">
    <a href="{{ route('admin.index') }}">キャンセル</a>
  </div>
</div>
@endsection