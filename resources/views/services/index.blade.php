@extends('layouts.app')

@section('content')
<h2>Serviços</h2>
@if(auth()->user() && auth()->user()->role === 'ADMIN')
    <a href="{{ route('services.create') }}" class="btn">Criar Serviço</a>
@endif
<ul>
    @foreach($services as $s)
        <li>{{ $s->nome }} — {{ $s->duracao_min }} min — R$ {{ number_format($s->preco,2,',','.') }}
            @if(auth()->user() && auth()->user()->role === 'ADMIN')
                <a href="{{ route('services.edit', $s->id) }}">Editar</a>
            @endif
        </li>
    @endforeach
</ul>
@endsection
