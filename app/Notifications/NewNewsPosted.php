<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\News;

class NewNewsPosted extends Notification
{
    use Queueable;

    protected $news;

    public function __construct(News $news)
    {
        $this->news = $news;
    }

    public function via($notifiable)
    {
        return ['database']; // you can add 'mail' if you want emails
    }

    public function toDatabase($notifiable)
    {
        return [
            'news_id' => $this->news->news_id,
            'title' => $this->news->title,
            'message' => 'A new announcement has been posted.',
        ];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('New Announcement')
                    ->line('A new announcement has been posted: ' . $this->news->title)
                    ->action('View News', url(route('news.view', $this->news->news_id)));
    }
}
