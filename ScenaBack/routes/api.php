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




## gestion connexion

Route::post("/register", [AuthController::class, "register"]);
Route::post("/login", [AuthController::class, "login"]);


## demande commande, envoie le type avec

Route::get( '/annonces', [AnnonceController::class, 'index']) ;
Route::get( '/annonces/{id}', [AnnonceController::class, 'show']) ;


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



    ## demande commande, envoie le type avec

    Route::post( '/annonces', [AnnonceController::class, 'store']) ;
    Route::put ( '/annonces/{id}' , [AnnonceController::class , 'update']) ;
    Route::delete ( '/annonces/{id}' , [AnnonceController::class , 'destroy']) ;

});

// Route::get( '/contenus', [ContenuController::class, 'index']) ;
// Route::get( '/contenus/{id}', [ContenuController::class, 'show']) ;
// Route::post( '/contenus', [ContenuController::class, 'store']) ;
// Route::put ( '/contenus/{id}' , [ContenuController::class , 'update']) ;
// Route::delete ( '/contenus/{id}' , [ContenuController::class , 'destroy']) ;
// Route::get( '/contenus/{id}/commentaires', [CommentaireController::class, 'index']) ;