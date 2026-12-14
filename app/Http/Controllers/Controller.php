<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Collection;

abstract class Controller
{
    use AuthorizesRequests;

    /** @return Collection<int, Category> */
    protected function categories(): Collection
    {
        return Category::ownedBy(auth()->user())->ordered()->get();
    }
}
