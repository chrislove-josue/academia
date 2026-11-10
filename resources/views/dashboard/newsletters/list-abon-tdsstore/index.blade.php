@extends('layouts.master-dashboard', ['title' => 'Campagnes mailings TDS STORE'])

@section('container')
    @include('layouts.partials-dashboard._entete-page', [
        'info1' => 'Camp Mailings',
        'info2' => 'Liste des abonné(e)s',
        'info3' => 'Liste des abonné(e)s',
    ])

    <br>

    <div class="row">
        <div class="col-12">
            <div class="card m-b-30">
                <div class="card-header" style="{{ couleur() }}">
                    <h4 class="mt-0 header-title text-white" style="{{ couleur() }}">Liste des abonné(e) TDS STORE
                        <button class="float-right btn d-inline-block border text-white" id="btn_abonne_tds_store">Ajouter un
                            abonné</button>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatable" class="table table-striped table-bordered dt-responsive nowrap"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>email</th>
                                    <th style="width: 10%">Action(s)</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($mailing_tds_store_actifs as $mailing_tds_store_actif)
                                    <tr>
                                        <td><?= $mailing_tds_store_actif->id ?></td>
                                        <td><?= $mailing_tds_store_actif->email ?></td>                                 
                                        <td>
                                            <button class="btn btn-danger btn-xm" id="btn_lock_newsletter"
                                                data-id="{{ $mailing_tds_store_actif->id }}"
                                                data-email="{{ $mailing_tds_store_actif->email }}"><i
                                                    class="fa fa-lock"></i>
                                                Bloquer</button>
                                            <button class="btn btn-danger btn-xm" id="btn_mailing_tds_store_bl"
                                                data-id="{{ $mailing_tds_store_actif->id }}"><i class="fa fa-trash"></i>
                                                Supprimer</button>
                                            <button class="btn btn-success btn-xm" id="btn_edit_mailing_tds_store"
                                                data-id="{{ $mailing_tds_store_actif->id }}"
                                                data-email="{{ $mailing_tds_store_actif->email }}"><i
                                                    class="fa fa-edit"></i>
                                                Modifier</button>

                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div> <!-- end col -->
    </div> <!-- end row -->
    <div class="row">
        <div class="col-12">
            <div class="card m-b-30">
                <div class="card-header" style="{{ couleur() }}">
                    <h4 class="mt-0 header-title d-inline-block text-white">Liste des abonné(e)s bloqués TDS STORE </h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatable1" class="table table-striped table-bordered dt-responsive nowrap"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>email</th>
                                    <th style="width: 10%">Action(s)</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($mailing_tds_store_inactifs as $mailing_tds_store_inactif)
                                    <tr>
                                        <td><?= $mailing_tds_store_inactif->id ?></td>
                                        <td><?= $mailing_tds_store_inactif->email ?></td>
                                        <td>
                                            <button class="btn btn-success btn-xm" id="btn_unlock_newsletter"
                                                data-id="{{ $mailing_tds_store_inactif->id }}"
                                                data-email="{{ $mailing_tds_store_inactif->email }}"><i
                                                    class="fa fa-unlock"></i>
                                                Debloquer</button>
                                            <button class="btn btn-danger btn-xm" id="btn_mailing_tds_store_bl"
                                                data-id="{{ $mailing_tds_store_inactif->id }}"><i class="fa fa-trash"></i>
                                                Supprimer</button>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div> <!-- end col -->
    </div><!-- end row -->

    <div class="row">
        <div class="col-12">
            <div class="card m-b-30">
                <div class="card-header" style="{{ couleur() }}">
                    <h4 class="mt-0 header-title d-inline-block text-white">Statistiques de la base TDS STORE </h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatable1" class="table table-striped table-bordered dt-responsive nowrap"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>Nbrs totals Abns</th>
                                    <th>Nouvel Période de relance</th>
                                </tr>
                            </thead>

                            <tbody>
                                @php
                                    $sessionInfo = scheduleNextSession();
                                @endphp
                                <tr>
                                    <td><?= $nbrstotals_abonne ?></td>
                                    <td>
                                        <b>Prochaine session de relance :</b> {{ $sessionInfo['nextSessionDate'] }}<br>
                                        <b> Dernier mail ajouté dans la base :</b>
                                        {{ $sessionInfo['lastEmail'] ?? 'Aucun email trouvé' }}<br>
                                        Pour la relance, veuillez contacter votre développeur backend pour vous fournir la
                                        liste des emails à ajouter dans votre base en lui fournissant le dernier mail que
                                        vous avez ajouté ici dans votre base. <br>
                                        Nous vous enverrons un rappel trois jours avant la date de la prochaine session de
                                        relance.
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div> <!-- end col -->
    </div>

    <div class="modal fade" id="ModalBlockAbnStore" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><i class="fa fa-warning" style="color: #FF0000"></i>
                        Boite
                        de confirmation </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('root_admin_bloquer_abonne_tds_store') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="id_abon" id="id_abon_lock">
                        <h5>Voulez-vous vraiment bloquer cet abonné(e)</h5>
                    </div>
                    <div class="modal-footer">
                        <button type="reset" class="btn btn-secondary mr-auto px-5" data-dismiss="modal">Non</button>
                        <button type="submit" class="btn btn-primary pull-right px-5" name="oui">Oui</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal_unlock_abonnee_tds_store" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><i class="fa fa-warning" style="color: #FF0000"></i>
                        Boite
                        de confirmation </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('root_admin_debloquer_abonne_tds_store') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="id_abon" id="id_abon_unlock">
                        <h5>Voulez-vous vraiment debloquer cet abonné(e)</h5>
                    </div>
                    <div class="modal-footer">
                        <button type="reset" class="btn btn-secondary mr-auto px-5" data-dismiss="modal">Non</button>
                        <button type="submit" class="btn btn-primary pull-right px-5" name="oui">Oui</button>
                    </div>

                </form>
            </div>
        </div>
    </div>


    @include('layouts/_modal', [
        'route' => route('root_admin_index_aboone_tds_store__delete', 0),
        'nom' => 'cet abonné(e) ?',
    ])

    @include('dashboard.newsletters.list-abon-tdsstore._form');
@endsection

@section('js')
    <!-- jQuery  -->
    <script src="{{ asset('dashboard/js/jquery.min.js ') }}"></script>

    <script>
        $(document).ready(function() {
            $('#datatable1').DataTable();
        });

        $(document).on('click', '#btn_lock_newsletter', function() {
            var ID = $(this).attr('data-id');
            $('#id_abon_lock').val(ID);
            $('#ModalBlockAbnStore').modal('show');
        });

        $(document).on('click', '#btn_unlock_newsletter', function() {
            var ID = $(this).attr('data-id');
            $('#id_abon_unlock').val(ID);
            $('#modal_unlock_abonnee_tds_store').modal('show');
        });

        $(document).on('click', '#btn_mailing_tds_store_bl', function() {
            var ID = $(this).attr('data-id');
            $('#id').val(ID);
            $('#modal_sup').modal('show');
        });

        $(document).on('click', '#btn_abonne_tds_store', function() {

            $('#ModalAjoutMailingStore').modal('show');
        });

        $(document).on('click', '#btn_edit_mailing_tds_store', function() {
            var id = $(this).attr('data-id');
            var email = $(this).attr('data-email');

            $('#edit_id').val(id);
            $('#edit_email').val(email);

            $('#ModalEditNewsletter').modal('show');
        });
    </script>
@endsection
