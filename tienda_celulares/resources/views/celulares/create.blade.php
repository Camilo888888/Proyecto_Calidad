@extends('layouts.app')

@section('content')
<h1>Crear Celular</h1>
<form action="{{ route('celulares.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3"><label>Nombre</label><input name="nombre" class="form-control" value="{{ old('nombre') }}">@error('nombre')<small class="text-danger">{{ $message }}</small>@enderror</div>
    <div class="mb-3"><label>Marca</label><input name="marca" class="form-control" value="{{ old('marca') }}"></div>
    <div class="mb-3"><label>Precio</label><input type="number" step="0.01" name="precio" class="form-control" value="{{ old('precio') }}"></div>
    <div class="mb-3">
        <label>Categoría</label>
        <select name="categoria_id" class="form-control">
            <option value="">-- Sin categoría --</option>
            @foreach($categorias as $cat)
                <option value="{{ $cat->id }}" @selected(old('categoria_id')==$cat->id)>{{ $cat->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3"><label>Descripción</label><textarea name="descripcion" class="form-control">{{ old('descripcion') }}</textarea></div>
    <div class="mb-3"><label>Imagen</label><input type="file" name="imagen" class="form-control"></div>
    <button class="btn btn-primary">Guardar</button>
</form>
@endsection
