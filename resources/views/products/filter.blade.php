<!-- resources/views/products/filter.blade.php -->

@extends('layouts.app')

@section('content')
<h1>Productos filtrados</h1>

<form action="{{ route('products.filter') }}" method="GET">
    <label>Filtrar por categoría:</label>
    <select name="category_id">
        <option value="">--Seleccionar--</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select>
    <button type="submit">Filtrar</button>
</form>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Categoría</th>
        </tr>
    </thead>
    <tbody>
        @forelse($products as $product)
        <tr>
            <td>{{ $product->id }}</td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->category->name ?? 'Sin categoría' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="3">No hay productos para esta categoría</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
