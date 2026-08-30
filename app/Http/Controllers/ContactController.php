<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use App\Notifications\LeadAcknowledgement;
use App\Notifications\LeadSubmitted;
use App\Services\AdminNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('contact.create');
    }

    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        $message = ContactMessage::query()->create([
            ...$request->safe()->only(['name', 'email', 'phone', 'subject', 'message']),
            'status' => 'new',
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 1000, ''),
        ]);

        app(AdminNotifier::class)->send('New contact message', $message->name.' sent a website enquiry.', url('/stnapanel/contact-messages/'.$message->getKey().'/edit'));

        try {
            Notification::route('mail', config('mail.to.address'))->notify(
                LeadSubmitted::forContact($message)
            );
            Notification::route('mail', $message->email)->notify(
                LeadAcknowledgement::forContact($message)
            );
        } catch (\Throwable $exception) {
            report($exception);

            return to_route('contact.create')->with('error', 'Your message was saved, but the confirmation email could not be delivered. Please contact us directly if your request is urgent.');
        }

        return to_route('contact.create')->with('success', 'Your message was sent successfully. A confirmation email has been sent to you.');
    }
}
