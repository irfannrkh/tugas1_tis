<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TestController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/test', [TestController::class, 'index']);


// LIST
Route::get('/mahasiswa', function () {
    return response()->json([
        "data" => [
            ["id" => 1, "nama" => "Budi"],
            ["id" => 2, "nama" => "Siti"]
        ]
    ]);
});

// SHOW
Route::get('/mahasiswa/{id}', function ($id) {
    return response()->json([
        "id" => $id,
        "nama" => "Mahasiswa ".$id
    ]);
});

Route::post('/mahasiswa', function (Request $request) {

    $request->validate([
        'nama' => 'required|min:3'
    ]);

    return response()->json([
        "message" => "Data berhasil ditambahkan",
        "data" => $request->all()
    ]);
});

Route::put('/mahasiswa/{id}', function (Request $request, $id) {

    $request->validate([
        'nama' => 'required|min:3'
    ]);

    return response()->json([
        "message" => "Data berhasil diupdate",
        "id" => $id,
        "data" => $request->all()
    ]);
});

// DELETE
Route::delete('/mahasiswa/{id}', function ($id) {
    return response()->json([
        "message" => "Data berhasil dihapus",
        "id" => $id
    ]);
});