<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskCreated extends Notification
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
            ->subject('New Task Created')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('A new task has been created for you.')
            ->line('**Title:** ' . $this->task->title)
            ->line('**Priority:** ' . ucfirst($this->task->priority))
            ->line('**Due Date:** ' . $this->task->due_date->format('M d, Y'))
            ->action('View Task', url('/tasks/' . $this->task->id))
            ->line('Thank you for using our application!');
    }
}
