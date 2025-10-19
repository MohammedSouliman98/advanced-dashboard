<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\permistions;
use Illuminate\Http\Request;
use App\Http\Requests\userRequest;
use Illuminate\Routing\Controller;
use App\Http\Requests\loginRequest;
use App\Http\Requests\registerRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class userController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userdata =  User::all();
        
        return response()->json([
            'data' => $userdata,
        ]);
    }


    public function login(loginRequest $request){
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'The provided credentials are incorrect.'
            ], 401);
        }

        Auth::login($user);

        $token = $user->createToken('home')->plainTextToken;

        return response()->json([
            'token' => $token,
            'data' => $user,
        ]);
    }

    public function register(registerRequest $request){
        $newuser = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $permission = permistions::create([
            'user_id' => $newuser->id,
        ]);

        $token = $newuser->createToken('home')->plainTextToken;

        return response()->json([
            'token' => $token,
            'data' => $newuser,
        ]);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $newuser = User::create([
            ...$request->model,
            'addedBy' => Auth::user()->name
        ]);
        $userpermission = permistions::create([
            'user_id' => $newuser->id,
        ]);
        return response()->json([
            'data' => $newuser,
            'permission' => $userpermission,    
        ]);
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(userRequest $request, string $id)
    {
        
        $user = User::find($id);
        $permission = permistions::where('user_id', $id)->first();
        $userupdateed = $user->update([
            ...$request->model,
            "phoneNumber" => $request->model['phoneCode'] . $request->model['phoneNumber']  ,
        ]);

        $permission =  $permission->update($request->model['switches']);

        
       return response()->json([
        'data' => $userupdateed,
        'permission' => $permission
       ])  ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::find($id);
        $user->delete();
        return response()->json([
            'message' => 'User deleted successfully',
        ]);
    }
}
