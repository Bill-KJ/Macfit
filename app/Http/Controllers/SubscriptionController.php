<?php

namespace App\Http\Controllers;

use App\Models\subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function createSubscription(Request $request){
          $validated = $request->validate([
            'user_id'=>'integer|exists:user, id',
            'bundles_id'=>'integer|exists:bundles, id',
          ]);

         $subscription = new subscription();
         $subscription->user_id =$validated['user_id'];
        $subscription->bundles_id =$validated['bundles_id'];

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
            'user_id'=>'integer|exists:user,id',
            'bundles_id'=>'integer|exists:bundles,id',
     ]);
               try{
            $existingSubscription = Subscription::findOrFail($id);
            
             $existingSubscription ->user_id =$validated["user_id"];
             $existingSubscription->bundles_id =$validated['bundles_id'];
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

        public function getUserCharges(){
            $userId = auth()->user->id;

            $userCharges=Subscription::where('user_id',$userId)
                                            ->join('bundles','subscriptions.bundles_id','=','bundles.id')
                                              ->select('sum(value)')->first();
            return response()->json($userCharges);

        }
}
