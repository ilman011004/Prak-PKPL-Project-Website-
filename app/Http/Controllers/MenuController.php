<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Program;

class MenuController extends Controller
{
    public function index()
    {
        $categories = Category::with('programs')->get(); // relasi kategori -> program
        return view('menu.index', compact('categories'));
    }
}
