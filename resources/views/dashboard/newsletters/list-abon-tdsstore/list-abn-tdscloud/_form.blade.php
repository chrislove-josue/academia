<div class="modal fade" id="ModalAjoutMailingCloud" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="ModalAjoutMailingCloud" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Ajouter un nouvel abonné</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('root_admin_index_abonne_tds_cloud__cloud') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="">E-mail</label>
                        <input class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" type="text"
                            placeholder="" name="email">
                        {!! $errors->first('email', '<p class="text-danger">:message</p>') !!}
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="reset" class="btn btn-secondary mr-auto px-5" data-dismiss="modal">Non</button>
                    <button type="submit" class="btn btn-primary pull-right px-5" name="oui">Oui</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="ModalEditMailingTdsCloud" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="ModalEditMailingTdsCloud" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Modifier un abonné</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('root_admin_index_abonne_tds_cloud__update') }}" method="POST">
                @csrf
                @method('put')
                <div class="modal-body">
                    <input id="edit_id" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                        type="hidden" placeholder="" name="id" />
                    <div class="form-group">
                        <label for="">E-mail</label>
                        <input id="edit_email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                            type="text" placeholder="" name="email">
                        {!! $errors->first('email', '<p class="text-danger">:message</p>') !!}
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="reset" class="btn btn-secondary mr-auto px-5" data-dismiss="modal">Non</button>
                    <button type="submit" class="btn btn-primary pull-right px-5" name="oui">Oui</button>
                </div>
            </form>
        </div>
    </div>
</div>
