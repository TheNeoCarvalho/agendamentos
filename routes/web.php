<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
   $usuarios = DB::table('users')->get();
    return view('welcome', ['usuarios' => $usuarios]);
})->middleware('auth');

Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios')->middleware('auth');

Route::get('/cadastro', function(){
    return view('cadastro', ['usuario' => null]);
})->name('cadastro')->middleware('auth');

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
})->middleware('auth');

Route::delete('/usuarios/{id}', [UserController::class, 'destroy'])->name('delete')->middleware('auth');

Route::get('/atualiza/{id}', function($id){
    $usuario = DB::table('users')->where('id', $id)->first();
    return view('cadastro', ['usuario' => $usuario]);
})->middleware('auth');

Route::put('/atualiza/{id}', function(Request $request, $id){
    $nome = $request->input('nome');
    $email = $request->input('email');
    $senha = $request->input('senha');

    if(!$request->input('senha')){
        DB::table('users')->where('id', $id)->update([
            'name' => $nome,
            'email' => $email
        ]);
        return redirect('usuarios');
    }


    DB::table('users')->where('id', $id)->update([
        'name' => $nome,
        'email' => $email,
        'password' => bcrypt($senha)
    ]);
     return redirect('usuarios');
})->middleware('auth');

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
