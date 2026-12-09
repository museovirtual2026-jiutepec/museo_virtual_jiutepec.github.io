<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class EnviarCorreoVisitaJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $solicitud;
    protected $tipoAccion;

    public function __construct($solicitud, $tipoAccion = 'creacion')
    {
        $this->solicitud = $solicitud;
        $this->tipoAccion = $tipoAccion;
    }

    public function handle(): void
    {
        try {
            $asunto = "";
            $mensajeTexto = "";

            if ($this->tipoAccion === 'creacion') {
                $asunto = "Solicitud de Visita Escolar Recibida - Museo Virtual";
                $mensajeTexto = "Su solicitud para la escuela {$this->solicitud->nombre_escuela} ha sido recibida y se encuentra en estatus: Pendiente.";
            } else {
                $asunto = "Actualización de Solicitud de Visita Escolar - Museo Virtual";
                $mensajeTexto = "Su solicitud ha sido actualizada a estatus: {$this->solicitud->estatus}. " . 
                                ($this->solicitud->observaciones ? "Observaciones del museo: {$this->solicitud->observaciones}" : "");
            }

            // Envío por correo SMTP
            Mail::raw($mensajeTexto, function ($message) use ($asunto) {
                $message->to($this->solicitud->correo_contacto)
                        ->subject($asunto);
            });

            DB::table('notificaciones')->insert([
                'tipo' => 'Visita Escolar (' . ucfirst($this->tipoAccion) . ')',
                'mensaje' => $mensajeTexto,
                'destinatario' => $this->solicitud->correo_contacto,
                'estatus_lectura' => 'Pendiente', // 📌 Valor corto sin espacios ni acentos
                'estatus_envio' => 'Enviado',
                'fecha_envio' => now(),
                'idUsuario' => $this->solicitud->idUsuario ?? null,
            ]);

        } catch (\Exception $e) {
            DB::table('notificaciones')->insert([
                'tipo' => 'Visita Escolar',
                'mensaje' => 'Error al enviar correo: ' . \Illuminate\Support\Str::limit($e->getMessage(), 200),
                'destinatario' => $this->solicitud->correo_contacto,
                'estatus_lectura' => 'Pendiente', // 📌 Valor corto
                'estatus_envio' => 'Error',
                'fecha_envio' => now(),
                'idUsuario' => $this->solicitud->idUsuario ?? null,
            ]);
        }
    }
}