@extends('layouts.principal')

@section('title','Pagina nova')

@section('content')


<h1> PAGINA NOVA </h1>

<div class=" col-lg-1 col-sm-12 col-md-1">     
    <a type="button"  href="{{route('mudar')}}" class="btn btn-info btn-sm">Mudar de Pagina</a>
</div>
@endsection