<?php

namespace App\Notifications;

use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewPurchaseNotification extends Notification
{
    use Queueable;

    protected $transaction;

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
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $item = $this->transaction->item;
        $itemName = $item->title ?? $item->name ?? 'Producto';

        $typeName = match ($this->transaction->type) {
            'course_purchase' => 'curso',
            'service_purchase' => 'servicio',
            'service_package_purchase' => 'paquete de servicio',
            'resource_purchase' => 'recurso',
            'prompt_purchase' => 'prompt',
            'plan_purchase' => 'plan',
            default => 'producto',
        };

        return [
            'title' => '¡Compra exitosa!',
            'message' => "Has adquirido el {$typeName}: {$itemName}",
            'icon' => 'bag-check',
            'transaction_id' => $this->transaction->id,
            'item_type' => $this->transaction->type,
            'amount' => $this->transaction->amount,
            'url' => route('account.purchases'),
        ];
    }
}
