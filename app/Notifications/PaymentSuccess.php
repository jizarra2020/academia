<?php

namespace App\Notifications;

use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentSuccess extends Notification implements ShouldQueue
{
    use Queueable;

    public $transaction;

    /**
     * Create a new notification instance.
     */
    public function __construct(Transaction $transaction)
    {
        $this->transaction = $transaction;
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
        return (new MailMessage)
            ->subject('Recibo de tu compra en Elitmaster Academy')
            ->greeting('¡Hola '.$notifiable->name.'!')
            ->line('Gracias por tu compra. Aquí están los detalles de tu transacción:')
            ->line('Producto: '.$this->transaction->item_type.' #'.$this->transaction->item_id)
            ->line('Monto: $'.number_format($this->transaction->amount, 2))
            ->line('ID de Transacción: '.$this->transaction->payment_reference) // Assuming payment_reference holds the PayPal ID but code used transaction_id?
            ->action('Ver mis cursos', route('my.courses')) // NEED TO CHECK IF ROUTE EXISTS
            ->line('¡Gracias por confiar en nosotros!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
