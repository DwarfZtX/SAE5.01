<?php

namespace App\Http\Controllers;

use App\Http\Resources\AnnonceResource;
use App\Http\Requests\StoreAnnonceRequest;
use App\Models\Annonce;
use App\Models\AnnonceGroupe;
use App\Models\AnnonceHote;
use App\Models\AnnonceVente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AnnonceController extends Controller
{
    public function index(){
        /*$annonce = Cache::remember("annonces.liste", 6, function (){
            return Annonce::all();
        });*/

        
        //return AnnonceResource::collection(Annonce::paginate(20));
        $annonce = Annonce::all();
        return AnnonceResource::collection($annonce);
    }


    public function show($id){
        $annonce = Annonce::find($id);
        $typeAnnonce= null;

        $typeAnnonce = AnnonceGroupe::where ( "annonce_id" , $id ) -> get ();



        if (!$annonce) {
            return response()->json(
                ['message' => 'Annonce introuvable .'],
                404
            );
        }

        $annonce["annonce_type"] = $typeAnnonce;
        return response()->json(['data' => $annonce], 201);
    }


    public function store(StoreAnnonceRequest $request){

        $valid_request = $request->validated();

        $complete_request = array_merge(
            ["user_id"=> $request->user()->id],
            ["statut"=>"active"],
            $valid_request
        );

        //return response()->json(['data' => $complete_request], 201);
        $annonce = Annonce::create($complete_request);



        $typeAnnonce = null;
        switch ($valid_request["type"]){
            case 'groupe':
                $typeAnnonce = AnnonceGroupe::create([
                    "annonce_id"=>$annonce["id"],
                    "style"=>$valid_request["style"],
                    "recherche"=>$valid_request["recherche"],
                    "adresse"=>$valid_request["adresse"],
                ]);
                break;
            case 'vente':
                $typeAnnonce = AnnonceVente::create([
                    "annonce_id"=>$annonce["id"],
                    "prix"=>$valid_request["prix"],
                    "quantite"=>$valid_request["quantite"],
                    "etat"=>$valid_request["etat"],
                ]);
                break;
            case 'hote':
                $typeAnnonce = AnnonceHote::create([
                    "annonce_id"=>$annonce["id"],
                    "capacites"=>$valid_request["capacites"],
                    "equipements"=>$valid_request["equipements"],
                    "adresse"=>$valid_request["adresse"],
                ]);
                break;  
        }

        Cache::forget("annonces.liste"); 

        //$data_returned = array_merge( ["annonce_type" => $typeAnnonce],$annonce);

        $annonce["annonce_type"] = $typeAnnonce;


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
        
        $valid_request = $request->validated();
        
        $annonce->update($valid_request);
        $annonce->annoncetype->update($valid_request);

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

        $annonce->annoncetype->delete();
        $annonce->delete();
        

        Cache::forget("annonces.liste");
        return response()->json(null, 204);
    }
}
