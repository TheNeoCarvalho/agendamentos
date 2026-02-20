<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
   $usuarios = DB::table('users')->get();
    return view('welcome', ['usuarios' => $usuarios]);
});

Route::get('/usuarios', [UserController::class, 'index']);

Route::get('/cadastro', function(){
    return view('cadastro', ['usuario' => null]);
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

Route::delete('/usuarios/{id}', [UserController::class, 'destroy'])->name('delete');

Route::get('/atualiza/{id}', function($id){
    $usuario = DB::table('users')->where('id', $id)->first();
    return view('cadastro', ['usuario' => $usuario]);
});

Route::put('/atualiza/{id}', function(Request $request, $id){
    $nome = $request->input('nome');
    $email = $request->input('email');
    $senha = $request->input('senha');
    DB::table('users')->where('id', $id)->update([
        'name' => $nome,
        'email' => $email,
        'password' => bcrypt($senha)
    ]);
     return redirect('usuarios');
});
