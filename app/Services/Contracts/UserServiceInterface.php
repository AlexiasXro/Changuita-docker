<?php

namespace App\Services\Contracts;

/**
 * Interface UserServiceInterface
 *
 * Define el contrato para manejar toda la lógica relacionada con los usuarios
 * dentro de la plataforma Changuitas, incluyendo CRUD básico.
 */
interface UserServiceInterface
{
    /**
     * Obtiene una lista completa de usuarios.
     *
     * @return \Illuminate\Support\Collection|array
     */
    public function getAllUsers();

    /**
     * Busca y retorna un usuario por su ID.
     *
     * @param  int  $id
     * @return \App\Models\User|null
     */
    public function getUserById($id);

    /**
     * Crea un usuario nuevo con los datos proporcionados.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    public function createUser(array $data);

    /**
     * Actualiza los datos de un usuario existente.
     *
     * @param  int    $id
     * @param  array  $data
     * @return \App\Models\User
     */
    public function updateUser($id, array $data);

    /**
     * Elimina un usuario por su ID.
     *
     * @param  int  $id
     * @return bool
     */
    public function deleteUser($id);
}

?>
