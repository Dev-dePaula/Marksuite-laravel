{{-- Maqueta animada do módulo (só HTML/CSS). $type: kanban | list | invoice | ledger | chart | chat --}}
<div class="mock" aria-hidden="true">
  <div class="mock-bar"><i></i><i></i><i></i><span>{{ $name }}</span></div>
  <div class="mock-body m-{{ $type }}">
  @switch($type)
    @case('kanban')
      @foreach ([['Leads', 3], ['Proposta', 2], ['Fecho', 1]] as [$col, $n])
        <div class="col"><b>{{ $col }}</b>@for ($i = 0; $i < $n; $i++)<div class="card-m" style="--d:{{ $i * .25 + ($loop->index * .15) }}s"><s></s><s></s></div>@endfor</div>
      @endforeach
      @break
    @case('invoice')
      <div class="inv"><div class="inv-h"><b>FACTURA</b><em>FT 2026/00127</em></div>
        @for ($i = 0; $i < 4; $i++)<div class="row" style="--d:{{ $i * .2 }}s"><s></s><s></s><s></s></div>@endfor
        <div class="tot"><span>Total</span><strong>245.000 Kz</strong></div><div class="stamp">PAGO</div></div>
      @break
    @case('ledger')
      <div class="led"><div class="row head"><s></s><s></s><s></s></div>
        @for ($i = 0; $i < 6; $i++)<div class="row" style="--d:{{ $i * .15 }}s"><s></s><s></s><s></s></div>@endfor
        <div class="eq">Débito = Crédito ✓</div></div>
      @break
    @case('chart')
      <div class="chart">@foreach ([40, 62, 48, 80, 66, 92] as $h)<span style="--h:{{ $h }}%;--d:{{ $loop->index * .12 }}s"></span>@endforeach</div>
      <div class="kpis"><div><b>92%</b><small>Meta</small></div><div><b>+18%</b><small>Mês</small></div></div>
      @break
    @case('chat')
      <div class="chat"><div class="bub me">Quais as facturas em atraso?</div><div class="bub ai">Tem 3 facturas em atraso, num total de 312.000 Kz.<span class="dots"><i></i><i></i><i></i></span></div></div>
      @break
    @default
      <div class="lst">@for ($i = 0; $i < 5; $i++)<div class="row" style="--d:{{ $i * .18 }}s"><u></u><s></s><s></s></div>@endfor</div>
  @endswitch
  </div>
</div>
