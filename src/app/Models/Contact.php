<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request; 

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'gender',
        'email',
        'tel',
        'address',
        'building',
        'category_id',
        'detail',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function scopeSearch($query, Request $request)
    {
        $keyword = $request->input('keyword');
        $category_id = $request->input('category_id');
        $gender = $request->input('gender');
        $date = $request->input('date');

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('first_name', 'like', "%{$keyword}%")
                    ->orWhere('last_name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        if ($category_id) {
            $query->where('category_id', $category_id);
        }

        if ($gender) {
            $query->where('gender', $gender);
        }

        if ($date) {
            $query->whereDate('created_at', $date);
        }

        return $query;
    }
}