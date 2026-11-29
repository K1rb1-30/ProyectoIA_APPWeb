{{-- Aviso al equipo (rama 29). Texto plano: lo lee una persona del equipo, no el cliente. --}}
{{ $restaurante->nombre }} ha contratado la configuración asistida.

Administrador: {{ $admin->name }} ({{ $admin->email }})
Teléfono: {{ $solicitud->telefono ?: '—' }}
Horario preferido para la reunión: {{ $solicitud->horario_preferido ?: '—' }}
Pagado: {{ number_format($solicitud->importe_centimos / 100, 2, ',', '.') }} € el {{ $solicitud->pagada_en->format('d/m/Y H:i') }}

Respondemos en menos de 24 horas. Lista de solicitudes: {{ route('admin.configuraciones-asistidas') }}
