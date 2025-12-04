@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold text-primary">📱 Celulares</h1>
    <a href="{{ route('celulares.create') }}" class="btn btn-success">
        + Nuevo Celular
    </a>
</div>

<div class="row">
@foreach($celulares as $cel)
  <div class="col-md-4 mb-4">
    <div class="card shadow-sm border-0 rounded-4">

      @if($cel->imagen)
        <img src="{{ asset('storage/'.$cel->imagen) }}" 
             class="card-img-top rounded-top-4"
             style="height:220px;object-fit:cover;" alt="IMAGEN">
      @endif

      <div class="card-body">
        <h5 class="card-title fw-bold">{{ $cel->nombre }}</h5>

        <p class="card-text text-secondary">
            {{ $cel->marca }} • ${{ number_format($cel->precio,2) }}
        </p>

        <p class="card-text">
            <small class="text-muted">
                {{ $cel->categoria?->nombre ?? "Sin categoría" }}
            </small>
        </p>

        <a href="{{ route('celulares.edit', $cel) }}" 
           class="btn btn-warning btn-sm">
            Editar
        </a>

        <form action="{{ route('celulares.destroy', $cel) }}" 
              method="POST"
              class="d-inline"
              onsubmit="return confirm('¿Eliminar?')">
            @csrf 
            @method('DELETE')
            <button class="btn btn-danger btn-sm">Eliminar</button>
        </form>
      </div>

    </div>
  </div>
@endforeach
</div>
@endsection
