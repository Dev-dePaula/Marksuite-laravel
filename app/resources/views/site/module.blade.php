@extends('site.layout')
@section('title', $m['name'] . ' — MarkSuite')
@section('desc', $m['tag'] . ' Módulo ' . $m['name'] . ' do MarkSuite.')
@section('content')
@php
  $icon = fn ($n) => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="' . \App\Support\SiteModules::ICONS[$n] . '"/></svg>';
  $kz = fn ($p) => $p ? number_format($p, 0, ',', '.') . ' Kz/mês' : 'Sob consulta';
  $buy = $m['price'] ? '/app/?buy=' . $m['key'] : '/contacto';
@endphp

<section class="hero small">
  <div class="blob b1"></div><div class="blob b2"></div>
  <div class="wrap hero-in">
    <div class="hero-txt reveal">
      <a class="back" href="/#modulos">← Todos os módulos</a>
      <span class="eyebrow">{{ $m['catName'] }}</span>
      <h1><span class="ico big g-{{ $m['cat'] }}">{!! $icon($m['icon']) !!}</span> {{ $m['name'] }}</h1>
      <p class="lead">{{ $m['tag'] }}</p>
      <div class="priceline"><strong>{{ $kz($m['price']) }}</strong><span>Pagamento por IBAN · fatura-recibo incluída</span></div>
      <div class="hero-cta"><a class="btn big" href="{{ $buy }}">{{ $m['price'] ? 'Comprar este módulo' : 'Pedir informação' }}</a><a class="btn big ghost" href="#funcionalidades">Ver funcionalidades</a></div>
    </div>
    <div class="hero-vis single reveal" style="--rd:.15s"><div class="float f1">@include('site.partials.mock', ['type' => $m['mock'], 'name' => $m['name']])</div></div>
  </div>
</section>

<section class="sec" id="funcionalidades">
  <div class="wrap">
    <div class="sec-h reveal"><span class="eyebrow dark">01 / Funcionalidades</span><h2>O que o módulo {{ $m['name'] }} faz por si</h2></div>
    <div class="feat">
      @foreach ($m['items'] as [$t, $d])
      <div class="fcard reveal" style="--rd:{{ ($loop->index % 3) * .08 }}s"><span class="fn">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $t }}</h3><p>{{ $d }}</p></div>
      @endforeach
    </div>
  </div>
</section>

<section class="sec soft">
  <div class="wrap">
    <div class="sec-h reveal"><span class="eyebrow dark">02 / Como comprar</span><h2>Três passos até começar a usar</h2></div>
    <div class="steps light">
      <div class="step reveal"><b>1</b><h3>Clique em Comprar</h3><p>Vai directo ao registo da sua empresa.</p></div>
      <div class="step reveal" style="--rd:.1s"><b>2</b><h3>Crie a conta</h3><p>Nome da empresa, o seu nome, email e palavra-passe.</p></div>
      <div class="step reveal" style="--rd:.2s"><b>3</b><h3>Pague por IBAN</h3><p>Faça a transferência, envie o comprovativo e o módulo é activado.</p></div>
    </div>
    <p class="incl reveal">Já inclui, sem custo: @foreach ($base as [$bn]){{ $bn }}{{ $loop->last ? '.' : ' · ' }}@endforeach</p>
  </div>
</section>

<section class="sec">
  <div class="wrap">
    <div class="sec-h reveal"><span class="eyebrow dark">03 / Outros módulos</span><h2>Combine com outros módulos</h2></div>
    <div class="grid">
      @foreach (collect($mods)->except($m['key'])->take(6) as $o)
      <a class="mcard reveal" href="/modulos/{{ $o['key'] }}" style="--rd:{{ ($loop->index % 3) * .08 }}s">
        <div class="mc-top"><span class="ico g-{{ $o['cat'] }}">{!! $icon($o['icon']) !!}</span><span class="tagc">{{ $o['catName'] }}</span></div>
        <h3>{{ $o['name'] }}</h3><p>{{ $o['tag'] }}</p>
        <div class="mc-foot"><strong>{{ $kz($o['price']) }}</strong><span class="more">Ver →</span></div>
      </a>
      @endforeach
    </div>
  </div>
</section>

<div class="sticky-buy" id="sbuy"><div class="wrap"><span><strong>{{ $m['name'] }}</strong> · {{ $kz($m['price']) }}</span><a class="btn" href="{{ $buy }}">{{ $m['price'] ? 'Comprar' : 'Pedir informação' }}</a></div></div>
@endsection
