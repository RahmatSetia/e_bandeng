<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserAddresses as Address;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function profile()
    {
        $user = auth()->user();
        $addresses = Address::where('user_id', $user->id)->get();
        // dd($address);
        return view('users.profile', compact('user', 'addresses'));
    }
}
