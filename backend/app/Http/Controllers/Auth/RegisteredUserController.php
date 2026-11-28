<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisteredUserRequest;
use App\Http\Resources\UserResource;
use App\Services\Register\RegisteredUserService;
use Illuminate\Http\JsonResponse;

class RegisteredUserController extends Controller
{
    public function __construct(private readonly RegisteredUserService $registeredUserService) {}

    public function store(RegisteredUserRequest $request): JsonResponse
    {
        return UserResource::make( $this->registeredUserService->createUser($request->validated()))
            ->additional(['message' => 'Usuário cadastrado com sucesso.'])
            ->response()
            ->setStatusCode(JsonResponse::HTTP_CREATED);
    }
}
