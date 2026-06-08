<div class="space-y-6">
    <div class="space-y-2">
        <p class="text-sm font-semibold uppercase tracking-[0.24em] text-amber-300">Contacto técnico</p>
        <h3 class="text-2xl font-semibold text-white">Solicita una propuesta</h3>
        <p class="text-slate-400">Completa tus datos y describe tu caso para recibir una propuesta técnica acelerada.</p>
    </div>

    @if ($submitted)
        <div class="rounded-[1.75rem] border border-emerald-500/20 bg-emerald-500/10 p-5 text-sm text-emerald-200"
            role="status" aria-live="polite">
            Gracias por tu mensaje. Nuestro equipo revisará tu solicitud y se pondrá en contacto con vos pronto.
        </div>
    @endif

    @error('form')
        <div class="rounded-[1.75rem] border border-rose-500/20 bg-rose-500/10 p-5 text-sm text-rose-200" role="alert">
            {{ $message }}
        </div>
    @enderror

    <form wire:submit.prevent="submit" class="space-y-5">
        <div class="grid gap-4 sm:grid-cols-2">
            <label class="space-y-2 text-sm text-slate-300">
                <span>Nombre</span>
                <input wire:model.defer="name" type="text" autocomplete="name"
                    class="h-12 w-full rounded-3xl border border-slate-700/90 bg-slate-950/90 px-4 text-sm text-white outline-none transition focus:border-amber-500/70 focus:ring-2 focus:ring-amber-500/20" />
                @error('name')
                    <span class="text-xs text-rose-400">{{ $message }}</span>
                @enderror
            </label>

            <label class="space-y-2 text-sm text-slate-300">
                <span>Empresa</span>
                <input wire:model.defer="company" type="text" autocomplete="organization"
                    class="h-12 w-full rounded-3xl border border-slate-700/90 bg-slate-950/90 px-4 text-sm text-white outline-none transition focus:border-amber-500/70 focus:ring-2 focus:ring-amber-500/20" />
                @error('company')
                    <span class="text-xs text-rose-400">{{ $message }}</span>
                @enderror
            </label>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <label class="space-y-2 text-sm text-slate-300">
                <span>Correo electrónico</span>
                <input wire:model.defer="email" type="email" autocomplete="email"
                    class="h-12 w-full rounded-3xl border border-slate-700/90 bg-slate-950/90 px-4 text-sm text-white outline-none transition focus:border-amber-500/70 focus:ring-2 focus:ring-amber-500/20" />
                @error('email')
                    <span class="text-xs text-rose-400">{{ $message }}</span>
                @enderror
            </label>

            <label class="space-y-2 text-sm text-slate-300">
                <span>WhatsApp</span>
                <input wire:model.defer="whatsapp" type="tel" autocomplete="tel"
                    class="h-12 w-full rounded-3xl border border-slate-700/90 bg-slate-950/90 px-4 text-sm text-white outline-none transition focus:border-amber-500/70 focus:ring-2 focus:ring-amber-500/20" />
                @error('whatsapp')
                    <span class="text-xs text-rose-400">{{ $message }}</span>
                @enderror
            </label>
        </div>

        <label class="space-y-2 text-sm text-slate-300">
            <span>Servicio de interés</span>
            <select wire:model.defer="service"
                class="h-12 w-full rounded-3xl border border-slate-700/90 bg-slate-950/90 px-4 text-sm text-white outline-none transition focus:border-amber-500/70 focus:ring-2 focus:ring-amber-500/20">
                <option value="">Seleccionar servicio</option>
                <option value="Implementación de VICIdial">Implementación de VICIdial</option>
                <option value="Soluciones Asterisk">Soluciones Asterisk</option>
                <option value="Automatización con n8n">Automatización con n8n</option>
                <option value="Integración de IA">Integración de IA</option>
                <option value="Desarrollo Laravel">Desarrollo Laravel</option>
                <option value="Consultoría Tecnológica">Consultoría Tecnológica</option>
            </select>
            @error('service')
                <span class="text-xs text-rose-400">{{ $message }}</span>
            @enderror
        </label>

        <label class="space-y-2 text-sm text-slate-300">
            <span>Mensaje</span>
            <textarea wire:model.defer="message" rows="4"
                class="w-full rounded-[1.5rem] border border-slate-700/90 bg-slate-950/90 px-4 py-3 text-sm text-white outline-none transition focus:border-amber-500/70 focus:ring-2 focus:ring-amber-500/20"></textarea>
            @error('message')
                <span class="text-xs text-rose-400">{{ $message }}</span>
            @enderror
        </label>

        <button type="submit"
            class="inline-flex w-full items-center justify-center rounded-full bg-amber-500 px-6 py-3 text-sm font-semibold text-slate-950 transition hover:bg-amber-400"
            wire:loading.attr="disabled">Enviar solicitud</button>
    </form>
</div>
