<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DamageCategory;
use App\Models\InfrastructureCategory;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = InfrastructureCategory::with(['damageCategories' => fn ($q) => $q->orderBy('name')])
            ->withCount('damageCategories')->orderBy('name')->get();

        return view('admin.categories', compact('categories'));
    }

    public function storeInfrastructure(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:infrastructure_categories,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);
        InfrastructureCategory::create($data + ['is_active' => true]);

        return back()->with('success', 'Kategori infrastruktur ditambahkan.');
    }

    public function updateInfrastructure(Request $request, InfrastructureCategory $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:infrastructure_categories,name,'.$category->id],
            'description' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ]);
        $category->update($data);

        return back()->with('success', 'Kategori '.$category->name.' diperbarui.');
    }

    public function storeDamage(Request $request)
    {
        $data = $request->validate([
            'infrastructure_category_id' => ['required', 'exists:infrastructure_categories,id'],
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);
        DamageCategory::create($data + ['is_active' => true]);

        return back()->with('success', 'Jenis kerusakan ditambahkan.');
    }

    public function updateDamage(Request $request, DamageCategory $damage)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ]);
        $damage->update($data);

        return back()->with('success', 'Jenis kerusakan '.$damage->name.' diperbarui.');
    }
}
