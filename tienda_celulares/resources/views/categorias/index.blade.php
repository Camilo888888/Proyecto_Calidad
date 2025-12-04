@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Categorías</h1>
    <a href="{{ route('categorias.create') }}" class="btn btn-primary">Nueva categoría</a>
</div>

<table class="table">
    <thead><tr><th>Nombre</th><th>Descripción</th><th></th></tr></thead>
    <tbody>
    @foreach($categorias as $cat)
        <tr>
            <td>{{ $cat->nombre }}</td>
            <td>{{ $cat->descripcion }}</td>
            <td>
                <a href="{{ route('categorias.edit', $cat) }}" class="btn btn-sm btn-warning">Editar</a>
                <form action="{{ route('categorias.destroy', $cat) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Eliminar?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Eliminar</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

{{ $categorias->links() }}
@endsection
