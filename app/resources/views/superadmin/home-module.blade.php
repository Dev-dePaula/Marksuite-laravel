@extends('superadmin.layout')
@section('title', 'Home · ' . $m['name'])
@section('content')
<p><a href="/superadmin/home">← Editar home</a></p>
<h2>{{ $m['name'] }} <a class="btn sec" href="/home/{{ $m['key'] }}" target="_blank" rel="noopener" style="font-size:13px;margin-left:10px">Ver a página ↗</a></h2>

<div class="cols">
<div class="card"><h3>Texto e funcionalidades</h3>
<form method="post" action="/superadmin/home/modulo/{{ $m['key'] }}">@csrf
<p>Frase curta (cartão e topo da página)<br><input name="tag" value="{{ old('tag', $m['tag']) }}" maxlength="220" style="width:100%"></p>
<p>Funcionalidades — uma por linha, no formato <b>Título | descrição</b>. Apagar uma linha exclui a funcionalidade.<br>
<textarea name="items" rows="12" maxlength="6000">{{ old('items', $itemsText) }}</textarea></p>
<button>Guardar</button></form>
<form method="post" action="/superadmin/home/modulo/{{ $m['key'] }}/repor" onsubmit="return confirm('Repor o texto original deste módulo?')" style="margin-top:8px">@csrf<button class="sec">Repor texto original</button></form></div>

<div class="card"><h3>Imagens do módulo (até 8)</h3>
<p class="mut">A primeira imagem aparece no cartão e no topo da página do módulo, no lugar da maqueta. Todas aparecem na galeria. JPG, PNG ou WEBP até 4 MB (ideal 1200×800).</p>
<div class="bar" style="align-items:flex-start">
@forelse ($m['images'] as $i)<div style="width:150px"><img src="/home-img/{{ $i->id }}" alt="" style="width:150px;height:98px;object-fit:cover;border-radius:8px;border:1px solid var(--line)">
<div class="mut" style="font-size:12px">{{ $i->caption }}</div>
<form method="post" action="/superadmin/home/imagem/{{ $i->id }}/apagar" onsubmit="return confirm('Apagar esta imagem?')">@csrf<button class="red" style="margin-top:4px;width:100%">Apagar</button></form></div>
@empty<span class="mut">Sem imagens (a mostrar a maqueta animada).</span>@endforelse</div>
@if (count($m['images']) < 8)<form method="post" action="/superadmin/home/imagem/{{ $m['key'] }}" enctype="multipart/form-data" style="margin-top:12px">@csrf
<p><input type="file" name="image" accept="image/png,image/jpeg,image/webp" required></p><p><input name="caption" placeholder="Legenda (opcional)" maxlength="160" style="width:100%"></p><button>Enviar imagem</button></form>@endif
</div></div>
@endsection
