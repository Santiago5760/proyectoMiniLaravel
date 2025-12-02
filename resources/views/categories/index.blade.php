@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">📁 Gestión de Categorías</h1>
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="btn btn-danger">Cerrar sesión</a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm p-4 mb-4">
        <h5 class="mb-3">Agregar categoría</h5>
        <form action="{{ route('categorias.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-8">
                    <input type="text" name="name" class="form-control" placeholder="Nombre de la categoría" required>
                </div>
                <div class="col-md-4">
                    <button class="btn btn-primary w-100">Agregar categoría</button>
                </div>
            </div>
        </form>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="mb-3">Listado de categorías</h5>
            <table class="table table-bordered">
                <thead class="table-dark"><tr><th>Nombre</th><th width="160">Acción</th></tr></thead>
                <tbody>
                    @foreach($categories as $cat)
                        <tr>
                            <td>{{ $cat->name }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('categorias.edit', $cat->id) }}" class="btn btn-sm btn-secondary">Editar</a>
                                    <form action="{{ route('categorias.destroy', $cat->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
