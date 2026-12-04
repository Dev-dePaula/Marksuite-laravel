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
<meta name="theme-color" content="#0b1220">
<link rel="icon" href="/favicon.ico">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet" href="/site/site.css?v=1">
<script src="/site/site.js?v=1" defer></script>
</head>
<body>
<header class="nav" id="nav">
  <a class="brand" href="/" aria-label="MarkSuite"><span class="plate"><img src="/logo.png" alt="MarkSuite"></span></a>
  <nav class="links" aria-label="Principal">
    <a href="/#modulos">Módulos</a><a href="/#como">Como funciona</a><a href="/#precos">Preços</a><a href="/#faq">Perguntas</a>
  </nav>
  <div class="cta">
    <a class="btn ghost" href="/app/">Entrar</a>
    <a class="btn" href="/app/?register=1">Começar</a>
  </div>
</header>
<main>@yield('content')</main>
<footer class="foot">
  <div class="wrap foot-in">
    <div><span class="plate"><img src="/logo.png" alt="MarkSuite"></span><p>O ERP em módulos para empresas angolanas. Compre só o que precisa.</p></div>
    <div><h4>Módulos</h4>@foreach (array_slice($mods ?? [], 0, 8) as $x)<a href="/modulos/{{ $x['key'] }}">{{ $x['name'] }}</a>@endforeach</div>
    <div><h4>Mais</h4>@foreach (array_slice($mods ?? [], 8) as $x)<a href="/modulos/{{ $x['key'] }}">{{ $x['name'] }}</a>@endforeach</div>
    <div><h4>Empresa</h4><a href="/app/">Entrar no sistema</a><a href="/app/?register=1">Criar conta</a><a href="/contacto">Falar connosco</a></div>
  </div>
  <div class="wrap copy">© {{ date('Y') }} MarkSuite · Todos os direitos reservados</div>
</footer>
</body>
</html>
