<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * GET /api/users
     * Devuelve los usuarios paginados de 10 en 10.
     */
    public function index(): JsonResponse
    {
        $users = User::paginate(10);

        return response()->json([
            'success' => true,
            'data'    => $users,
        ], 200);
    }

    /**
     * POST /api/users
     * Crea un nuevo usuario en la base de datos.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Usuario creado exitosamente.',
            'data'    => $user,
        ], 201);
    }

    /**
     * POST /api/login
     * Valida credenciales (email y password). Devuelve los datos del usuario.
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email'    => 'required|string|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Credenciales inválidas.',
            ], 401);
        }

        return response()->json([
            'success' => true,
            'message' => 'Inicio de sesión exitoso.',
            'data'    => $user,
        ], 200);
    }

    /**
     * PUT/PATCH /api/users/username
     * Actualiza el username del usuario validando previamente su email y password.
     */
    public function updateUsername(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email'        => 'required|string|email',
            'password'     => 'required|string',
            'new_username' => 'required|string|max:255|unique:users,username',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Credenciales inválidas.',
            ], 401);
        }

        $user->update(['username' => $validated['new_username']]);

        return response()->json([
            'success' => true,
            'message' => 'Username actualizado exitosamente.',
            'data'    => $user->fresh(),
        ], 200);
    }

    /**
     * PUT/PATCH /api/users/email
     * Actualiza el email del usuario validando unicidad y formato.
     */
    public function updateEmail(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email'     => 'required|string|email',
            'password'  => 'required|string',
            'new_email' => 'required|string|email|max:255|unique:users,email',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Credenciales inválidas.',
            ], 401);
        }

        $user->update(['email' => $validated['new_email']]);

        return response()->json([
            'success' => true,
            'message' => 'Email actualizado exitosamente.',
            'data'    => $user->fresh(),
        ], 200);
    }

    /**
     * PUT/PATCH /api/users/password
     * Actualiza la contraseña del usuario tras verificar su email y password actual.
     */
    public function updatePassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email'        => 'required|string|email',
            'password'     => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Credenciales inválidas.',
            ], 401);
        }

        $user->update(['password' => $validated['new_password']]);

        return response()->json([
            'success' => true,
            'message' => 'Contraseña actualizada exitosamente.',
        ], 200);
    }

    /**
     * DELETE /api/users
     * Elimina el usuario tras verificar su email y password.
     */
    public function destroy(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email'    => 'required|string|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Credenciales inválidas.',
            ], 401);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Usuario eliminado exitosamente.',
        ], 200);
    }
}
