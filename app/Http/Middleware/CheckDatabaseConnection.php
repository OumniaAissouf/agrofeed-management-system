<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class CheckDatabaseConnection
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        try {
            // Tester la connexion
            DB::connection()->getPdo();
        } catch (\Exception $e) {
            // Si la connexion échoue, retourner une erreur
            return response()->view('errors.database', [], 503);
        }

        return $next($request);
    }
}
