@extends('layouts.app')

@section('content')
<h2>Painel do Funcionário</h2>
<p>Bem-vindo, {{ auth()->user()->nome }}</p>
<ul>
    <li><a href="#">Minha agenda</a></li>
    <li><a href="#">Próximos clientes</a></li>
    <li><a href="#">Histórico atendimentos</a></li>
</ul>
@endsection
