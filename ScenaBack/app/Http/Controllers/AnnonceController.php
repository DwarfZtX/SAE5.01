<?php

namespace App\Http\Controllers;

use App\Http\Resources\AnnonceResource;
use App\Http\Requests\StoreAnnonceRequest;
use App\Models\Annonce;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AnnonceController extends Controller
{
    public function index(){

        $annonce = Cache::remember("annonces.liste", 6, function (){
            return Annonce::all();
        });

        
        return AnnonceResource::collection($annonce);
    }


    public function show($id){
        $annonce = Annonce::find($id);
        if (!$annonce) {
            return response()->json(
                ['message' => 'Annonce introuvable .'],
                404
            );
        }
        return new AnnonceResource($annonce);
    }


    public function store(StoreAnnonceRequest $request){
        $annonce = Annonce::create($request->validated());
        Cache::forget("annonces.liste");
        return response()->json(['data' => $annonce], 201);
    }


    public function update(StoreAnnonceRequest $request, $id){
        $annonce = Annonce::find($id);
        if (!$annonce) {
            return response()->json(
                ['message' => 'Annonce introuvable .'],
                404
            );
        }
        Cache::forget("annonces.liste");
        $annonce->update($request->validated());
        return response()->json(['data' => $annonce], 200);
    }

    
    public function destroy($id){
        $annonce = Annonce::find($id);
        if (!$annonce) {
            return response()->json(
                ['message' => 'Auteur introuvable .'],
                404
            );
        }
        Cache::forget("annonces.liste");
        $annonce->delete();
        return response()->json(null, 204);
    }
}
