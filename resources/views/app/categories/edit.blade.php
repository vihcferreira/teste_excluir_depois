@extends('app.layouts.template')

@section('title', 'Editar Categoria')

@section('content')
    @component('app.components.form-category-edit', ['category' => $category])
    @endcomponent
@endsection
