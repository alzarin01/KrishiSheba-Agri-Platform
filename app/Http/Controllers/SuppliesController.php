<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supply;

class SuppliesController extends Controller
{
    public function index(Request $request)
    {
        $query = Supply::where('is_active', true);

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name_en', 'like', "%{$search}%")
                  ->orWhere('name_bn', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $supplies = $query->latest()->paginate(12)->withQueryString();

        return view('supplies.index', compact('supplies'));
    }

    public function show($id)
    {
        $supply = Supply::where('is_active', true)->findOrFail($id);
        $relatedSupplies = Supply::where('is_active', true)
            ->where('id', '!=', $supply->id)
            ->where('category', $supply->category)
            ->take(4)
            ->get();

        return view('supplies.show', compact('supply', 'relatedSupplies'));
    }
}
