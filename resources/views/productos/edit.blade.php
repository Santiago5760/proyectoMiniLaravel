@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card p-4">
        <h4>Editar carro</h4>

        <form action="/productos/{{ $product->id }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="marca" value="{{ $product->marca }}" class="form-control" placeholder="Marca" required>
                </div>

                <div class="col-md-3">
                    <input type="text" name="modelo" value="{{ $product->modelo }}" class="form-control" placeholder="Modelo" required>
                </div>

                <div class="col-md-2">
                    <input type="number" name="anio" value="{{ $product->anio }}" class="form-control" placeholder="Año" required>
                </div>

                <div class="col-md-2">
                    <input type="number" step="0.01" name="precio" value="{{ $product->precio }}" class="form-control" placeholder="Precio" required>
                </div>

                <div class="col-md-2">
                    <select name="category_id" class="form-control" required>
                        <option value="">Seleccionar categoría</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-primary">Guardar</button>
                    <a href="/productos" class="btn btn-secondary">Cancelar</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
