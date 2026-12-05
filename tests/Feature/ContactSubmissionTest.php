<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ContactSubmissionTest extends TestCase
{
    use RefreshDatabase;

    private function message(): array
    {
        return [
            'name' => '  Example Visitor  ',
            'email' => '  VISITOR@example.test  ',
            'subject' => '  Course question  ',
            'message' => '  Please provide course information.  ',
        ];
    }

    public function test_valid_message_is_trimmed_normalized_and_persisted(): void
    {
        $this->post('/contact', $this->message())
            ->assertRedirect('/contact')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('contact_messages', [
            'sender_name' => 'Example Visitor',
            'sender_email' => 'visitor@example.test',
            'subject' => 'Course question',
            'message' => 'Please provide course information.',
        ]);
    }

    public function test_invalid_fields_do_not_write(): void
    {
        $this->from('/contact')->post('/contact', [
            'name' => 'A', 'email' => 'invalid', 'subject' => 'ab', 'message' => 'short',
        ])->assertRedirect('/contact')->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_identical_message_is_blocked_for_60_seconds(): void
    {
        $this->post('/contact', $this->message())->assertSessionHas('status');
        $this->from('/contact')->post('/contact', $this->message())->assertSessionHasErrors('message');
        $this->assertDatabaseCount('contact_messages', 1);

        $this->travel(61)->seconds();
        $this->post('/contact', $this->message())->assertSessionHas('status');
        $this->assertDatabaseCount('contact_messages', 2);
    }

    public function test_safe_failure_preserves_input_without_claiming_success(): void
    {
        Schema::drop('contact_messages');

        $this->from('/contact')->post('/contact', $this->message())
            ->assertRedirect('/contact')
            ->assertSessionHasErrors('message')
            ->assertSessionHasInput('subject', 'Course question')
            ->assertSessionMissing('status');
    }

    public function test_contact_message_content_is_not_visible_in_the_public_page(): void
    {
        $data = $this->message();
        $data['message'] = '<script>alert(123)</script>';
        $this->post('/contact', $data)->assertRedirect('/contact');

        $this->assertSame('<script>alert(123)</script>', ContactMessage::query()->value('message'));
        $this->get('/contact')->assertDontSee('<script>alert(123)</script>', false);
    }

    public function test_submission_rate_limit_returns_429(): void
    {
        for ($index = 0; $index < 5; $index++) {
            $data = $this->message();
            $data['subject'] = 'Question '.$index;
            $this->post('/contact', $data)->assertRedirect('/contact');
        }

        $this->post('/contact', $this->message())->assertTooManyRequests();
        $this->assertDatabaseCount('contact_messages', 5);
    }
}
