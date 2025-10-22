<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskCompleted extends Notification
{
    use Queueable;

    public function __construct(
        private Task $task
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Task Completed! 🎉')
            ->greeting('Congratulations ' . $notifiable->name . '!')
            ->line('You have successfully completed a task.')
            ->line('**Title:** ' . $this->task->title)
            ->line('**Completed on:** ' . now()->format('M d, Y'))
            ->action('View Task', url('/tasks/' . $this->task->id))
            ->line('Great job! Keep up the excellent work!');
    }
}
