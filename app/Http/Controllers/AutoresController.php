<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Autores;

class AutoresController extends Controller
{
    public function exibe_formulario(Request $request){

        $update = 0;
        return view("autores_formulario")->with('update',$update);

    }


    public function exibe_formulario_update(Request $request){

        $update = 1;
        return view("autores_formulario")->with('update',$update);

    }


    public function salvar_autor(Request $request){

        $model_Autor = new Autores();

        $model_Autor->nascimento = $request->input('nascimento');
        $model_Autor->biografia = $request->biografia;
        $model_Autor->nome = $request->nome;
        $model_Autor->obito = $request->obito;

        $model_Autor->save();

        return view('exibir_todos_autores');

            
       
    }

    public function exibe_autores(Request $request){
        $model_Autor = new Autores();

        $autores = $model_Autor->get();

        return view("mostra_autores")->with('autores',$autores);
    }

}
