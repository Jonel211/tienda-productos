@extends('layouts.app')

@section('title', 'Catálogo Premium - Elite Shop')

@section('content')
<div class="page-header text-center animate-fade">
    <h1><i class="bi bi-shop-window"></i> Catálogo Exclusivo</h1>
    <p class="lead mb-4">Descubre nuestra selección de productos premium</p>
    <a href="{{ route('productos.create') }}" class="btn btn-gradient-primary btn-lg">
        <i class="bi bi-plus-circle me-2"></i>Agregar Nuevo Producto
    </a>
</div>

@if($productos->count() > 0)
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 animate-fade">
        @foreach($productos as $producto)
            <div class="col">
                <div class="card product-card h-100">
                    <div class="product-img-wrapper">
                        @if($producto->imagen)
                            <img src="{{ asset('storage/' . $producto->imagen) }}" 
                                 class="product-img" 
                                 alt="{{ $producto->nombre }}">
                        @else
                            <div class="img-placeholder">
                                <i class="bi bi-image" style="font-size: 5rem; opacity: 0.5;"></i>
                            </div>
                        @endif
                        <span class="product-badge">
                            <i class="bi bi-box"></i> {{ $producto->stock }} disponibles
                        </span>
                    </div>
                    <div class="card-body">
                        <h5 class="product-title">{{ $producto->nombre }}</h5>
                        <p class="product-description">
                            {{ Str::limit($producto->descripcion, 85) }}
                        </p>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="price-tag">${{ number_format($producto->precio, 2) }}</span>
                        </div>
                        <div class="btn-group-custom">
                            <a href="{{ route('productos.show', $producto) }}" 
                               class="btn btn-outline-custom">
                                <i class="bi bi-eye"></i> Ver
                            </a>
                            <a href="{{ route('productos.edit', $producto) }}" 
                               class="btn btn-gradient-success">
                                <i class="bi bi-pencil"></i> Editar
                            </a>
                        </div>
                        <form action="{{ route('productos.destroy', $producto) }}" 
                              method="POST" 
                              onsubmit="return confirm('¿Eliminar este producto?')"
                              class="mt-2">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-gradient-danger w-100">
                                <i class="bi bi-trash"></i> Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-5 d-flex justify-content-center">
        {{ $productos->links() }}
    </div>
@else
    <div class="text-center py-5 animate-fade">
        <div class="mb-4">
            <i class="bi bi-inbox" style="font-size: 5rem; color: #cbd5e0;"></i>
        </div>
        <h3 class="text-muted">No hay productos todavía</h3>
        <p class="text-muted mb-4">Comienza agregando tu primer producto al catálogo</p>
        <a href="{{ route('productos.create') }}" class="btn btn-gradient-primary btn-lg">
            <i class="bi bi-plus-circle me-2"></i>Crear Primer Producto
        </a>
    </div>
@endif
@endsection
