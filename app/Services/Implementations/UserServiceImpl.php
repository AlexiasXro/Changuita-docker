<?php

namespace App\Services\Implementations;

use App\Services\Contracts\UserServiceInterface;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserServiceImpl implements UserServiceInterface
{
    /**
     * Trae todos los usuarios del sistema.
     * No tiene mucha vuelta.
     */
    public function getAllUsers()
    {
        return User::all();
    }

    /**
     * Busca un usuario por ID.
     * Si no existe, Laravel tira 404 solito con findOrFail.
     */
    public function getUserById($id)
    {
        return User::findOrFail($id);
    }

    /**
     * Crea un usuario con los datos que le manden.
     * Se asume que la validación ya vino hecha desde el controlador/request.
     */
    public function createUser(array $data)
    {
        return User::create($data);
    }

    /**
     * Actualiza un usuario y valida que el nombre y el email
     * no estén repetidos... salvo que sean del mismo usuario.
     */
    public function updateUser($id, array $data)
    {
        $user = User::findOrFail($id);

        // Validación rápida y al hueso
        $validator = Validator::make($data, [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'name')->ignore($user->id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ]);

        if ($validator->fails()) {
            // Si algo está mal, lo tiramos como corresponde
            throw new \Illuminate\Validation\ValidationException($validator);
        }

        // Update tranqui
        $user->update($data);

        return $user;
    }

    /**
     * Borra un usuario.
     * Devuelve el registro por si querés mostrar info después.
     */
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return $user;
    }
}
