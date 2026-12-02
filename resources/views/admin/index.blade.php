@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Panel de Administración</h1>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-primary h-100">
                <div class="card-body">
                    <h5 class="card-title">Autores registrados</h5>
                    <p class="display-4 fw-bold text-primary">{{ $totalAutores }}</p>
                    <a href="{{ route('autor.index') }}" class="btn btn-outline-primary me-2">Ver listado</a>
                    <a href="{{ route('autor.create') }}" class="btn btn-primary">Nuevo autor</a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-success h-100">
                <div class="card-body">
                    <h5 class="card-title">Libros registrados</h5>
                    <p class="display-4 fw-bold text-success">{{ $totalLibros }}</p>
                    <a href="{{ route('libro.index') }}" class="btn btn-outline-success me-2">Ver listado</a>
                    <a href="{{ route('libro.create') }}" class="btn btn-success">Nuevo libro</a>
                </div>
            </div>
        </div>
    </div>
@endsection