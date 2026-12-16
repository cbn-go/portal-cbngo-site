@props(['items' => []])

{{-- Linha do tempo da CBN-GO (Issue #50): lista ordenada por ano, sem JavaScript. --}}
@php
    $milestones = collect($items)->sortBy('year')->values();
@endphp

@if ($milestones->isNotEmpty())
    <ol {{ $attributes->merge(['class' => 'relative border-l-2 border-neutral-200 ml-2 space-y-7']) }} aria-label="Linha do tempo da CBN-GO">
        @foreach ($milestones as $milestone)
            <li class="relative pl-7">
                <span class="absolute -left-[9px] top-1.5 h-4 w-4 rounded-full border-[3px] border-white bg-cbn-orange ring-1 ring-cbn-orange/40" aria-hidden="true"></span>
                <time datetime="{{ $milestone['year'] }}" class="block font-brand-serif font-bold text-xl text-cbn-black leading-none">{{ $milestone['year'] }}</time>
                <p class="mt-1.5 text-neutral-700 leading-relaxed">{{ $milestone['text'] }}</p>
            </li>
        @endforeach
    </ol>
@endif
