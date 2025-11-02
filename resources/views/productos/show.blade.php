@extends('layouts.app')

@section('title', $producto->nombre)

@section('content')
<div class="row justify-content-center animate-fade">
    <div class="col-lg-10">
        <div class="card-premium">
            <div class="card-body p-0">
                <div class="row g-0">
                    <div class="col-md-6">
                        @if($producto->imagen)
                            <img src="{{ asset('storage/' . $producto->imagen) }}" 
                                 alt="{{ $producto->nombre }}" 
                                 class="img-fluid w-100" 
                                 style="height: 100%; object-fit: cover; border-radius: 20px 0 0 20px;">
                        @else
                            <div class="img-placeholder" style="height: 100%; min-height: 500px; border-radius: 20px 0 0 20px;">
                                <i class="bi bi-image" style="font-size: 8rem; opacity: 0.3;"></i>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-6 p-5">
                        <div class="mb-3">
                            <a href="{{ route('productos.index') }}" class="btn btn-sm btn-outline-custom">
                                <i class="bi bi-arrow-left"></i> Volver al catálogo
                            </a>
                        </div>

                        <h1 class="display-5 fw-bold mb-3" style="color: #2d3748;">
                            {{ $producto->nombre }}
                        </h1>

                        <div class="mb-4">
                            <span class="stock-badge">
                                <i class="bi bi-box-seam"></i> {{ $producto->stock }} unidades disponibles
                            </span>
                        </div>

                        <div class="mb-4">
                            <h2 class="price-tag mb-0" style="font-size: 3rem;">
                                ${{ number_format($producto->precio, 2) }}
                            </h2>
                        </div>

                        <div class="mb-4">
                            <h5 style="color: #4a5568;">Descripción del Producto</h5>
                            <p class="lead" style="color: #718096; line-height: 1.8;">
                                {{ $producto->descripcion }}
                            </p>
                        </div>

                        <div class="border rounded p-3 mb-4" style="background: rgba(102, 126, 234, 0.05);">
                            <div class="row text-center">
                                <div class="col-6 mb-3">
                                    <small class="text-muted d-block">Fecha de creación</small>
                                    <strong>{{ $producto->created_at->format('d/m/Y') }}</strong>
                                </div>
                                <div class="col-6 mb-3">
                                    <small class="text-muted d-block">Última actualización</small>
                                    <strong>{{ $producto->updated_at->format('d/m/Y') }}</strong>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-3">
                            <a href="{{ route('productos.edit', $producto) }}" 
                               class="btn btn-gradient-success btn-lg">
                                <i class="bi bi-pencil me-2"></i>Editar Producto
                            </a>
                            <form action="{{ route('productos.destroy', $producto) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('¿Estás seguro de que deseas eliminar este producto?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-gradient-danger btn-lg w-100">
                                    <i class="bi bi-trash me-2"></i>Eliminar Producto
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
