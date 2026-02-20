<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{

//Retornar todos os usuarios
public function index(User $user){
    $usuarios = $user->get();
    return view('welcome', ['usuarios' => $usuarios]);
}
//Retorna um usuário buscado pelo id
public function show(string $id){}

//Inseri no banco os dados do usuario
public function store(User $user){}

//Atualiza no banco os dados do usuario
public function update(User $user, string $id){}

//Deleta o usuario pelo o id
public function destroy(string $id){
    User::destroy($id);
    return redirect('usuarios');
}

}
