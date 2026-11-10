@component('mail::message')
@php
$heure = date('H');
$salutation = $heure < 12 ? 'Bonjour' : 'Bonsoir';
@endphp
<p>{{ $salutation }} {{ $user->email }},</p>
<p>Ceci est un rappel pour votre prochaine session prévue le {{ $nextSessionDate }}.</p>

Cordialement !<br>
{{ config('app.name') }}
@endcomponent
