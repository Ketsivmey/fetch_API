<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable=[
              'name',
              'price',
              'qty',
               'category',
              'image',
              'isInStock'
    ];
    // នៅក្នុង app/Models/Product.php
// ...

protected $casts = [
    'image' => 'array', // នេះនឹងប្រាប់ Laravel ឲ្យ json_encode/json_decode ដោយស្វ័យប្រវត្តិ
];
  public function setImageAttribute($value)
    {
        $this->attributes['image'] = json_encode($value, JSON_UNESCAPED_SLASHES);
    }
}
