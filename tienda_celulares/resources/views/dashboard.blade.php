@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1 class="mb-5 text-center">Panel de Administración</h1>

    <div class="row justify-content-center g-4">
        <!-- Celulares -->
        <div class="col-md-4">
            <a href="{{ route('celulares.index') }}" class="text-decoration-none">
                <div class="card text-center shadow" style="background: linear-gradient(135deg, #4e73df, #1cc88a); color:white;">
                    <div class="card-body py-5">
                        <h2 class="card-title mb-3">Celulares</h2>
                        <p class="card-text">Ver, agregar, editar y eliminar celulares</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Categorías -->
        <div class="col-md-4">
            <a href="{{ route('categorias.index') }}" class="text-decoration-none">
                <div class="card text-center shadow" style="background: linear-gradient(135deg, #f6c23e, #e74a3b); color:white;">
                    <div class="card-body py-5">
                        <h2 class="card-title mb-3">Categorías</h2>
                        <p class="card-text">Ver, agregar, editar y eliminar categorías</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection