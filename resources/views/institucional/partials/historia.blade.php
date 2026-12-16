{{-- Texto baseado em SILVA (2017), a partir das atas da CBN-GO; aguarda revisão da secretaria (Issue #50). Números da tese sempre com o ano; sem dados pessoais. --}}
<div class="space-y-5 text-neutral-700 leading-relaxed">
    <p>
        A presença batista nacional em Goiás começou com a <strong>IV Igreja Batista de Goiânia</strong>, hoje Igreja Batista da Paz, a primeira igreja batista nacional do estado. Quando a <strong>Convenção Batista Nacional (CBN)</strong> foi fundada, em <strong>16 de setembro de 1967</strong>, fruto de um movimento de renovação espiritual conduzido por brasileiros, ela já estava entre as igrejas filiadas.
    </p>
    <p>
        Nos primeiros anos, as igrejas de Goiás foram acompanhadas pela Convenção Batista Nacional do Planalto Central, que também cuidava do Distrito Federal, de Mato Grosso e de Mato Grosso do Sul. Em <strong>21 de agosto de 1982</strong>, quatro igrejas fundaram a <strong>CBN-GO</strong>: a IV Igreja Batista de Goiânia, a Batista Central de Goiânia, a Batista do Setor Sul e a Batista Central de Anápolis. No mesmo dia nasceu o <strong>SETEBAN-GO</strong>, o seminário que forma pastores e líderes para as igrejas da convenção.
    </p>
    <p>
        A convenção cresceu para além das fronteiras do estado e organizou a convenção batista nacional do Tocantins (CBN-TO). Em 2002, os batistas nacionais adotaram a <strong>Teologia da Missão Integral</strong> como eixo da sua atuação, unindo a pregação do evangelho ao cuidado com as pessoas e com as cidades. Em 2015, a CBN-GO contava com 42 igrejas e 25 frentes missionárias.
    </p>
    {{-- Confirmar com a secretaria a permanência deste trecho (Issue #50). --}}
    <p>
        Foi também em solo goiano, na cidade de <strong>Luziânia</strong>, que os batistas nacionais se reuniram para firmar o <strong>Pacto Renovado</strong>, um compromisso de restauração do altar, da unidade e da conduta cristã que orienta a convenção até hoje.
    </p>
</div>

<div class="mt-10">
    <h3 class="sr-only">Linha do tempo</h3>
    <x-history-timeline :items="config('cbngo.history.timeline', [])" />
</div>

@if (filled(config('cbngo.history.source')))
    <p class="mt-10 border-t border-neutral-200 pt-4 text-xs leading-relaxed text-neutral-500">
        <span class="font-semibold">Fonte:</span> {{ config('cbngo.history.source') }}
        @if (filled(config('cbngo.history.source_url')))
            <a href="{{ config('cbngo.history.source_url') }}" class="font-semibold text-cbn-orange-ink underline underline-offset-2 hover:text-cbn-orange">Saiba mais sobre a pesquisa</a>
        @endif
    </p>
@endif
