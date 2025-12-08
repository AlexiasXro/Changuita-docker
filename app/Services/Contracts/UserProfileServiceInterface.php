<?php
namespace App\Services\Contracts;




use Illuminate\Http\Request;

/**
 * Interface UserProfileServiceInterface
 *
 * Define el contrato para manejar toda la lógica relacionada con los perfiles
 * de usuario dentro de la plataforma Changuitas.
 *
 * Esto incluye creación, actualización, campos específicos, foto de perfil,
 * publicaciones relacionadas y postulantes.
 */
interface UserProfileServiceInterface
{
    /**
     * Crea un nuevo perfil para un usuario.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \App\Models\UserProfile
     */
    public function createProfile(Request $request);

    /**
     * Actualiza los datos principales del perfil del usuario autenticado.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \App\Models\UserProfile
     */
    public function updateProfile(Request $request);

    /**
     * Obtiene el perfil asociado a un usuario por su ID.
     *
     * @param  int  $userId
     * @return \App\Models\UserProfile|null
     */
    public function getProfile($userId);

    /**
     * Actualiza el resumen del perfil (descripción breve).
     *
     * @param  int  $profileId
     * @param  \Illuminate\Http\Request  $request
     * @return \App\Models\UserProfile
     */
    public function updateProfileSummary($profileId, Request $request);

    /**
     * Actualiza la información educativa del perfil.
     *
     * @param  int  $profileId
     * @param  \Illuminate\Http\Request  $request
     * @return \App\Models\UserProfile
     */
    public function updateProfileEducation($profileId, Request $request);

    /**
     * Actualiza las habilidades del perfil.
     *
     * @param  int  $profileId
     * @param  \Illuminate\Http\Request  $request
     * @return \App\Models\UserProfile
     */
    public function updateProfileSkill($profileId, Request $request);

    /**
     * Muestra todas las publicaciones (trabajos) asociadas al usuario autenticado.
     *
     * @return \Illuminate\Support\Collection
     */
    public function showPubs();

    /**
     * Sube o reemplaza la imagen de perfil del usuario.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string  Ruta o nombre de archivo guardado.
     */
    public function uploadPicture(Request $request);

    /**
     * Muestra todos los postulantes para un trabajo concreto.
     *
     * @param  int  $jobId
     * @return \Illuminate\Support\Collection
     */
    public function showPostulants($jobId);

    /**
     * Elimina la foto de perfil actual del usuario.
     *
     * @return bool
     */
    public function deletePicture();
}