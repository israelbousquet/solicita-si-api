<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    public function show(User $user): JsonResponse
    {
        Gate::authorize('view', $user);

        return response()->json($user->only(['id', 'name', 'matricula', 'email']));
    }

    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $user->update($request->validated());

        return response()->json($user->only(['id', 'name', 'matricula', 'email']));
    }
}
