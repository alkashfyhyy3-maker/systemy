<?php

namespace App\Http\Controllers\RetailFlow;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UserManagementController extends Controller
{
    public function index(){
        $users=User::where('company_id',Auth::user()->company_id)->get();
        return response()->json([
            'status' => 'success',
            'users' => $users], 200);
    }
    public function store(Request $request){
         $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user= User::create([
            'company_id' => Auth::user()->company_id,
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
        ]);

        return  response()->json([
            'status' => 'success',
            'message' => 'User created successfully'
        ], 200);

    }
    public function destroy($id){
        $user=User::find($id);
        if($user->company_id != Auth::user()->company_id){
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        if($user->role == 'superadmin'){
            return response()->json(['error' => 'this is superadmin user'], 422);
        }
        $user->delete();
        return response()->json(['message' => 'User deleted successfully']);

    }
}
