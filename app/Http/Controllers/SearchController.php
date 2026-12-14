<?php

namespace App\Http\Controllers;

use App\Services\GlobalSearchService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __invoke(Request $request, GlobalSearchService $search): View
    {
        $term = (string) $request->query('q', '');

        return view('search', [
            'term' => $term,
            'sections' => $search->search($request->user(), $term),
        ]);
    }
}
