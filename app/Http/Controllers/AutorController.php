<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class AutorController extends Controller
{
    public function index(): View
    {
        $autores = Autor::orderBy('apellidos')->orderBy('nombre')->get();

        return view('autor.index', compact('autores'));
    }

    public function create(): View
    {
        return view('autor.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'apellidos' => [
                'required',
                'string',
                'max:150',
                Rule::unique('autors')->where(function ($query) use ($request) {
                    return $query->where('nombre', $request->nombre);
                }),
            ],
            'nacionalidad' => ['nullable', 'string', 'max:60'],
            'fecha_nacimiento' => ['nullable', 'date', 'before:today'],
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 100 caracteres.',
            'apellidos.required' => 'Los apellidos son obligatorios.',
            'apellidos.max' => 'Los apellidos no pueden superar los 150 caracteres.',
            'apellidos.unique' => 'Ya existe un autor con ese mismo nombre y apellidos.',
            'nacionalidad.max' => 'La nacionalidad no puede superar los 60 caracteres.',
            'fecha_nacimiento.date' => 'La fecha de nacimiento debe ser una fecha válida.',
            'fecha_nacimiento.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
        ]);

        try {
            Autor::create($validated);

            return redirect()->route('autor.index')
                ->with('success', 'Autor registrado correctamente.');
        } catch (QueryException $e) {
            return back()->withInput()
                ->with('error', 'Error de base de datos al guardar el autor.');
        } catch (Throwable $e) {
            return back()->withInput()
                ->with('error', 'Ha ocurrido un error inesperado al guardar el autor.');
        }
    }
}