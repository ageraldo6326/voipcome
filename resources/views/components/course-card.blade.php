@props(['course'])
<article
    class="group overflow-hidden rounded-[2rem] border border-slate-800/70 bg-slate-900/80 p-6 shadow-xl shadow-black/10 transition hover:-translate-y-1 hover:border-amber-500/40">
    <div class="mb-4 inline-flex items-center gap-3 text-sm text-amber-300">
        <span class="inline-flex h-10 w-10 items-center justify-center rounded-3xl bg-amber-500/10">🎓</span>
        <span class="font-semibold">Curso destacado</span>
    </div>
    <h3 class="text-xl font-semibold text-white">{{ $course['title'] }}</h3>
    <p class="mt-3 text-slate-400">{{ $course['description'] }}</p>
    <a href="{{ $course['href'] }}"
        class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-amber-300 transition hover:text-white">Ver
        curso</a>
</article>
