@extends('layouts.app')

@section('content')
<h2>Minha Conta — Cliente</h2>
<p>Bem-vindo, {{ auth()->user()->nome }}</p>
<ul>
    <li><a href="#">Próximos agendamentos</a></li>
    <li><a href="#">Fazer novo agendamento</a></li>
    <li><a href="#">Meus pagamentos</a></li>
</ul>
@endsection
