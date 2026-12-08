<!doctype html>
<html lang="pt">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title', 'MarkSuite — O ERP em módulos: pague só pelo que usa')</title>
<meta name="description" content="@yield('desc', 'Faturação, CRM, contabilidade, projectos, pessoas e mais. Escolha só os módulos de que a sua empresa precisa e pague por transferência IBAN.')">
<meta property="og:title" content="@yield('title', 'MarkSuite — O ERP em módulos')">
<meta property="og:description" content="@yield('desc', 'Escolha só os módulos de que a sua empresa precisa.')">
<meta property="og:type" content="website">
<meta property="og:image" content="{{ url('/logo.png') }}">
<meta name="robots" content="@yield('robots', 'index,follow')">
<meta name="theme-color" content="#0b1220">
<link rel="icon" href="/favicon.ico">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet" href="/site/site.css?v=9">
<script src="/site/pixel.js?v=1" async></script>
<script src="/site/site.js?v=6" defer></script>
@yield('scripts')
</head>
<body>
<div class="brandbg" aria-hidden="true">@for ($r = 0; $r < 4; $r++)<div class="brow {{ $r % 2 ? 'rev' : '' }}"><div class="btrack">@for ($i = 0; $i < 16; $i++)<i></i>@endfor</div></div>@endfor<span class="bsweep"></span></div>
<header class="nav" id="nav">
  <a class="brand" href="/home" aria-label="MarkSuite"><span class="plate"><img src="/logo.png" alt="MarkSuite"></span></a>
  <nav class="links" aria-label="Principal">
    <a href="/home#modulos">Módulos</a><a href="/home#como">Como funciona</a><a href="/home#precos">Preços</a><a href="/home#faq">Perguntas</a>
  </nav>
  <div class="cta">
    @empty($hideCart)<button class="cartbtn" id="cartOpen" type="button" aria-label="Abrir carrinho"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h2l2.4 11.2a1 1 0 0 0 1 .8h8.8a1 1 0 0 0 1-.8L20 8H6M9 20.5a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1zM17 20.5a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/></svg><b id="cartCount" hidden>0</b></button>@endempty
  </div>
</header>

<main>@yield('content')</main>

@empty($hideCart)
<div class="drawer-bg" id="cartBg" hidden></div>
<aside class="drawer" id="cart" aria-label="Carrinho de compras" aria-hidden="true">
  <div class="dr-h"><h3>O seu carrinho</h3><button type="button" id="cartClose" aria-label="Fechar">✕</button></div>
  <div class="dr-b" id="cartList"></div>
  <div class="dr-f">
    <div class="dr-t"><span>Total por mês</span><strong id="cartTotal">0 Kz</strong></div>
    <a class="btn big full" id="cartGo" href="/home/checkout">Finalizar compra</a>
    <button type="button" class="linkbtn" id="cartClear">Esvaziar carrinho</button>
    <p class="mut-s">Pagamento por transferência IBAN. No passo seguinte preenche os dados da empresa e recebe o acesso por email.</p>
  </div>
</aside>
@endempty
<div class="toast" id="toast" role="status" aria-live="polite" hidden></div>

<footer class="foot">
  <div class="wrap foot-in">
    <div><span class="plate"><img src="/logo.png" alt="MarkSuite"></span><p>O ERP em módulos para empresas angolanas. Compre só o que precisa.</p></div>
    <div><h4>Módulos</h4>@foreach (array_slice($mods ?? [], 0, 8) as $x)<a href="/home/{{ $x['key'] }}">{{ $x['name'] }}</a>@endforeach</div>
    <div><h4>Mais</h4>@foreach (array_slice($mods ?? [], 8) as $x)<a href="/home/{{ $x['key'] }}">{{ $x['name'] }}</a>@endforeach</div>
    <div><h4>Empresa</h4><a href="/contacto">Falar connosco</a></div>
  </div>
  <div class="wrap copy">© {{ date('Y') }} MarkSuite · Todos os direitos reservados</div>
</footer>
</body>
</html>
