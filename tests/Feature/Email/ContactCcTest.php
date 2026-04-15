<?php

namespace Tests\Feature\Email;

use App\Mail\ContactConfirmationMail;
use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactCcTest extends TestCase
{
    public function test_contact_form_send_cc_recipients(): void
    {
        Mail::fake();

        $ccRecipients = [
            'hello@abifateknikindonesia.com',
            'admin@abifateknikindonesia.com',
            'heru@abifateknikindonesia.com',
            'ibansyah@abifateknikindonesia.com',
            'ishaq@abifateknikindonesia.com',
            'nugraha@abifateknikindonesia.com',
            'sales@abifateknikindonesia.com',
            'admin@abi-fa.net',
        ];
        $expected = array_values(array_unique(array_filter($ccRecipients)));

        $payload = [
            'name' => 'Test User',
            'email' => 'sender@example.com',
            'phone' => '081234567890',
            'subject' => 'Test Subject',
            'message' => 'Hello from contact form',
        ];

        $response = $this->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->post(route('contact.submit'), $payload);

        $response->assertStatus(200);
        $this->assertSame('OK', $response->getContent());

        Mail::assertSent(ContactFormMail::class, function (ContactFormMail $mail) use ($expected) {
            return $mail->ccRecipients === $expected;
        });

        Mail::assertSent(ContactConfirmationMail::class, function (ContactConfirmationMail $mail) use ($expected) {
            return $mail->ccRecipients === $expected;
        });
    }
}

