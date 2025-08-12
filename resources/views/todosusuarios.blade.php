@extends('layouts.principal')

@section('title','AULA')

@section('content')

<div class="container">
    <h1> Tabela de Usuários </h1>
    <table class="table  table-striped table-dark table-hover">
        <thead>
          <tr>
            <th scope="col">id</th>
            <th scope="col">nome</th>
            <th scope="col">email</th>
            <th scope="col">senha</th>
          </tr>
        </thead>
        <?php foreach ($usuarios as $u) {?>
        <tbody>
          <tr>
            <th scope="row"><?php echo($u->id); ?></th>
            <td><?php echo($u->name); ?></td>
            <td><?php echo($u->email); ?></td>
            <td><?php echo($u->password); ?></td>
          </tr>
        </tbody>
        <?php } ?>
      </table>
    

</div>






@endsection
