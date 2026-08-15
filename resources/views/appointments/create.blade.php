@extends('layouts.app')

@section('content')
<h2>Novo Agendamento</h2>
<form method="POST" action="{{ route('appointments.store') }}">
    @csrf
    <div>
        <label>Serviço</label><br>
        <select name="service_id">
            @foreach($services as $s)
                <option value="{{ $s->id }}">{{ $s->nome }} — {{ $s->duracao_min }} min — R$ {{ number_format($s->preco,2,',','.') }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label>Data e hora (YYYY-MM-DD HH:MM)</label><br>
        <input type="text" name="inicio" required>
    </div>
    <div style="margin-top:12px">
        <button class="btn" type="submit">Agendar</button>
    </div>
</form>
@endsection
