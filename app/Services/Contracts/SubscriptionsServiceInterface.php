<?php

namespace App\Services\Contracts;

/**
 * Interface SubscriptionsServiceInterface
 *
 * Define el contrato para manejar los planes de suscripción del sistema.
 * Capa de negocio.
 */
interface SubscriptionsServiceInterface
{
    /**
     * Obtiene todos los planes de suscripción disponibles.
     *
     * @return \Illuminate\Support\Collection|\App\Models\Subscription[]
     */
    public function getAllSubs();

    /**
     * Obtiene un plan de suscripción por su ID.
     *
     * @param  int  $id
     * @return \App\Models\Subscription|null
     */
    public function getSubById($id);

    /**
     * Crea un nuevo plan de suscripción.
     *
     * @param  array  $data  Datos validados del plan.
     * @return \App\Models\Subscription
     */
    public function createSub(array $data);

    /**
     * Actualiza un plan de suscripción existente.
     *
     * @param  int    $id
     * @param  array  $data
     * @return \App\Models\Subscription
     */
    public function updateSub($id, array $data);

    /**
     * Elimina un plan de suscripción.
     *
     * @param  int  $id
     * @return bool  True si se eliminó correctamente.
     */
    public function deleteSub($id);
}