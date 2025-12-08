<?php


namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Notification;

class JobApplicationNotification extends Notification
{
    /**
     * Notificación enviada cuando un usuario se postula a un trabajo.
     *
     * Esta notificación se guarda en la base de datos (tabla: notifications)
     * y se utiliza para mostrar alertas en el panel del creador del trabajo.
     *
     * Estructura almacenada en la base de datos:
     * [
     *     'job_id'         => int,
     *     'applicant_name' => string,
     *     'job_title'      => string,
     *     'message'        => string,
     *     'created_at'     => datetime,
     * ]
     */
    use Queueable;

    protected $applicantName;
    protected $jobTitle;

    protected $jobId ;
    public function __construct($applicantName, $jobTitle , $jobId)
    {
        $this->applicantName = $applicantName;
        $this->jobTitle = $jobTitle;
        $this->jobId = $jobId;
    }

    public function via($notifiable)
    {
        return ['database']; // Usamos solo la base de datos para las notificaciones
    }

    public function toDatabase($notifiable)
    {
        return [
            'job_id' => $this->jobId,
            'applicant_name' => $this->applicantName,
            'job_title' => $this->jobTitle,
            'message' => "{$this->applicantName} se ha postulado para el trabajo '{$this->jobTitle}'",
            'created_at' => now(),

        ];
    }
}


