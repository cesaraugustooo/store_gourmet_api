<?php

namespace App\Http\Controllers\Api;

use App\Models\Recipe;
use Illuminate\Http\Request;
use App\Http\Requests\RecipeRequest;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\RecipeResource;
use App\Models\Category;
use App\Models\Ingredient;

use function PHPUnit\Framework\returnSelf;

class RecipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->query('category')){
            $category = Category::where('name',$request->query('category'))->first();

            return $category->recipes;
        }

        if($request->query('prep_time_max')){
            return Recipe::where('prep_time','<=',$request->query('prep_time_max'))->paginate();
        }

        $recipes = Recipe::with(['ingredients', 'categorys', 'user'])->paginate();
        return $recipes;

    }
 public function index2(Request $request)
    {
        $recipes = Recipe::with(['ingredients','categorys', 'user'])->where('user_id',auth()->user()->id)->paginate();

        return RecipeResource::collection($recipes);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(RecipeRequest $request): JsonResponse
    {
        $recipe = Recipe::create(array_merge($request->validated(),['user_id'=>auth()->user()->id]));

        $categorys = $request->input('categorys');

        if($categorys){
            foreach($categorys as $category){
                $categoryy = Category::where('name',$category)->first();

                if(!$categoryy){
                return response()->json(['message'=>"Não foi possivel encontrar a categoria '{$category}'"],404);

                }

                $recipe->categorys()->attach($categoryy->id);
            }
        }

        $ingredients = $request->input('ingredients');

        foreach($ingredients as $key => $value){
            $ingredient = Ingredient::where('name',$key)->first();

            if(!$ingredient){
                return response()->json(['message'=>"Não foi possivel encontrar o ingrediente '{$key}'"],404);
            }

            $recipe->ingredients()->attach($ingredient->id,['quantity'=>$value]);
        }

        return response()->json([Recipe::with(['ingredients','categorys', 'user'])->find($recipe->id)],201);
       
    }

    /**
     * Display the specified resource.
     */
    public function show(Recipe $recipe): JsonResponse
    {
        return response()->json(Recipe::with(['ingredients','categorys', 'user'])->find($recipe->id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Recipe $recipe): JsonResponse
    {
        if(auth()->user()->id != $recipe->user_id){
            return response()->json(['message'=>'Voce não é o dono da receita']);
        }
        $recipe->update($request->validate([
            'title' => 'sometimes|string',
			'instructions' => 'sometimes|string',
			'descriptions' => 'sometimes|string',
			'prep_time' => 'sometimes|int'
        ]));

        if($request->input('ingredients')){
            foreach($request->input('ingredients') as $key => $value){
                $ingredient = Ingredient::where('name',$key)->first();

                if(!$ingredient){
                    return response()->json(['message'=>"Não foi possivel encontrar o ingrediente '{$key}'"],404);
                }

                $recipe->ingredients()->attach($ingredient->id,['quantity'=>$value]);
            }
        }


        return response()->json(Recipe::with(['ingredients'])->find($recipe->id));
    }

    /**
     * Delete the specified resource.
     */
    public function destroy(Recipe $recipe)
    {
        if(auth()->user()->id != $recipe->user_id){
            return response()->json(['message'=>'Voce não é o dono da receita']);
        }
        $recipe->delete();

        return response()->noContent();
    }
}
