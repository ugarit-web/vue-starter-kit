<?php

namespace Tests\Feature\Auth;

use Apps\Auth\Models\User;
use Heritage\Auth\Notifications\VerifyEmail;
use Heritage\Foundation\Testing\RefreshDatabase;
use Heritage\Support\Facades\Notification;
use Tests\TestCase;

class VerificationNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_sends_verification_notification(): void
    {
        Notification::fake();

        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->post(route('verification.send'))
            ->assertRedirect(route('home'));

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_does_not_send_verification_notification_if_email_is_verified(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('verification.send'))
            ->assertRedirect('/dashboard');

        Notification::assertNothingSent();
    }
}
