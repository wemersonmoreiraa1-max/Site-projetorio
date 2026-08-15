@extends('layouts.app')

@section('content')
<h2>Meus Agendamentos</h2>
@if(session('status'))<div style="color:green">{{ session('status') }}</div>@endif
<ul>
    @foreach($appointments as $a)
        <li>{{ $a->service->nome }} — {{ $a->inicio }} → {{ $a->fim }} — {{ $a->status }}
            @if(auth()->user()->role === 'CLIENTE' && $a->status === 'AGENDADO')
                <form style="display:inline" method="POST" action="{{ route('appointments.cancel',$a->id) }}">@csrf<button>Cancelar</button></form>
            @endif
        </li>
    @endforeach
</ul>
@endsection
