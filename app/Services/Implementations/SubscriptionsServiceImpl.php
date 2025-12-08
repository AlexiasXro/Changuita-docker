<?php

namespace App\Services\Implementations;

use App\Services\Contracts\SubscriptionsServiceInterface;
use App\Models\Subscription;

class SubscriptionsServiceImpl implements SubscriptionsServiceInterface {

    /**
     * Devuelve todas las suscripciones.
     */
    public function getAllSubs()
    {
        return Subscription::all();
    }

    /**
     * Busca una suscripción puntual. Si no existe → 404.
     */
    public function getSubById($id)
    {
        return Subscription::findOrFail($id);
    }

    /**
     * Crea una nueva suscripción con los datos validados desde el controller.
     */
    public function createSub(array $data)
    {
        return Subscription::create($data);
    }

    /**
     * Actualiza una suscripción existente.
     */
    public function updateSub($id, array $data)
    {
        $sub = Subscription::findOrFail($id);
        $sub->update($data);
        return $sub;
    }

    /**
     * Elimina una suscripción por ID.
     */
    public function deleteSub($id)
    {
        $sub = Subscription::findOrFail($id);
        $sub->delete();
        return $sub;
    }
}
