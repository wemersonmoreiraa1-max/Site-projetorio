@extends('layouts.app')

@section('content')
<h2>CRIAR SUA CONTA</h2>
<form method="POST" action="{{ route('register.post') }}">
    @csrf
    <div>
        <label>Nome completo</label><br>
        <input type="text" name="nome" value="{{ old('nome') }}" required>
    </div>
    <div>
        <label>E-mail</label><br>
        <input type="email" name="email" value="{{ old('email') }}" required>
    </div>
    <div>
        <label>Senha</label><br>
        <input type="password" name="senha" required>
    </div>
    <div>
        <label>Confirmar senha</label><br>
        <input type="password" name="senha_confirmation" required>
    </div>
    <div style="margin-top:12px">
        <button class="btn" type="submit">CRIAR CONTA</button>
    </div>
    @if($errors->any())
        <div style="color:red">{{ implode(', ', $errors->all()) }}</div>
    @endif
</form>
@endsection
