<?php

namespace App\Notifications;

use App\Models\Club;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NewClubProposalNotification extends Notification
{
    use Queueable;

    protected $clubProposal;
    protected $studentId;

    /**
     * Create a new notification instance.
     */
    public function __construct(Club $clubProposal, $studentId)
    {
        $this->clubProposal = $clubProposal;
        $this->studentId = $studentId;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable)
    {
        return ['database', 'mail']; // You can use 'database' only if you want in-app notifications
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('New Club Proposal Submitted')
                    ->line('A new club proposal has been submitted: ' . $this->clubProposal->clubname)
                    ->action('View Proposal', url('/club/proposals'))
                    ->line('Proposed by Student ID: ' . $this->studentId);
    }

    /**
     * Store in database (for in-app notifications)
     */
    public function toDatabase($notifiable)
    {
        return [
            'club_id' => $this->clubProposal->clubid,
            'club_name' => $this->clubProposal->clubname,
            'proposer_id' => $this->studentId,
            'message' => 'A new club proposal has been submitted.',
        ];
    }
}
