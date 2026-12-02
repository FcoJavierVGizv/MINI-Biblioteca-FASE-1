<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Libro;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class LibroController extends Controller
{
    public function index(): View
    {
        $libros = Libro::with('autor')->orderBy('titulo')->get();

        return view('libro.index', compact('libros'));
    }

    public function create(): View
    {
        $autores = Autor::orderBy('apellidos')->orderBy('nombre')->get();

        return view('libro.create', compact('autores'));
    }

    public function store(Request $request): RedirectResponse
    {
        $anioActual = date('Y');

        $validated = $request->validate([
            'autor_id' => ['required', 'exists:autors,id'],
            'titulo' => ['required', 'string', 'max:200'],
            'isbn' => ['required', 'string', 'regex:/^(\d{10}|\d{13})$/', 'unique:libros,isbn'],
            'anio_publicacion' => ['required', 'integer', 'min:1000', "max:{$anioActual}"],
            'paginas' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'sinopsis' => ['nullable', 'string', 'max:2000'],
        ], [
            'autor_id.required' => 'Debe seleccionar un autor.',
            'autor_id.exists' => 'El autor seleccionado no es válido.',
            'titulo.required' => 'El título es obligatorio.',
            'titulo.max' => 'El título no puede superar los 200 caracteres.',
            'isbn.required' => 'El ISBN es obligatorio.',
            'isbn.regex' => 'El ISBN debe contener exactamente 10 o 13 dígitos sin guiones.',
            'isbn.unique' => 'Ya existe un libro registrado con ese ISBN.',
            'anio_publicacion.required' => 'El año de publicación es obligatorio.',
            'anio_publicacion.integer' => 'El año de publicación debe ser un número entero.',
            'anio_publicacion.min' => 'El año de publicación debe ser igual o posterior a 1000.',
            'anio_publicacion.max' => "El año de publicación no puede ser posterior a {$anioActual}.",
            'paginas.integer' => 'El número de páginas debe ser un número entero.',
            'paginas.min' => 'El libro debe tener al menos 1 página.',
            'paginas.max' => 'El número de páginas excede el límite permitido.',
            'sinopsis.max' => 'La sinopsis no puede superar los 2000 caracteres.',
        ]);

        try {
            Libro::create($validated);

            return redirect()->route('libro.index')
                ->with('success', 'Libro registrado correctamente.');
        } catch (QueryException $e) {
            return back()->withInput()
                ->with('error', 'Error de base de datos al guardar el libro.');
        } catch (Throwable $e) {
            return back()->withInput()
                ->with('error', 'Ha ocurrido un error inesperado al guardar el libro.');
        }
    }
}