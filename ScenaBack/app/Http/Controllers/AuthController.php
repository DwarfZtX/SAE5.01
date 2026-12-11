<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    public function register(Request $request)
    {
        $donnees = $request->validate([
            "name" => "required|string|max:255",
            "email" => "required|email|unique:users,email",
            "password" => "required|string|min:8 ",
            "bio" => "nullable|string|max:1023",
            "numtel" => "nullable|string|regex:/^\+[1-9]\d{1,14}$/"
        ]);

        $role = "user";
        if(count(User::all()) == 0){
            $role = "moderateur";
        }

        $donnees_complete = array_merge(
            ["role"=>$role],
            $donnees,
        );

        $donnees_complete["password"] = Hash::make($donnees["password"]);

        /*$user = User::create([
            "name" => $donnees["name"],
            "email" => $donnees["email"],
            "password" => Hash::make($donnees["password"]),
            "bio" => $donnees["bio"],
            "numtel" => $donnees["numtel"],
            "role" => $role,
        ]);*/
        $user = User::create($donnees);
        $token = $user->createToken("api-token")->plainTextToken;
        return response()->json(["data " => $user, "token " => $token], 201);
    }


    public function login(Request $request)
    {
        $donnees = $request->validate([
            "email" => "required|email",
            "password" => "required|string",
        ]);
        $user = User::where("email", $donnees["email"])->first();
        if (! $user || ! Hash::check($donnees["password"], $user->password)) {
            return response()->json(["message" => "identifiants invalides."], 401);
        }
        $token = $user->createToken("api-token")->plainTextToken;
        return response()->json(["data" => $user, "token" => $token], 200);
    }


    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(["message" => "Deconnexion reussie."], 200);
    }


    public function getme(Request $request){
        return $request->user();
    }

    public function changePassword(Request $request) {   
        // charger la donnée mpd demandé

        $donnees = $request->validate([
            "mot_de_passe_actuel" => "required|string|min:8",
            "nouveau_mot_de_passe" => "required|string|min:8",
        ]);

        if (! Hash::check($donnees["mot_de_passe_actuel"], $request->user()->password)) {
            return response()->json(["message" => "Le mot de passe ne correspond pas"], 422);
        }
        $request->user()->update(["password"=>Hash::make($donnees["nouveau_mot_de_passe"])]);
        $request->user()->password = Hash::make($donnees["nouveau_mot_de_passe"]);
        return response()->json(["message" => "Le mot de passe a été changé"], 200);

    }

    public function getToken(Request $request) {
        // renvoie tout , n'est sensé renvoyé que l'id et le name
        return $request->user()->tokens;
    }

    public function deleteToken(Request $request, $id) {
        $request->user()->tokens()->where("id", $id)->first()->delete();

        return response()->json(["message" => "Token détruit"], 200);
    }

    public function modifiyUser(Request $request) {
        $donnees = $request->validate([
            "name" => "required|string|max:255",
            "email" => "required|email",
            "bio" => "nullable|string|max:1023",
            "numtel" => "nullable|string|regex:/^\+[1-9]\d{1,14}$/",
        ]);
        if($donnees["email"] != $request->user()->email){
            $donnees = $request->validate([
                "name" => "required|string|max:255",
                "email" => "required|email|unique:users,email",
                "bio" => "nullable|string|max:1023",
                "numtel" => "nullable|string|regex:/^\+[1-9]\d{1,14}$/",
            ]);
        }



        $request->user()->update($donnees);
        return response()->json(["message" => "les données utilisateurs ont été changé"], 200);

    }
}
