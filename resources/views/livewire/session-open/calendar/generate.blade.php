<div class="">
    <div class="d-flex flex-row">
        <div class="col-sm-12">
            <div class="col-sm-4 offset-sm-4">
                <form>
                    @csrf
                    <div class="form-group">
                        <label>Programme</label>
                        <select wire:model.lazy="label" class="form-control {{ $errors->has('label') ? 'is-invalid' : '' }}" value="{{ old('label') ?? '' }}">
                            <option value="">Choisir le programme</option>
                            @foreach ($programs as $pg)
                                <option value="{{ $pg->id }}">{{ $pg->label }}</option>
                            @endforeach
                            <option value="other">Générer autre programme</option>
                        </select>
                        {!! $errors->first('label', '<p class="error">:message</p>') !!}
                    </div>
                    @if ($label == 'other')
                        <div class="form-group">
                            <label for="start_date">Nom</label>
                            <input type="text" class="form-control {{ $errors->has('label_2') ? 'is-invalid' : '' }}" id="label_2" wire:model="label_2" {{ $label != 'other' ? 'disabled' : '' }}>
                            {!! $errors->first('label_2', '<p class="error">:message</p>') !!}
                        </div>

                        <div class="form-group">
                            <label for="start_date">Date début</label>
                            <input type="date" class="form-control {{ $errors->has('start_date') ? 'is-invalid' : '' }}" id="start_date" wire:model="start_date" {{ $label != 'other' ? 'disabled' : '' }}>
                            {!! $errors->first('start_date', '<p class="error">:message</p>') !!}
                        </div>

                        <div class="form-group">
                            <label for="end_date">Date fin</label>
                            <input type="date" class="form-control {{ $errors->has('end_date') ? 'is-invalid' : '' }}" id="end_date" wire:model="end_date" {{ $label != 'other' ? 'disabled' : '' }} >
                            {!! $errors->first('end_date', '<p class="error">:message</p>') !!}
                        </div>
                    @endif

                    <button wire:click.prevent='showProgram' class="btn float-right text-white" style="{{couleur()}}">Afficher</button>
                </form>
            </div>
        </div>
    </div>

    @if ($shedules)
    <div class="col-sm-12 ">
        @if ($program)
        <button class="btn btn-secondary btn-xm" style="margin-bottom: 10px" onClick="imprimer('ig2')"><i class="fa fa-print"></i>
            Imprimer
        </button>
        @else
        <button class="btn btn-secondary btn-xm" style="margin-bottom: 10px" wire:click.prevent='generate'><i class="fa fa-save"></i>
            Sauvegarder
        </button>
        @endif
        @if (session()->has("message"))
            <div class="alert alert-success"> {{ session("message") }} </div>
        @endif
            <div class="card m-b-30">
                <div class="card-body" id="ig2">
                    <h3 class="text-center">{{ $program ? $program->label : $label_2 }}</h3>
                    <table class="table table-striped table-bordered table-inverse dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                        <thead>
                            <tr>
                                <th>Formation</th>
                                <th>Date début</th>
                                <th>Date fin</th>
                                <th>Certification</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($shedules as $shedule)
                                <tr>
                                    <td>{{ $shedule->formation->nom }}</td>
                                    <td>{{ $shedule->date_debut }}</td>
                                    <td>{{ $shedule->date_fin }}</td>
                                    <td>{{ $shedule->certification }}</td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            </div>
            <div class="card m-b-30">
                <div class="card-body" id="ig2">
                    <h3 class="text-center"> {{ $program ? $program->label : $label_2 }}</h3>
                    <div class="col-sm-8 offset-sm-2 mt-4">
                        <div class="row">
                            @foreach ($shedules as $shedule)
                                <div class="col-sm-4 mb-4">
                                    <div class="card h-100">
                                        @php
                                            $image = select_image($shedule->image_id) ?  select_image($shedule->image_id)->filename : '';
                                            // $image = $image != "" ? $image : 'img/formations.jpg';
                                            $asset = $image != "" ?asset(image_path_session_ouverte() . $image) : asset("img/formations.jpg");
                                        @endphp
                                        <img src="{{ $asset }}" class="card-img-top" alt="..." height="150px">
                                        <div class="card-body">
                                            <a href="" class="text-dark">
                                                <p class="card-text">{{ $shedule->formation->nom }}</p>
                                            </a>
                                            <strong>{{ $shedule->date_debut . " - " . $shedule->date_fin }} {{ Str::lower($shedule->certification) == "oui" ? " - certification" : "" }}</strong>
                                            <a href="{{ route('root_show_session_ouverte',  [$shedule->id, $shedule->formation->slug]) }}" class="text-center mt-2" style="color:#ea0613;">Voir le programme</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
