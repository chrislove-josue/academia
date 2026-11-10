@extends('layouts.master-dashboard', ['title'=>'Ajouter une campagne mailing'])

@section('style')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.2.0/dist/select2-bootstrap-5-theme.min.css" />

@endsection
@section('container')

@include('layouts.partials-dashboard._entete-page', [
'info1'=>'Campagne mailing',
'info2'=>'Ajouter',
'info3'=>'Ajouter',
])

<br>

<div class="row">
    <!-- end col -->

    <div class="col-md-8 offset-md-2">
        <div class="card m-b-30">

            <div class="card-header" style="{{couleur()}}">
                <h4 class="mt-0 header-title text-white">Ajouter une campagne mailing</h4>

            </div>
            <div class="card-body">
                <form action="{{ route('root_admin_store_campagne_newsletter') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('dashboard.newsletters/__add_mailing', ['SubmitName'=>'Envoyer'])
                </form>
            </div>
        </div>

    </div> <!-- end col -->
</div> <!-- end row -->

@endsection

@section('js')

<script src="{{ asset('dashboard/js/jquery.min.js ') }}"></script>
<script>
        $( 'select' ).select2( {
        theme: "bootstrap-5",
        width: $( this ).data( 'width' ) ? $( this ).data( 'width' ) : $( this ).hasClass( 'w-100' ) ? '100%' : 'style',
        placeholder: $( this ).data( 'placeholder' ),
    } );
</script>
@endsection
