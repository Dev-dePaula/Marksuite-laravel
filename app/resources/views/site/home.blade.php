@extends('site.layout')
@section('content')
@php
  $icon = fn ($n) => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="' . \App\Support\SiteModules::ICONS[$n] . '"/></svg>';
  $kz = fn ($p) => $p ? number_format($p, 0, ',', '.') . ' Kz/mês' : 'Sob consulta';
@endphp

<section class="hero">
  <div class="brandbg" aria-hidden="true">@for ($r = 0; $r < 4; $r++)<div class="brow {{ $r % 2 ? 'rev' : '' }}"><div class="btrack">@for ($i = 0; $i < 16; $i++)<i></i>@endfor</div></div>@endfor<span class="bsweep"></span></div>
  <div class="blob b1"></div><div class="blob b2"></div><div class="blob b3"></div>
  <div class="wrap hero-in">
    <div class="hero-txt reveal">
      <span class="eyebrow">01 / ERP em módulos</span>
      <h1>{{ $t('hero_title') }} <span class="grad">{{ $t('hero_grad') }}</span></h1>
      <p>{{ $t('hero_sub') }}</p>
      <div class="hero-cta"><a class="btn big" href="#modulos">Explorar módulos</a><a class="btn big ghost" href="#como">Como funciona</a></div>
      <ul class="trust"><li>Pagamento por IBAN</li><li>Fatura-recibo automática</li><li>Dados isolados por empresa</li></ul>
    </div>
    <div class="hero-vis reveal" style="--rd:.15s">
      @if (count($hero))
        @foreach ($hero as $h)<div class="float f{{ $loop->iteration }}"><div class="mock shot"><img src="/home-img/{{ $h->id }}" alt="{{ $h->caption }}" loading="eager"></div></div>@endforeach
      @else
        <div class="float f1">@include('site.partials.mock', ['type' => 'invoice', 'name' => 'Faturação'])</div>
        <div class="float f2">@include('site.partials.mock', ['type' => 'chart', 'name' => 'Central de Análise'])</div>
        <div class="float f3">@include('site.partials.mock', ['type' => 'kanban', 'name' => 'Comercial (CRM)'])</div>
      @endif
    </div>
  </div>
  <div class="wrap strip reveal" aria-label="Atalhos para os módulos">
    @foreach ($mods as $m)<a href="/home/{{ $m['key'] }}" class="chip-i" title="{{ $m['name'] }}">{!! $icon($m['icon']) !!}</a>@endforeach
  </div>
</section>

<section class="sec" id="modulos">
  <div class="wrap">
    <div class="sec-h reveal"><span class="eyebrow dark">02 / Módulos</span><h2>Escolha o que precisa. Clique para ver o que faz.</h2>
      <p>Adicione ao carrinho os módulos que quiser e compre tudo de uma vez.</p></div>
    <div class="filters reveal" role="tablist">
      <button class="fil on" data-f="all">Todos <em>{{ count($mods) }}</em></button>
      @foreach ($cats as $ck => $cn)@if (collect($mods)->contains('cat', $ck))<button class="fil" data-f="{{ $ck }}">{{ $cn }}</button>@endif @endforeach
    </div>
    <div class="grid">
      @foreach ($mods as $m)
      <article class="mcard reveal" data-cat="{{ $m['cat'] }}" style="--rd:{{ ($loop->index % 3) * .08 }}s">
        @if (count($m['images']))<div class="mc-img"><img src="/home-img/{{ $m['images'][0]->id }}" alt="{{ $m['name'] }}" loading="lazy"></div>@endif
        <span class="num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
        <div class="mc-top"><span class="ico g-{{ $m['cat'] }}">{!! $icon($m['icon']) !!}</span><span class="tagc">{{ $m['catName'] }}</span></div>
        <h3><a class="stretch" href="/home/{{ $m['key'] }}">{{ $m['name'] }}</a></h3>
        <p>{{ $m['tag'] }}</p>
        <div class="mc-foot"><strong>{{ $kz($m['price']) }}</strong><span class="more">Ver funcionalidades →</span></div>
        @if ($m['price'])<button type="button" class="addcart" data-key="{{ $m['key'] }}" data-name="{{ $m['name'] }}" data-price="{{ (float) $m['price'] }}"><span class="a-add">+ Carrinho</span><span class="a-in">✓ No carrinho</span></button>@endif
      </article>
      @endforeach
    </div>
    <p class="incl reveal">Sempre incluídos em qualquer conta: @foreach ($base as [$bn]){{ $bn }}{{ $loop->last ? '.' : ' · ' }}@endforeach</p>
  </div>
</section>

<section class="sec dark" id="como">
  <div class="wrap">
    <div class="sec-h reveal"><span class="eyebrow">03 / Como funciona</span><h2>Do clique ao sistema a funcionar, em 3 passos</h2></div>
    <div class="steps">
      <div class="step reveal"><b>1</b><h3>Escolha os módulos</h3><p>Veja as funcionalidades de cada um e junte os que quiser no carrinho.</p></div>
      <div class="step reveal" style="--rd:.1s"><b>2</b><h3>Pague e registe a empresa</h3><p>Preencha os dados da empresa e receba o acesso por email. A sua empresa fica num espaço só seu.</p></div>
      <div class="step reveal" style="--rd:.2s"><b>3</b><h3>Transferência e acesso</h3><p>Uma só transferência por IBAN para todos os módulos. Depois da confirmação do pagamento, o acesso é libertado.</p></div>
    </div>
  </div>
</section>

<section class="sec" id="precos">
  <div class="wrap">
    <div class="sec-h reveal"><span class="eyebrow dark">04 / Preços</span><h2>Preço claro, por módulo e por mês</h2>
      <p>Sem pacotes forçados. Cada módulo tem o seu preço, e a subscrição renova mensalmente (avisamos por email antes de terminar).</p></div>
    <div class="ptable reveal">
      @foreach ($mods as $m)<a href="/home/{{ $m['key'] }}"><span class="ico sm g-{{ $m['cat'] }}">{!! $icon($m['icon']) !!}</span><span>{{ $m['name'] }}</span><strong>{{ $kz($m['price']) }}</strong></a>@endforeach
    </div>
  </div>
</section>

<section class="sec soft" id="faq">
  <div class="wrap narrow">
    <div class="sec-h reveal"><span class="eyebrow dark">05 / Perguntas</span><h2>Perguntas frequentes</h2></div>
    @foreach ($faq as [$q, $a])<details class="reveal"><summary>{{ $q }}</summary><p>{{ $a }}</p></details>@endforeach
  </div>
</section>

<section class="closing">
  <div class="wrap reveal"><h2>{{ $t('closing_title') }}</h2><p>{{ $t('closing_sub') }}</p>
    <a class="btn big" href="#modulos">Ver módulos</a> <a class="btn big ghost" href="/contacto">Falar connosco</a></div>
</section>
@endsection
