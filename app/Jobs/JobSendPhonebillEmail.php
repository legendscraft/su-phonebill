<?php

namespace App\Jobs;

use App\Mail\PhonebillMailTemplate;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class JobSendPhonebillEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    protected $phonebill_mail_template;

    public $tries = 5;


    /**
     * Create a new job instance.
     */
    public function __construct( PhonebillMailTemplate $phonebill_mail_template)
    {
        $this->phonebill_mail_template = $phonebill_mail_template;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            Log::info('Attempting to send email to: ' . $this->phonebill_mail_template->email_recipient);
            Mail::to($this->phonebill_mail_template->email_recipient)->send($this->phonebill_mail_template);
            Log::info('Email sent successfully.');
        } catch (Exception $exception) {
            Log::error('Error sending email: ' . $exception->getMessage());
        }
    }
}
