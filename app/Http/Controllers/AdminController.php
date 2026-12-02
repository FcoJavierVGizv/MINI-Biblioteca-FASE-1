<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Libro;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $totalAutores = Autor::count();
        $totalLibros = Libro::count();

        return view('admin.index', compact('totalAutores', 'totalLibros'));
    }
}