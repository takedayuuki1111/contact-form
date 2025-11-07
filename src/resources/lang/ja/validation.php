<?php 

return [
    'required' => ':attribute は必須項目です。',
    'email' => ':attribute はメール形式で入力してください。',
    'max' => ':attribute は:max文字以内で入力してください。',
    'regex' => ':attribute の形式が正しくありません。',
    'attributes' => [
        'first_name' => '姓',
        'last_name' => '名',
        'email' => 'メールアドレス',
        'tel' => '電話番号',
        'category_id' => 'お問い合わせの種類',
        'content' => 'お問い合わせ内容',
    ],

    'custom' => [
        'email' => [
            'required' => 'メールアドレスを入力してください', 
            'unique' => '既に登録されているメールアドレスです。',
        ],
        'password' => [
            'required' => 'パスワードを入力してください', 
            'confirmed' => 'パスワードが一致しません',
        ],
        'name' => [
            'required' => 'お名前を入力してください', 
        ],
        'password_confirmation' =>[
            'required' => '確認用パスワードを入力してください', 
        ]
    ],
];