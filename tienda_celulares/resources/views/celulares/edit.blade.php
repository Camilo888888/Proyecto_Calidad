@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Celular</h1>

    <form action="{{ route('celulares.update', $celular) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input id="nombre" name="nombre" type="text" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $celular->nombre) }}">
            @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="marca" class="form-label">Marca</label>
            <input id="marca" name="marca" type="text" class="form-control @error('marca') is-invalid @enderror" value="{{ old('marca', $celular->marca) }}">
            @error('marca') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="precio" class="form-label">Precio</label>
            <input id="precio" name="precio" type="number" step="0.01" class="form-control @error('precio') is-invalid @enderror" value="{{ old('precio', $celular->precio) }}">
            @error('precio') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="categoria_id" class="form-label">Categoría</label>
            <select id="categoria_id" name="categoria_id" class="form-select @error('categoria_id') is-invalid @enderror">
                <option value="">-- Sin categoría --</option>
                @foreach($categorias as $cat)
                    <option value="{{ $cat->id }}" @selected(old('categoria_id', $celular->categoria_id) == $cat->id)>{{ $cat->nombre }}</option>
                @endforeach
            </select>
            @error('categoria_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea id="descripcion" name="descripcion" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $celular->descripcion) }}</textarea>
            @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Imagen actual</label><br>
            @if($celular->imagen)
                <img src="{{ asset('storage/'.$celular->imagen) }}" alt="Imagen" style="max-width:200px; display:block; margin-bottom:10px;">
            @else
                <small class="text-muted">No hay imagen</small>
            @endif
        </div>

        <div class="mb-3">
            <label for="imagen" class="form-label">Cambiar imagen (opcional)</label>
            <input id="imagen" name="imagen" type="file" class="form-control @error('imagen') is-invalid @enderror">
            @error('imagen') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <small class="form-text text-muted">Máx 2MB. Si subes una nueva imagen, la anterior se eliminará.</small>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('celulares.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
