@extends('site.layout')
@section('content')
@php
  $icon = fn ($n) => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="' . \App\Support\SiteModules::ICONS[$n] . '"/></svg>';
  $kz = fn ($p) => $p ? number_format($p, 0, ',', '.') . ' Kz/mês' : 'Sob consulta';
@endphp

<section class="hero">
  <div class="blob b1"></div><div class="blob b2"></div><div class="blob b3"></div>
  <div class="wrap hero-in">
    <div class="hero-txt reveal">
      <span class="eyebrow">01 / ERP em módulos</span>
      <h1>Pague só pelos módulos <span class="grad">que a sua empresa usa.</span></h1>
      <p>Faturação, CRM, contabilidade, projectos, pessoas e inteligência artificial. Comece com um módulo e acrescente outros quando precisar. Sem contratos longos.</p>
      <div class="hero-cta"><a class="btn big" href="#modulos">Explorar módulos</a><a class="btn big ghost" href="/app/?register=1">Criar conta</a></div>
      <ul class="trust"><li>Pagamento por IBAN</li><li>Fatura-recibo automática</li><li>Dados isolados por empresa</li></ul>
    </div>
    <div class="hero-vis reveal" style="--rd:.15s">
      <div class="float f1">@include('site.partials.mock', ['type' => 'invoice', 'name' => 'Faturação'])</div>
      <div class="float f2">@include('site.partials.mock', ['type' => 'chart', 'name' => 'Central de Análise'])</div>
      <div class="float f3">@include('site.partials.mock', ['type' => 'kanban', 'name' => 'Comercial (CRM)'])</div>
    </div>
  </div>
  <div class="wrap strip reveal" aria-label="Atalhos para os módulos">
    @foreach ($mods as $m)<a href="/modulos/{{ $m['key'] }}" class="chip-i" title="{{ $m['name'] }}">{!! $icon($m['icon']) !!}</a>@endforeach
  </div>
</section>

<section class="sec" id="modulos">
  <div class="wrap">
    <div class="sec-h reveal"><span class="eyebrow dark">02 / Módulos</span><h2>Escolha o que precisa. Clique para ver o que faz.</h2>
      <p>Cada módulo tem a sua página com as funcionalidades e o botão de compra.</p></div>
    <div class="filters reveal" role="tablist">
      <button class="fil on" data-f="all">Todos <em>{{ count($mods) }}</em></button>
      @foreach ($cats as $ck => $cn)<button class="fil" data-f="{{ $ck }}">{{ $cn }}</button>@endforeach
    </div>
    <div class="grid">
      @foreach ($mods as $m)
      <a class="mcard reveal" href="/modulos/{{ $m['key'] }}" data-cat="{{ $m['cat'] }}" style="--rd:{{ ($loop->index % 3) * .08 }}s">
        <span class="num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
        <div class="mc-top"><span class="ico g-{{ $m['cat'] }}">{!! $icon($m['icon']) !!}</span><span class="tagc">{{ $m['catName'] }}</span></div>
        <h3>{{ $m['name'] }}</h3>
        <p>{{ $m['tag'] }}</p>
        <div class="mc-foot"><strong>{{ $kz($m['price']) }}</strong><span class="more">Ver funcionalidades →</span></div>
      </a>
      @endforeach
    </div>
    <p class="incl reveal">Sempre incluídos em qualquer conta: @foreach ($base as [$bn]){{ $bn }}{{ $loop->last ? '.' : ' · ' }}@endforeach</p>
  </div>
</section>

<section class="sec dark" id="como">
  <div class="wrap">
    <div class="sec-h reveal"><span class="eyebrow">03 / Como funciona</span><h2>Do clique ao sistema a funcionar, em 3 passos</h2></div>
    <div class="steps">
      <div class="step reveal"><b>1</b><h3>Escolha o módulo</h3><p>Veja as funcionalidades de cada um e clique em <em>Comprar</em>.</p></div>
      <div class="step reveal" style="--rd:.1s"><b>2</b><h3>Registe a sua empresa</h3><p>Crie a conta em menos de um minuto. A sua empresa fica num espaço só seu.</p></div>
      <div class="step reveal" style="--rd:.2s"><b>3</b><h3>Pague por IBAN</h3><p>Transferência bancária, comprovativo no sistema e o módulo é activado após a confirmação.</p></div>
    </div>
  </div>
</section>

<section class="sec" id="precos">
  <div class="wrap">
    <div class="sec-h reveal"><span class="eyebrow dark">04 / Preços</span><h2>Preço claro, por módulo e por mês</h2>
      <p>Sem pacotes forçados. Cada módulo tem o seu preço, e a subscrição renova mensalmente (avisamos por email antes de terminar).</p></div>
    <div class="ptable reveal">
      @foreach ($mods as $m)<a href="/modulos/{{ $m['key'] }}"><span class="ico sm g-{{ $m['cat'] }}">{!! $icon($m['icon']) !!}</span><span>{{ $m['name'] }}</span><strong>{{ $kz($m['price']) }}</strong></a>@endforeach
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
  <div class="wrap reveal"><h2>Pronto para começar?</h2><p>Escolha o seu primeiro módulo e tenha a empresa organizada ainda hoje.</p>
    <a class="btn big" href="#modulos">Ver módulos</a> <a class="btn big ghost" href="/contacto">Falar connosco</a></div>
</section>
@endsection
