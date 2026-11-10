<div class="form-group">
    <label class="form-label" id="title">Titre du produit</label>
    <input type="text" class=" colorpicker-rgba form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
        value="{{ old('title') }}" name="title">
    {!! $errors->first('title', '<p class="error">:message</p>') !!}
    <small style="color: #05b17a">Ajoutez un titre pour le produit</small>
</div>

<div class="form-group">
    <label class="form-label" id="slogan">Slogan (Optionnel)</label>
    <input type="text" class=" colorpicker-rgba form-control {{ $errors->has('slogan') ? 'is-invalid' : '' }}"
        value="{{ old('slogan') }}" name="slogan">
    {!! $errors->first('slogan', '<p class="error">:message</p>') !!}
    <small style="color: #05b17a">Si vous avez un slogan, un mot ou encore une phrase pour atttirer clients</small>
</div>

<div class="form-group">
    <label class="form-label" id="visuel">Ajoutez le visuel</label>
    <input type="file" class=" colorpicker-rgba form-control {{ $errors->has('visuel') ? 'is-invalid' : '' }}"
        value="{{ old('visuel') }}" name="visuel">
    {!! $errors->first('visuel', '<p class="error">:message</p>') !!}
    <small style="color: #05b17a">Mettez le visuel du produit, tout respectant les normes de communication</small>
</div>

<div class="form-group">
    <label class="form-label" id="logoEntreprise">Ajoutez le logo de l'entreprise</label>
    <input type="file" class=" colorpicker-rgba form-control {{ $errors->has('logoEntreprise') ? 'is-invalid' : '' }}"
        value="{{ old('logoEntreprise') }}" name="logoEntreprise">
    {!! $errors->first('logoEntreprise', '<p class="error">:message</p>') !!}
    <small style="color: #05b17a">Ajoutez le logo de l'entreprise dont il est le proprietaire du produit</small>
</div>

<div class="form-group">
    <label class="form-label" id="logoEntreprisePart">Ajoutez le logo de l'entreprise en partenariat</label>
    <input type="file" class=" colorpicker-rgba form-control {{ $errors->has('logoEntreprisePart') ? 'is-invalid' : '' }}"
        value="{{ old('logoEntreprisePart') }}" name="logoEntreprisePart">
    {!! $errors->first('logoEntreprisePart', '<p class="error">:message</p>') !!}
    <small style="color: #05b17a">Si le produit est un prdoduit de l'un de vos partenaires </small>
</div>

<div class="form-group">
    <label>Ajoutez la photo du responsable du produit</label>
    <input type="file" class=" colorpicker-rgba form-control {{ $errors->has('PhotoResp') ? 'is-invalid' : '' }}"
        value="{{ old('PhotoResp') }}" name="PhotoResp">
    {!! $errors->first('PhotoResp', '<p class="error">:message</p>') !!}
    <small style="color: #05b17a">Nous recommandons une dimension de 150(largeur) x 150(hauteur) et une bonne de très bonne qualité en format png</small>
</div>

<div class="form-group">
    <label>Ajoutez vos informations de contact</label>
    <textarea name="description" id="" cols="30" rows="4" class="elm1 form-control {{ $errors->has('description') ? 'is-invalid' : '' }}">{{ old('description') }}</textarea>
    {!! $errors->first('description', '<p class="error">:message</p>') !!}
    <small style="color: #05b17a">Nous vous recommandons de mettre votre nom et prénom(s), votre poste occupé, votre entreprise, votre contact, votre e-mail</small>
</div>

<div class="form-group">
    <label>Listes</label>
    <select class="form-control {{ $errors->has('list_of_recepteur') ? 'is-invalid' : '' }}" name="list_of_recepteur"
        id="">
        <option value=""> Faire correspondre avec une liste</option>
        <option value="TDS STORE">TDS STORE</option>
        <option value="TDS CLOUD">TDS CLOUD</option>
        <option value="TRAINING TDS">TDS TRAINING</option>
        <option value="TOUT LES LISTES">TOUTES LES LISTES</option>
    </select>
    {!! $errors->first('list_of_recepteur', '<p class="error">:message</p>') !!}
</div>

<button type="reset" class="btn btn-secondary btn-lg waves-effect waves-light">
    Annuler
</button>
<button type="submit" class="btn btn-lg pull-right waves-effect waves-light text-white" name="valider"
    style="{{ couleur() }}">
    {{ $SubmitName }}
</button>
