<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\GlobalSearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GlobalSearchController extends Controller
{
    public function __invoke(Request $request, GlobalSearchService $search): View|JsonResponse
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'module' => ['nullable', Rule::in(array_merge(['all'], array_keys($search->modules())))],
            'category' => ['nullable', 'string', 'max:100'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        $filters['module'] = $filters['module'] ?? 'all';
        $hasSearchFilter = collect($filters)->except('module')->contains(fn ($value) => filled($value));
        $results = $hasSearchFilter ? $search->search($filters) : [];

        if ($request->is('api/*') || $request->expectsJson()) {
            return response()->json([
                'data' => $results,
                'meta' => [
                    'count' => count($results),
                    'filters' => $filters,
                ],
            ]);
        }

        return view('admin.search.index', [
            'filters' => $filters,
            'results' => $results,
            'modules' => $search->modules(),
        ]);
    }
}
