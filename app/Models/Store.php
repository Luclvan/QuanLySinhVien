<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    /** @use HasFactory<\Database\Factories\StoreFactory> */
    use HasFactory;
    protected $table = 'stores';

    // Khai báo các cột được phép thêm/sửa
    protected $fillable = [
        'name','address','phone',
    ];

    /**
     * Relationship: Một Member có nhiều Book
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
