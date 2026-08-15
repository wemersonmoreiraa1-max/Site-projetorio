@extends('layouts.app')

@section('content')
<h2>BEM-VINDO DE VOLTA.</h2>
<form method="POST" action="{{ route('login.post') }}">
    @csrf
    <div>
        <label>E-mail</label><br>
        <input type="email" name="email" value="{{ old('email') }}" required>
    </div>
    <div>
        <label>Senha</label><br>
        <input type="password" name="senha" required>
    </div>
    <div style="margin-top:12px">
        <button class="btn" type="submit">ENTRAR</button>
        <a href="/register">CRIAR CONTA</a>
    </div>
    @if($errors->any())
        <div style="color:red">{{ $errors->first() }}</div>
    @endif
</form>
@endsection
