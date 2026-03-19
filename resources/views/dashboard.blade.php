@extends('layouts.app')

@section('content')
<div class="alert alert-warning">
    <b>DEBUG:</b> Mi rol actual según el sistema es: [ {{ auth()->user()->rol ?? 'NO EXISTE LA COLUMNA' }} ]
</div>