<?php

namespace Tests\Feature;

use App\Mail\EnquiryReceived;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EnquiryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['site.enquiry_to' => 'owner@acme.test']);
    }

    /** @param  array<string, mixed>  $overrides */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'mode' => 'enquiry',
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone' => '+1 555 123 4567',
            'service' => 'web-design-development',
            'message' => 'I need a new website for my small business.',
        ], $overrides);
    }

    public function test_enquiry_is_emailed_to_the_business_with_reply_to_the_visitor(): void
    {
        Mail::fake();

        $this->postJson('/contact', $this->payload())
            ->assertOk()
            ->assertJson(['ok' => true]);

        Mail::assertSent(EnquiryReceived::class, fn (EnquiryReceived $mail) => $mail->hasTo('owner@acme.test')
            && $mail->hasReplyTo('jane@example.com')
            && $mail->enquiry['mode'] === 'enquiry'
            && $mail->serviceLabel === 'Web Design & Development');
        Mail::assertSentCount(1);
    }

    public function test_quote_requests_keep_budget_and_timeline_but_enquiries_drop_them(): void
    {
        Mail::fake();

        $this->postJson('/contact', $this->payload(['mode' => 'quote', 'budget' => '$1,000 to $5,000', 'timeline' => 'Flexible']))
            ->assertOk();
        $this->postJson('/contact', $this->payload(['mode' => 'enquiry', 'budget' => '$1,000 to $5,000', 'timeline' => 'Flexible']))
            ->assertOk();

        Mail::assertSent(EnquiryReceived::class, fn (EnquiryReceived $m) => $m->enquiry['mode'] === 'quote'
            && $m->enquiry['budget'] === '$1,000 to $5,000'
            && $m->enquiry['timeline'] === 'Flexible');
        Mail::assertSent(EnquiryReceived::class, fn (EnquiryReceived $m) => $m->enquiry['mode'] === 'enquiry'
            && $m->enquiry['budget'] === ''
            && $m->enquiry['timeline'] === '');
    }

    public function test_the_email_renders_with_the_visitors_details(): void
    {
        $mailable = new EnquiryReceived([
            'mode' => 'quote', 'name' => 'Jane <b>Doe</b>', 'email' => 'jane@example.com', 'phone' => '',
            'service' => 'web-design-development', 'message' => "Line one\nLine two", 'budget' => 'Flexible', 'timeline' => '',
        ], 'Web Design & Development');

        $mailable->assertSeeInHtml('Quote request');
        $mailable->assertSeeInHtml('Jane &lt;b&gt;Doe&lt;/b&gt;', false); // HTML email escapes input
        $mailable->assertSeeInHtml('Not provided');
        $mailable->assertSeeInText('Web Design & Development', false); // plain-text email is not HTML-escaped
        $mailable->assertSeeInText('Line one');
    }

    public function test_invalid_input_returns_field_errors(): void
    {
        Mail::fake();

        $this->postJson('/contact', ['name' => 'J', 'email' => 'nope', 'service' => 'x', 'message' => 'short'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'service', 'message'])
            ->assertJsonPath('errors.email.0', 'Enter a valid email address, like name@example.com.')
            ->assertJsonPath('errors.message.0', 'Tell us a little more about what you need (at least 15 characters).');

        Mail::assertNothingSent();
    }

    public function test_phone_is_optional_but_validated_when_given(): void
    {
        Mail::fake();

        $this->postJson('/contact', $this->payload(['phone' => '']))->assertOk();
        $this->postJson('/contact', $this->payload(['phone' => 'abc']))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['phone']);
    }

    public function test_honeypot_submissions_look_successful_but_send_nothing(): void
    {
        Mail::fake();

        $this->postJson('/contact', $this->payload(['website' => 'http://spam.example']))
            ->assertOk()
            ->assertJson(['ok' => true]);

        Mail::assertNothingSent();
    }

    public function test_only_json_requests_are_accepted(): void
    {
        Mail::fake();

        $this->post('/contact', $this->payload())->assertForbidden();

        Mail::assertNothingSent();
    }

    public function test_form_is_honest_when_no_recipient_is_configured(): void
    {
        Mail::fake();
        config(['site.enquiry_to' => null]);

        $this->postJson('/contact', $this->payload())
            ->assertStatus(503)
            ->assertJsonPath('message', "Our contact form isn't connected yet, so this message could not be delivered.");

        Mail::assertNothingSent();
    }

    public function test_production_refuses_to_pretend_when_the_mailer_only_logs(): void
    {
        $this->app['env'] = 'production';
        config(['mail.default' => 'log']);

        $this->postJson('/contact', $this->payload())->assertStatus(503);
    }

    public function test_delivery_failures_return_a_friendly_error(): void
    {
        // A real SMTP transport pointed at a closed port fails immediately.
        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => '127.0.0.1',
            'mail.mailers.smtp.port' => 1,
            'mail.mailers.smtp.timeout' => 2,
        ]);

        $this->postJson('/contact', $this->payload())
            ->assertStatus(502)
            ->assertJsonPath('message', "We couldn't deliver your message just now. Please try again in a few minutes.");
    }

    public function test_enquiries_are_rate_limited_per_address(): void
    {
        Mail::fake();

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/contact', $this->payload())->assertOk();
        }

        $this->postJson('/contact', $this->payload())
            ->assertStatus(429)
            ->assertJsonPath('message', 'Too many messages from this connection. Please wait a few minutes and try again.');

        Mail::assertSentCount(5);
    }
}
