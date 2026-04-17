<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Reources\UserRecource;


class UserController extends Controller
{
    public function index(){
        return UserResource::collection(User::all());
    }
}
