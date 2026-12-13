<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ProductKit;
use App\Models\SolutionPackage;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->with('productKits')->get();
        $kits = ProductKit::where('is_active', true)->with('category')->latest()->get();

        $solutionSectors = SolutionPackage::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy('sector');

        return view('home', compact('categories', 'kits', 'solutionSectors'));
    }
}
