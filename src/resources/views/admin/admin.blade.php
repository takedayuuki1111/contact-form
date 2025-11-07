@extends('layouts.app')

@section('title', 'Admin')

@section('content')
<div class="admin">
  <div class="admin__heading">
    <h2>Admin</h2>
  </div>

  <form method="GET" action="{{ route('admin.index') }}" class="admin__search" id="adminSearchForm">
    <input type="text" name="keyword" placeholder="お名前・メールアドレスで検索" value="{{ request('keyword') }}">
    <select name="gender">
      <option value="">性別を選択</option>
      <option value="1" {{ request('gender') == 1 ? 'selected' : '' }}>男性</option>
      <option value="2" {{ request('gender') == 2 ? 'selected' : '' }}>女性</option>
      <option value="3" {{ request('gender') == 3 ? 'selected' : '' }}>その他</option>
    </select>
    <select name="category_id">
      <option value="">全ての種類</option>
      @foreach($categories as $category)
        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
          {{ $category->content }}
        </option>
      @endforeach
    </select>
    <input type="date" name="date" value="{{ request('date') }}">
    <button type="submit" class="admin__button admin__button--search">検索</button>
    <button type="submit" formaction="{{ route('admin.export') }}" formmethod="GET" class="admin__button admin__button--export">エクスポート</button>
    <a href="{{ route('admin.index') }}" class="admin__button admin__button--reset">リセット</a>
  </form>

  <div class="admin__table-container">
    <table class="admin__table">
      <thead>
        <tr>
          <th>ID</th>
          <th>お名前</th>
          <th>性別</th>
          <th>メールアドレス</th>
          <th>種類</th>
          <th>登録日</th>
          <th>詳細</th>
          <th>削除</th>
        </tr>
      </thead>
      <tbody>
        @foreach($contacts as $contact)
          <tr>
            <td>{{ $contact->id }}</td>
            <td>{{ $contact->first_name }} {{ $contact->last_name }}</td>
            <td>
              @if($contact->gender == 1) 男性
              @elseif($contact->gender == 2) 女性
              @else その他
              @endif
            </td>
            <td>{{ $contact->email }}</td>
            <td>{{ $contact->category->content ?? '-' }}</td>
            <td>{{ $contact->created_at->format('Y-m-d') }}</td>
            
            <td>
              <button class="admin__button admin__button--detail"
                      data-id="{{ $contact->id }}"
                      data-name="{{ $contact->first_name }} {{ $contact->last_name }}"
                      data-gender="{{ $contact->gender == 1 ? '男性' : ($contact->gender == 2 ? '女性' : 'その他') }}"
                      data-email="{{ $contact->email }}"
                      data-tel="{{ $contact->tel }}"
                      data-address="{{ $contact->address }}"
                      data-building="{{ $contact->building }}"
                      data-category="{{ $contact->category->content ?? '-' }}"
                      data-content="{{ $contact->detail }}" 
              >詳細</button>
            </td>

            <td>
               <a href="{{ route('admin.delete', $contact->id) }}" class="btn-delete--link">削除</a>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="admin__pagination">
    {{ $contacts->appends(request()->query())->links() }} 
  </div>
</div>

<div id="detailModal" class="modal">
  <div class="modal__content">
    <span class="modal__close">&times;</span>
    <h3>お問い合わせ詳細</h3>
    <table class="modal__table">
      <tr><th>お名前</th><td id="modalName"></td></tr>
      <tr><th>性別</th><td id="modalGender"></td></tr>
      <tr><th>メールアドレス</th><td id="modalEmail"></td></tr>
      <tr><th>電話番号</th><td id="modalTel"></td></tr>
      <tr><th>住所</th><td id="modalAddress"></td></tr>
      <tr><th>建物名</th><td id="modalBuilding"></td></tr>
      <tr><th>種類</th><td id="modalCategory"></td></tr>
      <tr><th>内容</th><td id="modalContent"></td></tr>
    </table>
  </div>
</div>

<script>
  const modal = document.getElementById('detailModal');
  const closeBtn = document.querySelector('.modal__close');

  document.querySelectorAll('.admin__button--detail').forEach(button => {
    button.addEventListener('click', () => {
      document.getElementById('modalName').textContent = button.dataset.name;
      document.getElementById('modalGender').textContent = button.dataset.gender;
      document.getElementById('modalEmail').textContent = button.dataset.email;
      document.getElementById('modalTel').textContent = button.dataset.tel;
      document.getElementById('modalAddress').textContent = button.dataset.address;
      document.getElementById('modalBuilding').textContent = button.dataset.building;
      document.getElementById('modalCategory').textContent = button.dataset.category;
      document.getElementById('modalContent').textContent = button.dataset.content;
      modal.style.display = 'flex';
    });
  });
  
  closeBtn.addEventListener('click', () => {
    modal.style.display = 'none';
  });

  window.addEventListener('click', (e) => {
    if (e.target === modal) {
      modal.style.display = 'none';
    }
  });
</script>
@endsection