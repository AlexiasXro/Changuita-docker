<?php

namespace App\Services\Implementations;

use App\Services\Contracts\AuthServiceInterface;
use Illuminate\Support\Facades\Auth;

/**
 * Servicio de autenticación.
 * Acá van helpers simples para roles y usuario logueado.
 */
class AuthServiceImpl implements AuthServiceInterface
{
    /**
     * Verifica si el usuario es admin.
     * Si no lo es → 404 (ocultamos rutas sensibles).
     */
    public function checkadmin()
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'admin') {
            abort(404, 'Not Found.');
        }
    }

    /**
     * Devuelve el usuario autenticado.
     * Si no hay sesión → null.
     */
    public function getAuthenticatedUser()
    {
        return Auth::user();
    }
}