<?php

namespace App\Listeners;

use App\Events\AcceptEvent;
use App\Mail\JobAcceptMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class JobAcceptListener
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
    public function handle(AcceptEvent $event): void
    {
        $freelancer_name  = $event->freelancer_name;
        $freelancer_email = $event->freelancer_email;
        Mail::to($freelancer_email)->send(new JobAcceptMail($freelancer_name));
    }
}
