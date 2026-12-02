<?php

namespace App\Services;

use App\Models\Psicologo;
use App\Models\Usuario;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ChatbotIaService
{
    private const MAX_TOKENS_SALIDA = 350;

    private const ARCHIVO_CONFIG = 'chatbot_config.json';

    private ?string $ultimoError = null;

    /**
     * Devuelve la configuración efectiva del chatbot combinando .env y ajustes guardados en storage.
     *
     * @return array{
     *     driver: string,
     *     max_historial: int,
     *     gemini: array{api_key: string, model: string},
     *     groq: array{api_key: string, model: string},
     *     ollama: array{url: string, model: string}
     * }
     */
    public function obtenerConfiguracion(): array
    {
        $base = [
            'driver' => (string) config('services.chatbot.driver', 'auto'),
            'max_historial' => (int) config('services.chatbot.max_historial', 6),
            'gemini' => [
                'api_key' => (string) (config('services.chatbot.gemini.api_key') ?? ''),
                'model' => (string) (config('services.chatbot.gemini.model') ?? 'gemini-2.5-flash'),
            ],
            'groq' => [
                'api_key' => (string) (config('services.chatbot.groq.api_key') ?? ''),
                'model' => (string) (config('services.chatbot.groq.model') ?? 'llama-3.1-8b-instant'),
            ],
            'ollama' => [
                'url' => (string) (config('services.chatbot.ollama.url') ?? 'http://127.0.0.1:11434'),
                'model' => (string) (config('services.chatbot.ollama.model') ?? 'llama3.2'),
            ],
        ];

        $disk = Storage::disk('local');
        if (! $disk->exists(self::ARCHIVO_CONFIG)) {
            return $base;
        }

        $guardado = json_decode((string) $disk->get(self::ARCHIVO_CONFIG), true);
        if (! is_array($guardado)) {
            return $base;
        }

        return [
            'driver' => (string) ($guardado['driver'] ?? $base['driver']),
            'max_historial' => $base['max_historial'],
            'gemini' => [
                'api_key' => (string) (($guardado['gemini']['api_key'] ?? '') !== '' ? $guardado['gemini']['api_key'] : $base['gemini']['api_key']),
                'model' => (string) (($guardado['gemini']['model'] ?? '') !== '' ? $guardado['gemini']['model'] : $base['gemini']['model']),
            ],
            'groq' => [
                'api_key' => (string) (($guardado['groq']['api_key'] ?? '') !== '' ? $guardado['groq']['api_key'] : $base['groq']['api_key']),
                'model' => (string) (($guardado['groq']['model'] ?? '') !== '' ? $guardado['groq']['model'] : $base['groq']['model']),
            ],
            'ollama' => [
                'url' => (string) (($guardado['ollama']['url'] ?? '') !== '' ? $guardado['ollama']['url'] : $base['ollama']['url']),
                'model' => (string) (($guardado['ollama']['model'] ?? '') !== '' ? $guardado['ollama']['model'] : $base['ollama']['model']),
            ],
        ];
    }

    /**
     * Guarda la configuración gratuita del chatbot en storage sin alterar la base de datos.
     *
     * @param  array<string, mixed>  $datos
     */
    public function guardarConfiguracion(array $datos): void
    {
        $actual = $this->obtenerConfiguracion();

        $nueva = [
            'driver' => (string) ($datos['driver'] ?? $actual['driver']),
            'gemini' => [
                'api_key' => ! empty($datos['limpiar_gemini'])
                    ? ''
                    : (! empty($datos['gemini_api_key']) ? trim((string) $datos['gemini_api_key']) : $actual['gemini']['api_key']),
                'model' => ! empty($datos['gemini_model']) ? trim((string) $datos['gemini_model']) : $actual['gemini']['model'],
            ],
            'groq' => [
                'api_key' => ! empty($datos['limpiar_groq'])
                    ? ''
                    : (! empty($datos['groq_api_key']) ? trim((string) $datos['groq_api_key']) : $actual['groq']['api_key']),
                'model' => ! empty($datos['groq_model']) ? trim((string) $datos['groq_model']) : $actual['groq']['model'],
            ],
            'ollama' => [
                'url' => ! empty($datos['ollama_url']) ? trim((string) $datos['ollama_url']) : $actual['ollama']['url'],
                'model' => ! empty($datos['ollama_model']) ? trim((string) $datos['ollama_model']) : $actual['ollama']['model'],
            ],
        ];

        Storage::disk('local')->put(
            self::ARCHIVO_CONFIG,
            json_encode($nueva, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );
    }

    /**
     * Prueba la conexión con el motor de IA activo y devuelve diagnóstico claro.
     *
     * @return array{ok: bool, proveedor: string, respuesta: string, error: ?string}
     */
    public function probarConexion(Usuario $usuario, string $mensaje = 'Hola, me siento un poco ansioso hoy'): array
    {
        $this->ultimoError = null;
        $resultado = $this->responder($usuario, $mensaje, []);

        return [
            'ok' => $this->ultimoError === null,
            'proveedor' => $resultado['proveedor'],
            'respuesta' => $resultado['respuesta'],
            'error' => $this->ultimoError,
        ];
    }

    /**
     * Genera una respuesta empática usando proveedor gratuito/local y guarda memoria corta en sesión.
     *
     * @param  array<int, array{role: string, text: string}>  $historial
     * @return array{respuesta: string, proveedor: string, historial: array<int, array{role: string, text: string}>}
     */
    public function responder(Usuario $usuario, string $mensaje, array $historial): array
    {
        $this->ultimoError = null;
        $cfg = $this->obtenerConfiguracion();
        $maxTurnos = max(2, $cfg['max_historial']);
        $historialRecortado = array_slice($historial, -($maxTurnos * 2));

        $driver = mb_strtolower($cfg['driver']);
        $systemPrompt = $this->construirPromptSistema($usuario);

        $resultado = null;

        if ($driver === 'gemini' || ($driver === 'auto' && $cfg['gemini']['api_key'] !== '')) {
            $resultado = $this->llamarGemini($cfg['gemini'], $systemPrompt, $historialRecortado, $mensaje);
        }

        if (! $resultado && ($driver === 'groq' || ($driver === 'auto' && $cfg['groq']['api_key'] !== ''))) {
            $resultado = $this->llamarGroq($cfg['groq'], $systemPrompt, $historialRecortado, $mensaje);
        }

        if (! $resultado && ($driver === 'ollama' || $driver === 'auto')) {
            $resultado = $this->llamarOllama($cfg['ollama'], $systemPrompt, $historialRecortado, $mensaje);
        }

        if (! $resultado) {
            $resultado = [
                'respuesta' => $this->respuestaLocalInteligente($usuario, $mensaje, $historialRecortado),
                'proveedor' => 'Asistente OasisMind (Local)',
            ];
        }

        $nuevoHistorial = array_merge($historialRecortado, [
            ['role' => 'user', 'text' => $mensaje],
            ['role' => 'assistant', 'text' => $resultado['respuesta']],
        ]);

        return [
            'respuesta' => $resultado['respuesta'],
            'proveedor' => $resultado['proveedor'],
            'historial' => array_slice($nuevoHistorial, -($maxTurnos * 2)),
        ];
    }

    private function construirPromptSistema(Usuario $usuario): string
    {
        return "Eres el asistente de apoyo emocional de OasisMind. Responde en español, con empatía y brevedad (máximo 4 frases) al paciente {$usuario->nombres}. "
            . 'Ofrece primeros auxilios emocionales prácticos (respiración, enfoque, escucha). '
            . 'No emitas diagnósticos médicos definitivos; sugiere agendar cita con un psicólogo de la plataforma cuando corresponda. '
            . 'Si detectas riesgo de autolesión o crisis grave, indica llamar de inmediato a la Línea 106 o emergencias.';
    }

    /**
     * @param  array{api_key: string, model: string}  $geminiCfg
     * @param  array<int, array{role: string, text: string}>  $historial
     * @return array{respuesta: string, proveedor: string}|null
     */
    private function llamarGemini(array $geminiCfg, string $systemPrompt, array $historial, string $mensaje): ?array
    {
        $apiKey = $geminiCfg['api_key'];
        if ($apiKey === '') {
            $this->ultimoError = 'No hay GEMINI_API_KEY configurada.';

            return null;
        }

        $modelo = $geminiCfg['model'] ?: 'gemini-2.5-flash';
        $contents = [];

        foreach ($historial as $turno) {
            $contents[] = [
                'role' => $turno['role'] === 'assistant' ? 'model' : 'user',
                'parts' => [['text' => $turno['text']]],
            ];
        }
        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $mensaje]],
        ];

        try {
            $response = Http::timeout(15)
                ->post("https://generativelanguage.googleapis.com/v1beta/models/{$modelo}:generateContent?key={$apiKey}", [
                    'systemInstruction' => [
                        'parts' => [['text' => $systemPrompt]],
                    ],
                    'contents' => $contents,
                    'generationConfig' => [
                        'temperature' => 0.7,
                        'maxOutputTokens' => self::MAX_TOKENS_SALIDA,
                    ],
                ]);

            if (! $response->successful()) {
                $detalle = (string) data_get($response->json(), 'error.message', '');
                $this->ultimoError = "Gemini HTTP {$response->status()}" . ($detalle !== '' ? ": {$detalle}" : '');
                Log::warning('Gemini API respondió con error', ['status' => $response->status(), 'detalle' => $detalle]);

                return null;
            }

            $texto = trim((string) data_get($response->json(), 'candidates.0.content.parts.0.text', ''));
            if ($texto === '') {
                $this->ultimoError = 'Gemini respondió sin contenido de texto.';

                return null;
            }

            return [
                'respuesta' => $texto,
                'proveedor' => 'IA Gemini',
            ];
        } catch (Throwable $e) {
            $this->ultimoError = 'Error conectando con Gemini: ' . $e->getMessage();
            Log::warning('Error conectando con Gemini API', ['error' => $e->getMessage()]);

            return null;
        }
    }

    /**
     * @param  array{api_key: string, model: string}  $groqCfg
     * @param  array<int, array{role: string, text: string}>  $historial
     * @return array{respuesta: string, proveedor: string}|null
     */
    private function llamarGroq(array $groqCfg, string $systemPrompt, array $historial, string $mensaje): ?array
    {
        $apiKey = $groqCfg['api_key'];
        if ($apiKey === '') {
            $this->ultimoError = 'No hay GROQ_API_KEY configurada.';

            return null;
        }

        $modelo = $groqCfg['model'] ?: 'llama-3.1-8b-instant';
        $mensajes = $this->construirMensajesOpenAi($systemPrompt, $historial, $mensaje);

        try {
            $response = Http::timeout(15)
                ->withToken($apiKey)
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model' => $modelo,
                    'messages' => $mensajes,
                    'temperature' => 0.7,
                    'max_tokens' => self::MAX_TOKENS_SALIDA,
                ]);

            if (! $response->successful()) {
                $detalle = (string) data_get($response->json(), 'error.message', '');
                $this->ultimoError = "Groq HTTP {$response->status()}" . ($detalle !== '' ? ": {$detalle}" : '');
                Log::warning('Groq API respondió con error', ['status' => $response->status(), 'detalle' => $detalle]);

                return null;
            }

            $texto = trim((string) data_get($response->json(), 'choices.0.message.content', ''));
            if ($texto === '') {
                $this->ultimoError = 'Groq respondió sin contenido de texto.';

                return null;
            }

            return [
                'respuesta' => $texto,
                'proveedor' => 'IA Groq',
            ];
        } catch (Throwable $e) {
            $this->ultimoError = 'Error conectando con Groq: ' . $e->getMessage();
            Log::warning('Error conectando con Groq API', ['error' => $e->getMessage()]);

            return null;
        }
    }

    /**
     * @param  array{url: string, model: string}  $ollamaCfg
     * @param  array<int, array{role: string, text: string}>  $historial
     * @return array{respuesta: string, proveedor: string}|null
     */
    private function llamarOllama(array $ollamaCfg, string $systemPrompt, array $historial, string $mensaje): ?array
    {
        $url = rtrim($ollamaCfg['url'], '/');
        if ($url === '') {
            return null;
        }

        $modelo = $ollamaCfg['model'] ?: 'llama3.2';
        $mensajes = $this->construirMensajesOpenAi($systemPrompt, $historial, $mensaje);

        try {
            $response = Http::connectTimeout(1)
                ->timeout(15)
                ->post("{$url}/api/chat", [
                    'model' => $modelo,
                    'messages' => $mensajes,
                    'stream' => false,
                    'options' => [
                        'num_predict' => self::MAX_TOKENS_SALIDA,
                    ],
                ]);

            if (! $response->successful()) {
                $this->ultimoError = "Ollama HTTP {$response->status()}";

                return null;
            }

            $texto = trim((string) data_get($response->json(), 'message.content', ''));
            if ($texto === '') {
                $this->ultimoError = 'Ollama respondió sin contenido de texto.';

                return null;
            }

            return [
                'respuesta' => $texto,
                'proveedor' => 'IA Local (Ollama)',
            ];
        } catch (Throwable $e) {
            if ($this->ultimoError === null) {
                $this->ultimoError = 'Ollama no está activo en ' . $url . '.';
            }

            return null;
        }
    }

    /**
     * @param  array<int, array{role: string, text: string}>  $historial
     * @return array<int, array{role: string, content: string}>
     */
    private function construirMensajesOpenAi(string $systemPrompt, array $historial, string $mensaje): array
    {
        $mensajes = [['role' => 'system', 'content' => $systemPrompt]];

        foreach ($historial as $turno) {
            $mensajes[] = [
                'role' => $turno['role'] === 'assistant' ? 'assistant' : 'user',
                'content' => $turno['text'],
            ];
        }

        $mensajes[] = ['role' => 'user', 'content' => $mensaje];

        return $mensajes;
    }

    /**
     * Motor conversacional local sin consumo de tokens ni costo por API.
     *
     * @param  array<int, array{role: string, text: string}>  $historial
     */
    private function respuestaLocalInteligente(Usuario $usuario, string $mensaje, array $historial): string
    {
        $texto = mb_strtolower($mensaje);
        $nombre = $usuario->nombres;

        if ($this->contieneAlguno($texto, ['suicid', 'morir', 'matarme', 'hacerme daño', 'no quiero vivir', 'autoles'])) {
            return "{$nombre}, lo que sientes es muy importante y no tienes que atravesarlo a solas. Por favor comunícate de inmediato con la Línea 106 o con emergencias de tu ciudad, y busca a una persona de confianza que esté cerca de ti ahora mismo.";
        }

        if ($this->contieneAlguno($texto, ['ansiedad', 'ansioso', 'ansiosa', 'pánico', 'panico', 'nervio', 'pecho', 'ahogo'])) {
            return "{$nombre}, cuando la ansiedad sube podemos anclar el cuerpo primero: inhala lento en 4 segundos, sostén 4 y exhala suave en 6 (hazlo 3 veces). Luego nombra 3 cosas que ves a tu alrededor. ¿Qué situación sientes que detonó este momento?";
        }

        if ($this->contieneAlguno($texto, ['dormir', 'sueño', 'sueno', 'insomnio', 'desvelo', 'madrugada'])) {
            return "El descanso se afecta mucho cuando la mente sigue en alerta, {$nombre}. Hoy intenta dejar las pantallas 45 minutos antes de acostarte, anota en un papel lo que te preocupa para retomarlo mañana y haz respiración lenta en la cama. ¿Desde hace cuántos días duermes mal?";
        }

        if ($this->contieneAlguno($texto, ['estres', 'estrés', 'trabajo', 'estudio', 'universidad', 'carga', 'agotad', 'cansad'])) {
            return "Suena a que llevas mucha carga encima, {$nombre}. Elige una sola tarea pequeña para resolver en los próximos 15 minutos y toma luego 5 minutos de pausa sin celular. Si esto se repite cada semana, nuestros psicólogos pueden ayudarte a organizar límites saludables.";
        }

        if ($this->contieneAlguno($texto, ['triste', 'llorar', 'vacio', 'vacío', 'solo', 'sola', 'deprim', 'duelo', 'mal'])) {
            return "Siento mucho que estés pasando por un día difícil, {$nombre}. Permítete sentir sin juzgarte; a veces ayuda escribir en 3 líneas qué es lo que más pesa hoy o hablarlo en voz alta. Si quieres acompañamiento profesional, puedes revisar los psicólogos disponibles en la pestaña 'Psicólogos y citas'.";
        }

        if ($this->contieneAlguno($texto, ['pareja', 'familia', 'pelea', 'discusion', 'discusión', 'relacion', 'relación'])) {
            return "Los conflictos cercanos duelen bastante, {$nombre}. Antes de responder en caliente, ayuda expresar cómo te sientes usando frases en primera persona ('yo me sentí...') en lugar de reproches. ¿Quieres contarme qué ocurrió o prefieres agendar orientación familiar?";
        }

        if ($this->contieneAlguno($texto, ['cita', 'agendar', 'psicologo', 'psicólogo', 'consulta', 'especialista', 'precio', 'horario'])) {
            $psico = Psicologo::with(['usuario', 'especialidades'])
                ->where('estado', 'activo')
                ->first();

            if ($psico && $psico->usuario) {
                $esps = $psico->especialidades->pluck('nombre')->take(2)->join(', ');
                $detalleEsp = $esps !== '' ? " (especialista en {$esps})" : '';

                return "Puedes agendar directamente desde la pestaña 'Psicólogos y citas'. Por ejemplo, {$psico->usuario->nombres} {$psico->usuario->apellidos}{$detalleEsp} tiene agenda activa. Solo elige fecha, hora y motivo.";
            }

            return "Puedes solicitar una sesión desde la pestaña 'Psicólogos y citas' eligiendo un psicólogo activo, la fecha, la hora y tu motivo de consulta.";
        }

        if ($this->contieneAlguno($texto, ['gracias', 'mejor', 'sirvio', 'sirvió', 'bien', 'vale', 'ok'])) {
            return "Me alegra acompañarte, {$nombre}. Recuerda que puedes volver a este espacio cuando lo necesites o programar una sesión clínica si deseas profundizar.";
        }

        if ($this->contieneAlguno($texto, ['hola', 'buenas', 'buenos dias', 'buenas tardes', 'buenas noches'])) {
            return "Hola {$nombre}, qué gusto saludarte. Estoy aquí para escucharte sin juicios. ¿Cómo te has sentido hoy o qué tema te gustaría conversar?";
        }

        if (count($historial) >= 2) {
            return "Gracias por seguir contándome, {$nombre}. Si tuvieras que ponerle una palabra a lo que más necesitas hoy (calma, claridad, descanso o ser escuchado), ¿cuál elegirías? También podemos buscar un espacio con un psicólogo si sientes que te ayudaría.";
        }

        return "Te escucho con atención, {$nombre}. Cuéntame un poco más sobre lo que estás viviendo hoy para poder orientarte mejor, o si prefieres prueba uno de los temas rápidos de abajo.";
    }

    /**
     * @param  array<int, string>  $palabras
     */
    private function contieneAlguno(string $texto, array $palabras): bool
    {
        foreach ($palabras as $palabra) {
            if (str_contains($texto, $palabra)) {
                return true;
            }
        }

        return false;
    }
}
