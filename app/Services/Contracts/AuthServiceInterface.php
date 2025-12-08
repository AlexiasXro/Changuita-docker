<?php

namespace App\Services\Contracts;


interface AuthServiceInterface
{
    /**
     * Verifica si el usuario autenticado tiene rol de administrador.
     *
     * @return bool  Retorna true si el usuario es administrador, false en caso contrario.
     */
    public function checkadmin();

    /**
     * Obtiene la información del usuario actualmente autenticado.
     *
     * @return \App\Models\User|null  El usuario autenticado o null si no hay sesión activa.
     */
    public function getAuthenticatedUser();
}