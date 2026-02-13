<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome',['usuarios' => '']);
});

Route::get('/usuarios', function(){
    $usuarios = DB::table('users')->get();
    return view('welcome', ['usuarios' => $usuarios]);
});

Route::get('/cadastro', function(){
    return view('cadastro');
})->name('cadastro');

Route::post('/cadastro', function(Request $request){
    $nome = $request->input('nome');
    $email = $request->input('email');
    $senha = $request->input('senha');
    DB::table('users')->insert([
        'name' => $nome,
        'email' => $email,
        'password' => bcrypt($senha)
    ]);
    return redirect('usuarios');
});

Route::delete('/usuarios/{id}', function($id){
   DB::table('users')->where('id', '=', $id)->delete();
   return redirect('usuarios');
})->name('delete');

