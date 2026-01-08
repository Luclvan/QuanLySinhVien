<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    protected $table = 'products';

    // Khai báo các cột được phép thêm/sửa dựa theo đề bài [cite: 15-19]
    protected $fillable = [
        'store_id','name','description','price',
    ];

    /**
     * Relationship: Một Book thuộc về một Member
     */
    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
