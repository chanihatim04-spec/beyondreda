<?php

namespace App\Support;

class WhatsApp
{
    /**
     * Build the WhatsApp link, optionally with a pre-filled message.
     */
    public static function link(?string $message = null): string
    {
        $url = config('services.beyondreda.whatsapp');

        if ($message === null || $message === '') {
            return $url;
        }

        return $url.(str_contains($url, '?') ? '&' : '?').'text='.rawurlencode($message);
    }

    /**
     * Pre-filled message for ordering a subscription.
     */
    public static function orderMessage(string $plan, string $price, ?int $devices = null): string
    {
        $lines = [
            'Bonjour Beyond Reda 👋',
            'Je souhaite commander :',
            '📺 Abonnement : '.$plan,
        ];

        if ($devices !== null) {
            $lines[] = '📱 Appareils : '.$devices;
        }

        $lines[] = '💰 Prix : '.$price.' DH';
        $lines[] = 'Merci !';

        return implode("\n", $lines);
    }
}
