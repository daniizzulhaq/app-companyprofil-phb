<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_password_link_can_be_requested_and_used(): void
    {
        Notification::fake();
        $user = User::factory()->admin()->create();

        $this->get('/admin/forgot-password')->assertOk();
        $this->post('/admin/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
            $this->get('/admin/reset-password/'.$notification->token)->assertOk();

            $this->post('/admin/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'new-password1',
                'password_confirmation' => 'new-password1',
            ])->assertSessionHasNoErrors()->assertRedirect(route('login'));

            return true;
        });
    }
}
