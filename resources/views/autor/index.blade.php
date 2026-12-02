@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Autores</h1>
        <a href="{{ route('autor.create') }}" class="btn btn-primary">Nuevo autor</a>
    </div>

    @if ($autores->isEmpty())
        <div class="alert alert-info">Todavía no hay autores registrados.</div>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Apellidos</th>
                        <th>Nombre</th>
                        <th>Nacionalidad</th>
                        <th>Fecha de nacimiento</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($autores as $autor)
                        <tr>
                            <td>{{ $autor->apellidos }}</td>
                            <td>{{ $autor->nombre }}</td>
                            <td>{{ $autor->nacionalidad ?? '—' }}</td>
                            <td>{{ $autor->fecha_nacimiento ? \Carbon\Carbon::parse($autor->fecha_nacimiento)->format('d/m/Y') : '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection