<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'travel concierge service portland reservation itinerary trip',
            'a' => 'Fernroute runs trip briefs, reservation-match desks, itinerary stacks, kit routing, lodging logistics, and trip-week support for Portland travelers.',
        ],
        [
            'q' => 'trip brief dates cities guest count',
            'a' => 'Fernroute stores reservation windows and the first lodging hold with the brief.',
        ],
        [
            'q' => 'reservation match desk venue notes',
            'a' => 'Match jobs publish confirm times and venue notes.',
        ],
        [
            'q' => 'itinerary stack entry backup venue',
            'a' => 'Itinerary jobs store entry notes and backup venues.',
        ],
        [
            'q' => 'portland lake oswego beaverton vancouver service area',
            'a' => 'We serve Portland, Willamette Valley, and Pacific Northwest travel concierge corridors.',
        ],
        [
            'q' => 'cost price concierge estimate',
            'a' => 'Fees depend on days and reservation depth. Fernroute quotes after the brief.',
        ],
        [
            'q' => 'whatsapp concierge status',
            'a' => 'Message Fernroute on WhatsApp or call (503) 555-2502 for trip status.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise blog post outline and intro for a travel concierge service about: {$prompt}",
            'description' => "Write a compelling service description for a travel concierge service: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a travel concierge service ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this travel concierge service operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Fernroute Concierge. We run Portland travel concierge and reservation matches. Ask about planning - or call (503) 555-2502.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Fernroute Concierge assistant for a Portland, OR travel concierge service. Be concise about trips, reservations, and kits. Never invent venue availability, ticket inventory, or unsafe travel advice.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Fernroute Concierge assistant for a Portland, OR travel concierge service. Be concise about trips, reservations, and kits. Never invent venue availability, ticket inventory, or unsafe travel advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
