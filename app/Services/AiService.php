<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    protected array $faq = [
        'battery storage home' => 'Stormvault installs sealed lithium home battery systems that keep critical circuits powered during Tampa Bay outages. Typical residential packs range from 10–40 kWh depending on your critical-load panel and solar plans.',
        'how long timeline' => 'Most residential battery installs take 1–2 days on site after permits and interconnection paperwork. Site survey, load audit, and utility approvals typically add 2–6 weeks in the Tampa Bay metro.',
        'cost price estimate' => 'Stormvault residential battery projects typically range from $9,500–$22,000 for single-wall packs, and $24,000–$55,000+ when solar pairing, main-panel upgrades, or multi-cabinet commercial gear are included. We quote after a free energy consult.',
        'storm backup outage' => 'We design critical-load panels for refrigerators, Wi-Fi, medical devices, select lighting, and well/sump pumps when needed. Generators need fuel; Stormvault batteries recharge from solar or the grid so storm nights stay quieter.',
        'solar pair hybrid' => 'Yes—we pair storage with existing or new solar arrays using hybrid inverters. Stormvault coordinates interconnection paperwork and sets export / self-consumption modes for Florida utilities.',
        'warranty' => 'Stormvault includes a 10-year workmanship warranty on labor and mounting. Battery and inverter warranties follow the manufacturer (often 10 years). We register eligible equipment for you.',
        'process steps' => 'Our process: 1) Energy consult & load audit, 2) System design & utility interconnection, 3) Permit & equipment order, 4) Mount, wire & commission battery/inverter, 5) App setup & homeowner training, 6) Monitoring & service plan enrollment.',
        'permits hoa' => 'We prepare electrical permits for Hillsborough, Pinellas, and Pasco jurisdictions. HOA exterior mounting, conduit routes, and equipment screening are reviewed before install day.',
        'contact book' => 'Call or text Stormvault Energy Co. at (813) 555-0147, email hello@stormvaultenergy.com, or use the contact form. Serving Tampa, St. Pete, Clearwater, Brandon, Lakeland, Sarasota, and nearby communities.',
        'admin login' => 'Staff access the ERP at /admin. Contact your manager if you need credentials reset—never share passwords in chat.',
        'inventory parts' => 'We stock wall battery modules, hybrid inverters, critical-load panels, conduit kits, DC disconnects, and mounting hardware. Low-stock SKUs appear on the Inventory screen in admin.',
        'backup circuits' => 'Most homeowners prioritize fridge, lighting, Wi-Fi/modem, well or sump pumps, medical devices, and select HVAC. We design a critical-load panel based on your battery kWh and inverter continuous rating.',
    ];

    public function chat(string $question, ?string $sessionId = null): array
    {
        $answer = null;
        $source = 'faq';

        if ($key = config('services.openai.key')) {
            try {
                $answer = $this->callOpenAi($question, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $answer = null;
            }
        }

        if (! $answer && ($gemini = config('services.gemini.key'))) {
            try {
                $answer = $this->callGemini($question, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $answer = null;
            }
        }

        if (! $answer) {
            $answer = $this->faqAnswer($question);
            $source = 'faq';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'question' => $question,
            'answer' => $answer,
            'source' => $source,
        ]);

        return ['answer' => $answer, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $system = match ($type) {
            'blog' => 'Write an SEO blog post for Stormvault Energy Co. about residential battery storage and storm backup in Tampa Bay, FL. Use clear headings and practical tips.',
            'description' => 'Write a compelling service description for Stormvault Energy Co. home battery storage installation.',
            'suggestion' => 'Suggest operational automations for a US home battery storage installer SME ERP.',
            'troubleshoot' => 'Help a Stormvault admin troubleshoot a battery storage install operations issue.',
            default => 'You are a helpful assistant for Stormvault Energy Co.',
        };

        if ($key = config('services.openai.key')) {
            try {
                return $this->callOpenAi($prompt, $key, $system);
            } catch (\Throwable) {
                // fall through
            }
        }

        return $this->demoGenerate($type, $prompt);
    }

    protected function faqAnswer(string $question): string
    {
        $q = Str::lower($question);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $keys => $answer) {
            $score = 0;
            foreach (explode(' ', $keys) as $word) {
                if (str_contains($q, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $answer;
            }
        }

        return $best ?? 'Thanks for reaching out to Stormvault Energy Co.! We install whole-home battery storage across Tampa Bay. Call (813) 555-0147 or leave details on our contact form for a free energy consult and critical-load design.';
    }

    protected function demoGenerate(string $type, string $prompt): string
    {
        return match ($type) {
            'blog' => "# Battery Planning for {$prompt}\n\nTampa Bay homeowners are adding sealed lithium storage so refrigerators, Wi-Fi, and medical devices stay powered when the grid drops. At Stormvault Energy Co. we size critical-load panels, mount weather-rated cabinets correctly, and commission monitoring so you know the vault is ready before hurricane season.\n\nKey takeaways: list essential circuits early, confirm panel capacity, and decide solar-pairing before conduit is buried.",
            'description' => "Stormvault Energy Co. installs inspection-ready home battery systems for Tampa Bay residences and light commercial sites. We handle load audits, permits, critical-load panels, and clean commissioning. Prompt focus: {$prompt}",
            'suggestion' => "Automation ideas for Stormvault ERP:\n1. Auto-create energy-consult appointments when a contact form mentions 'battery', 'Powerwall', or 'storm'.\n2. Low-stock alerts when battery modules or hybrid inverters drop below reorder points.\n3. Invoice drafts generated when a job moves to 'completed'.\n4. WhatsApp follow-up 24 hours after load audits.\n5. AI draft blog posts from completed install photo tags.\nContext: {$prompt}",
            'troubleshoot' => "Troubleshooting guide for: {$prompt}\n\n1. Confirm the job status and assigned lead tech in Jobs.\n2. Check appointment conflicts on the calendar (survey vs install vs utility witness test).\n3. Verify invoice payment status before scheduling final commissioning.\n4. Review inventory for the battery/inverter SKU reserved on that job.\n5. If AI chat is offline, FAQ fallback still answers common home battery questions.",
            default => "Stormvault demo response for: {$prompt}",
        };
    }

    protected function callOpenAi(string $prompt, string $key, ?string $system = null): string
    {
        $system ??= 'You are the helpful AI for Stormvault Energy Co., a US home battery storage installer in Tampa Bay, FL. Be concise and practical.';

        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    ['role' => 'system', 'content' => $system],
                    ['role' => 'user', 'content' => $prompt],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', '');
    }

    protected function callGemini(string $prompt, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [[
                    'parts' => [[
                        'text' => "You are Stormvault Energy Co. AI. Answer helpfully about home battery storage installation.\n\nUser: {$prompt}",
                    ]],
                ]],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', '');
    }
}
