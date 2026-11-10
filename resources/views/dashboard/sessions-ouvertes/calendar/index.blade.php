@extends('layouts.master-dashboard', ['title'=>'Listes des calendriers générés'])

@section('container')

@include('layouts.partials-dashboard._entete-page', [
'info1'=>'Programmes',
'info2'=>'Liste des Programmes',
'info3'=>'Liste des Programmes'
])

@livewire('shedule-of-sessions-open')

@endsection

@section('js')
<!-- jQuery  -->
<script src="{{ asset('dashboard/js/jquery.min.js ') }}"></script>

@endsection
