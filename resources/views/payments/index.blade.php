@extends('layouts.app')

@section('content')
<h2>Pagamentos</h2>
<ul>
    @foreach($payments as $p)
        <li>Agendamento #{{ $p->appointment_id }} — R$ {{ number_format($p->valor,2,',','.') }} — {{ $p->status }}</li>
    @endforeach
</ul>
@endsection
