<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Category;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Contact::withoutGlobalScopes()->with('category')->search($request);

        $contacts = $query->orderBy('created_at', 'desc')->paginate(8);
        $categories = Category::all();

        return view('admin.admin', [
            'contacts' => $contacts,
            'categories' => $categories,
        ] + $request->all());
    }

    public function export(Request $request)
    {
        $query = Contact::withoutGlobalScopes()->with('category')->search($request);
        $contacts = $query->orderBy('created_at', 'desc')->get();

        $filename = 'contacts_' . now()->format('Ymd_His') . '.csv';

        $response = new StreamedResponse(function () use ($contacts) {
            $handle = fopen('php://output', 'w');
            echo "\xEF\xBB\xBF";
            $header = ['ID', '姓', '名', '性別', 'メールアドレス', '電話番号', '住所', '建物名', '種類', 'お問い合わせ内容', '登録日時'];
            fputcsv($handle, $header);

            foreach ($contacts as $c) {
                $genderText = $c->gender == 1 ? '男性' : ($c->gender == 2 ? '女性' : 'その他');
                
                $row = [
                    $c->id,
                    $c->first_name,
                    $c->last_name,
                    $genderText,
                    $c->email,
                    $c->tel,
                    $c->address ?? '',
                    $c->building ?? '', 
                    $c->category->content ?? '', 
                    str_replace(["\r\n", "\r", "\n"], "\n", $c->detail),
                    $c->created_at ? $c->created_at->format('Y-m-d H:i:s') : '',
                ];
                fputcsv($handle, $row);
            }

            fclose($handle);
        });

        $disposition = "attachment; filename=\"{$filename}\"";
        $response->headers->set('Content-Type', 'text/csv; charset=UTF-8');
        $response->headers->set('Content-Disposition', $disposition);

        return $response;
    }
    
      public function showDeleteForm($id)
    {
        $contact = Contact::findOrFail($id);
        return view('delete', compact('contact')); 
    }

    public function destroy($id)
    {
        try {
            $contact = Contact::findOrFail($id);
            $contact->delete();
            return redirect()->route('admin.index')->with('success', '削除が完了しました。');
        } catch (\Exception $e) {
            return redirect()->route('admin.index')->with('error', 'データが見つからないか、削除に失敗しました。');
        }
    }
}