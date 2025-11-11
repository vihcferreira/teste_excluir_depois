@extends('app.layouts.template')

@section('title', 'Detalhes da Categoria')

@section('content')
    @component('app.components.form-category-show', ['category' => $category])
    @endcomponent
@endsection

