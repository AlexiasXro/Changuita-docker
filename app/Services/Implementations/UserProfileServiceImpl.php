<?php

namespace App\Services\Implementations;

use App\Models\UserProfile;
use App\Services\Contracts\JobServiceInterface;
use App\Services\Contracts\UserProfileServiceInterface;
use Illuminate\Http\Request;
use App\Services\Contracts\AuthServiceInterface;
use Illuminate\Support\Facades\Storage;

class UserProfileServiceImpl implements UserProfileServiceInterface
{
    /**
     * Servicios inyectados: auth y jobs.
     */
    protected $authService;
    protected $jobService;

    public function __construct(AuthServiceInterface $authService, JobServiceInterface $jobService)
    {
        $this->authService = $authService;
        $this->jobService = $jobService;
    }

    /**
     * Devuelve el perfil SOLO si pertenece al user autenticado.
     */
    public function getProfile($userId)
    {
        $user = $this->authService->getAuthenticatedUser();

        if ($user->id != $userId) {
            abort(403, 'Acceso denegado');
        }

        return $user->profile;
    }

    /**
     * Crea el perfil del usuario (datos básicos + foto).
     */
    public function createProfile(Request $request)
    {
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpg,png,jpeg,gif|max:2048',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'birthday' => 'required|date',
            'sex' => 'required|in:female,male,other',
            'address' => 'required|string|max:255',
            'provincia' => 'required|string|max:255',
            'localidad' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'dni' => 'required|string|max:20',
        ]);

        $user = $this->authService->getAuthenticatedUser();
        $profile = new UserProfile();

        // Datos básicos
        $profile->user_id = $user->id;
        $profile->first_name = $request->first_name;
        $profile->last_name = $request->last_name;
        $profile->birth_date = $request->birthday;
        $profile->gender = $request->sex;
        $profile->address = $request->address;
        $profile->province = $request->provincia;
        $profile->locality = $request->localidad;
        $profile->phone_number = $request->phone;
        $profile->document_number = $request->dni;

        // Foto
        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('profile_pictures', $fileName, 'public');

            if ($profile->profile_picture) {
                Storage::disk('public')->delete($profile->profile_picture);
            }

            $profile->profile_picture = $filePath;
        }

        $profile->save();

        // Marcar el user como “perfil completo”
        $user->profile_complete = true;
        $user->save();

        return 'Perfil creado exitosamente.';
    }

    /**
     * Actualiza datos generales del perfil (sin foto).
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'birthday' => 'required|date',
            'sex' => 'required|in:female,male,other',
            'address' => 'required|string|max:255',
            'provincia' => 'required|string|max:255',
            'localidad' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'dni' => 'required|string|max:20',
        ]);

        $user = $this->authService->getAuthenticatedUser();
        if (!$user) {
            return redirect()->route('login')->withErrors(['error' => 'Debe iniciar sesión.']);
        }

        $profile = $user->profile;
        if (!$profile) {
            return redirect()->back()->withErrors('No se encontró el perfil.');
        }

        // Update simple
        $profile->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'birth_date' => $request->birthday,
            'gender' => $request->sex,
            'address' => $request->address,
            'province' => $request->provincia,
            'locality' => $request->localidad,
            'phone_number' => $request->phone,
            'document_number' => $request->dni,
        ]);

        return redirect()->route('profile.personalData', $profile->user_id)->with('success', 'Perfil actualizado con éxito.');
    }

    /**
     * Actualiza el resumen personal del perfil ("about me").
     */
    public function updateProfileSummary($profileId, Request $request)
    {
        $request->validate([
            'profile_summary' => 'nullable|string|max:1000',
        ]);

        $profile = UserProfile::findOrFail($profileId);
        $profile->update([
            'profile_summary' => $request->profile_summary,
        ]);

        return 'Resumen actualizado correctamente!';
    }

    /**
     * Actualiza educación.
     */
    public function updateProfileEducation($profileId, Request $request)
    {
        $request->validate([
            'education' => 'nullable|string|max:1000',
        ]);

        $profile = UserProfile::findOrFail($profileId);
        $profile->update([
            'education' => $request->education,
        ]);

        return 'Education actualizado correctamente!';
    }

    /**
     * Actualiza skills del perfil.
     */
    public function updateProfileSkill($profileId, Request $request)
    {
        $request->validate([
            'skills' => 'nullable|string|max:1000',
        ]);

        $profile = UserProfile::findOrFail($profileId);
        $profile->update([
            'skills' => $request->skills,
        ]);

        return 'Habilidades actualizadas correctamente!';
    }

    /**
     * Devuelve todas las publicaciones del user.
     */
    public function showPubs()
    {
        $userId = $this->authService->getAuthenticatedUser()->id;
        return $this->jobService->showAllPubsForId($userId);
    }

    /**
     * Devuelve los postulantes de un trabajo.
     */
    public function showPostulants($jobId)
    {
        $job = $this->jobService->show($jobId);
        return $job->applications()->with('userProfile')->get();
    }

    /**
     * Sube una nueva foto de perfil (y borra la vieja).
     */
    public function uploadPicture(Request $request)
    {
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpg,png,jpeg,gif|max:2048',
        ]);

        $user = $this->authService->getAuthenticatedUser();
        $profile = UserProfile::where('user_id', $user->id)->first();

        if (!$profile) {
            return response()->json(['error' => 'Perfil no encontrado.'], 404);
        }

        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('profile_pictures', $fileName, 'public');

            if ($profile->profile_picture) {
                Storage::disk('public')->delete($profile->profile_picture);
            }

            $profile->profile_picture = $filePath;
        }

        $profile->save();

        return 'Foto de perfil actualizada exitosamente.';
    }

    /**
     * Elimina la foto de perfil actual.
     */
    public function deletePicture()
    {
        $user = $this->authService->getAuthenticatedUser();
        $profile = $user->profile;

        if ($profile && $profile->profile_picture) {
            Storage::disk('public')->delete($profile->profile_picture);
            $profile->profile_picture = null;
            $profile->save();

            return 'Foto de perfil eliminada exitosamente.';
        }

        return 'No hay foto de perfil para eliminar.';
    }
}
