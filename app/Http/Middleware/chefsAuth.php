<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class chefsAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        if(auth()->user()->role == 'chef' and auth()->user()->is_verified == true){
                    return $next($request);
        }
        return response()->json(['message'=>'Unauthorized | Voce não é um chefe aprovado']);
    }
}
