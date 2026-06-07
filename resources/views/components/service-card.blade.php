@props(['service'])
<article
    class="group overflow-hidden rounded-[2rem] border border-slate-800/70 bg-slate-900/80 p-6 transition hover:-translate-y-1 hover:border-amber-500/40 hover:bg-slate-950/95">
    <div
        class="mb-6 flex h-14 w-14 items-center justify-center rounded-3xl bg-amber-500/10 text-amber-300 ring-1 ring-amber-500/15">
        {!! $service['icon'] !!}
    </div>
    <h3 class="text-xl font-semibold text-white">{{ $service['title'] }}</h3>
    <p class="mt-3 text-slate-400">{{ $service['description'] }}</p>
    <a href="{{ $service['href'] }}"
        class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-amber-300 transition hover:text-white">{{ $service['cta'] }}</a>
</article>
