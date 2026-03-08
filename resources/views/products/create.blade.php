<!-- resources/views/products/create.blade.php -->

@extends('layouts.app')

@section('content')
<h1>Crear producto</h1>

<form action="{{ route('products.store') }}" method="POST">
    @csrf
    <label>Nombre:</label>
    <input type="text" name="name">

    <label>Categoría:</label>
    <select name="category_id">
        @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select>

    <button type="submit">Guardar</button>
</form>
@endsection
