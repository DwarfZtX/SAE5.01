<?php

use App\Http\Controllers\AnnonceController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get("/ping",function() {
    return response()->json(["message"=>"pong"]);
});



## demande user, envoie aussi les perms avec

Route::get ( "/users" , [ UserController::class , "index"]) ;
Route::get ( "/users/{id}" , [ UserController::class ,"show"]) ;
Route::post( '/users', [UserController::class, 'store']) ;
Route::put ( '/users/{id}' , [UserController::class , 'update']) ;
Route::delete ( '/users/{id}' , [UserController::class , 'destroy']) ;



## demande commande, envoie le type avec

Route::get( '/annonces', [AnnonceController::class, 'index']) ;
Route::get( '/annonces/{id}', [AnnonceController::class, 'show']) ;
Route::post( '/annonces', [AnnonceController::class, 'store']) ;
Route::put ( '/annonces/{id}' , [AnnonceController::class , 'update']) ;
Route::delete ( '/annonces/{id}' , [AnnonceController::class , 'destroy']) ;



## demande ticket
/*
Route::get( '/tickets', [TicketController::class, 'index']) ;
Route::get( '/tickets/{id}', [TicketController::class, 'show']) ;
Route::post( '/tickets', [TicketController::class, 'store']) ;
Route::put ( '/tickets/{id}' , [TicketController::class , 'update']) ;
Route::delete ( '/tickets/{id}' , [TicketController::class , 'destroy']) ;
*/

## gestion connexion

Route::post("/register", [AuthController::class, "register"]);
Route::post("/login", [AuthController::class, "login"]);


## si connecté, accès a plus de ressources ressources

Route::middleware("auth:sanctum")->group(function () {
    Route::get("/user", function (Request $request) {
        return $request->user();
    });
    Route::post("/logout", [AuthController::class, "logout"]);
    Route::get("/me",[AuthController::class, "getme"]);
    Route::put("/me/password",[AuthController::class, "changePassword"]);
    Route::get("/me/tokens",[AuthController::class, "getToken"]);
    Route::delete("/me/tokens/{id}",[AuthController::class, "deleteToken"]);

});

// Route::get( '/contenus', [ContenuController::class, 'index']) ;
// Route::get( '/contenus/{id}', [ContenuController::class, 'show']) ;
// Route::post( '/contenus', [ContenuController::class, 'store']) ;
// Route::put ( '/contenus/{id}' , [ContenuController::class , 'update']) ;
// Route::delete ( '/contenus/{id}' , [ContenuController::class , 'destroy']) ;
// Route::get( '/contenus/{id}/commentaires', [CommentaireController::class, 'index']) ;