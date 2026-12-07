<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AIController extends Controller
{
    public function refreshKnowledge()
    {
        $components = [
            'site/hero',
            'site/about',
            'site/work-hub',
            'site/resume',
            'site/contact',
        ];

        $knowledge = "";
        $errors = [];

        foreach ($components as $component) {
            $path = resource_path('views/components/' . $component . '.blade.php');

            if (!File::exists($path)) {
                $errors[] = "Archivo no encontrado: " . $path;
                continue;
            }

            $content = File::get($path);
            
            $cleanedContent = strip_tags($content);
            $cleanedContent = preg_replace('/\s+/s', ' ', $cleanedContent);
            $cleanedContent = trim($cleanedContent);

            $componentName = str_replace('site/', '', $component);
            $knowledge .= "--- Seccion: " . ucfirst($componentName) . " ---
";
            $knowledge .= $cleanedContent . "\n\n";
        }

        if (!empty($errors)) {
            return response("Errores encontrados:\n" . implode("\n", $errors), 500)
                   ->header('Content-Type', 'text/plain');
        }

        Storage::disk('local')->put('knowledge_base.txt', $knowledge);
        Cache::forget('mz_ai_knowledge_v1');

        return response('Base de conocimiento de la IA actualizada exitosamente. Se han procesado ' . count($components) . ' secciones.', 200)
               ->header('Content-Type', 'text/plain');
    }

    /**
     * Handles the chat request from the user.
     */
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:255',
            'lang' => 'nullable|string|in:es,en',
        ]);

        $userMessage = trim($request->input('message'));
        $lang = $request->input('lang', 'es');
        $q = mb_strtolower($userMessage, 'UTF-8');

        $apiKey = (string) config('services.gemini.api_key', '');
        $model = (string) config('services.gemini.model', 'gemini-2.5-flash');

        if ($apiKey !== '') {
            try {
                $systemPrompt = $this->buildSystemPrompt($lang);
                $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

                $response = Http::timeout(9)
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                        'X-goog-api-key' => $apiKey,
                    ])
                    ->post($endpoint, [
                        'systemInstruction' => [
                            'parts' => [['text' => $systemPrompt]],
                        ],
                        'contents' => [
                            [
                                'role' => 'user',
                                'parts' => [['text' => $userMessage]],
                            ],
                        ],
                        'generationConfig' => [
                            'temperature' => 0.4,
                            'maxOutputTokens' => 320,
                        ],
                    ]);

                if ($response->successful()) {
                    $text = data_get($response->json(), 'candidates.0.content.parts.0.text');
                    if (is_string($text) && trim($text) !== '') {
                        return response()->json([
                            'reply' => trim($text),
                            'mode' => 'gemini',
                        ]);
                    }
                } else {
                    Log::warning('MZ IA Gemini non-2xx response', [
                        'status' => $response->status(),
                        'body' => mb_substr($response->body(), 0, 250),
                    ]);
                }
            } catch (\Throwable $e) {
                Log::warning('MZ IA Gemini fallback triggered', [
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $reply = $this->resolveSimulatedReply($q, $userMessage, $lang);

        return response()->json([
            'reply' => $reply,
            'mode' => 'fallback',
        ]);
    }

    private function buildSystemPrompt(string $lang): string
    {
        $langDirective = $lang === 'en'
            ? 'Respond ALWAYS in clear, executive English.'
            : 'Responde SIEMPRE en español claro, profesional y ejecutivo.';

        $knowledge = Cache::remember('mz_ai_knowledge_v1', 3600, static function (): string {
            if (! Storage::disk('local')->exists('knowledge_base.txt')) {
                return '';
            }

            return mb_substr((string) Storage::disk('local')->get('knowledge_base.txt'), 0, 4500);
        });

        return <<<PROMPT
Eres "Asistente MZ IA", el asistente virtual oficial del portafolio del Ing. Héctor Ramón Mota Zorrilla.
{$langDirective}

Reglas estrictas:
1. Sé conciso (máximo 3 a 4 oraciones directas, salvo que pidan detalle técnico).
2. Basa tus respuestas exclusivamente en los hechos verificados de Héctor Mota Zorrilla; no inventes clientes, precios ni fechas.
3. Si el usuario quiere contratar, agendar o escribirle, indícale el correo hector@motazorrilla.com o WhatsApp +58 414-8873615.
4. No menciones referencias masónicas; enfócate en ingeniería, IA, openBIM, software y docencia.

Perfil verificado de Héctor Mota Zorrilla:
- Ingeniero Electricista (UCV), Arquitecto de Sistemas IA, openBIM/ConTech y Full-Stack (Laravel, React, Docker), CTO @ NeoBranding, Director Ejecutivo @ Fundación Guayana IS (Ciudad Guayana, Venezuela, GMT-4).
- Laboratorio (https://lab.motazorrilla.com): 25+ aplicaciones y MVPs en producción, incluyendo Especificador de Pintura Intumescente (SaaS Laravel + React con cálculo S/V, curvas F15–F120 y PDF con QR verificable) y CIEBO IA Inmobiliaria (https://lab.motazorrilla.com/ia-inmobiliaria/) con Virtual Staging.
- Aula Virtual MZ (https://aula.motazorrilla.com): Diplomado de Gerencia de Obras UGMA (Módulo V: ISO 19650, Clash Detection 3D, 4D/5D), Club T.I.A., Matemáticas Recreativas (700 retos en banco; 120 activos por ciclo) y Olimpiadas Canguro.
- Ponencias recientes: CIEB Ciudad Bolívar (Abr 2026), CIEBO IA Inmobiliaria (Oct 2026), UGMA, UCAB Guayana y entrevistas en Inmensa 95.1 FM.

{$knowledge}
PROMPT;
    }

    private function resolveSimulatedReply(string $q, string $rawMessage, string $lang): string
    {
        $isEn = $lang === 'en';

        if (str_contains($q, 'bim') || str_contains($q, 'ugma') || str_contains($q, 'obra') || str_contains($q, 'iso 19650')) {
            return $isEn
                ? 'Héctor leads the openBIM & ConTech module at UGMA (ISO 19650, 3D Clash Detection, 4D/5D planning) via Aula Virtual (https://aula.motazorrilla.com/ugma-gerencia-obras/) and has delivered BIM keynotes at CIEB and UCAB Guayana.'
                : 'Héctor facilita el Módulo V de Tecnología y Sostenibilidad (openBIM, ISO 19650, Clash Detection 3D y planificación 4D/5D) en UGMA a través de https://aula.motazorrilla.com/ugma-gerencia-obras/, además de ponencias BIM en el CIEB y UCAB Guayana.';
        }

        if (str_contains($q, 'pintura') || str_contains($q, 'especificador') || str_contains($q, 'fuego') || str_contains($q, 'masividad')) {
            return $isEn
                ? 'The Intumescent Paint Specifier (Especificador Cloud) is a full-stack Laravel + React SaaS built by Héctor for structural massivity (S/V) calculations, fire-resistance curves (F15–F120), and QR-verified technical PDFs.'
                : 'El Especificador de Pintura Intumescente es un sistema SaaS (Laravel + React) desarrollado por Héctor para cálculo normativo de masividad (S/V), curvas F15–F120 y emisión de informes PDF con verificación QR.';
        }

        if (str_contains($q, 'ciebo') || str_contains($q, 'inmobili') || str_contains($q, 'staging')) {
            return $isEn
                ? 'For CIEBO (Real Estate Chamber of Bolívar), Héctor created an AI Real Estate platform with Virtual Staging, contract automation, and live interactive tools at https://lab.motazorrilla.com/ia-inmobiliaria/.'
                : 'Para CIEBO (Cámara Inmobiliaria del Estado Bolívar), Héctor desarrolló la plataforma de IA Inmobiliaria con Virtual Staging y herramientas interactivas en https://lab.motazorrilla.com/ia-inmobiliaria/.';
        }

        if (str_contains($q, 'lab') || str_contains($q, 'proyecto') || str_contains($q, 'project') || str_contains($q, 'app') || str_contains($q, 'demo')) {
            return $isEn
                ? 'You can explore 25+ live apps, 3D viewers, and MVPs at https://lab.motazorrilla.com, or browse the Case Studies & Interactive Demos tabs right above.'
                : 'Puedes explorar más de 25 aplicaciones, visores 3D y MVPs activos en https://lab.motazorrilla.com, o revisar la sección de Casos de Estudio y Demos Interactivos aquí arriba.';
        }

        if (str_contains($q, 'aula') || str_contains($q, 'colegio') || str_contains($q, 'matem') || str_contains($q, 'tia') || str_contains($q, 'docen')) {
            return $isEn
                ? 'Aula Virtual MZ (https://aula.motazorrilla.com) powers UGMA postgraduate courses, Club T.I.A., and Recreational Math (700 challenges in bank; 120 active per cycle).'
                : 'Aula Virtual MZ (https://aula.motazorrilla.com) impulsa el Diplomado UGMA, Club T.I.A. y Matemáticas Recreativas (700 retos en banco; 120 activos por ciclo).';
        }

        if (str_contains($q, 'contact') || str_contains($q, 'correo') || str_contains($q, 'email') || str_contains($q, 'whatsapp') || str_contains($q, 'hola') || str_contains($q, 'hello')) {
            return $isEn
                ? 'You can reach Héctor directly at hector@motazorrilla.com or via WhatsApp (+58 414-8873615) using the green button below the MZ AI robot.'
                : 'Puedes contactar directamente a Héctor por correo en hector@motazorrilla.com o vía WhatsApp (+58 414-8873615) usando el botón verde debajo del robot MZ IA.';
        }

        return $isEn
            ? "Thanks for asking about \"{$rawMessage}\". Ask me about Héctor's BIM/UGMA work, Intumescent Paint Specifier, CIEBO AI, Lab (lab.motazorrilla.com), Aula Virtual, or direct contact."
            : "Gracias por consultar sobre \"{$rawMessage}\". Puedes preguntarme por sus proyectos BIM/UGMA, el Especificador de Pintura Intumescente, CIEBO IA, el Laboratorio (lab.motazorrilla.com), Aula Virtual o contacto directo.";
    }
}
