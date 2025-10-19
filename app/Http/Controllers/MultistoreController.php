<?php

namespace App\Http\Controllers;

use App\Models\multistore;
use Illuminate\Http\Request;

class MultistoreController extends Controller
{
    public function index(Request $request){

        // $storesearch = multistore::where('name', 'Like' , '%' . $request  .'%')->get();
        
        // return response()->json([
        //     'data' => $storesearch,
        // ]);
    }
    public function show($id){

        $storedata = multistore::where('user_id', $id)->get();
        
        return response()->json([
            'data' => $storedata,
        ]);
    }

    public function destroy($id){
        $store = multistore::find($id);
        if ($store) {
            $store->delete();
            return response()->json([
                'message' => 'Store deleted successfully.',
            ]);
        } else {
            return response()->json([
                'message' => 'Store not found.',
            ], 404);
        }
    }
}
