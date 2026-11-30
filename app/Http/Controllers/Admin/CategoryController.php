<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\ServiceCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => ServiceCategory::query()->with('parent')->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.create', [
            'parents' => ServiceCategory::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        ServiceCategory::query()->create($request->validated());

        return redirect()->route('admin.categories.index')
            ->with('success', 'La catégorie a été créée.');
    }

    public function edit(ServiceCategory $category): View
    {
        return view('admin.categories.edit', [
            'category' => $category,
            'parents' => ServiceCategory::query()->whereKeyNot($category->id)->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateCategoryRequest $request, ServiceCategory $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()->route('admin.categories.index')
            ->with('success', 'La catégorie a été mise à jour.');
    }

    public function destroy(ServiceCategory $category): RedirectResponse
    {
        if ($category->services()->exists() || $category->children()->exists()) {
            return back()->withErrors(['category' => 'Cette catégorie est utilisée et ne peut pas être supprimée.']);
        }

        $category->delete();

        return back()->with('success', 'La catégorie a été supprimée.');
    }
}
