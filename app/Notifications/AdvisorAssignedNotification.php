<?php

namespace App\Notifications;

use App\Models\Club;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class AdvisorAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $club;

    /**
     * Create a new notification instance.
     */
    public function __construct(Club $club)
    {
        $this->club = $club;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable): array
    {
        return ['mail', 'database']; // send email + store in DB
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Advisor Assignment')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line("You have been assigned as the advisor for the club: {$this->club->clubname}.")
            ->line('Please log in to the system to view your responsibilities.')
            ->salutation('Regards, Club Management System');
    }

    /**
     * Get the array representation of the notification (for database storage).
     */
    public function toArray($notifiable): array
    {
        return [
            'title'   => 'Advisor Assigned',
            'message' => "You have been assigned as the advisor for the club: {$this->club->clubname}",
            'club_id' => $this->club->clubid,
        ];
    }
}
