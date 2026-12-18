<?php

namespace App\Http\Middleware;

use App\Models\AdminActivityLog;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogAdminActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (
            $request->user()?->role === 'admin'
            && in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)
            && $response->getStatusCode() < 400
            && ! $request->session()->has('errors')
        ) {
            $route = $request->route();
            $subject = collect($route?->parameters() ?? [])
                ->first(fn ($parameter) => $parameter instanceof Model);

            AdminActivityLog::create([
                'user_id' => $request->user()->id,
                'action' => $route?->getName() ?? 'admin.action',
                'method' => $request->method(),
                'subject_type' => $subject ? class_basename($subject) : null,
                'subject_id' => $subject?->getKey(),
                'status_code' => $response->getStatusCode(),
            ]);
        }

        return $response;
    }
}
