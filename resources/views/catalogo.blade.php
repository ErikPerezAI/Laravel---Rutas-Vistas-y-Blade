@extends('layouts.app')

@section('titulo', 'Catalogo')

@section('contenido')

<h1>Catalogo de Insumos</h1>

@forelse($insumos as $insumo)

    <p>
        {{ $loop->iteration }} -
        {{ $insumo['nombre'] }} -
        ${{ $insumo['precio'] }}
    </p>

@empty

    <p>No hay insumos cargados en el sistema</p>

@endforelse

@endsection