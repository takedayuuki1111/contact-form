@extends('layouts.app')

@section('title', 'お問い合わせフォーム')

@section('content')
<div class="contact-form__content">
  <div class="contact-form__heading">
    <h2>Contact</h2>
  </div>

  <form class="form" action="{{ route('contact.confirm') }}" method="POST">
    @csrf

    <div class="form__group">
      <div class="form__group-title">
        <span class="form__label--item">お名前</span>
        <span class="form__label--required">必須</span>
      </div>
      <div class="form__group-content">
        <div class="name-input">
          <div class="name-input__item">
            <input type="text" name="first_name" placeholder="姓（例：山田）" value="{{ old('first_name') }}">
            @error('first_name')
              <div class="form__error">{{ $message }}</div>
            @enderror
          </div>
          <div class="name-input__item">
            <input type="text" name="last_name" placeholder="名（例：太郎）" value="{{ old('last_name') }}">
            @error('last_name')
              <div class="form__error">{{ $message }}</div>
            @enderror
          </div>
        </div>
      </div>
    </div>

    <div class="form__group">
      <div class="form__group-title">
        <span class="form__label--item">性別</span>
        <span class="form__label--required">必須</span>
      </div>
      <div class="form__group-content">
        <div class="gender-group">
          <label><input type="radio" name="gender" value="1" {{ old('gender', '1') == '1' ? 'checked' : '' }}> 男性</label>
          <label><input type="radio" name="gender" value="2" {{ old('gender') == '2' ? 'checked' : '' }}> 女性</label>
          <label><input type="radio" name="gender" value="3" {{ old('gender') == '3' ? 'checked' : '' }}> その他</label>
        </div>
        @error('gender')
          <div class="form__error">{{ $message }}</div>
        @enderror
      </div>
    </div>

    <div class="form__group">
      <div class="form__group-title">
        <span class="form__label--item">メールアドレス</span>
        <span class="form__label--required">必須</span>
      </div>
      <div class="form__group-content">
        <div class="form__input--text">
          <input type="email" name="email" placeholder="test@example.com" value="{{ old('email') }}">
        </div>
        @error('email')
          <div class="form__error">{{ $message }}</div>
        @enderror
      </div>
    </div>

    <div class="form__group">
      <div class="form__group-title">
        <span class="form__label--item">電話番号</span>
        <span class="form__label--required">必須</span>
      </div>
      <div class="form__group-content">
        <div class="tel-field">
          <input type="text" name="tel1" value="{{ old('tel1') }}" placeholder="080">
          <span class="hyphen">-</span>
          <input type="text" name="tel2" value="{{ old('tel2') }}" placeholder="1234">
          <span class="hyphen">-</span>
          <input type="text" name="tel3" value="{{ old('tel3') }}" placeholder="5678">
        </div>
        @if ($errors->has('tel1') || $errors->has('tel2') || $errors->has('tel3'))
            <div class="form__error">
                @if ($errors->has('tel1'))
                    {{ $errors->first('tel1') }}
                @elseif ($errors->has('tel2'))
                    {{ $errors->first('tel2') }}
                @else
                    {{ $errors->first('tel3') }}
                @endif
            </div>
        @endif
      </div>
    </div>

    <div class="form__group">
      <div class="form__group-title">
        <span class="form__label--item">住所</span>
        <span class="form__label--required">必須</span>
      </div>
      <div class="form__group-content">
        <div class="form__input--text">
          <input type="text" name="address" placeholder="東京都渋谷区千駄ヶ谷1-2-3" value="{{ old('address') }}">
        </div>
        @error('address')
          <div class="form__error">{{ $message }}</div>
        @enderror
      </div>
    </div>

    <div class="form__group">
      <div class="form__group-title">
        <span class="form__label--item">建物名</span>
      </div>
      <div class="form__group-content">
        <div class="form__input--text">
          <input type="text" name="building" placeholder="千駄ヶ谷マンション101" value="{{ old('building') }}">
        </div>
        @error('building')
          <div class="form__error">{{ $message }}</div>
        @enderror
      </div>
    </div>

    <div class="form__group">
      <div class="form__group-title">
        <span class="form__label--item">お問い合わせの種類</span>
         <span class="form__label--required">必須</span>
      </div>
      <div class="form__group-content">
        <select name="category_id">
          <option value="">選択してください</option>
          @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
              {{ $category->content }} 
            </option>
          @endforeach
        </select>
        @error('category_id')
          <div class="form__error">{{ $message }}</div>
        @enderror
      </div>
    </div>

    <div class="form__group">
      <div class="form__group-title">
        <span class="form__label--item">お問い合わせ内容</span>
        <span class="form__label--required">必須</span>
      </div>
      <div class="form__group-content">
        <div class="form__input--textarea">
          <textarea name="detail" placeholder="お問い合わせ内容を入力してください">{{ old('detail') }}</textarea>
        </div>
        @error('detail')
          <div class="form__error">{{ $message }}</div>
        @enderror
      </div>
    </div>

    <div class="form__button">
      <button class="form__button-submit" type="submit">確認画面へ</button>
    </div>
  </form>
</div>
@endsection