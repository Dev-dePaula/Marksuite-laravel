@extends('superadmin.layout')
@section('title','Editar home')
@section('content')
<h2>Editar home <a class="btn sec" href="/home" target="_blank" rel="noopener" style="font-size:13px;margin-left:10px">Ver a página ↗</a></h2>
<p class="mut">Tudo o que aparece na landing page (em /home). Campos de texto vazios voltam ao original.</p>

<div class="cols">
<div class="card"><h3>Textos do topo e do fecho</h3>
<form method="post" action="/superadmin/home/textos">@csrf
@foreach ($texts as $k => $t)<p>{{ $t['label'] }}<br><textarea name="{{ $k }}" rows="{{ strlen($t['value']) > 90 ? 3 : 1 }}" maxlength="400">{{ old($k, $t['value']) }}</textarea></p>@endforeach
<button>Guardar textos</button></form></div>

<div class="card"><h3>Imagens do topo (até 3)</h3>
<p class="mut">Se enviar imagens, elas substituem as maquetas animadas no topo da página. JPG, PNG ou WEBP até 4 MB (ideal: 1200×800).</p>
<div class="bar" style="align-items:flex-start">
@forelse ($hero as $i)<div style="width:140px"><img src="/home-img/{{ $i->id }}" alt="" style="width:140px;height:92px;object-fit:cover;border-radius:8px;border:1px solid var(--line)">
<form method="post" action="/superadmin/home/imagem/{{ $i->id }}/apagar" onsubmit="return confirm('Apagar esta imagem?')">@csrf<button class="red" style="margin-top:4px;width:100%">Apagar</button></form></div>
@empty<span class="mut">Sem imagens (a mostrar as maquetas).</span>@endforelse</div>
@if (count($hero) < 3)<form method="post" action="/superadmin/home/imagem/topo" enctype="multipart/form-data" class="bar" style="margin-top:12px">@csrf<input type="file" name="image" accept="image/png,image/jpeg,image/webp" required><button>Enviar imagem</button></form>@endif
</div></div>

<div class="card"><h3>Módulos: visibilidade e preço (Kz/mês)</h3>
<p class="mut">Desmarque "Mostrar" para tirar o módulo da página (a exclusão é reversível). O preço é o mesmo usado no checkout.</p>
<form method="post" action="/superadmin/home/modulos">@csrf
<div class="tw"><table><tr><th>Mostrar</th><th>Módulo</th><th>Preço (Kz/mês)</th><th>Imagens</th><th></th></tr>
@foreach ($mods as $k => $m)<tr>
<td><input type="checkbox" name="show[{{ $k }}]" value="1" @checked($m['visible'])></td>
<td>{{ $m['name'] }} @if ($m['customized'])<span class="tag">personalizado</span>@endif @unless ($m['visible'])<span class="tag bad">oculto</span>@endunless</td>
<td><input type="number" step="0.01" min="0" name="price[{{ $k }}]" value="{{ $m['price'] }}" placeholder="por definir" style="width:150px"></td>
<td>{{ count($m['images']) }}</td>
<td><a class="btn sec" href="/superadmin/home/modulo/{{ $k }}">Editar texto e imagens</a></td></tr>@endforeach</table></div>
<p><button>Guardar preços e visibilidade</button></p></form></div>

<div class="card"><h3>Perguntas frequentes</h3>
<p class="mut">Uma pergunta por bloco: a primeira linha é a pergunta e as seguintes a resposta. Separe os blocos com uma linha em branco. Apagar um bloco exclui a pergunta; deixar tudo vazio repõe as originais.</p>
<form method="post" action="/superadmin/home/faq">@csrf<textarea name="faq" rows="14" maxlength="8000">{{ old('faq', $faqText) }}</textarea><p><button>Guardar perguntas</button></p></form></div>
@endsection
