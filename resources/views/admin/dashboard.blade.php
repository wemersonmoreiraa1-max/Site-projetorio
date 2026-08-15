@extends('layouts.app')

@section('content')
<h2>Painel Administrativo</h2>
<p>Bem-vindo, {{ auth()->user()->nome }}</p>
<ul>
    <li><a href="#">Gerenciar funcionários</a></li>
    <li><a href="#">Visualizar agendamentos</a></li>
    <li><a href="#">Dashboard financeiro</a></li>
</ul>
@endsection
