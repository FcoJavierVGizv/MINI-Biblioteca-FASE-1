@extends('layouts.app')

@section('content')
    <div class="p-5 mb-4 bg-light rounded-3 border">
        <div class="container-fluid py-3">
            <h1 class="display-5 fw-bold">Biblioteca de Barrio</h1>
            <p class="col-md-8 fs-5">Bienvenido al sistema de gestión del catálogo. Inicia sesión como administrador para dar de alta autores y libros.</p>
            @guest
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Iniciar sesión</a>
            @else
                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('admin.index') }}" class="btn btn-primary btn-lg">Ir al panel de administración</a>
                @endif
            @endguest
        </div>
    </div>
@endsection