<?php

use Carbon\Carbon;
use App\Models\Medias;
use App\Models\Formation;
use App\Models\Newsletter;
use Illuminate\Support\Str;
use App\Models\BDMailingTdsCloud;
use App\Models\BDMailaingTdsStore;
use PHPUnit\TextUI\XmlConfiguration\CodeCoverage\Report\Php;

if (!function_exists('couleur')) {
    function couleur()
    {
        return "background-color: #05b17a";
    }
}

if (!function_exists('couleur_text')) {
    function couleur_text()
    {
        return "color: #05b17a";
    }
}

if (!function_exists('formations')) {
    function formations($id_cat)
    {
        $formations = Formation::where('categorie_id', $id_cat)->get();
        return $formations;
    }
}

if (!function_exists('save_image')) {
    function save_image($dir, $file1, $file2)
    {
        $extension = new SplFileInfo($file1->getClientOriginalName());

        $filename = Str::random(16);

        $filepath = $file2->storeAs($dir, $filename . '.' . $extension->getExtension(), 'public');


        if($filepath != null){
            $picture = Medias::create([
                'filename' => $filename. '.' . $extension->getExtension(),
                'mimetype' => $file1->getClientMimeType(),
            ]);

        }else{
            $picture = null;
        }

        return $picture;
    }
}

if (!function_exists('update_image')) {
    function update_image($dir, $file, $image) {

        $extension = new SplFileInfo($file->getClientOriginalName());

        $filename = Str::random(16);

        // location chemin image
        $filepath = $file->storeAs($dir, $filename . '.' . $extension->getExtension(), 'public');

        if($filepath != null){
            $picture = $image->update([
                'filename' => $filename. '.' . $extension->getExtension(),
                'mimetype' => $file->getClientMimeType()
            ]);
        } else{
            $picture = null;
        }
        return $picture;
    }

}

if (!function_exists('delete_image_path')) {
    function delete_image_path($path, $name) {
        $path = public_path() . '/' . $path . $name;

        if(file_exists($path)) {
            return unlink($path);
        }
    }

}

if (!function_exists('select_image')) {
    function select_image($id)
    {
        $image = Medias::find($id);
        if ($image) {
            return $image;
        } else {
            return null;
        }
    }
}

if (!function_exists('image_path_session_ouverte')) {
    function image_path_session_ouverte()
    {
        return "storage/session-ouvertes/";
    }
}

if (!function_exists('imgl_photo_resp_tds_store')) {
    function imgl_photo_resp_tds_store()
    {
        return "storage/photo_resp/";
    }
}


if (!function_exists('imgl_visuel_tds_store')) {
    function imgl_visuel_tds_store()
    {
        return "storage/visuel/";
    }
}

if (!function_exists('imgl_logo_entreprise_tds_store')) {
    function imgl_logo_entreprise_tds_store()
    {
        return "storage/logo_entreprise/";
    }
}

if (!function_exists('imgl_logo_entreprise_part_tds_store')) {
    function imgl_logo_entreprise_part_tds_store()
    {
        return "storage/logo_entreprise_part/";
    }
}

if(!function_exists('generate_token')){
    function generate_token ($l){

        $chaine = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';

        return substr(str_shuffle(str_repeat($chaine , $l)), 0, $l);

    }
}

if (!function_exists('scheduleNextSession')) {
    function scheduleNextSession()
    {
        $lastEmail = BDMailaingTdsStore::orderBy('created_at', 'desc')->first();

        if ($lastEmail) {
            $dateAjout = $lastEmail->created_at;
            $nextSessionDate = Carbon::parse($dateAjout)->addMonth(3);
            $reminderDate = $nextSessionDate->subDays(3);
            return [
                'nextSessionDate' => $nextSessionDate->toDateString(),
                'reminderDate' => $reminderDate->toDateString(),
                'lastEmail' => $lastEmail->email
            ];
        } else {
            return [
                'nextSessionDate' => 'Aucun email trouvé',
                'reminderDate' => null,
                'lastEmail' => null
            ];
        }
    }
}

if (!function_exists('scheduleNextSessionTrainings')) {
    function scheduleNextSessionTrainings()
    {
        $lastEmail = Newsletter::orderBy('created_at', 'desc')->first();

        if ($lastEmail) {
            $dateAjout = $lastEmail->created_at;
            $nextSessionDate = Carbon::parse($dateAjout)->addMonth(3);
            $reminderDate = $nextSessionDate->subDays(3);
            return [
                'nextSessionDate' => $nextSessionDate->toDateString(),
                'reminderDate' => $reminderDate->toDateString(),
                'lastEmail' => $lastEmail->email
            ];
        } else {
            return [
                'nextSessionDate' => 'Aucun email trouvé',
                'reminderDate' => null,
                'lastEmail' => null
            ];
        }
    }
}

if (!function_exists('scheduleNextSessionCloud')) {
    function scheduleNextSessionCloud()
    {
        $lastEmail = BDMailingTdsCloud::orderBy('created_at', 'DESC')->first();

        if ($lastEmail) {
            $dateAjout = $lastEmail->created_at;
            $nextSessionDate = Carbon::parse($dateAjout)->addMonth(3);
            $reminderDate = $nextSessionDate->subDays(3);
            return [
                'nextSessionDate' => $nextSessionDate->toDateString(),
                'reminderDate' => $reminderDate->toDateString(),
                'lastEmail' => $lastEmail->email
            ];
        } else {
            return [
                'nextSessionDate' => 'Aucun email trouvé',
                'reminderDate' => null,
                'lastEmail' => null
            ];
        }
    }
}