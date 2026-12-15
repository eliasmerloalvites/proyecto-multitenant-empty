{{--
    Seccion "App movil" de la web del taller: descarga del APK (Android), paso a
    paso para instalarla y registrarse, y que se puede ver dentro.

    Espera: $empresa, $colorview, $apk (HomeController::infoApk), $codigoApp y
    $qrTaller (SVG del QR del taller; null si el taller no tiene codigo).
--}}
@php
    $dark = $colorview == 'dark';
    $nombreTaller = $empresa->nombre_comercial ?: ($empresa->razon_social ?: 'tu taller');

    $card = $dark ? 'bg-slate-950/60 border-white/10' : 'bg-white border-slate-200 shadow-sm';
    $titulo = $dark ? 'text-gray-300' : 'text-slate-800';
    $texto = $dark ? 'text-gray-400' : 'text-slate-600';
    $suave = $dark ? 'text-gray-500' : 'text-slate-500';
    $acento = $dark ? 'text-brand-400' : 'text-red-600';
    $chip = $dark ? 'bg-brand-950/50 border-brand-500/30 text-brand-400' : 'bg-red-50 border-red-200 text-red-600';
    $numero = $dark ? 'bg-brand-500 text-white' : 'bg-red-500 text-white';

    $pasosInstalar = [
        [
            'titulo' => 'Descarga el archivo',
            'texto' => 'Toca el botón "Descargar APK" desde tu celular Android. Si el navegador avisa que el archivo puede ser dañino, es un aviso general para cualquier APK: toca "Descargar de todos modos".',
        ],
        [
            'titulo' => 'Ábrelo para instalarlo',
            'texto' => 'Abre el archivo desde la notificación de descarga o desde la carpeta "Descargas". La primera vez, Android te pedirá permiso para instalar aplicaciones desde tu navegador: toca "Configuración", activa "Permitir desde esta fuente" y vuelve atrás.',
        ],
        [
            'titulo' => 'Instala y abre la app',
            'texto' => 'Toca "Instalar" y luego "Abrir". Aparecerá la app KaelTech Moto en tu celular.',
        ],
    ];

    $pasosRegistro = [
        [
            'titulo' => 'Conecta con ' . $nombreTaller,
            'texto' => 'En la primera pantalla elige "Escanear QR del taller" y apunta al QR de esta página, o escribe el código del taller' . ($codigoApp ? ' (' . $codigoApp . ')' : '') . '. Si tu celular es el mismo donde ves esta página, escribe el código.',
        ],
        [
            'titulo' => 'Ingresa con tu celular',
            'texto' => 'Escribe tu número de 9 dígitos y toca "Enviarme un código". No necesitas crear contraseña: tu cuenta se crea sola la primera vez.',
        ],
        [
            'titulo' => 'Escribe el código de 6 dígitos',
            'texto' => 'Ingresa el código que recibirás en tu celular y toca "Ingresar". El código dura pocos minutos; si no llega, puedes pedir uno nuevo.',
        ],
        [
            'titulo' => 'Vincula tu moto',
            'texto' => 'Para ver tu información, vincula tu moto: con el código de invitación que te da el taller en el mostrador, o escribiendo tu placa para que el taller la verifique. Cuando esté aprobada, ya la verás en tu garaje.',
        ],
    ];

    $queVeras = [
        ['icono' => 'bike', 'titulo' => 'Mi garaje', 'texto' => 'Tus motos vinculadas y su información.'],
        ['icono' => 'clipboard-list', 'titulo' => 'Órdenes de servicio', 'texto' => 'Historial y estado de cada mantenimiento, con el trabajo realizado, los repuestos y las fotos.'],
        ['icono' => 'calendar-check', 'titulo' => 'Reservas', 'texto' => 'Agenda y consulta tus citas en el taller.'],
        ['icono' => 'shopping-bag', 'titulo' => 'Tienda', 'texto' => 'Repuestos del catálogo, para pedir y recoger en el taller.'],
    ];
@endphp

<main class="relative min-h-screen overflow-hidden">
    <div class="absolute top-40 -right-40 w-[480px] h-[480px] bg-brand-500/5 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 pt-32 pb-20 space-y-20">

        {{-- Presentacion + descarga --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 border rounded-full text-[10px] font-black uppercase tracking-widest {{ $chip }}">
                    <i data-lucide="smartphone" class="w-3 h-3"></i> App móvil para clientes
                </div>
                <h1 class="text-3xl sm:text-4xl font-black tracking-tight uppercase leading-tight {{ $titulo }}">
                    Tus motos y tus servicios,<br>
                    <span class="bg-gradient-to-r from-brand-500 to-brand-400 bg-clip-text text-transparent">siempre en tu celular</span>
                </h1>
                <p class="text-sm leading-relaxed max-w-xl {{ $texto }}">
                    Descarga la app de {{ $nombreTaller }} para ver el estado de tus mantenimientos, revisar el historial de
                    tu moto, reservar tus citas y pedir repuestos, sin llamar ni pasar por el taller.
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    @if ($apk['disponible'])
                        <a href="{{ route('web.app.apk') }}" id="btn-descargar-apk"
                            class="inline-flex items-center gap-3 px-6 py-3.5 rounded-xl text-xs font-black uppercase tracking-wider text-white transition-all hover:scale-[1.02] shadow-lg {{ $dark ? 'bg-brand-500 hover:bg-brand-400 shadow-brand-500/20' : 'bg-red-500 hover:bg-red-600 shadow-red-500/20' }}">
                            <i data-lucide="download" class="w-5 h-5"></i>
                            Descargar APK
                        </a>
                        <span class="text-[11px] {{ $suave }}">
                            Para Android · versión {{ $apk['version'] }}@if ($apk['tamano']) · {{ $apk['tamano'] }}@endif
                        </span>
                    @else
                        <span class="inline-flex items-center gap-3 px-6 py-3.5 rounded-xl text-xs font-black uppercase tracking-wider border cursor-not-allowed {{ $dark ? 'border-white/10 text-gray-500' : 'border-slate-200 text-slate-400' }}">
                            <i data-lucide="clock" class="w-5 h-5"></i>
                            Disponible pronto
                        </span>
                        <span class="text-[11px] {{ $suave }}">Estamos preparando la descarga. Vuelve en unos días.</span>
                    @endif
                </div>
                <p class="text-[11px] {{ $suave }}">
                    Por ahora la app está disponible para celulares Android. Descárgala solo desde esta página del taller.
                </p>
            </div>

            {{-- Datos para conectar la app con este taller --}}
            @if ($codigoApp)
                <div class="lg:col-span-5">
                    <div class="border rounded-3xl p-6 sm:p-8 flex flex-col items-center text-center gap-4 {{ $card }}">
                        <span class="text-[10px] font-black uppercase tracking-widest {{ $acento }}">Conecta la app con {{ $nombreTaller }}</span>
                        @if ($qrTaller)
                            {{-- Fondo blanco fijo: el QR debe contrastar tambien en el tema oscuro. --}}
                            <div class="bg-white p-3 rounded-2xl" role="img" aria-label="Código QR del taller para la app">{!! $qrTaller !!}</div>
                        @endif
                        <div>
                            <span class="block text-[11px] {{ $suave }}">O escribe este código en la app</span>
                            <span class="block font-mono text-2xl font-black tracking-[0.25em] mt-1 {{ $titulo }}">{{ $codigoApp }}</span>
                        </div>
                    </div>
                </div>
            @endif
        </section>

        {{-- Paso a paso --}}
        <section class="grid grid-cols-1 lg:grid-cols-2 gap-10">
            @foreach ([['Instala la app', 'smartphone-nfc', $pasosInstalar, 'Instalación'], ['Regístrate y entra', 'user-round-check', $pasosRegistro, 'Registro']] as [$tituloBloque, $icono, $pasos, $etiqueta])
                <div class="space-y-5">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl border flex items-center justify-center {{ $dark ? 'bg-brand-950/40 border-brand-900/50 text-brand-400' : 'bg-red-50 border-red-200 text-red-500' }}">
                            <i data-lucide="{{ $icono }}" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <span class="block text-[10px] font-black uppercase tracking-widest {{ $acento }}">{{ $etiqueta }}</span>
                            <h2 class="text-lg font-black uppercase {{ $titulo }}">{{ $tituloBloque }}</h2>
                        </div>
                    </div>

                    <ol class="space-y-3">
                        @foreach ($pasos as $i => $paso)
                            <li class="flex gap-4 border rounded-2xl p-4 {{ $card }}">
                                <span class="w-8 h-8 shrink-0 rounded-full flex items-center justify-center text-xs font-black {{ $numero }}">{{ $i + 1 }}</span>
                                <div class="space-y-1">
                                    <h3 class="text-sm font-bold {{ $titulo }}">{{ $paso['titulo'] }}</h3>
                                    <p class="text-xs leading-relaxed {{ $texto }}">{{ $paso['texto'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endforeach
        </section>

        {{-- Que podras ver --}}
        <section class="space-y-6">
            <div>
                <span class="text-[10px] font-black uppercase tracking-widest {{ $acento }}">Dentro de la app</span>
                <h2 class="text-xl font-black uppercase mt-1 {{ $titulo }}">Qué podrás ver</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach ($queVeras as $item)
                    <div class="border rounded-2xl p-5 space-y-3 {{ $card }}">
                        <div class="w-10 h-10 rounded-xl border flex items-center justify-center {{ $dark ? 'bg-brand-950/40 border-brand-900/50 text-brand-400' : 'bg-red-50 border-red-200 text-red-500' }}">
                            <i data-lucide="{{ $item['icono'] }}" class="w-5 h-5"></i>
                        </div>
                        <h3 class="text-sm font-bold {{ $titulo }}">{{ $item['titulo'] }}</h3>
                        <p class="text-xs leading-relaxed {{ $texto }}">{{ $item['texto'] }}</p>
                    </div>
                @endforeach
            </div>
            <p class="text-[11px] {{ $suave }}">
                ¿Tienes dudas para instalarla o vincular tu moto? <a href="/contacto" class="underline font-bold {{ $acento }}">Escríbenos</a> y te ayudamos.
            </p>
        </section>

    </div>
</main>
