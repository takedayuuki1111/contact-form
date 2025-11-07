# laravel-docker-template

## ER図

    お問い合わせテーブル (contacts)
    contacts 
        bigint id PK "ID (主キー)"
        bigint category_id FK "カテゴリID (外部キー)"
        varchar(255) first_name "姓 (必須)"
        varchar(255) last_name "名 (必須)"
        tinyint gender "性別 (必須, 1:男 2:女 3:他)"
        varchar(255) email "メールアドレス (必須)"
        varchar(255) tel "電話番号 (必須)"
        varchar(255) address "住所 (必須)"
        varchar(255) building "建物名 (任意)"
        text detail "お問い合わせ内容 (必須)"
        timestamp created_at
        timestamp updated_at

    カテゴリテーブル (categories)
    categories 
        bigint id PK "ID (主キー)"
        varchar(255) content "お問い合わせの種類 (必須)"
        timestamp created_at
        timestamp updated_at

    管理者テーブル (users)
    users 
        bigint id PK "ID (主キー)"
        varchar(255) name "名前 (必須)"
        varchar(255) email "メールアドレス (必須, UNIQUE)"
        varchar(255) password "パスワード (必須)"
        timestamp created_at
        timestamp updated_at

    リレーション
    contacts  から categories  へ  (Foreign Key: category_id)