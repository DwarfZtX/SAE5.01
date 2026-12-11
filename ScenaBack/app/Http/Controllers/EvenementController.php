<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEvenementRequest;
use App\Models\Evenement ;
use Illuminate\Http\Request;

class EvenementController extends Controller
{
    public function index(){
        $event = Evenement::all();
        return response()->json(["data"=> $event] , 201);
    }


    public function show($id){
        $event = Evenement::find($id);
        if (!$event) {
            return response()->json(
                ['message' => 'Annonce introuvable .'],
                404
            );
        }
        return $event;
    }


    public function store(StoreEvenementRequest $request){
         $valid_request = $request->validated();
         $complete_request = array_merge(
            ["user_id"=> $request->user()->id],
            
            $valid_request
        );

        //return response()->json(['data' => $complete_request], 201);
        $event = Evenement::create($complete_request);

        return response()->json(['data' => $event], 201);
    }


    public function update(StoreEvenementRequest $request,$id){
        $event = Evenement::find($id);
        if (!$event) {
            return response()->json(
                ['message' => 'Annonce introuvable .'],
                404
            );
        }
        $event->update($request->validated());
        return response()->json(['data' => $event], 200);
    }

    
    public function destroy($id){
        $event = Evenement::find($id);
        if (!$event) {
            return response()->json(
                ['message' => 'Auteur introuvable .'],
                404
            );
        }
        $event->delete();
        return response()->json(null, 204);
    }
}
