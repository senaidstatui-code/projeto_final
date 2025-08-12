@extends('layouts.principal')

@section('title','AULA')

@section('content')

<h2>Aula 16/09/204</h2>


<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
    VER MODAL
  </button>


  
<button type="button" class="btn btn-dark" onclick="mensagem()">
    VER  ALERTA DO SWEET ALERT
  </button>



  
  <div class="row ">
    <div class="col-lg-6 col-md-6 col-sm-12 m-2">
        <input class="form-control form-control-sm"id="cep" name="cep" type="text" maxlength="9"   onkeyup="handleZipCode(event)">
    </div>

</div>




  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          ...
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary">Save changes</button>
        </div>
      </div>
    </div>
  </div>


@endsection