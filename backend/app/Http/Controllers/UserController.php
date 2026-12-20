<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request): UserResource
    {
        $user = $request->user();

        return UserResource::make($user)
            ->additional(['perfil' => $user->perfilAnunciante()->value('perfil')]);
    }
}
