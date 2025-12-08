<?php

namespace App\Services\Contracts;
use Illuminate\Http\Request;


/**
 * Interface JobServiceInterface
 *
 * Define el contrato para manejar toda la lógica relacionada con trabajos
 * (publicaciones laborales o "changas").
 *
 */
interface JobServiceInterface
{
    /**
     * Obtiene todas las publicaciones junto con sus categorías.
     *
     * @return \Illuminate\Support\Collection|\App\Models\Job[]
     */
    public function showJobsAndCategory();

    /**
     * Almacena una nueva publicación de trabajo.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \App\Models\Job
     */
    public function store(Request $request);

    /**
     * Obtiene los detalles de una publicación según su ID.
     *
     * @param  int  $id
     * @return \App\Models\Job|null
     */
    public function show($id);

    /**
     * Obtiene todas las publicaciones asociadas a un usuario por su ID.
     *
     * @param  int  $id  ID del usuario.
     * @return \Illuminate\Support\Collection|\App\Models\Job[]
     */
    public function showAllPubsForId($id);

    /**
     * Elimina una publicación por su ID.
     *
     * @param  int  $id
     * @return bool  True si se eliminó, false si no.
     */
    public function destroy($id);

    /**
     * Actualiza una publicación existente.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \App\Models\Job
     */
    public function updateJob(Request $request, $id);

    /**
     * Incrementa el contador de vistas de una publicación.
     *
     * @param  \App\Models\Job  $job
     * @return void
     */
    public function incrementView(Job $job);
}
