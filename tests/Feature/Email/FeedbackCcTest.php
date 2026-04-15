<?php

namespace Tests\Feature\Email;

use App\Mail\FeedbackConfirmationMail;
use App\Mail\FeedbackMail;
use App\Models\Api\MasterTicketing;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;
use Mockery;

class FeedbackCcTest extends TestCase
{
    public function test_feedback_form_send_cc_recipients(): void
    {
        Mail::fake();

        $ticket = (object) [
            'number_master_ticketing' => 'MTK/010125/0001',
        ];

        // Prevent real DB queries in this test environment.
        $masterTicketingMock = Mockery::mock('alias:' . MasterTicketing::class);
        $masterTicketingMock
            ->shouldReceive('generateFromPrefrensi')
            ->andReturn($ticket->number_master_ticketing);
        $masterTicketingMock
            ->shouldReceive('create')
            ->andReturn($ticket);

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
            'subject' => 'Test Feedback Subject',
            'description' => 'Test Feedback Description',
            'priority' => 'low',
        ];

        $response = $this->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->post(route('feedback.submit'), $payload);

        $response->assertStatus(200);
        $this->assertSame('OK', $response->getContent());

        Mail::assertSent(FeedbackMail::class, function (FeedbackMail $mail) use ($expected) {
            return $mail->ccRecipients === $expected;
        });

        Mail::assertSent(FeedbackConfirmationMail::class, function (FeedbackConfirmationMail $mail) use ($expected) {
            return $mail->ccRecipients === $expected;
        });
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}

