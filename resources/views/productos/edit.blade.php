@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
<div class="row justify-content-center animate-fade">
    <div class="col-md-8 col-lg-7">
        <div class="card-premium">
            <div class="card-header text-center">
                <h3 class="mb-0"><i class="bi bi-pencil-square"></i> Editar Producto</h3>
                <p class="mb-0 mt-2 opacity-75">Actualiza la información del producto</p>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('productos.update', $producto) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="nombre" class="form-label">
                            <i class="bi bi-tag"></i> Nombre del Producto *
                        </label>
                        <input type="text" 
                               class="form-control @error('nombre') is-invalid @enderror" 
                               id="nombre" 
                               name="nombre" 
                               value="{{ old('nombre', $producto->nombre) }}" 
                               required>
                        @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="descripcion" class="form-label">
                            <i class="bi bi-file-text"></i> Descripción *
                        </label>
                        <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                  id="descripcion" 
                                  name="descripcion" 
                                  rows="4" 
                                  required>{{ old('descripcion', $producto->descripcion) }}</textarea>
                        @error('descripcion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="precio" class="form-label">
                                <i class="bi bi-currency-dollar"></i> Precio *
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-white">S</span>
                                <input type="number" 
                                       class="form-control @error('precio') is-invalid @enderror" 
                                       id="precio" 
                                       name="precio" 
                                       step="0.01" 
                                       value="{{ old('precio', $producto->precio) }}" 
                                       required>
                                @error('precio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="stock" class="form-label">
                                <i class="bi bi-boxes"></i> Stock Disponible *
                            </label>
                            <input type="number" 
                                   class="form-control @error('stock') is-invalid @enderror" 
                                   id="stock" 
                                   name="stock" 
                                   value="{{ old('stock', $producto->stock) }}" 
                                   required>
                            @error('stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    @if($producto->imagen)
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="bi bi-image-fill"></i> Imagen Actual
                            </label>
                            <div class="text-center p-3 bg-light rounded">
                                <img src="{{ asset('storage/' . $producto->imagen) }}" 
                                     alt="{{ $producto->nombre }}" 
                                     class="img-fluid rounded shadow-sm" 
                                     style="max-height: 250px; object-fit: cover;">
                            </div>
                        </div>
                    @endif

                    <div class="mb-4">
                        <label for="imagen" class="form-label">
                            <i class="bi bi-cloud-upload"></i> 
                            {{ $producto->imagen ? 'Cambiar Imagen' : 'Subir Imagen' }}
                        </label>
                        <input type="file" 
                               class="form-control @error('imagen') is-invalid @enderror" 
                               id="imagen" 
                               name="imagen" 
                               accept="image/*">
                        <small class="text-muted">
                            <i class="bi bi-info-circle"></i> JPG, PNG o GIF (máx. 2MB)
                        </small>
                        @error('imagen')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="my-4">

                    <div class="d-grid gap-3 d-md-flex justify-content-md-end">
                        <a href="{{ route('productos.index') }}" class="btn btn-outline-custom px-4">
                            <i class="bi bi-x-circle me-2"></i>Cancelar
                        </a>
                        <button type="submit" class="btn btn-gradient-success px-5">
                            <i class="bi bi-check-circle me-2"></i>Actualizar Producto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
