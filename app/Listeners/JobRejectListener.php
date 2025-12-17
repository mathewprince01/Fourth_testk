<?php

namespace App\Listeners;

use App\Events\RejectEvent;
use App\Mail\JobRejectMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class JobRejectListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(RejectEvent $event): void
    {
        $freelancer_name = $event->freelancer_name;
        $freelancer_email = $event->freelancer_email;
        Mail::to($freelancer_email)->send(new JobRejectMail($freelancer_name));
    }
}
