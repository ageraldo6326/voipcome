@props(['title', 'description'])
<article class="rounded-[1.75rem] border border-slate-800/70 bg-slate-900/90 p-5 shadow-xl shadow-black/10">
    <p class="text-sm font-semibold uppercase tracking-[0.24em] text-amber-300">{{ $title }}</p>
    <p class="mt-3 text-base leading-7 text-slate-300">{{ $description }}</p>
</article>
