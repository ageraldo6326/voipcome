@extends('layouts.app')

@section('content')
    <header class="border-b border-slate-700/70 bg-slate-950/90 backdrop-blur sticky top-0 z-50">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-5 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="text-lg font-semibold tracking-tight text-white"
                aria-label="VOIPCOM.NET, página de inicio">VOIPCOM.NET</a>
            <nav class="hidden gap-8 text-sm text-slate-300 md:flex" aria-label="Navegación principal">
                <a href="#servicios" class="transition hover:text-white">Servicios</a>
                <a href="#casos" class="transition hover:text-white">Casos</a>
                <a href="#youtube" class="transition hover:text-white">YouTube</a>
                <a href="#cursos" class="transition hover:text-white">Cursos</a>
                <a href="#preguntas" class="transition hover:text-white">Preguntas</a>
                <a href="#contacto" class="transition hover:text-white">Contacto</a>
            </nav>
            <div class="flex items-center gap-3">
                <a href="#contacto"
                    class="rounded-full bg-amber-500 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-amber-400">Solicitar
                    asesoría</a>
            </div>
        </div>
    </header>

    <main class="relative overflow-hidden bg-slate-950">
        <section
            class="border-b border-slate-800/75 bg-[radial-gradient(circle_at_top,_rgba(251,191,36,0.14),_transparent_40%),linear-gradient(180deg,_#020712_0%,_#07101f_100%)]">
            <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
                <div class="grid gap-12 lg:grid-cols-[1.15fr_0.85fr] lg:items-center">
                    <div class="max-w-2xl">
                        <p
                            class="mb-4 inline-flex rounded-full border border-amber-500/20 bg-amber-500/10 px-4 py-2 text-sm font-semibold uppercase tracking-[0.18em] text-amber-300">
                            VoIP Empresarial</p>
                        <h1 class="text-4xl font-semibold tracking-tight text-white sm:text-5xl lg:text-6xl">Soluciones
                            VoIP, Call Centers y Automatización Inteligente para Empresas</h1>
                        <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-300">Implementamos VICIdial, Issabel/Asterisk, software de telefonía y Laravel para convertir tus procesos en ingresos claros y recurrentes.</p>
                        <div class="mt-10 flex flex-col gap-4 sm:flex-row sm:items-center">
                            <a href="#contacto"
                                class="inline-flex items-center justify-center rounded-full bg-amber-500 px-6 py-3 text-sm font-semibold text-slate-950 transition hover:bg-amber-400">Solicitar propuesta</a>
                            <a href="#youtube"
                                class="inline-flex items-center justify-center rounded-full border border-slate-600 bg-slate-900/90 px-6 py-3 text-sm font-semibold text-slate-100 transition hover:border-slate-400 hover:text-white">Ver
                                Canal de YouTube</a>
                        </div>
                        <div class="mt-12 grid gap-4 sm:grid-cols-3">
                            <x-stat-card title="+500 agentes"
                                description="Proyectos con Call Centers activos y monitoreo continuo." />
                            <x-stat-card title="95% uptime"
                                description="Operaciones VoIP y Asterisk con disponibilidad comercial." />
                            <x-stat-card title="10x automatización"
                                description="Flujos n8n y IA que eliminan tareas repetitivas." />
                        </div>
                    </div>

                    <div
                        class="relative isolate overflow-hidden rounded-[2rem] border border-slate-700/60 bg-slate-900/80 p-6 shadow-[0_40px_120px_-40px_rgba(15,23,42,0.9)] sm:p-8">
                        <div class="absolute -right-16 top-10 h-48 w-48 rounded-full bg-amber-500/20 blur-3xl"></div>
                        <div
                            class="absolute left-0 top-0 h-20 w-full bg-gradient-to-r from-amber-500/10 via-transparent to-transparent">
                        </div>
                        <div class="relative rounded-[1.75rem] border border-slate-700/70 bg-slate-950/95 p-6 sm:p-8">
                            <div class="mb-6 flex items-center justify-between gap-4">
                                <div>
                                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Dashboard</p>
                                    <p class="mt-2 text-2xl font-semibold text-white">Visión operativa</p>
                                </div>
                                <div class="rounded-3xl bg-slate-800/90 px-3 py-2 text-xs text-slate-300">Live</div>
                            </div>
                            <div class="grid gap-5">
                                <div class="rounded-3xl border border-slate-700/80 bg-slate-900/90 p-4">
                                    <div class="flex items-center justify-between gap-4 text-slate-300">
                                        <span class="text-sm">Llamadas activas</span>
                                        <span class="text-lg font-semibold text-white">42</span>
                                    </div>
                                    <div class="mt-4 h-2 overflow-hidden rounded-full bg-slate-800">
                                        <div class="h-2 w-[72%] rounded-full bg-amber-500"></div>
                                    </div>
                                </div>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div class="rounded-3xl border border-slate-700/80 bg-slate-900/90 p-4">
                                        <p class="text-sm text-slate-400">Tasa de abandono</p>
                                        <p class="mt-3 text-2xl font-semibold text-white">8.4%</p>
                                    </div>
                                    <div class="rounded-3xl border border-slate-700/80 bg-slate-900/90 p-4">
                                        <p class="text-sm text-slate-400">Tareas automatizadas</p>
                                        <p class="mt-3 text-2xl font-semibold text-white">128</p>
                                    </div>
                                </div>
                                <div class="grid gap-4 sm:grid-cols-3">
                                    <div class="rounded-3xl border border-slate-700/80 bg-slate-900/90 p-4 text-center">
                                        <p class="text-sm text-slate-400">VICIdial</p>
                                        <p class="mt-3 text-xl font-semibold text-white">5 campañas</p>
                                    </div>
                                    <div class="rounded-3xl border border-slate-700/80 bg-slate-900/90 p-4 text-center">
                                        <p class="text-sm text-slate-400">Asterisk</p>
                                        <p class="mt-3 text-xl font-semibold text-white">9 servidores</p>
                                    </div>
                                    <div class="rounded-3xl border border-slate-700/80 bg-slate-900/90 p-4 text-center">
                                        <p class="text-sm text-slate-400">n8n</p>
                                        <p class="mt-3 text-xl font-semibold text-white">12 workflows</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="servicios" class="border-b border-slate-800/80 bg-slate-950/90">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <x-section-heading title="Servicios destacados"
                    description="Soluciones especializadas para VoIP, VICIdial, Asterisk, n8n, IA y desarrollo Laravel." />
                <div class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($services as $service)
                        @include('components.service-card', ['service' => $service])
                    @endforeach
                </div>
            </div>
        </section>

        <section id="beneficios" class="border-b border-slate-800/80 bg-slate-950/90">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <x-section-heading title="¿Por qué elegir VOIPCOM.NET?"
                    description="Razones clave para confiar en nuestra experiencia técnica y en operaciones reales de VoIP y automatización." />
                <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($benefits as $benefit)
                        <article
                            class="rounded-[2rem] border border-slate-800/70 bg-slate-900/80 p-6 shadow-xl shadow-black/10">
                            <div
                                class="mb-4 inline-flex rounded-full bg-amber-500/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.24em] text-amber-300">
                                Impacto</div>
                            <p class="text-base leading-7 text-slate-300">{{ $benefit }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="casos" class="border-b border-slate-800/80 bg-slate-950/90">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <x-section-heading title="Casos de éxito"
                    description="Proyectos reales donde VOIPCOM.NET entregó resultados cuantificables en VoIP, Call Centers y automatización." />
                <div class="mt-12 grid gap-6 lg:grid-cols-2">
                    @foreach ($caseStudies as $case)
                        @include('components.case-card', ['case' => $case])
                    @endforeach
                </div>
            </div>
        </section>

        <section id="youtube" class="border-b border-slate-800/80 bg-slate-950/90">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <x-section-heading title="Canal de YouTube"
                    description="Contenido técnico, tutoriales y casos prácticos de VoIP, Asterisk, n8n e IA para equipos de tecnología." />
                <div class="mt-8 grid gap-6 lg:grid-cols-2">
                    @foreach ($youtubeVideos as $video)
                        <article
                            class="rounded-[2rem] border border-slate-800/70 bg-slate-900/80 p-6 transition hover:border-amber-500/40">
                            <div class="mb-4 flex items-center gap-3 text-sm text-amber-300">
                                <span
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-amber-500/20 text-amber-400">▶</span>
                                <span>Video reciente</span>
                            </div>
                            <h3 class="text-xl font-semibold text-white">{{ $video['title'] }}</h3>
                            <p class="mt-3 text-slate-400">{{ $video['description'] }}</p>
                            <a href="{{ $video['href'] }}" target="_blank" rel="noopener noreferrer"
                                class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-amber-300 transition hover:text-white">Ver
                                en YouTube</a>
                        </article>
                    @endforeach
                </div>
                <div class="mt-10 flex flex-col items-start gap-4 sm:flex-row sm:items-center">
                    <p class="text-slate-300">Suscríbete para recibir actualizaciones técnicas y nuevos videos de VoIP y
                        automatización.</p>
                    <a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer"
                        class="rounded-full bg-white px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-slate-200">Suscribirse</a>
                </div>
            </div>
        </section>

        <section id="cursos" class="border-b border-slate-800/80 bg-slate-950/90">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <x-section-heading title="Cursos y capacitaciones"
                    description="Formación práctica diseñada para equipos que trabajan con VICIdial, Asterisk, n8n y Laravel." />
                <div class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                    @foreach ($courses as $course)
                        @include('components.course-card', ['course' => $course])
                    @endforeach
                </div>
            </div>
        </section>

        <section id="testimonios" class="border-b border-slate-800/80 bg-slate-950/90">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <x-section-heading title="Testimonios"
                    description="Opiniones de clientes que implementaron VoIPCOM.NET y aceleraron sus operaciones." />
                <div class="mt-12 grid gap-6 lg:grid-cols-3">
                    @foreach ($testimonials as $testimonial)
                        @include('components.testimonial-card', ['testimonial' => $testimonial])
                    @endforeach
                </div>
            </div>
        </section>

        <section id="preguntas" class="border-b border-slate-800/80 bg-slate-950/90">
            <div class="mx-auto max-w-5xl px-4 py-16 sm:px-6 lg:px-8">
                <x-section-heading title="Preguntas frecuentes sobre VoIP y call centers"
                    description="Respuestas claras sobre implementación de VICIdial, PBX Asterisk, integraciones y automatización." />
                <div class="mt-12 space-y-4">
                    @foreach ($faqs as $faq)
                        <details class="group rounded-3xl border border-slate-800/80 bg-slate-900/80 p-6">
                            <summary
                                class="cursor-pointer list-none pr-8 text-lg font-semibold text-white marker:content-none">
                                {{ $faq['question'] }}
                            </summary>
                            <p class="mt-4 max-w-3xl leading-7 text-slate-400">{{ $faq['answer'] }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="contacto" class="bg-slate-950/90">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:items-start">
                    <div class="space-y-6">
                        <h2 class="text-3xl font-semibold tracking-tight text-white sm:text-4xl">Solicitud de proyecto</h2>
                        <p class="text-slate-400">Cuéntanos tu reto con VICIdial, Issabel/Asterisk, telefonía o desarrollo Laravel. Recibirás una propuesta técnica y comercial en menos de 24 horas.</p>
                        <dl class="grid gap-4 sm:grid-cols-2">
                            <div class="rounded-3xl bg-slate-900/80 p-5 border border-slate-800/70">
                                <dt class="text-sm font-semibold uppercase tracking-[0.18em] text-amber-300">Objetivo</dt>
                                <dd class="mt-2 text-slate-300">Mejorar servicio, reducir costos y escalar operaciones con tecnología real.</dd>
                            </div>
                            <div class="rounded-3xl bg-slate-900/80 p-5 border border-slate-800/70">
                                <dt class="text-sm font-semibold uppercase tracking-[0.18em] text-amber-300">Conexión n8n</dt>
                                <dd class="mt-2 text-slate-300">Formulario listo para conectar con Webhooks y activar el seguimiento automático.</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="rounded-[2rem] border border-slate-800/80 bg-slate-900/80 p-8 shadow-xl shadow-black/20">
                        @livewire('lead-capture-form')
                    </div>
                </div>
            </div>
        </section>

        <footer class="border-t border-slate-800/80 bg-slate-950/95">
            <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
                <div class="grid gap-10 lg:grid-cols-3">
                    <div>
                        <p class="text-lg font-semibold text-white">VOIPCOM.NET</p>
                        <p class="mt-4 max-w-md text-sm leading-7 text-slate-400">Soluciones VoIP, Call Centers,
                            automatización e inteligencia artificial para empresas que buscan madurez tecnológica.</p>
                    </div>
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <p class="font-semibold text-slate-200">Enlaces</p>
                            <ul class="mt-4 space-y-3 text-sm text-slate-400">
                                <li><a href="#servicios" class="transition hover:text-white">Servicios</a></li>
                                <li><a href="#cursos" class="transition hover:text-white">Cursos</a></li>
                                <li><a href="#casos" class="transition hover:text-white">Casos de éxito</a></li>
                                <li><a href="#youtube" class="transition hover:text-white">YouTube</a></li>
                            </ul>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-200">Contacto</p>
                            <address class="mt-4 not-italic">
                                <ul class="space-y-3 text-sm text-slate-400">
                                    <li><a href="mailto:info@voipcom.net"
                                            class="transition hover:text-white">info@voipcom.net</a></li>
                                    <li><a href="https://wa.me/18297639977" target="_blank" rel="noopener noreferrer"
                                            class="transition hover:text-white">WhatsApp: +1 829 763 9977</a></li>
                                </ul>
                            </address>
                        </div>
                    </div>
                </div>
                <p class="mt-10 text-sm text-slate-500">© {{ date('Y') }} VOIPCOM.NET. Plataforma profesional para
                    VoIP, Call Centers y automatización empresarial.</p>
            </div>
        </footer>
    </main>
@endsection
