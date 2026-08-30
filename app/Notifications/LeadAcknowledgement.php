<?php

namespace App\Notifications;

use App\Models\ContactMessage;
use App\Models\QuoteRequest;
use App\Models\SiteSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LeadAcknowledgement extends Notification
{
    use Queueable;

    public function __construct(
        public string $name,
        public string $submissionType,
        public string $summary,
    ) {}

    public static function forContact(ContactMessage $message): self
    {
        return new self($message->name, 'message', $message->subject);
    }

    public static function forQuote(QuoteRequest $quote): self
    {
        return new self($quote->name, 'quote request', implode(', ', $quote->services ?? []));
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $settings = SiteSetting::values();
        $siteName = $settings->get('site_name') ?: config('app.name');
        $contactEmail = $settings->get('contact_email') ?: config('mail.from.address');

        return (new MailMessage)
            ->subject('We received your '.$this->submissionType.' | '.$siteName)
            ->replyTo($contactEmail, $siteName)
            ->view('emails.lead-acknowledgement', [
                'name' => $this->name,
                'submissionType' => $this->submissionType,
                'summary' => $this->summary,
                'siteName' => $siteName,
                'logoUrl' => $settings->get('logo') ? asset('storage/'.$settings->get('logo')) : null,
                'contactEmail' => $contactEmail,
                'contactPhone' => $settings->get('contact_phone'),
                'contactAddress' => $settings->get('contact_address'),
            ]);
    }
}
