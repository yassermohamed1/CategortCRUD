<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class Product extends Model
{
  use HasFactory;

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = ['name', 'slug', 'description', 'price', 'category_id', 'quantity', 'image', 'active'];
  public function category()
  {
    return $this->belongsTo(Category::class, 'category_id');
  }


  public static function rules($id = 0)
  {
    return [
      "name" => [
        'required',
        'string',
        'min:3',
        'max:255',
        Rule::unique('products', 'name')->ignore($id),
      ],

      "category_id" => [
        'nullable',
        'integer',
        'exists:categories,id',
      ],

      "price" => [
        'required',
        'numeric',
        'min:0',
      ],

      "quantity" => [
        'required',
        'integer',
        'min:0',
      ],

      "image" => [
        'nullable',
        'image',
        'max:10240', // 10MB
        'dimensions:min_width=100,min_height=100',
      ],

      "active" => [
        'boolean',
      ],
    ];
  }
}
