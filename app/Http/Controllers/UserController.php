<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class UserController extends Controller
{
    use AuthorizesRequests;

    public function editUser($id) {
        $edit = User::find($id);
        $this->authorize("update", $edit);
        return view("updateUser",compact('edit'));
    }
}
