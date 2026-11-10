@extends('layouts.master-dashboard', ['title'=>'Envoyer un calendrier'])

@section('container')

@include('layouts.partials-dashboard._entete-page', [
'info1'=>'Programmes',
'info2'=>'Envoyer un Mail',
'info3'=>'Envoyer un Mail'
])

<br>
<br>
<br>

<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card m-b-30">
            <div class="card-header" style="{{couleur()}}">
                <h4 class="mt-0 header-title text-white">Envoyer un programme par mail </h4>
            </div>
            <div class="card-body">
                <form action="{{ route('root_admin_mail_sended_calendrier_session_ouverte') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label>Programme</label>
                        <select name="label" class="form-control {{ $errors->has('label') ? 'is-invalid' : '' }}" value="{{ old('label') ?? '' }}">
                            <option value="">Choisir le programme à envoyer</option>
                            @foreach ($programs as $program)
                                <option value="{{ $program->id }}">{{ $program->label }}</option>
                            @endforeach
                        </select>
                        {!! $errors->first('label', '<p class="error">:message</p>') !!}
                    </div>

                    <div class="form-group">
                        <label>Expéditeur</label>
                        <textarea name="to" cols="" rows="1" class="form-control {{ $errors->has('to') ? 'is-invalid' : '' }}">{{ old('to') ?? '' }}</textarea>
                        {!! $errors->first('to', '<p class="error">:message</p>') !!}
                    </div>

                    <div class="form-group">
                        <input type="checkbox" name="news" id="clickme" value="1" /> Voulez vous envoyer le mail au(x) abonné(e)(s) de newsletter ?
                    </div>

                    <div class="form-group">
                        <label>Objet</label>
                        <input type="text" class="form-control {{ $errors->has('object') ? 'is-invalid' : '' }}" value="{{ old('object') ?? '' }}" name="object">
                        {!! $errors->first('object', '<p class="error">:message</p>') !!}
                    </div>

                    <div class="form-group">
                        <label>Message</label>
                        <textarea name="label_message" id="" cols="30" rows="10" class="form-control {{ $errors->has('label_message') ? 'is-invalid' : '' }}">{{ old('label_message') ?? '' }}</textarea>
                        {!! $errors->first('label_message', '<p class="error">:message</p>') !!}
                    </div>

                    <div class="form-group">
                        <label>Pièce jointe</label>
                        <input type="file" class="form-control {{ $errors->has('file') ? 'is-invalid' : '' }}" value="{{ old('file') ?? '' }}" name="file">
                        {!! $errors->first('file', '<p class="error">:message</p>') !!}
                    </div>

                    <div class="form-group">
                        <button type="reset" class="btn btn-secondary btn-lg waves-effect waves-light">
                            Annuler
                        </button>
                        <button type="submit" class="btn btn-lg pull-right waves-effect waves-light text-white" name="valider" style="{{couleur()}}">
                            Envoyer
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('js')
<!-- jQuery  -->
<script src="{{ asset('dashboard/js/jquery.min.js ') }}"></script>

@endsection
