@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card p-4">
        <h4>Editar categoría</h4>

        <form action="{{ route('categorias.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-8">
                    <input type="text" name="name" value="{{ $category->name }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <button class="btn btn-primary">Guardar</button>
                    <a href="{{ route('categorias.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
