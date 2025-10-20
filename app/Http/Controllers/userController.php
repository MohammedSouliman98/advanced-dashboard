<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use App\Models\permistions;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Requests\userRequest;
use Illuminate\Routing\Controller;
use App\Http\Requests\loginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\registerRequest;
use App\Http\Resources\userResorce;
use Illuminate\Database\Eloquent\Model;

class userController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return userResorce::collection(User::all());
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

        $data = $request->model;

        if (isset($request->model['customer']['image'])) {
            $imagepath = $this->saveImage($request->model['customer']['image']);
            $data['image'] = $imagepath;
        }else{
            $data['image'] = '';
        }

        $newuser = User::create([
            // ...$request->model['customer'],
            'name' => $request->model['customer']['name'],
            'email' => $request->model['customer']['email'],
            'image' =>  $data['image']  ,
            'addedBy' => Auth::user()->name
        ]);
        $userpermission = permistions::create([
            'user_id' => $newuser->id,
        ]);
        return response()->json([
            'data' => $data['image'],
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
    public function update(userRequest $request, string $id )
    {
        $customerData = $request->model['customer'];
        $updateData = [];


        $user = User::find($id);
        $permission = permistions::where('user_id', $id)->first();
        
        
        if(isset($request->model['customer']['image'])){
            $relativepath = $this->saveImage($request->model['customer']['image']);
            if($relativepath){
            if($user->image){
            $absolutepath = public_path($user->image);
            File::delete($absolutepath);
                }
                $updateData['image'] = $relativepath;
            }
        }else{
            $data['image'] = '';
        }

        $updateData['phoneNumber'] = $customerData['phoneCode'] . $customerData['phoneNumber'];
        // unset($customerData['image'], $customerData['phoneNumber']);

        $userupdateed = $user->update([
            ...$customerData,
            ...$updateData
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

    private function saveImage($image)
    {
        if (preg_match('/data:image\/(\w+);base64,/', $image, $type)) {
            $image =  substr($image, strpos($image, ',') + 1);
            $type = strtolower($type[1]);
            if (!in_array($type, ['jpg', 'jpeg', 'gif', 'png'])) {
                throw new Exception('invaled image');
            }
            $image = str_replace(" ", '+', $image);
            $image = base64_decode($image);
            if ($image === false) {
                throw new Exception('base64_decode failed');
            }
        } 
        // else {
        //     throw new Exception('data did not match');
        // }

        if($type){
            $dir = "images/";
            $file = Str::random() . "." . $type;
            $absolutepath = public_path($dir);
            $relativepath = $dir . $file;


            if (!File::exists($absolutepath)) {
                File::makeDirectory($absolutepath, 0755, true);
            }
            file_put_contents($relativepath, $image);
            return $relativepath;
        }
    }
}
