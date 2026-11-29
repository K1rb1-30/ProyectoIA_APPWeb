{{--
    Configuraciones asistidas de TODOS los restaurantes (rama 29). Solo para
    el equipo (puede_cambiar_restaurante). Lista en filas con línea, como
    Personal y Dispositivos. El estado se cambia con un desplegable.
    Variable: $solicitudes (con restaurante.users cargado).
--}}
<x-layouts.admin titulo="Configuraciones asistidas">
    <x-slot name="subtitulo">Todos los restaurantes · solo el equipo</x-slot>

    @if ($solicitudes->isEmpty())
        <p class="text-body-lg text-secondary">Todavía nadie ha contratado la configuración asistida.</p>
    @else
        <ul class="max-w-4xl border-t-2 border-on-surface divide-y divide-outline-variant">
            @foreach ($solicitudes as $solicitud)
                @php $admin = $solicitud->restaurante->users->firstWhere('rol', 'admin'); @endphp
                <li class="py-space-md flex flex-wrap items-start justify-between gap-x-space-lg gap-y-space-sm">
                    <div class="flex-[1_1_320px] min-w-0">
                        <p class="text-headline-sm">{{ $solicitud->restaurante->nombre }}</p>
                        <p class="mt-1 text-body-md text-on-surface-variant">
                            {{ $admin?->name ?? '—' }} · {{ $admin?->email ?? '—' }} ·
                            <span class="font-mono">{{ $solicitud->telefono ?: '—' }}</span>
                        </p>
                        <p class="text-body-md text-secondary">
                            Reunión: {{ $solicitud->horario_preferido ?: '—' }} ·
                            pagada el <span class="font-mono">{{ $solicitud->pagada_en->format('d/m/Y H:i') }}</span>
                        </p>
                    </div>
                    <form method="POST" action="{{ route('admin.configuraciones-asistidas.actualizar', $solicitud->id) }}" class="flex items-center gap-space-sm">
                        @csrf
                        @method('PATCH')
                        <x-chip-estado :estado="$solicitud->estado" />
                        <label for="estado-{{ $solicitud->id }}" class="sr-only">Estado de {{ $solicitud->restaurante->nombre }}</label>
                        <select id="estado-{{ $solicitud->id }}" name="estado" class="min-h-[44px] rounded border-secondary-fixed-dim text-label-md">
                            @foreach (\App\Models\SolicitudConfiguracion::ESTADOS as $estado)
                                <option value="{{ $estado }}" @selected($estado === $solicitud->estado)>{{ ['solicitada' => 'Solicitada', 'en_curso' => 'En curso', 'entregada' => 'Entregada'][$estado] }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="min-h-[44px] px-3 text-label-md underline underline-offset-2 hover:text-primary">Guardar</button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif
</x-layouts.admin>
