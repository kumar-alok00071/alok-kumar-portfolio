<?php

namespace App\Services;

use App\Models\ContactEnquiry;

class WhatsAppLinkBuilder
{
    public function normalizedNumber(): ?string
    {
        $raw = config('portfolio.whatsapp_number');

        if (! is_string($raw) || trim($raw) === '') {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $raw);

        return is_string($digits) && $digits !== '' ? $digits : null;
    }

    public function forGreeting(?string $message = null): ?string
    {
        $number = $this->normalizedNumber();

        if ($number === null) {
            return null;
        }

        $text = $message && trim($message) !== ''
            ? trim($message)
            : 'Hi Alok, I saw your developer portfolio and would like to connect regarding an opportunity.';

        return 'https://wa.me/'.$number.'?text='.rawurlencode($text);
    }

    public function forEnquiry(ContactEnquiry $enquiry): ?string
    {
        $lines = [
            'Hi Alok, new portfolio enquiry:',
            'Name: '.$enquiry->name,
            'Email: '.$enquiry->email,
        ];

        if ($enquiry->company) {
            $lines[] = 'Company: '.$enquiry->company;
        }

        if ($enquiry->opportunity) {
            $lines[] = 'Role: '.$enquiry->opportunity;
        }

        $lines[] = '';
        $lines[] = 'Message:';
        $lines[] = $enquiry->message;

        return $this->forGreeting(implode("\n", $lines));
    }
}
