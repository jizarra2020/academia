<?php

namespace App\Notifications;

use App\Models\Prompt;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PromptStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    public Prompt $prompt;

    public string $newStatus;

    public ?string $adminNotes;

    public string $action;

    /**
     * Create a new notification instance.
     *
     * @param  string  $action  - 'approved', 'rejected', 'updated', 'suspended'
     */
    public function __construct(Prompt $prompt, string $newStatus, string $action = 'updated', ?string $adminNotes = null)
    {
        $this->prompt = $prompt;
        $this->newStatus = $newStatus;
        $this->action = $action;
        $this->adminNotes = $adminNotes;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $statusLabels = [
            'active' => 'Activo',
            'pending' => 'Pendiente',
            'suspended' => 'Suspendido',
            'rejected' => 'Rechazado',
        ];
        $statusLabel = $statusLabels[$this->newStatus] ?? ucfirst($this->newStatus);

        $mail = (new MailMessage)
            ->subject('Tu prompt "'.$this->prompt->title.'" ha sido actualizado')
            ->greeting('¡Hola '.$notifiable->name.'!');

        switch ($this->action) {
            case 'approved':
                $mail->line('¡Felicidades! Tu prompt **"'.$this->prompt->title.'"** ha sido **aprobado** y ahora está publicado.')
                    ->line('Ya está visible para todos los usuarios en la plataforma.');
                break;

            case 'rejected':
                $mail->line('Lamentamos informarte que tu prompt **"'.$this->prompt->title.'"** ha sido **rechazado**.')
                    ->line('Por favor revisa los comentarios del revisor y realiza los cambios necesarios.');
                break;

            case 'suspended':
                $mail->line('Tu prompt **"'.$this->prompt->title.'"** ha sido **suspendido** temporalmente.')
                    ->line('Ya no es visible públicamente. Contacta con soporte si tienes dudas.');
                break;

            case 'updated':
                $mail->line('El administrador ha realizado cambios en tu prompt **"'.$this->prompt->title.'"**.')
                    ->line('El estado actual es: **'.$statusLabel.'**.');
                break;

            default:
                $mail->line('El estado de tu prompt **"'.$this->prompt->title.'"** ha cambiado a: **'.$statusLabel.'**.');
        }

        if ($this->adminNotes) {
            $mail->line('---')
                ->line('**Comentarios del administrador:**')
                ->line($this->adminNotes);
        }

        $mail->action('Ver prompt', route('prompts.show', $this->prompt->slug))
            ->line('Gracias por ser parte de Elitmaster Academy.');

        return $mail;
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'prompt_id' => $this->prompt->id,
            'prompt_title' => $this->prompt->title,
            'new_status' => $this->newStatus,
            'action' => $this->action,
            'admin_notes' => $this->adminNotes,
        ];
    }
}
