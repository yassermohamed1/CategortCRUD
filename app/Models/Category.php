<?php

namespace App\Models;

use App\Rules\Filter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;
// use App\Rules\filter;

class Category extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['name', 'slug', 'description', 'parent_id'];



    /**
     * Get the products for the category.
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // الأب (Parent)
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // الأبناء (Children)
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }
    public static function rules($id = 0)
    {
        return [
            "name" => [
                'required',

                'string',
                'min:3',
                'max:255',
                Rule::unique('categories', 'name')->ignore($id),
                new Filter(['isco', 'php', 'laravel']),

            ],
            "parent_id" => [
                'nullable',
                'int',
                'exists:categories,id',
            ],
            'description' => [
                'nullable',
                'string',
                'min:10',
                'max:1000',
            ],

        ];
    }
}
