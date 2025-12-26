<?php

namespace App\Http\Controllers\API;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function index()
    {
        $users = User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['Sales', 'Manager']);
        })->select('id', 'name')->get();

        return response()->json($users);
    }
}
