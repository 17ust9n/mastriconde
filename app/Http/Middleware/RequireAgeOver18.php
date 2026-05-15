<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Shoe;

class RequireAgeOver18
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $shoe = $request->route('shoe');
        if($shoe->rating_fk == 4 && !$request->session()->has('age-verified')){
            return to_route('shoes.age-verification.show', ['id' => $shoe->shoe_id]);
        }
        return $next($request);
    }}
