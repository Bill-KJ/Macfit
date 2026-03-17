<?php

namespace App\Http\Controllers;

use App\Models\Bundle;
use Illuminate\Http\Request;

class BundleController extends Controller
{
    public function createBundle(Request $request){
          $validated = $request->validate([
            'name'=>'required|string',
            'start_time'=>'required|required',
            'duration'=>'required|required',
            'value'=>'required|number',
            'description'=>'nullable|string|max:1000',
            'category_id'=>'integer|exists:categories,id'
          ]);

         $bundle = new Bundle();
         $bundle->name =$validated['name'];
       $bundle->start_time =$validated['start_time'];
       $bundle->duration =$validated['duration'];
        $bundle->description =$validated[('description')];
        $bundle->category_id=$validated[('category_id')];
            $bundle->value=$validated[('value')];


        try{
            $bundle->save();
            return response()->json($bundle);
        }
        catch(\Exception $exception){
            return response([
                'error'=>'failed to save bundle',
                'message'=>$exception->getMessage()
            ]);
        }
         
    }

    public function readAllBundles(){
        try{
            // $bundles=Bundle::all();
            $bundles = Bundle::join('categories', 'bundles.category_id', '=', 'categories.id')
                            ->select('bundles.*', 'categories.name as category_name')
                            ->get();
            return response()->json($bundles);
        }
        catch(\Exception $exception){

        }
    }
    public function readBundle($id){
        
        try{
            // $bundle =Bundle::findOrFail($id);
             $bundle = Bundle::join('categories', 'bundles.category_id', '=', 'categories.id')
             ->select('bundles.*', 'categories.name as category_name')
             ->where('bundle.id',$id)
             ->first();
            return response()->json($bundle);
                    }
       catch(\Exception $exception){
            return response([
          'error'=>'failed to save bundle',
                'message'=>$exception->getMessage()
            ]);
        }
        }

     public function updateBundle(Request $request,$id){
        $validated = $request->validate([
            'name'=>'required|string',
            'start_time'=>'required|required',
            'duration'=>'required|required',
            'description'=>'nullable|string|max:1000',
            'category_id'=>'integer|exists:categories,id'
          ]);
    
               try{
             $bundle = Bundle::findOrFail($id);
         $bundle->name =$validated['name'];
         $bundle->start_time =$validated['start_time'];
         $bundle->duration =$validated['duration'];
         $bundle->value=$validated[('value')];
         $bundle->description =$validated[('description')];
         $bundle->category_id=$validated[('category_id')];
             $bundle->save();
             return response()->json($bundle);
             }

             catch(\Exception $exception){
            return response([
          'error'=>'failed to save bundle',
                'message'=>$exception->getMessage()
            ]);
        }

     }


             public function deleteBundle($id){
                    try{
                        $bundle =Bundle::findOrFail($id);
                        $bundle->delete();
                        return response("Bundle delted successfully");
                    }
          catch(\Exception $exception){}
        return response()->json([
            'error'=>"failed to fetch the bundle.",
            'message'=> $exception->getMessage()]);
}
}

