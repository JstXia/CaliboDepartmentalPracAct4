@extends('layouts.app')
@section('title', 'Edit inspection')
@section('content')
<div class="pagehead"><div><p class="kicker">Condition register / {{ $inspection->mural_code }}</p><h1>Edit inspection</h1><p class="sub">Update the saved observation. Follow-up priority is recalculated when saved.</p></div><a class="btn secondary" href="{{ route('inspections.show', $inspection) }}">? Back to details</a></div>
<div class="card"><form method="POST" action="{{ route('inspections.update', $inspection) }}">@csrf @method('PUT') @include('components.inspection-form', ['mode' => 'edit'])</form></div>
@endsection
