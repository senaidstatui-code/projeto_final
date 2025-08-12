@extends('layouts.principal')

@section('title','Formulario Autor')

@section('content')

<div class="col-lg-12 col-md-12 col-sm-12  d-flex justify-content-center">

    <form action="{{route('formulario_autor_salva')}}" method="POST" class="col-lg-8 col-md-8 col-sm-12" style="background-color:transparent;">
        @csrf
    <div class="col-lg-10 col-md-10 col-sm-12 m-2">
        <input class="form-control form-control-sm" name="nome" id="nome" type="text" placeholder="Digite o Nome" aria-label="Nome">
    </div>

    <div class="form-floating col-lg-10 col-md-10 col-sm-12 m-2">
        <textarea class="form-control" placeholder="Escreva a Biografia do Autor" name="biografia" id="floatingTextarea2" style="height: 100px"></textarea>
        <label for="floatingTextarea2">Biografia</label>
    </div>

    <div class="row ">
        <div class="col-lg-3 col-md-3 col-sm-12 m-2">
            <input class="form-control form-control-sm"id="nascimento" name="nascimento" type="date"  aria-label="Nascimento">
        </div>
       
        <div class="col-lg-3 col-md-3 col-sm-12 m-2">
            <input class="form-control form-control-sm" id="obito" name="obito" type="date"  aria-label="Obito">
        </div>
    </div>

    <div class="col-lg-3 col-md-3 col-sm-12 m-2">
        <button type="submit" class="btn btn-sm btn-primary">Salvar</button>
    </div>


   
    </form>
</div>


@endsection
