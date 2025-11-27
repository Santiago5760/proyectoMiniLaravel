<h1>Gestión de Productos</h1>

<form action="/productos" method="POST">
    @csrf
    <input type="text" name="nombre" placeholder="Nombre" required>
    <input type="number" name="precio" placeholder="Precio" required>
    <input type="number" name="cantidad" placeholder="Cantidad" required>
    <button type="submit">Agregar</button>
</form>

<hr>

<ul>
@foreach($productos as $p)
    <li>
        {{ $p->nombre }} - ${{ $p->precio }} ({{ $p->cantidad }} unidades)
        <form action="/productos/{{ $p->id }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Eliminar</button>
        </form>
    </li>
@endforeach
</ul>
