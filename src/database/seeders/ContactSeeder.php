<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contact;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            Contact::create([
    'first_name' => '山田',
    'last_name' => '太郎1',
    'gender' => 1, // 🔸 追加
    'email' => 'yamada1@example.com',
    'tel' => '09012345601',
    'address' => '東京都新宿区',
    'category_id' => 2,
    'content' => 'テストデータです。',
    ]);

        }
    }
}
