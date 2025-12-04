@extends('layouts.app')

@section('content')
<h1>Crear Categoría</h1>
<form action="{{ route('categorias.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nombre</label>
        <input name="nombre" class="form-control" value="{{ old('nombre') }}">
        @error('nombre')<small class="text-danger">{{ $message }}</small>@enderror
    </div>
    <div class="mb-3">
        <label>Descripción</label>
        <textarea name="descripcion" class="form-control">{{ old('descripcion') }}</textarea>
    </div>
    <button class="btn btn-primary">Guardar</button>
</form>
@endsection
