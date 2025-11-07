@extends('layouts.app')

@section('title', 'お問い合わせ確認')

@section('content')
<div class="confirm">
  <div class="confirm__heading">
    <h2>Confirm</h2>
  </div>

  <form class="form" action="{{ route('contact.store') }}" method="POST">
    @csrf
    
    <table class="confirm__table">
      <tr>
        <th>お名前</th>
        <td>
          {{ $inputs['first_name'] }} {{ $inputs['last_name'] }}
          <input type="hidden" name="first_name" value="{{ $inputs['first_name'] }}">
          <input type="hidden" name="last_name" value="{{ $inputs['last_name'] }}">
        </td>
      </tr>

      <tr>
        <th>性別</th>
        <td>
          @if($inputs['gender'] == 1) 男性
          @elseif($inputs['gender'] == 2) 女性
          @else その他
          @endif
          <input type="hidden" name="gender" value="{{ $inputs['gender'] }}">
        </td>
      </tr>

      <tr>
        <th>メールアドレス</th>
        <td>
          {{ $inputs['email'] }}
          <input type="hidden" name="email" value="{{ $inputs['email'] }}">
        </td>
      </tr>
    
      <tr>
        <th>電話番号</th>
        <td>
          {{ $inputs['tel1'] }}-{{ $inputs['tel2'] }}-{{ $inputs['tel3'] }}
          <input type="hidden" name="tel1" value="{{ $inputs['tel1'] }}">
          <input type="hidden" name="tel2" value="{{ $inputs['tel2'] }}">
          <input type="hidden" name="tel3" value="{{ $inputs['tel3'] }}">
        </td>
      </tr>

      <tr>
        <th>住所</th>
        <td>
          {{ $inputs['address'] }}
          <input type="hidden" name="address" value="{{ $inputs['address'] }}">
        </td>
      </tr>

      <tr>
        <th>建物名</th>
        <td>
          {{ $inputs['building'] ?? '' }}
          <input type="hidden" name="building" value="{{ $inputs['building'] ?? '' }}">
        </td>
      </tr>

      <tr>
        <th>お問い合わせの種類</th>
        <td>
          {{ $category_name }}
          <input type="hidden" name="category_id" value="{{ $inputs['category_id'] }}">
        </td>
      </tr>

      <tr>
        <th>お問い合わせ内容</th>
        <td>
          {!! nl2br(e($inputs['detail'])) !!}
          <input type="hidden" name="detail" value="{{ $inputs['detail'] }}">
        </td>
      </tr>
    </table>

    <div class="confirm__button-area">
      <button class="confirm__button confirm__button--submit" type="submit">
        送信
      </button>

      <button class="confirm__button confirm__button--back" type="submit" name="back" value="true">
        修正
      </button>
    </div>

  </form>
</div>
@endsection