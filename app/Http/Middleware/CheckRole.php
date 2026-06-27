<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role)
    {
        if (session('role') !== $role) {
            return redirect()->back()
                ->with('error', 'ليس لديك صلاحية للوصول.');
        }
        return $next($request);
    }
}