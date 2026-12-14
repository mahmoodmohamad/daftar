<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::ownedBy(auth()->user())
            ->withCount(['expenses', 'notes'])
            ->ordered()
            ->get();

        return view('categories.index', [
            'categories' => $categories,
            'colors' => Category::COLORS,
        ]);
    }

    public function create(): View
    {
        return view('categories.create', [
            'category' => new Category(['color' => '#0f766e']),
            'colors' => Category::COLORS,
        ]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['name']);

        Category::create($data);

        return redirect()->route('categories.index')->with('status', 'تم إضافة التصنيف.');
    }

    public function edit(Category $category): View
    {
        $this->authorize('update', $category);

        return view('categories.edit', [
            'category' => $category,
            'colors' => Category::COLORS,
        ]);
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $this->authorize('update', $category);
        $category->update($request->validated());

        return redirect()->route('categories.index')->with('status', 'تم تحديث التصنيف.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $this->authorize('delete', $category);
        $category->delete();

        return redirect()->route('categories.index')->with('status', 'تم حذف التصنيف. العناصر المرتبطة بيه فضلت موجودة من غير تصنيف.');
    }

    /** Arabic names do not transliterate cleanly, so fall back to a short hash. */
    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'category-'.Str::lower(Str::random(6));
        $slug = $base;
        $suffix = 1;

        while (Category::ownedBy(auth()->user())->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
