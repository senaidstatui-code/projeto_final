@extends('layouts.principal')

@section('title','AULA')

@section('content')



<div class=" row d-flex justify-content-center m-4">
    <div class=" col-lg-3 col-sm-12 col-md-3">
        <input id="campo_1" class="form-control form-control-sm " type="number" placeholder="Primeiro Numero">
    </div>
    <div class=" col-lg-3 col-sm-12 col-md-3">
    <select id="op" class="form-select form-select-sm col-lg-3 col-sm-12 col-md-3">
        <option val="+" selected>+</option>
        <option val="-" >-</option>
        <option val="*" >*</option>
        <option val="/" >/</option>
      </select>
    </div>
      <div class=" col-lg-3 col-sm-12 col-md-3">
        <input id="campo_2" class="form-control form-control-sm col-lg-3 col-sm-12 col-md-3" type="number" placeholder="Segundo Numero">
    </div>
    <div class=" col-lg-1 col-sm-12 col-md-1">     
        <button type="button" id="botao" class="btn btn-info btn-sm">Calcular</button>
    </div>
    <div class=" col-lg-2 col-sm-12 col-md-2">
        <input class="form-control form-control-sm " id="campo_3" disabled type="text" placeholder="resultado">
    </div>

</div>


@endsection
