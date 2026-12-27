<?php

namespace App\Notifications;

use App\Models\Course;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class CourseManualAccessGranted extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Course $course,
        public User $instructor,
        public ?string $customSubject = null,
        public ?string $customMessage = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $subject = $this->resolveSubject($notifiable);
        $message = $this->resolveMessage($notifiable);
        $accessUrl = route('courses.learn', $this->course->slug);

        $mailMessage = (new MailMessage)
            ->subject($subject)
            ->greeting('Hola, '.$notifiable->name.'.');

        foreach (preg_split("/\r\n|\n|\r/", $message) as $line) {
            $trimmedLine = trim((string) $line);

            if ($trimmedLine === '') {
                continue;
            }

            $mailMessage->line($trimmedLine);
        }

        return $mailMessage
            ->action('Acceder al curso', $accessUrl)
            ->line('Si no has iniciado sesión todavía, el sistema te pedirá autenticarte antes de abrir el curso.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'course_id' => $this->course->id,
            'course_title' => $this->course->title,
            'instructor_id' => $this->instructor->id,
            'instructor_name' => $this->instructor->name,
            'access_url' => route('courses.learn', $this->course->slug),
            'subject' => $this->resolveSubject($notifiable),
        ];
    }

    private function resolveSubject(object $notifiable): string
    {
        $subject = blank($this->customSubject)
            ? 'Has recibido acceso a un nuevo curso'
            : trim((string) $this->customSubject);

        return $this->replacePlaceholders($subject, $notifiable);
    }

    private function resolveMessage(object $notifiable): string
    {
        $message = blank($this->customMessage)
            ? 'Hola, {nombre_usuario}. {nombre_instructor}, instructor del curso “{nombre_curso}”, te ha concedido acceso a este curso. Para acceder al contenido, haz clic en el siguiente botón.'
            : trim((string) $this->customMessage);

        return $this->replacePlaceholders($message, $notifiable);
    }

    private function replacePlaceholders(string $value, object $notifiable): string
    {
        return Str::of($value)
            ->replace('{nombre_usuario}', (string) $notifiable->name)
            ->replace('{nombre_instructor}', $this->instructor->name)
            ->replace('{nombre_curso}', $this->course->title)
            ->toString();
    }
}
