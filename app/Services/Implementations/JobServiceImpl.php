<?php

namespace App\Services\Implementations;

use App\Models\Job;
use App\Services\Contracts\JobServiceInterface;
use App\Models\JobCategory;
use Illuminate\Http\Request;
use App\Services\Contracts\AuthServiceInterface;

class JobServiceImpl implements JobServiceInterface {

    /**
     * Maneja el usuario autenticado (inyectado por contrato).
     */
    protected $userAuth;

    public function __construct(AuthServiceInterface $userAuth)
    {
        $this->userAuth = $userAuth;
    }

    /**
     * Devuelve todas las publicaciones con su categoría y perfil del usuario.
     */
    public function showJobsAndCategory()
    {
        return Job::with(['userProfile', 'category'])->get();
    }

    /**
     * Crea una publicación de trabajo para el usuario autenticado.
     * Valida datos básicos antes de guardar.
     */
    public function store(Request $request)
    {
        $request->validate([
            'job_title' => 'required|string|max:50',
            'modality' => 'required|in:presencial,hibrida,remoto',
            'work_schedule' => 'required|in:Full time,Part time',
            'province' => 'required|string|max:100',
            'locality' => 'required|string|max:100',
            'job_description' => 'required|string|max:100',
            'category_id' => 'required|exists:job_categories,id',
        ]);

        Job::create([
            'user_id' => $this->userAuth->getAuthenticatedUser()->id,
            'category_id' => $request->category_id,
            'job_title' => $request->job_title,
            'modality' => $request->modality,
            'work_schedule' => $request->work_schedule,
            'province' => $request->province,
            'locality' => $request->locality,
            'job_description' => $request->job_description,
        ]);

        return "Publicación creada";
    }

    /**
     * Devuelve una publicación puntual.
     */
    public function show($id)
    {
        return Job::findOrFail($id);
    }

    /**
     * Muestra todas las publicaciones de un usuario.
     */
    public function showAllPubsForId($id)
    {
        return Job::where('user_id', $id)->get();
    }

    /**
     * Elimina una publicación.
     */
    public function destroy($id)
    {
        $job = Job::findOrFail($id);
        $job->delete();

        return "Trabajo eliminado correctamente";
    }

    /**
     * Actualiza datos de una publicación existente.
     */
    public function updateJob(Request $request, $id)
    {
        $validated = $request->validate([
            'job_title' => 'required|string|max:255',
            'modality' => 'required|in:presencial,hibrida,remoto',
            'work_schedule' => 'required|in:Full time,Part time',
            'province' => 'required|string|max:100',
            'locality' => 'required|string|max:100',
            'job_description' => 'required|string',
            'category_id' => 'required|exists:job_categories,id',
        ]);

        $job = Job::findOrFail($id);
        $job->update($validated);

        return "Trabajo actualizado correctamente";
    }

    /**
     * Suma una vista a la publicación.
     */
    public function incrementView($job)
    {
        $job->increment('views');
    }
}
