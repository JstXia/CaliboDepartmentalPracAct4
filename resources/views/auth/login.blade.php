@extends('layouts.app')
@section('title', 'Administrator login')
@section('content')
<div class="authwrap">
    <div class="authbrand"><div class="brand-mark" style="margin:auto;height:48px;width:48px;border-radius:16px;font-size:20px">M</div><p class="kicker" style="margin:14px 0 7px">Public art care</p><h1 style="font-size:32px">Welcome back</h1><p class="sub" style="margin:0 auto">Sign in to manage mural inspections and follow-up reports.</p></div>
    <div class="card">
        <form method="POST" action="{{ route('login.store') }}">@csrf
            <div class="field"><label for="login">Email address or username</label><input class="input" id="login" name="login" type="text" value="{{ old('login') }}" autocomplete="username" required autofocus placeholder="admin or name@example.org"></div>
            <div class="field" style="margin-top:17px"><label for="password">Password</label><input class="input" id="password" name="password" type="password" autocomplete="current-password" required placeholder="Enter your password"></div>
            <label style="display:flex;gap:8px;align-items:center;font-size:13px;margin:16px 0"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
            <button class="btn" style="width:100%">Sign in <span>?</span></button>
        </form>
    </div>
    <p class="hint" style="text-align:center;margin-top:15px">Administrator access only</p>
</div>
@endsection
