@props(['case'])
<article
    class="rounded-[2rem] border border-slate-800/70 bg-slate-900/80 p-6 shadow-xl shadow-black/5 transition hover:border-amber-500/40">
    <div class="mb-4 inline-flex items-center gap-3 text-sm text-slate-400">
        <span
            class="inline-flex h-10 w-10 items-center justify-center rounded-3xl bg-amber-500/10 text-amber-300">📈</span>
        <span class="font-semibold text-white">{{ $case['technology'] }}</span>
    </div>
    <h3 class="text-xl font-semibold text-white">{{ $case['title'] }}</h3>
    <p class="mt-4 text-slate-400">{{ $case['result'] }}</p>
</article>
