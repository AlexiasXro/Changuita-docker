<?php

// app/Mail/PasswordResetMail.php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public $token;

    /**
     * Create a new message instance.
     *Clase responsable del envío del correo de restablecimiento de contraseña.
     *
     * Esta clase construye el email que el usuario recibirá cuando solicite
     * un restablecimiento de contraseña. Incluye el token necesario para
     * completar el proceso.
     * @param  string  $token
     * @return void
     */
    public function __construct($token)
    {
        $this->token = $token;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.password_reset')
                    ->with(['token' => $this->token]);
    }
}

