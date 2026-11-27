<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * Vráti zoznam všetkých kategórií zoradený podľa názvu.
     */
    public function index()
    {
        return Category::orderBy('name')->get(['id', 'name']);
    }
}
