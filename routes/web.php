<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CookieController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FormationController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\SitePublicController;
use App\Http\Controllers\SessionOuverteController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\HomeAdminController;
use App\Http\Controllers\Admin\FormationAdminController;
use App\Http\Controllers\Admin\SessionOuverteAdminController;
use App\Http\Controllers\Admin\CalendarSessionOuverteController;
use App\Http\Controllers\Admin\CategorieFormationAdminController;
use App\Http\Controllers\Admin\InscriptionSessionOuverteController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/', [SitePublicController::class, 'index'])->name('root_accueil_site');

Route::get('/formations', [SitePublicController::class, 'formations'])->name('root_formations');

Route::get('/formations/{categorie}/{formation}', [SitePublicController::class, 'detail_formations'])->name('root_detail_formations');

Route::get('/devis', [SitePublicController::class, 'devis'])->name('root_devis');

Route::get('/devis/{formation}', [SitePublicController::class, 'devis_formation'])->name('root_devis_formation');

Route::post('/devis/envoyer', [FormationController::class, 'send_devis_formation'])->name('root_send_devis_formation');

Route::get('/demande-de-delocalisation', [SitePublicController::class, 'delocalisation'])->name('root_delocalisation');

Route::get('/session-ouverte', [SessionOuverteController::class, 'index'])->name('root_index_session_ouverte');

Route::get('/session-ouverte/{id}/{formation}', [SessionOuverteController::class, 'show'])->name('root_show_session_ouverte');

Route::get('/session-ouverte/{id}/{formation}/inscription', [SessionOuverteController::class, 'create_inscription'])->name('root_create_inscription_session_ouverte');

Route::post('/session-ouverte/{id}/{formation}/inscription/store', [SessionOuverteController::class, 'store_inscription'])->name('root_store_inscription_session_ouverte');

Route::get('/contact', [ContactController::class, 'contact'])->name('root_contact');

Route::post('/contact', [ContactController::class, 'send_message'])->name('root_contact_send_message');

Route::post('/newsletter', [NewsletterController::class, 'create'])->name('root_create_newsletter');

Route::get('/programme', [CalendarSessionOuverteController::class, 'program'])->name('root_program');

Route::post('/cookie-consent', [CookieController::class, 'store']);

Route::post('/send-price-request', [SitePublicController::class, 'sendPriceRequest'])->name('send_price_request');

Route::get('/politique-protection-donnees', [SitePublicController::class, 'charte_confidentialite'])->name('root_charte_confidentiality');
Route::get('/conditions-generales-utilisation', [SitePublicController::class, 'conditions_generales'])->name('root_conditions_generales');
Route::get('/politique-relative-cookies', [SitePublicController::class, 'cookies'])->name('root_cookies');

Route::middleware('auth')->group(function () {
    Route::get('/verification-auth', [HomeAdminController::class, 'verification'])->name('root_verification_auth');
    
    Route::get('/tableau-de-bord', [HomeAdminController::class, 'index'])->name('root_admin_tableau_de_bord');

    Route::get('/tableau-de-bord/formations', [FormationAdminController::class, 'index'])->name('root_admin_index_formation');

    Route::get('/tableau-de-bord/formations/ajouter/', [FormationAdminController::class, 'create'])->name('root_admin_create_formation');

    Route::get('/tableau-de-bord/formations/{id}', [FormationAdminController::class, 'show'])->name('root_admin_show_formation');

    Route::post('/tableau-de-bord/formations/store', [FormationAdminController::class, 'store'])->name('root_admin_store_formation');

    Route::get('/tableau-de-bord/formations/{id}/modifier', [FormationAdminController::class, 'edit'])->name('root_admin_edit_formation');

    Route::put('/tableau-de-bord/formations/{id}/update', [FormationAdminController::class, 'update'])->name('root_admin_update_formation');

    Route::delete('/tableau-de-bord/formations/{id}/supprimer', [FormationAdminController::class, 'delete'])->name('root_admin_delete_formation');

    Route::resource('/tableau-de-bord/categories-formations', CategorieFormationAdminController::class);

    Route::get('/tableau-de-bord/sessions-ouvertes', [SessionOuverteAdminController::class, 'index'])->name('root_admin_index_session_ouverte');

    Route::get('/tableau-de-bord/sessions-ouvertes/create', [SessionOuverteAdminController::class, 'create'])->name('root_admin_create_session_ouverte');

    Route::post('/tableau-de-bord/sessions-ouvertes/store', [SessionOuverteAdminController::class, 'store'])->name('root_admin_store_session_ouverte');

    Route::get('/tableau-de-bord/sessions-ouvertes/{id}', [SessionOuverteAdminController::class, 'show'])->name('root_admin_show_session_ouverte');

    Route::get('/tableau-de-bord/sessions-ouvertes/{id}/edit', [SessionOuverteAdminController::class, 'edit'])->name('root_admin_edit_session_ouverte');

    Route::put('/tableau-de-bord/sessions-ouvertes/{id}/update', [SessionOuverteAdminController::class, 'update'])->name('root_admin_update_session_ouverte');

    Route::delete('/tableau-de-bord/sessions-ouvertes/{id}/delete', [SessionOuverteAdminController::class, 'delete'])->name('root_admin_delete_session_ouverte');

    Route::get('/tableau-de-bord/sessions-ouvertes/{id}/inscrits', [InscriptionSessionOuverteController::class, 'inscrit_session'])->name('root_admin_inscrit_session_ouverte');

    Route::post('/tableau-de-bord/sessions-ouvertes/{id}/cloturer', [InscriptionSessionOuverteController::class, 'cloturer_session'])->name('root_admin_cloturer_session_ouverte');

    Route::get('tableau-de-bord/calendrier', [CalendarSessionOuverteController::class, 'index'])->name('root_admin_calendrier_session_ouverte');

    Route::get('tableau-de-bord/calendrier/generate', [CalendarSessionOuverteController::class, 'generate'])->name('root_admin_generate_calendrier_session_ouverte');

    Route::get('tableau-de-bord/calendrier/send-mail', [CalendarSessionOuverteController::class, 'sendMail'])->name('root_admin_send_mail_calendrier_session_ouverte');

    Route::post('tableau-de-bord/calendrier/send-mail', [CalendarSessionOuverteController::class, 'mailSended'])->name('root_admin_mail_sended_calendrier_session_ouverte');

    Route::delete('tableau-de-bord/calendrier/{id}/delete', [CalendarSessionOuverteController::class, 'delete'])->name('root_admin_delete_program');

    Route::put('tableau-de-bord/calendrier/update', [CalendarSessionOuverteController::class, 'update'])->name('root_admin_update_program');
});

Route::get('se-deconnecter', [UserController::class, 'deconnexion'])->name('root_deconnexion');
