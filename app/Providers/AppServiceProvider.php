<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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
        Password::defaults(fn () => Password::min(8)->letters()->numbers());

        // En ligne, tous les liens (et les QR codes) passent en HTTPS
        if ($this->app->isProduction()) {
            URL::forceScheme('https');
            config(['session.secure' => true]);
        }

        ResetPassword::toMailUsing(fn ($user, string $token) => (new MailMessage)
            ->subject('ClinicFlow : nouveau mot de passe')
            ->greeting("Bonjour {$user->prenom},")
            ->line('Vous avez demandé à changer votre mot de passe.')
            ->action('Choisir un nouveau mot de passe', route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->line("Ce lien expire dans 60 minutes. Si vous n'êtes pas à l'origine de la demande, ignorez ce message.")
            ->salutation('ClinicFlow'));
    }
}
