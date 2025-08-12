<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    //



    public function todos(Request $request){

        $usuarios = User::orderBy('id','asc')->get()->all();

        return view('todosusuarios')->with('usuarios',$usuarios);
    }
}
