@extends('layouts.master-dashboard', ['title'=>'Générer un calendrier'])

@section('container')

@include('layouts.partials-dashboard._entete-page', [
'info1'=>'Programmes',
'info2'=>'Générer',
'info3'=>'Générer'
])

<br>

@livewire('generate-shedule-of-sessions-open')

@endsection

@section('js')
<!-- jQuery  -->
<script src="{{ asset('dashboard/js/jquery.min.js ') }}"></script>

@endsection
