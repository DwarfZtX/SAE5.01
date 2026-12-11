<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    private array $users = [
        ["id" => 1, "name" => "user1", "email" => "user1@test.com", "password"=>"aaaa"],
        ["id" => 2, "name" => "user2", "email" => "user2@test.com", "password"=>"aaaa"],
        ["id" => 3, "name" => "user3", "email" => "user3@test.com", "password"=>"aaaa"],
        ["id" => 4, "name" => "user4", "email" => "user4@test.com", "password"=>"aaaa"],
    ];


    public function index(Request $request)
    {
        // $categorie = $request->query(" categorie ");
        
        // if ($categorie) {
        //     $resultats = array_values(array_filter(
        //         $this->users,
        //         fn($user) => $user[" categorie "] === $categorie
        //     ));
        //     return response()->json([" data " => $resultats], 200);
        // }
        return response()->json([" data " => $this->users], 200);
    }


    public function show($id)
    {
        foreach ($this->users as $user) {
            if ($user["id"] == $id) {
                return response()->json(["data" => $user], 200);
            }
        }
        return response()->json(["message" => "user introuvable."], 404);
    }


    public function store(){
        
    }


    public function update($id){
        
    }

    
    public function destroy($id){
        
    }
}
