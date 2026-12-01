@extends('layouts.app')
@section('title', 'Add inspection')
@section('content')
<div class="pagehead"><div><p class="kicker">Condition register / New record</p><h1>Add inspection</h1><p class="sub">Record a visit and capture the mural’s current condition.</p></div><a class="btn secondary" href="{{ route('inspections.index') }}">? Back to register</a></div>
<div class="card"><form method="POST" action="{{ route('inspections.store') }}">@csrf @include('components.inspection-form', ['mode' => 'create'])</form></div>
@endsection
