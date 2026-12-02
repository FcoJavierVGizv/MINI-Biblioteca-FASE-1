@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Libros</h1>
        <a href="{{ route('libro.create') }}" class="btn btn-success">Nuevo libro</a>
    </div>

    @if ($libros->isEmpty())
        <div class="alert alert-info">Todavía no hay libros registrados.</div>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>ISBN</th>
                        <th>Año</th>
                        <th>Páginas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($libros as $libro)
                        <tr>
                            <td>{{ $libro->titulo }}</td>
                            <td>{{ $libro->autor->apellidos }}, {{ $libro->autor->nombre }}</td>
                            <td>{{ $libro->isbn }}</td>
                            <td>{{ $libro->anio_publicacion }}</td>
                            <td>{{ $libro->paginas ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection