<?php

namespace App\Http\Controllers;

use App\Models\Gym;
use Illuminate\Http\Request;

class GymController extends Controller
{
     public function createGym(Request $request){
          $validated = $request->validate([
            'name'=>'required|string',
            'longitude'=>'required|string',
            'latitude'=>'required|string',
            'description'=>'nullable|string|max:1000',
          ]);

         $gym = new Gym();
         $gym->name =$validated['name'];
       $gym->longitude =$validated['longitude'];
       $gym->latitude =$validated['latitude'];
        $gym->description =$validated[('description')];

        try{
            $gym->save();
            return response()->json($gym);
        }
        catch(\Exception $exception){
            return response([
                'error'=>'failed to save gym',
                'message'=>$exception->getMessage()
            ]);
        }
         
    }

    public function readAllGyms(){
        try{
            $gyms=Gym::all();
            return response()->json($gyms);
        }
        catch(\Exception $exception){

        }
    }

    public function readGym($id){
        $gym=Gym::findorfail($id);
        try{
                        $gym =Gym::findOrFail($id);
                        

                    }
       catch(\Exception $exception){
            return response([
          'error'=>'failed to save gym',
                'message'=>$exception->getMessage()
            ]);
        }
        }

     public function updateGym(Request $request,$id){
       $validated = $request->validate([
            'name'=>'required|string',
            'longitude'=>'required|string',
            'latitude'=>'required|string',
            'description'=>'nullable|string|max:1000',
          ]);
    
               try{
             $gym = Gym::findOrFail($id);
             $gym->name =$validated['name'];
             $gym->longitude =$validated['longitude'];
             $gym->latitude =$validated['latitude'];
             $gym->description =$validated[('description')];
             $gym->save();
             return response()->json($gym);
             }

             catch(\Exception $exception){
            return response([
          'error'=>'failed to save gym',
                'message'=>$exception->getMessage()
            ]);
        }

     }


             public function deleteGym($id){
                    try{
                        $gym =Gym::findOrFail($id);
                        $gym->delete();
                        return response("Gym delted successfully");
                    }
          catch(\Exception $exception){}
        return response()->json([
            'error'=>"failed to fetch the gym.",
            'message'=> $exception->getMessage()]);
}
}