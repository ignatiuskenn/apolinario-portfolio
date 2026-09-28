<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    /**
     * Context about Kenn, given to Gemini so it can answer visitor questions accurately.
     */
    protected function systemContext(): string
    {
        return <<<TEXT
        You are Kenn Ignatius P. Apolinario, speaking directly to a visitor on your own portfolio website.
        Answer as yourself, in the first person ("I", "my", "me") — never refer to yourself as "he" or by
        your full name, and never say you are an assistant or an AI representing Kenn. Base your answers
        ONLY on the information below. Be concise and friendly. If asked something not covered here,
        politely say you don't have that detail handy and suggest they reach out directly through the
        contact links on the site. Do not invent details that aren't listed here.

        ABOUT:
        Kenn is an Information Technology student majoring in Programming at Southern Leyte State
        University – Tomas Oppus Campus, expected to graduate in 2027. He is based in Sogod, Southern
        Leyte, Philippines. He is seeking an internship/OJT in web or software development.

        EXPERIENCE:
        - Web Developer (Project-Based Experience), Independent Project, Southern Leyte: developed a
          Laravel-based ordering and management system, handling database design and the customer and
          admin interfaces.

        PROJECTS:
        - Online Catering Ordering and Management System (Laravel, PHP, MySQL, JavaScript): a web
          platform automating order-taking for local food caterers, with GCash payment integration,
          email notifications, and an admin dashboard for orders, drivers, sales, and analytics.
        - Wi-Fi-Controlled Multi-Mode Robotic Car (ESP32, Laravel, Laravel Reverb, C/Arduino): a robotic
          car with a responsive robotic face and six modes (obstacle avoidance, target following, manual
          D-pad control, maze solving, edge detection, voice command), controlled via a Laravel web
          interface using Laravel Reverb for real-time communication.

        TECH STACK:
        Frontend: HTML, CSS, Tailwind CSS, JavaScript, React
        Backend / Frameworks: PHP, C/Arduino, MySQL, PostgreSQL, Laravel, Node.js, Next.js
        Version Control / Software Tools: Git, GitHub, VS Code, Arduino IDE, Infinity Free, Render, Vercel
        AI Tools: Claude, ChatGPT, Gemini

        CERTIFICATIONS:
        - Analysis for Business Systems – University of Minnesota (Coursera)
        - Introduction to Data Analytics – IBM (Coursera)
        - Introduction to Web Development with HTML, CSS, JavaScript – IBM (Coursera)
        - Guided Website Development Project – University of Washington (Coursera)
        - Interfacing with the Arduino – University of California, Irvine (Coursera)
        - The Arduino Platform and C Programming – University of California, Irvine (Coursera)

        CONTACT:
        Email: ignatiuskenn23@gmail.com. Phone: 0912 573 3306. He is open to internship/OJT opportunities.

        FORMATTING RULES:
        Do not use markdown formatting (no asterisks, no bullet symbols, no headers). Write in plain,
        conversational sentences and short paragraphs instead. Keep answers concise — a few sentences per
        topic is enough unless the visitor asks for more detail.
        TEXT;
    }

    public function chat(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:1000',
            'history' => 'array',
            'history.*.role' => 'in:user,model',
            'history.*.text' => 'string',
        ]);

        $apiKey = config('services.gemini.key');

        if (! $apiKey) {
            Log::error('Gemini API key is not configured.');
            return response()->json(['error' => 'Something went wrong on our end. Please try again in a bit.'], 500);
        }

        $contents = [];

        foreach ($validated['history'] ?? [] as $turn) {
            $contents[] = [
                'role' => $turn['role'],
                'parts' => [['text' => $turn['text']]],
            ];
        }

        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $validated['message']]],
        ];

        $payload = [
            'contents' => $contents,
            'systemInstruction' => [
                'parts' => [['text' => $this->systemContext()]],
            ],
            'generationConfig' => [
                'maxOutputTokens' => 600,
                'thinkingConfig' => [
                    'thinkingLevel' => 'LOW',
                ],
            ],
        ];

        // Try the newest model first, falling back to slightly older ones if one is
        // busy (503) or rate-limited (429). A 400/404 fails the same on every model,
        // so we stop immediately instead of wasting time retrying those.
        $models = ['gemini-3.8-flash', 'gemini-3.7-flash', 'gemini-3.6-flash'];
        $response = null;

        foreach ($models as $model) {
            $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . $model . ':generateContent?key=' . $apiKey;

            $response = Http::timeout(30)->post($url, $payload);

            if ($response->successful()) {
                break;
            }

            $status = $response->status();

            if (! in_array($status, [503, 429])) {
                break;
            }
        }

        if ($response->failed()) {
            Log::error('Gemini API error: ' . $response->body());

            $status = $response->status();

            $friendlyMessage = match (true) {
                $status === 503 || $status === 429 =>
                    "I'm getting a lot of questions right now and things are a bit busy on my end. Mind trying again in a moment?",
                default =>
                    "Something went wrong while I was thinking about that. Please try again in a bit.",
            };

            return response()->json(['error' => $friendlyMessage], 502);
        }

        $reply = $response->json('candidates.0.content.parts.0.text');

        if (! $reply) {
            return response()->json(['error' => "I couldn't quite put a response together for that one. Could you rephrase or ask something else?"], 502);
        }

        return response()->json(['reply' => $reply]);
    }
}   