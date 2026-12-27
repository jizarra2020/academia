<?php

namespace App\Notifications;

use App\Models\Resource;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResourceStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    public Resource $resource;

    public string $newStatus;

    public ?string $adminNotes;

    /**
     * Create a new notification instance.
     */
    public function __construct(Resource $resource, string $newStatus, ?string $adminNotes = null)
    {
        $this->resource = $resource;
        $this->newStatus = $newStatus;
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
        $statusLabels = Resource::getStatuses();
        $statusLabel = $statusLabels[$this->newStatus] ?? $this->newStatus;

        $mail = (new MailMessage)
            ->subject('Tu recurso "'.$this->resource->title.'" ha sido actualizado')
            ->greeting('¡Hola '.$notifiable->name.'!');

        switch ($this->newStatus) {
            case Resource::STATUS_ACTIVE:
                $mail->line('¡Felicidades! Tu recurso **"'.$this->resource->title.'"** ha sido **aprobado** y ahora está publicado.')
                    ->line('Ya está visible para todos los usuarios en la biblioteca.');
                break;

            case Resource::STATUS_REJECTED:
                $mail->line('Lamentamos informarte que tu recurso **"'.$this->resource->title.'"** ha sido **rechazado**.')
                    ->line('Por favor revisa los comentarios del revisor y realiza los cambios necesarios.');
                break;

            case Resource::STATUS_HIDDEN:
                $mail->line('Tu recurso **"'.$this->resource->title.'"** ha sido **ocultado** temporalmente.')
                    ->line('Ya no es visible públicamente. Contacta con soporte si tienes dudas.');
                break;

            default:
                $mail->line('El estado de tu recurso **"'.$this->resource->title.'"** ha cambiado a: **'.$statusLabel.'**.');
        }

        if ($this->adminNotes) {
            $mail->line('---')
                ->line('**Comentarios del revisor:**')
                ->line($this->adminNotes);
        }

        $mail->action('Ver recurso', route('partner.resources.edit', $this->resource->id))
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
            'resource_id' => $this->resource->id,
            'resource_title' => $this->resource->title,
            'new_status' => $this->newStatus,
            'admin_notes' => $this->adminNotes,
        ];
    }
}
