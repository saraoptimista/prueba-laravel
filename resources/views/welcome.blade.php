<!DOCTYPE html>
<html>
@extends('layouts.app')

@section('content')
<h2>Bienvenido a RetroTech Store</h2>
<p>Gestión de artículos informáticos al estilo 80s 🚀</p>
@endsection
@foreach($products as $product)
<tr>
    <td>{{ $product->id }}</td>
    <td>{{ $product->description }}</td>
    <td>{{ $product->stock }}</td>
    <td>{{ $product->category->name }}</td>
</tr>
@endforeach

</html>
