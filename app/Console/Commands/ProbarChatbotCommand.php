<?php

namespace App\Console\Commands;

use App\Models\Usuario;
use App\Services\ChatbotIaService;
use Illuminate\Console\Command;

class ProbarChatbotCommand extends Command
{
    protected $signature = 'chatbot:probar {mensaje=Hola, me siento ansioso hoy}';

    protected $description = 'Prueba la conexión del Chatbot IA con el proveedor gratuito o local configurado';

    public function handle(ChatbotIaService $chatbotService): int
    {
        $usuario = Usuario::first() ?? new Usuario(['nombres' => 'Paciente']);
        $mensaje = (string) $this->argument('mensaje');

        $resultado = $chatbotService->probarConexion($usuario, $mensaje);

        $this->info("Proveedor activo: {$resultado['proveedor']}");
        $this->line("Respuesta: {$resultado['respuesta']}");

        if ($resultado['error']) {
            $this->warn("Detalle de respaldo: {$resultado['error']}");
        }

        return self::SUCCESS;
    }
}
