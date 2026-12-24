<?php

namespace App\Http\Controllers;

use App\Mail\ContactEnquiryReceived;
use App\Models\ContactEnquiry;
use App\Services\WhatsAppLinkBuilder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class ContactEnquiryController extends Controller
{
    public function __invoke(Request $request, WhatsAppLinkBuilder $whatsApp): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'company' => ['nullable', 'string', 'max:160'],
            'opportunity' => ['nullable', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:5000'],
            'consent' => ['accepted'],
            'website' => ['prohibited'],
        ]);

        $enquiry = ContactEnquiry::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'company' => $validated['company'] ?? null,
            'opportunity' => $validated['opportunity'] ?? null,
            'message' => $validated['message'],
            'consent' => true,
        ]);

        $whatsappUrl = $whatsApp->forEnquiry($enquiry);
        $notificationEmail = config('portfolio.contact_email');
        $emailSent = false;

        if (is_string($notificationEmail) && trim($notificationEmail) !== '') {
            try {
                Mail::to(trim($notificationEmail))->send(
                    (new ContactEnquiryReceived($enquiry))
                        ->replyTo($enquiry->email, $enquiry->name),
                );
                $emailSent = true;
            } catch (TransportExceptionInterface $exception) {
                Log::error('Portfolio contact notification could not be delivered.', [
                    'enquiry_id' => $enquiry->id,
                    'exception' => $exception,
                ]);

                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json([
                        'message' => 'Your enquiry was saved, but its email notification could not be sent. There is no need to submit it again.',
                        'email_sent' => false,
                        'whatsapp_url' => $whatsappUrl,
                    ], 201);
                }

                return back()->with('status', 'Your enquiry was saved, but its email notification could not be sent. There is no need to submit it again.');
            }
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => 'Thanks for reaching out. Your enquiry has been received.',
                'email_sent' => $emailSent,
                'whatsapp_url' => $whatsappUrl,
            ], 201);
        }

        return back()->with('status', 'Thanks for reaching out. Your enquiry has been received.');
    }
}
