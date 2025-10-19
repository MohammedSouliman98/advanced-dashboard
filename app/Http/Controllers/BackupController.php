<?php

namespace App\Http\Controllers;

use App\Models\backup;
use Illuminate\Http\Request;

class BackupController extends Controller
{
    public function index(Request $request){

        // $storesearch = multistore::where('name', 'Like' , '%' . $request  .'%')->get();
        
        // return response()->json([
        //     'data' => $storesearch,
        // ]);
    }
    public function show($id){

        $backupdata = backup::where('user_id', $id)->get();
        
        return response()->json([
            'data' => $backupdata,
        ]);
    }

    public function destroy($id){
        $backup = backup::find($id);
        if ($backup) {
            $backup->delete();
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
