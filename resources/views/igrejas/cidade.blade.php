@extends('layouts.app')

{{-- Página "item + localidade" de uma cidade: igrejas ativas da CBN-GO no município (SEO local). --}}
@section('title', $title)
@section('meta_description', $description)

@push('structured-data')
    <script type="application/ld+json">{!! \App\Support\StructuredData::toJson(\App\Support\StructuredData::churchList($title, route('igrejas.cidade', $city['slug']), $churches)) !!}</script>
    <script type="application/ld+json">{!! \App\Support\StructuredData::toJson(\App\Support\StructuredData::breadcrumbs([
        ['name' => 'Início', 'url' => route('home')],
        ['name' => 'Igrejas', 'url' => route('igrejas')],
        ['name' => $city['name'], 'url' => route('igrejas.cidade', $city['slug'])],
    ])) !!}</script>
@endpush

@section('content')
<div x-data="{ selectedChurch: null }" class="bg-[#FFFDFB]">
    <section class="border-b border-neutral-200/80 bg-neutral-50/50 py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
            <nav aria-label="Breadcrumb" class="mb-6">
                <ol class="flex items-center gap-2 text-xs sm:text-sm text-neutral-500 flex-wrap">
                    <li><a href="{{ route('home') }}" class="hover:text-cbn-orange-ink transition">Início</a></li>
                    <li aria-hidden="true">&rsaquo;</li>
                    <li><a href="{{ route('igrejas') }}" class="hover:text-cbn-orange-ink transition">Igrejas</a></li>
                    <li aria-hidden="true">&rsaquo;</li>
                    <li class="text-neutral-800 font-medium" aria-current="page">{{ $city['name'] }}</li>
                </ol>
            </nav>

            <div class="max-w-3xl space-y-4">
                <div class="inline-flex items-center gap-2">
                    <span class="inline-block w-2 h-2 rounded-full bg-cbn-orange" aria-hidden="true"></span>
                    <span class="text-xs uppercase font-bold tracking-wider text-cbn-orange-ink">{{ $city['name'] }} · Goiás</span>
                </div>
                <h1 class="font-brand-serif font-bold text-3xl sm:text-4xl lg:text-5xl text-cbn-black tracking-tight">
                    {{ $title }}
                </h1>
                <p class="font-brand-sans text-neutral-600 text-base sm:text-lg leading-relaxed">
                    {{ $description }}
                    Escolha a congregação mais perto de você e veja como chegar.
                </p>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 py-10 sm:py-14">
        <h2 class="sr-only">{{ $churches->count() === 1 ? 'Igreja' : 'Igrejas' }} em {{ $city['name'] }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @foreach ($churches as $church)
                <x-church-card :church="$church" />
            @endforeach
        </div>

        <div class="mt-12">
            <a
                href="{{ route('igrejas') }}"
                class="inline-flex items-center gap-2 text-sm font-semibold text-cbn-orange-ink hover:text-cbn-orange-mid transition focus:outline-none focus-visible:ring-2 focus-visible:ring-cbn-orange rounded"
            >
                <span aria-hidden="true">&larr;</span> Ver todas as igrejas em Goiás
            </a>
        </div>
    </section>
</div>
@endsection
