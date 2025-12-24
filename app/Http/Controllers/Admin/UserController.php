<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;


class UserController extends Controller
{
    public function index()
  {
    return view('Admin.users',[
        'users'=>User::where('role','user')->get()
    ]);
  }

public function toggle(User $user)
{
    $user->is_blocked = !$user->is_blocked;
    $user->save();

    return back();
}
}
