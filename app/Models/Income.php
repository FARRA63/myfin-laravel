<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    //untuk keamanan data
    // $fillable Menentukan kolom mana saja yang boleh diisi melalui request
    //Contoh: Income::create($request->all())

    protected $fillable = [
        'user_id',
        'category_id',
        'amount',
        'description',
        'date'
    ];

    // relasi ke category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}

