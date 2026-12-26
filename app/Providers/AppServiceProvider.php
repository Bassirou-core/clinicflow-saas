<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ResetPassword::toMailUsing(fn ($user, string $token) => (new MailMessage)
            ->subject('ClinicFlow : nouveau mot de passe')
            ->greeting("Bonjour {$user->prenom},")
            ->line('Vous avez demandé à changer votre mot de passe.')
            ->action('Choisir un nouveau mot de passe', route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->line("Ce lien expire dans 60 minutes. Si vous n'êtes pas à l'origine de la demande, ignorez ce message.")
            ->salutation('ClinicFlow'));
    }
}
