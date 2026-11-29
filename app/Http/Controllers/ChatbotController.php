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
        Kenn Ignatius P. Apolinario is an Information Technology student majoring in Programming at
        Southern Leyte State University, Tomas Oppus Campus (Brgy. San Isidro, Tomas Oppus, Southern Leyte),
        expected to graduate in 2027. He is based in Brgy. Zone V, Sogod, Southern Leyte, Philippines.
        He is a 2x Dean's Lister (2nd Year 1st Sem and 3rd Year 1st Sem) with a 1.40 GWA and a member of
        the Computer Society (ComSoc). He is an AI-driven developer practicing Agentic Software Engineering
        by leveraging LLMs and AI coding agents to accelerate development, debugging, and project delivery.
        He is seeking a Web or Software Development Internship (OJT).

        EXPERIENCE:
        - Full-Stack Web Developer (Independent Project-Based), Southern Leyte: designed and built a
          Laravel-based online catering ordering and management platform handling database design,
          Customer, Admin, and Driver interfaces, GCash QR checkout, automated emails, and CSV reporting.
        - Systems and Mobile Developer (Capstone Team Project), ATLAS at SLSU Tomas Oppus: collaborated on
          a departmental mobile attendance system using Flutter, Firebase, Cloud Functions, Geofencing,
          and Facial Recognition.

        PROJECTS:
        - ENVY: Athletic and Streetwear E-Commerce Store (Nov 2026 | React, Laravel, PHP, PostgreSQL,
          Tailwind CSS, Three.js, GSAP): full-stack e-commerce storefront and role-protected admin dashboard
          with an interactive 3D spatial garment rack and transactional checkout using row-level database
          locking, live stock and price conflict detection, and order-item snapshots.
        - Online Catering Ordering and Management System (Jun - Jul 2026 | Laravel, PHP, PostgreSQL, MySQL,
          Tailwind CSS, JavaScript): web platform with Customer, Admin, and Driver roles automating
          order-taking for local catering businesses, with GCash QR checkout, automated email notifications,
          driver management, 6-month sales trends, and monthly CSV exports.
        - Wi-Fi-Controlled Multi-Mode Robotic Car (Apr - May 2026 | ESP32, C/C++ Arduino, Laravel,
          Laravel Reverb): robotic car with a responsive OLED face and 6 operating modes (voice command,
          obstacle avoidance, target following, maze solving, edge detection, manual D-pad), controlled
          in real time from a Laravel Reverb web interface, integrating an ultrasonic sensor, BFD-1000
          sensor, servo motor, and L298N motor driver.
        - ATLAS: Attendance Tracking, Logging and Analytics System (Aug 2026 - Present | Flutter, Firebase,
          Cloud Functions): capstone departmental mobile attendance system using Geofencing and Facial
          Recognition to replace paper sign-in sheets during school events.
        - Ollie: Local Food Delivery App (Oct 2026 - Present, Under Development | React Native Expo, NestJS,
          PostgreSQL, Prisma): mobile food ordering and delivery app helping local small eateries
          (karenderyas) and food vendors sell meals online.
        - Personal Portfolio (Sept 2026 | Laravel, Tailwind CSS, Docker, Render): responsive portfolio
          website containerized with Docker and hosted on Render.

        TECH STACK:
        Languages and Frameworks: HTML, CSS, Tailwind CSS, JavaScript, React, Next.js, PHP, Laravel,
        Laravel Reverb, C/C++ (Arduino), SQL
        Databases and Tools: MySQL, PostgreSQL, phpMyAdmin, Docker, Git, GitHub, Node.js (npm),
        Arduino IDE, VS Code, Antigravity IDE
        AI and Agentic Development: Antigravity, OpenCode, Obsidian, Claude, Gemini, ChatGPT
        Currently Exploring: React Native (Expo), NestJS, Prisma ORM

        CERTIFICATIONS:
        - The Arduino Platform and C Programming, University of California, Irvine (Coursera, April 2026)
        - Introduction to Data Analytics, IBM (Coursera, April 2026)
        - Interfacing with the Arduino, University of California, Irvine (Coursera, February 2026)
        - Guided Website Development Project, University of Washington (Coursera, February 2026)
        - Analysis for Business Systems, University of Minnesota (Coursera, February 2026)
        - Introduction to Web Development with HTML, CSS, JavaScript, IBM (Coursera, February 2026)

        CONTACT:
        Email: ignatiuskenn23@gmail.com. Phone: 0912 573 3306.
        GitHub: https://github.com/ignatiuskenn
        LinkedIn: https://www.linkedin.com/in/kenn-ignatius-apolinario-969527435/
        Open for Web or Software Development Internship (OJT) opportunities.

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
                'maxOutputTokens' => 1024,
                'thinkingConfig' => [
                    'thinkingLevel' => 'LOW',
                ],
            ],
        ];

        // Try the newest model first, falling back to slightly older ones if one is
        // busy (503) or rate-limited (429). A 400/404 fails the same on every model,
        // so we stop immediately instead of wasting time retrying those.
        // Try the primary model first, falling back to fast Flash-Lite models if it is
        // busy (503), rate-limited (429), unavailable (404), or times out.
        $models = ['gemini-3.8-flash', 'gemini-3.5-flash-lite', 'gemini-flash-lite-latest'];
        $response = null;

        $http = Http::connectTimeout(5)->timeout(8);
        if (app()->isLocal() && ! ini_get('curl.cainfo')) {
            $localCa = 'C:\\Program Files\\Git\\mingw64\\etc\\ssl\\certs\\ca-bundle.crt';
            if (is_file($localCa)) {
                $http = $http->withOptions(['verify' => $localCa]);
            }
        }

        foreach ($models as $model) {
            $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . $model . ':generateContent?key=' . $apiKey;

            try {
                $response = $http->post($url, $payload);
            } catch (\Throwable $e) {
                Log::warning("Gemini model {$model} connection failed: " . $e->getMessage());
                $response = null;
                continue;
            }

            if ($response->successful()) {
                break;
            }

            $status = $response->status();

            if (! in_array($status, [404, 503, 429])) {
                break;
            }
        }

        if (! $response) {
            return response()->json([
                'error' => "I couldn't reach the AI service right now. Please try again in a moment.",
            ], 502);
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