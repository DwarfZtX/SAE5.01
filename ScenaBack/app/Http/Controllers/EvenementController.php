<?php

namespace App\Http\Controllers;

use App\Models\Evenement ;
use Illuminate\Http\Request;

class EvenementController extends Controller
{
    public function index(){
        $event = Evenement::all();
        return response()->json(["data"=> $event] , 201);
    }


    public function show($id){
        
    }


    public function store(Request $request){
        
    }


    public function update(Request $request,$id){
        
    }

    
    public function destroy($id){
        
    }
}
