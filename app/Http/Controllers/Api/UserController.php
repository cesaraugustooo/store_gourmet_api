<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redis;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function login(Request $request){
        $creds = [
            'email'=>$request->input('email'),
            'password'=>$request->input('password')
        ];

        if(Auth::attempt($creds)){
            return response()->json(['token'=>User::where('email',$creds['email'])->first()->createToken('api')->plainTextToken]);
        }else{
            return response()->json(['message'=>'Credenciais inmvalidas'],401);
        }
    }
    public function index(Request $request)
    {
        $users = User::paginate();

        return UserResource::collection($users);
    }
    public function approve(User $user){
        if(auth()->user()->role == 'admin'){
            $user->update([
                'is_verified' => true
            ]);
            return response()->json([$user]);
        }
        return response()->json(['message'=>'Unauthorized | Rota protegida para administradores'],401);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request): JsonResponse
    {
        $user = User::create(array_merge($request->validated(),['password'=>Hash::make($request->input('password'))]));

        return response()->json(new UserResource($user));
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user): JsonResponse
    {
        return response()->json(new UserResource($user));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user): JsonResponse
    {
        $user->update($request->validated());

        return response()->json(new UserResource($user));
    }

    /**
     * Delete the specified resource.
     */
    public function destroy(User $user): Response
    {
        $user->delete();

        return response()->noContent();
    }
}
