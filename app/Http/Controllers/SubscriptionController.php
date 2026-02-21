<?php

namespace App\Http\Controllers;

use App\Models\subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function createSubscription(Request $request){
          $validated = $request->validate([
            'user_id'=>'integer|exists:users, id',
            'bundles_id'=>'integer|exists:bundles, id',
          ]);

         $subscription = new subscription();
         $subscription->name =$validated['name'];
        $subscription->description =$validated[('description')];

        try{
            $subscription->save();
            return response()->json($subscription);
        }
        catch(\Exception $exception){
            return response([
                'error'=>'failed to save subscription',
                'message'=>$exception->getMessage()
            ]);
        }
         
    }

    public function readAllSubscriptions(){
        try{
            $subscriptions=Subscription::all();
            return response()->json($subscriptions);
        }
        catch(\Exception $exception){

        }
    }

    public function readSubscription($id){
        $subscription=Subscription::findorfail($id);
        try{
                        $subscription =Subscription::findOrFail($id);
                        

                    }
       catch(\Exception $exception){
            return response([
          'error'=>'failed to save subscription',
                'message'=>$exception->getMessage()
            ]);
        }
        }

     public function updateSubscription(Request $request,$id){
     $validated = $request->validate([
            'name'=>'required|string',
            'description'=>'nullable|string|max:1000',
     ]);
               try{
            $existingSubscription = Subscription::findOrFail($id);
            
             $existingSubscription ->name =$validated["name"];
             $existingSubscription->description =$validated['description'];
             $existingSubscription->save();
             return response()->json($existingSubscription);
             }

             catch(\Exception $exception){
            return response([
          'error'=>'failed to save subscription',
                'message'=>$exception->getMessage()
            ]);
        }

     }


             public function deleteSubscription($id){
                    try{
                        $subscription =Subscription::findOrFail($id);
                        $subscription->delete();
                        return response("Subscription delted successfully");
                    }
          catch(\Exception $exception){}
        return response()->json([
            'error'=>"failed to fetch the subscription.",
            'message'=> $exception->getMessage()
        ]);}
}
