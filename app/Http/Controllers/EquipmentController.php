<?php

namespace App\Http\Controllers;

use App\Models\equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
     public function createEquipment(Request $request){
          $validated = $request->validate([
             'name'=>'required|string|',
             'usage'=>'required|string',
             'model_no'=>'required|integer',
             'value'=>'required|integer',
             'status'=>'required|string'
          ]);

          $equipment = new Equipment();
        $equipment->name = $validated['name'];
        $equipment->usage = $validated['usage'];
        $equipment->model_no = $validated['model_no'];
        $equipment->value = $validated['value'];
        $equipment->status = $validated['status'];
        try{
            $equipment->save();
            return response()->json($equipment);
        }
        catch(\Exception $exception){
            return response([
                'error'=>'failed to save equipment',
                'message'=>$exception->getMessage()
            ]);
        }
         
    }

    public function readAllEquipments(){
        try{
            $equipments=Equipment::all();
            return response()->json($equipments);
        }
        catch(\Exception $exception){

        }
    }

    public function readEquipment($id){
        $equipment=Equipment::findorfail($id);
        try{
                        $equipment =Equipment::findOrFail($id);
                        

                    }
       catch(\Exception $exception){
            return response([
          'error'=>'failed to save equipment',
                'message'=>$exception->getMessage()
            ]);
        }
        }

     public function updateEquipment(Request $request,$id){
     $validated = $request->validate([
            'name'=>'required|string',
            'description'=>'nullable|string|max:1000',
     ]);
               try{
            $existingEquipment = Equipment::findOrFail($id);
            
             $existingEquipment ->name =$validated["name"];
             $existingEquipment->description =$validated['description'];
             $existingEquipment->save();
             return response()->json($existingEquipment);
             }

             catch(\Exception $exception){
            return response([
          'error'=>'failed to save equipment',
                'message'=>$exception->getMessage()
            ]);
        }

     }


             public function deleteEquipment($id){
                    try{
                        $equipment =Equipment::findOrFail($id);
                        $equipment->delete();
                        return response("Equipment delted successfully");
                    }
          catch(\Exception $exception){}
        return response()->json([
            'error'=>"failed to fetch the equipment.",
            'message'=> $exception->getMessage()
        ]);}   
}
