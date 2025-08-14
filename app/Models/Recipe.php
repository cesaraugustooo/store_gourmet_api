<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
/**
 * Class Recipe
 *
 * @property $id
 * @property $title
 * @property $instructions
 * @property $descriptions
 * @property $prep_time
 * @property $user_id
 * @property $created_at
 * @property $updated_at
 *
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Recipe extends Model
{
    public $table = 'recipes';
    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['title', 'instructions', 'descriptions', 'prep_time', 'user_id'];

    public function ingredients(){
        return $this->belongsToMany(Ingredient::class,'ingredient_recipe');
    }

    public function categorys(){
        return $this->belongsToMany(Category::class,'category_recipe');
    }

    public function user(){
        return $this->belongsTo(User::class,'user_id');
    }
}



