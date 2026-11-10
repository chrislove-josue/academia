<div class="modal fade" id="ModalEditCalendar" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Modifier un programme</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('root_admin_update_program') }}" method="POST">
                    @csrf
                    @method('put')
                    <input type="hidden" name="id" id="edit_id">
                    <div class="form-group">
                        <label>Nom</label>
                        <input type="text" class="form-control {{ $errors->has('nom') ? 'is-invalid' : '' }}" name="nom" id="edit_nom">
                        {!! $errors->first('nom', '<p class="error">:message</p>') !!}
                    </div>
                    <div class="form-group">
                        <label>Date début</label>
                        <input type="date" name="date_debut" id="edit_date_debut" class="form-control {{ $errors->has('date_debut') ? 'is-invalid' : '' }}">
                        {!! $errors->first('date_debut', '<p class="error">:message</p>') !!}
                    </div>

                    <div class="form-group">
                        <label>Date fin</label>
                        <input type="date" name="date_fin" id="edit_date_fin" class="form-control {{ $errors->has('date_fin') ? 'is-invalid' : '' }}">
                        {!! $errors->first('date_fin', '<p class="error">:message</p>') !!}
                    </div>
            </div>
            <div class="modal-footer">
                <button type="reset" class="btn btn-secondary mr-auto px-4" data-dismiss="modal">Annuler</button>
                <button type="submit" class="btn pull-right px-4 text-white" name="valid_poste" style="{{couleur()}}">Modifier</button>
            </div>
            </form>
        </div>
    </div>
</div>
