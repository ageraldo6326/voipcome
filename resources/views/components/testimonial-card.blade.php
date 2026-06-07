@props(['testimonial'])
<article class="rounded-[2rem] border border-slate-800/70 bg-slate-900/80 p-6 shadow-xl shadow-black/10">
    <p class="text-lg leading-8 text-slate-300">“{{ $testimonial['comment'] }}”</p>
    <div class="mt-6 border-t border-slate-800/70 pt-5">
        <p class="font-semibold text-white">{{ $testimonial['name'] }}</p>
        <p class="text-sm text-slate-400">{{ $testimonial['role'] }} · {{ $testimonial['company'] }}</p>
    </div>
</article>
