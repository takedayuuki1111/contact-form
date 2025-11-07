<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Contact;
use App\Http\Requests\ContactRequest;

class ContactController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('input', compact('categories')); 
    }

    public function confirm(ContactRequest $request)
    {
        $inputs = $request->validated();
        
        $inputs['tel'] = $inputs['tel1'] . $inputs['tel2'] . $inputs['tel3'];

        $category = Category::find($inputs['category_id']);
        $category_name = $category ? $category->content : ''; 

        return view('contact.confirm', compact('inputs', 'category_name'));
    }

    public function store(Request $request)
    {
        if ($request->has('back')) {     
            return redirect()->route('contact.index')->withInput($request->only([
                'first_name', 'last_name', 'gender', 'email', 
                'tel1', 'tel2', 'tel3', 
                'address', 'building', 'category_id', 'detail'
            ]));
        }

        Contact::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'gender' => $request->gender,
            'email' => $request->email,
            
            'tel' => $request->tel1 . $request->tel2 . $request->tel3,
            
            'address' => $request->address,
            'building' => $request->building, 
            'category_id' => $request->category_id,
            'detail' => $request->detail,
        ]);

        return redirect()->route('contact.thanks');
    }
}