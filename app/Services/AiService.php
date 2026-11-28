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
            'q' => 'choose and cut fraser fir banner elk hours',
            'a' => 'Frostbough runs late November through December, typically 9am–5pm. Call (828) 555-0179 or reserve online.',
        ],
        [
            'q' => 'wagon ride weekends upper field',
            'a' => 'Wagon loops run on peak weekends and attach to visit reservations.',
        ],
        [
            'q' => 'pre cut lot quick pickup',
            'a' => 'Pre-cuts refresh daily for guests who need a faster stop.',
        ],
        [
            'q' => 'wholesale christmas trees churches lots',
            'a' => 'Wholesale lots are by appointment with height mixes and baling specs on the order.',
        ],
        [
            'q' => 'wreath sizes door swag',
            'a' => 'Fresh wreaths and swags are inventory-tracked — popular 24-inch sizes sell out on peak Saturdays.',
        ],
        [
            'q' => 'price tree height 6 7 8 foot',
            'a' => 'Pricing follows height band and species. Tagged fields show bands before you cut.',
        ],
        [
            'q' => 'boone blowing rock service area',
            'a' => 'We serve Banner Elk, Boone, Blowing Rock, Newland, and High Country wholesale buyers.',
        ],
        [
            'q' => 'baling netting roof rack help',
            'a' => 'Staff help with shaking, netting, and loading tips for roof racks and truck beds.',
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
            'blog' => "Write a concise SEO blog post outline and intro for an asbestos testing laboratory about: {$prompt}",
            'description' => "Write a compelling service description for asbestos testing / lab analysis: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for an asbestos testing SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this asbestos testing / lab operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Frostbough Tree Farm. We grow choose-and-cut and wholesale Christmas trees in Banner Elk. Ask about firs, hours, or wholesale — or call (828) 555-0179.';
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
                        'content' => 'You are the Frostbough Tree Farm assistant for a Banner Elk, NC Christmas tree farm. Be concise about choose-and-cut, pre-cuts, wagon rides, and wholesale. Never invent pesticide or certification claims.',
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
                            ['text' => "You are the Frostbough Tree Farm assistant for a Banner Elk, NC Christmas tree farm. Be concise about choose-and-cut, pre-cuts, wagon rides, and wholesale. Never invent pesticide or certification claims.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
