@extends('layouts.app')

@section('content')
<div class="container mt-5">

    {{-- Título --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">🚗 Gestión de Carros</h1>
        <a href="{{ route('logout') }}" 
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
           class="btn btn-danger">
            Cerrar sesión
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>
    </div>


    {{-- Alertas --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


    {{-- Formulario para agregar carro --}}
    <div class="card shadow-sm p-4 mb-4">
        <h5 class="mb-3">Agregar nuevo carro</h5>

        <form action="/productos" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="marca" class="form-control" placeholder="Marca" required>
                </div>

                <div class="col-md-3">
                    <input type="text" name="modelo" class="form-control" placeholder="Modelo" required>
                </div>

                <div class="col-md-2">
                    <input type="number" name="anio" class="form-control" placeholder="Año" required>
                </div>

                <div class="col-md-2">
                    <input type="number" step="0.01" name="precio" class="form-control" placeholder="Precio" required>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-primary w-100">Agregar</button>
                </div>
            </div>
        </form>
    </div>


    {{-- Tabla de carros --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="mb-3">Lista de carros registrados</h5>

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Año</th>
                        <th>Precio</th>
                        <th width="120">Acción</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($productos as $carro)
                        <tr>
                            <td>{{ $carro->marca }}</td>
                            <td>{{ $carro->modelo }}</td>
                            <td>{{ $carro->anio }}</td>
                            <td>${{ number_format($carro->precio, 2) }}</td>

                            <td>
                                <form action="/productos/{{ $carro->id }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm w-100">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>

</div>
@endsection
