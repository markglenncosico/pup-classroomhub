@extends('layouts.app')
@section('title', 'Log in')
@section('content')
<div class="panel" style="max-width:420px;margin:40px auto;">
    <h1>Log in</h1>
    <p class="sub">Accounts are issued by the ClassroomHub developers.</p>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus style="width:100%;margin-bottom:14px;">
        <label for="password">Password</label>
        <input id="password" type="password" name="password" required style="width:100%;margin-bottom:14px;">
        <label style="display:flex;gap:8px;align-items:center;font-weight:500;margin-bottom:18px;"><input type="checkbox" name="remember" style="min-width:0;"> Remember me</label>
        <button class="btn" style="width:100%;">Log in</button>
    </form>
</div>
@endsection
