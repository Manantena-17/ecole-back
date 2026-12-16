<?php

namespace App\Services;

use App\Exceptions\AiUnavailableException;
use App\Models\Course;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class AiDescriptionService
{
    public function generate(Course $course): string
    {
        $key   = config('services.openai.key');
        $model = config('services.openai.model');

        if (! $key || ! $model) {
            throw new AiUnavailableException('clé API ou modèle non configuré.');
        }

        $system = 'Tu es un expert en marketing de formation. Tu rédiges des descriptions courtes '
            . 'et percutantes pour des pages de cours en ligne. Réponds uniquement en français. '
            . 'Maximum 4 phrases.';

        $user = "Génère une description marketing pour ce cours :\n"
            . "Titre : {$course->title}\n"
            . "Durée : {$course->duration_hours} heures\n"
            . "Formateur spécialisé en : {$course->instructor->specialty}";

        try {
            $response = Http::baseUrl(rtrim(config('services.openai.base_url'), '/'))
                ->withToken($key)
                ->acceptJson()
                ->timeout(30)
                ->post('/chat/completions', [
                    'model'    => $model,
                    'messages' => [
                        ['role' => 'system', 'content' => $system],
                        ['role' => 'user',   'content' => $user],
                    ],
                ]);
        } catch (ConnectionException $e) {
            throw new AiUnavailableException('fournisseur injoignable (erreur réseau).');
        }

        if ($response->failed()) {
            $reason = match ($response->status()) {
                401, 403 => 'clé API invalide.',
                429      => 'quota dépassé.',
                default  => 'erreur du fournisseur (HTTP ' . $response->status() . ').',
            };
            throw new AiUnavailableException($reason);
        }

        $text = trim((string) $response->json('choices.0.message.content'));

        if ($text === '') {
            throw new AiUnavailableException('réponse vide du fournisseur.');
        }

        return $text;
    }
}
