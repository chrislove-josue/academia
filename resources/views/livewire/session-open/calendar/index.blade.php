<div class="">
    <div class="row">
        <div class="col-md-12 col-sm-12">
            <a href="{{route('root_admin_generate_calendrier_session_ouverte')}}">
                <button class="btn mb-2 text-white" style="{{couleur()}}">Générer un programme</button>
            </a>
            <div class="card m-b-30">
                <div class="card-header" style="{{couleur()}}">
                    <h4 class="mt-0 header-title text-white">Liste des programmes</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatable" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Date début</th>
                                    <th>Date fin</th>
                                    <th style="width: 10%;">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($programs as $program)
                                <tr>
                                    <td><?= $program->label ?></td>
                                    <td><?= $program->start_date ?></td>
                                    <td><?= $program->end_date ?></td>
                                    <td>
                                        <button class="btn btn-success btn-xm" class="d-inline-block" id="btn_edit_calendar" data-id="{{ $program->id }}" data-nom="{{ $program->label }}" data-date_debut="{{ $program->start_date }}" data-date_fin="{{ $program->end_date }}"><i class="fa fa-edit"></i></button>
                                        <button class="btn btn-danger btn-xm" id="btn_delete_calendar" data-id="{{ $program->id }}"><i class="fa fa-trash"></i></button>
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

</div>
@include('layouts/_modal', ["route"=>route('root_admin_delete_program', 0), 'nom'=>'cette session déjà ouverte ?'])

@include('livewire.session-open/calendar/_form')

@section('js')

<script src="{{ asset('dashboard/js/jquery.min.js ') }}"></script>

<script>
     $(document).on('click', '#btn_delete_calendar', function() {
        var ID = $(this).attr('data-id');
        $('#id').val(ID);
        $('#modal_sup').modal('show');
    });

    $(document).on('click', '#btn_edit_calendar', function() {
            var id = $(this).attr('data-id');
            var nom = $(this).attr('data-nom');
            var date_debut = $(this).attr('data-date_debut');
            var date_fin = $(this).attr('data-date_fin');

            $('#edit_id').val(id);
            $('#edit_nom').val(nom);
            $('#edit_date_debut').val(date_debut);
            $('#edit_date_fin').val(date_fin);

            $('#ModalEditCalendar').modal('show');
    });

</script>
@endsection
