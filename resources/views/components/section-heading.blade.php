@props(['title', 'description'])
<div class="mx-auto max-w-3xl text-center">
    <p class="text-sm font-semibold uppercase tracking-[0.24em] text-amber-300">Sección clave</p>
    <h2 class="mt-4 text-3xl font-semibold tracking-tight text-white sm:text-4xl">{{ $title }}</h2>
    <p class="mt-4 text-base leading-8 text-slate-400">{{ $description }}</p>
</div>
