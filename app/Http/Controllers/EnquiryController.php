<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnquiryRequest;
use App\Mail\EnquiryReceived;
use App\Support\Catalog;
use App\Support\Site;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class EnquiryController extends Controller
{
    public function store(EnquiryRequest $request, Catalog $catalog, Site $site): JsonResponse
    {
        // Honeypot: real visitors never see or fill this field. Pretend success so bots learn nothing.
        if (filled($request->input('website'))) {
            return response()->json(['ok' => true]);
        }

        $recipient = $site->enquiryRecipient();

        if ($recipient === null || ! $this->mailTransportIsReal()) {
            Log::error('Enquiry form is not connected: set ENQUIRY_TO_EMAIL and the MAIL_* values in .env.');

            return response()->json([
                'message' => "Our contact form isn't connected yet, so this message could not be delivered.",
            ], 503);
        }

        $enquiry = $request->enquiry();

        try {
            Mail::to($recipient)->send(new EnquiryReceived($enquiry, $catalog->serviceLabel($enquiry['service'])));
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'message' => "We couldn't deliver your message just now. Please try again in a few minutes.",
            ], 502);
        }

        return response()->json(['ok' => true]);
    }

    /**
     * In production the log and array mailers only write to a file or memory, so a visitor
     * would be told their message was sent when nobody received it. Refuse honestly instead.
     * In local development they are allowed so the form can be tested without an SMTP account.
     */
    private function mailTransportIsReal(): bool
    {
        return ! app()->isProduction() || ! in_array((string) config('mail.default'), ['log', 'array'], true);
    }
}
