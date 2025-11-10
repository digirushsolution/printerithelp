<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
   public function index()
   {
    $users = User::where('role', 'user')->get();
    return view('admin.users.index', compact('users'));
   }
   public function  delete($id)
   {
    $users = User::find($id);
     if ($users->delete()) {
       return redirect()->back()->with('success', 'User deleted success!');
     }else{
        return redirect()->back()->with('error', 'Not Deleted, please try again');
     }
   }
}
