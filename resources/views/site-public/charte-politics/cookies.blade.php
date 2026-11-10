@extends('layouts/master', ['title' => 'COOKIES | TDS TRAINING'])

@section('style')
<style>
    #cookie-ban {
        background: #01B17A;
        padding: 2rem;
        color: white;
        border: none;
        margin-bottom: 1rem;
        border-radius: 3rem;
    }

    .cookieNavigation {
        font-size: 1.5rem;
        background-color: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .cookieNavigation .StaticNavigation {
        display: block;
        color: #01B17A !important;
        font-weight: bold;
        text-decoration: none;
        margin: 10px 0;
    }

    .cookieNavigation hr.my-2 {
        border-top: 1px solid #bbb;
        margin: 10px 0;
    }
</style>
@endsection

@section('cookies')
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <h3 class="text-center fw-bold" id="cookie-ban">Notre utilisation des cookies</h3>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-md-3">
                <div class="cookie-banne">
                    <div class="cookiepage">
                        <div class="card">
                            <div class="cookieNavigation"
                                style="font-size: 1.5rem; background-color: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                                <a href="#les-cookies-et-autres-technologies-similaires-qu39est-ce-que-c39est"
                                    class="StaticNavigation">Les cookies et autres technologies similaires, qu'est-ce que
                                    c'est ?</a>
                                <hr class="my-2">
                                <a href="#les-cookies-expirent-ils" class="StaticNavigation">Les cookies expirent-ils ?</a>
                                <hr class="my-2">
                                <a href="#comment-désactiver-les-cookies" class="StaticNavigation">Comment désactiver les
                                    cookies</a>
                                <hr class="my-2">
                                <a href="#quels-cookies-utilisons-nous" class="StaticNavigation">Quels cookies
                                    utilisons-nous ?</a>
                                <hr class="my-2">
                                <a href="#les-cookies-nécessaires" class="StaticNavigation">Les cookies nécessaires</a>
                                <hr class="my-2">
                                <a href="#les-cookies-de-fonctionnalité" class="StaticNavigation">Les cookies de
                                    fonctionnalité</a>
                                <hr class="my-2">
                                <a href="#les-cookies-de-performance" class="StaticNavigation">Les cookies de
                                    performance</a>
                                <hr class="my-2">
                                <a href="#avez-vous-besoin-de-mon-consentement-pour-utiliser-les-cookies"
                                    class="StaticNavigation">Avez-vous besoin de mon consentement pour utiliser les cookies
                                    ?</a>
                                <hr class="my-2">
                                <a href="#liste-des-cookies" class="StaticNavigation">Liste des cookies</a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-md-9">
                <div class="cookiesPage mb-5">
                    <div class="cookieNavigation">
                        <div style="text-align: justify;">
                            <p class="text-justify">Chez <b> TDS TRAINING </b>, nos partenaires et nous utilisons des
                                cookies et d'autres
                                technologies similaires (telles que définies dans notre politique d'utilisation
                                des cookies). Ces cookies nous permettent de garantir le bon fonctionnement,
                                l'analyse et l'amélioration de nos sites Web, nos applications et nos
                                communications. Ils nous permettent également de personnaliser votre expérience
                                sur <b> TDS TRAINING </b>, notamment en vous proposant des contenus pertinents. Pour
                                mieux comprendre ce que cela signifie pour vous, veuillez également consulter
                                notre <a href="{{ route('root_charte_confidentiality') }}" target="_blank" rel="noopener noreferrer">politique de confidentialité</a></p>
                            <p></p>
                            <h4 id="les-cookies-et-autres-technologies-similaires-qu39est-ce-que-c39est"
                                style="color: #01B17A">Les
                                cookies et autres technologies similaires, qu'est-ce que c'est ?</h4>
                            <p></p>
                            <p>Les cookies et autres technologies similaires permettent de personnaliser votre
                                expérience en ligne, notamment en affichant des contenus basés sur
                                vos préférences lorsque vous naviguez sur d'autres sites Web ou applications.
                                Ils nous aident également à mieux comprendre comment vous utilisez nos services
                                (site Web, applications) et nos e-mails. Enfin, ils vous font gagner du temps en
                                se souvenant de vos informations pour vous. Mais comment fonctionnent-ils ?</p>
                            <p>Les cookies sont de petits fichiers conservés sur votre appareil, souvent dotés
                                d'un identifiant unique. Ils stockent de petites quantités de données chaque
                                fois que vous consultez un site Web.</p>
                            <p>Les cookies recueillent, sauvegardent et partagent des informations vous
                                concernant et/ou concernant votre appareil lorsque vous consultez un site Web,
                                une application ou un e-mail. Ces informations peuvent comprendre vos
                                préférences de langue, vos identifiants de connexion, le type d'appareil et/ou
                                de navigateur que vous utilisez, l'heure et la date de vos visites et la manière
                                dont vous utilisez le site Web ou l'application (ex. : les pages que vous
                                consultez le plus souvent).</p>
                            <p>Nous utilisons des cookies internes. Les cookies internes
                                sont configurés par nos soins afin de recueillir vos informations.
                            </p>
                            <p>Pour en savoir plus sur les cookies, veuillez consulter <a
                                    href="https://www.allaboutcookies.org/fr/" style="color: #01B17A">le site Web
                                    suivant</a>.
                            </p>
                            <p></p>
                            <h4 id="les-cookies-expirent-ils" style="color: #01B17A">Les cookies expirent-ils ?</h4>
                            <p></p>
                            <p>Les cookies ont généralement une date de validité qui détermine la durée pendant
                                laquelle ils seront conservés dans votre navigateur ou votre appareil :</p>
                            <ul>
                                <li>Les cookies de session sont des cookies temporaires qui expirent
                                    automatiquement lorsque vous fermez votre navigateur.</li>
                                <li>Les cookies permanents sont habituellement conservés dans votre navigateur
                                    pour une période définie ou jusqu'à ce que vous les supprimiez manuellement.
                                </li>
                            </ul>
                            <p></p>
                            <h4 id="comment-désactiver-les-cookies" style="color: #01B17A">Comment désactiver les cookies
                            </h4>
                            <p></p>
                            <p>Vous pouvez gérer et supprimer les cookies depuis la plupart des
                                navigateurs Internet en modifiant vos paramètres de cookies.</p>
                            <p>Vous trouverez ci-dessous les instructions de désactivation des cookies par
                                navigateur :</p>
                            <ul>
                                <li><a href="https://support.google.com/chrome/answer/95647?co=GENIE.Platform%3DDesktop"
                                        style="color: #01B17A">Google
                                        Chrome</a></li>
                                <li><a href="https://support.mozilla.org/fr/kb/effacer-cookies-donnees-site-firefox"
                                        style="color: #01B17A">Firefox</a>
                                </li>
                                <li><a href="https://support.apple.com/fr-fr/guide/safari/sfri11471/mac"
                                        style="color: #01B17A">Safari</a>
                                </li>
                                <li><a href="https://support.microsoft.com/fr-fr/windows/supprimer-et-g%C3%A9rer-les-cookies-168dab11-0753-043d-7c16-ede5947fc64d"
                                        style="color: #01B17A">Internet
                                        Explorer;</a></li>
                            </ul>
                            <p>Vous trouverez ci-dessous les instructions de désactivation des cookies par
                                navigateur mobile :</p>
                            <ul>
                                <li><a href="https://support.google.com/chrome/answer/95647?co=GENIE.Platform%3DAndroid"
                                        style="color: #01B17A">Google
                                        Chrome pour Android</a></li>
                                <li><a href="https://support.mozilla.org/fr/kb/supprimer-historique-navigation-et-autres-donnees-personnelles-firefox-android"
                                        style="color: #01B17A">Firefox
                                        pour Android</a></li>
                                <li><a href="https://support.apple.com/fr-fr/HT201265" style="color: #01B17A">Safari pour
                                        iOS</a></li>
                            </ul>
                            <p></p>
                            <h4 id="quels-cookies-utilisons-nous" style="color: #01B17A">Quels cookies utilisons-nous ?</h4>
                            <p></p>
                            <p>Pour des informations plus générales sur notre utilisation des cookies, veuillez
                                consulter les sections ci-dessous.</p>
                            <p></p>
                            <h4 id="les-cookies-nécessaires" style="color: #01B17A">Les cookies nécessaires</h4>
                            <p></p>
                            <p>Ces cookies sont nécessaires au bon fonctionnement d'un site Web ou d'un service.
                                Nous ne pouvons pas les désactiver dans nos systèmes. Ils sont généralement
                                activés en réponse à une action de votre part équivalant à une demande de
                                service : configuration de vos préférences de confidentialité, connexion,
                                remplissage de formulaire… Vous pouvez configurer votre navigateur afin qu'il
                                bloque ces cookies ou qu'il vous en avertisse, mais cela empêchera le
                                fonctionnement de certaines pages de ce site.</p>
                            <p></p>
                            <h4 id="les-cookies-de-fonctionnalité" style="color: #01B17A">Les cookies de fonctionnalité</h4>
                            <p></p>
                            <p>Ces cookies permettent au site Web ou service de proposer une meilleure
                                fonctionnalité et une meilleure personnalisation de votre utilisation de
                                notre site. Si vous n'autorisez pas ces cookies, certains voire tous nos services
                                risquent de ne pas fonctionner correctement.</p>
                            <p></p>
                            <h4 id="les-cookies-de-performance" style="color: #01B17A">Les cookies de performance</h4>
                            <p></p>
                            <p>Ces cookies nous permettent de comptabiliser le nombre de visites et les sources
                                de trafic afin de mesurer et d'améliorer la performance de notre site et de nos
                                services digitaux. Ils nous aident à déterminer les pages les plus ou moins
                                consultées, mais aussi à comprendre comment les utilisateurs et utilisatrices se
                                déplacent sur notre site. Si vous n'autorisez pas ces cookies, nous ne pourrons
                                pas savoir quand vous avez visité ou utilisé notre site, et nous ne pourrons
                                alors pas non plus surveiller la performance de notre site ou service.</p>

                            <p></p>
                            <h4 id="avez-vous-besoin-de-mon-consentement-pour-utiliser-les-cookies" style="color: #01B17A">
                                Avez-vous
                                besoin de mon consentement pour utiliser les cookies ?</h4>
                            <p></p>
                            <p>Dans la majorité des cas, nous avons besoin de votre consentement pour utiliser
                                des cookies (et vous n'avez pas à nous le donner si vous ne le souhaitez pas).
                                Cependant, nous n'avons pas besoin de votre consentement lorsque nous utilisons
                                des cookies essentiels ou nécessaires. Vous pouvez néanmoins choisir de les
                                bloquer ou de les effacer.</p>
                            <p></p>
                            <h4 id="liste-des-cookies" style="color: #01B17A">Liste des cookies</h4>
                            <div class="section-kol">
                                <div id="policy">
                                    <div id="policy vs">
                                        <h3 id="cookie-policy-title"></h3>
                                        <div id="cookie-policy-description">Un cookie est un petit fichier de données
                                            (fichier texte) qu'un site Web, lorsqu'il est consulté par un utilisateur,
                                            demande à votre navigateur de stocker sur votre appareil afin de mémoriser
                                            des informations vous concernant, telles que vos préférences linguistiques
                                            ou informations de connexion. Nous configurons ces cookies appelés cookies
                                            internes.
                                        </div>

                                        <section>
                                            <p></p>
                                            <h4 style="color: #01B17A">Cookies strictement nécessaires</h4>
                                            <p></p>
                                            <p>Ces cookies sont nécessaires au
                                                fonctionnement du site Web et ne peuvent pas être désactivés dans nos
                                                systèmes. Ils sont généralement établis en tant que réponse à des
                                                actions que vous avez effectuées et qui constituent une demande de
                                                services, telles que la définition de vos préférences en matière de
                                                confidentialité, la connexion ou le remplissage de formulaires. Vous
                                                pouvez configurer votre navigateur afin de bloquer ou être informé de
                                                l'existence de ces cookies, mais certaines parties du site Web peuvent
                                                être affectées. Ces cookies ne stockent aucune information
                                                d'identification personnelle.</p>
                                            <p></p>
                                            <h4 style="color: #01B17A">Cookies de fonctionnalité</h4>
                                            <p></p>
                                            <p>Ces cookies permettent
                                                d'améliorer et de personnaliser les fonctionnalités du site Web. Ils
                                                peuvent être activés par nos équipes, ou par des tiers dont les services
                                                sont utilisés sur les pages de notre site Web. Si vous n'acceptez pas
                                                ces cookies, une partie ou la totalité de ces services risquent de ne
                                                pas fonctionner correctement.</p>
                                        </section>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cookiePreferences = {
                necessary: true,
                functionality: false,
                performance: false,
                advertising: false
            };

            function updateCookiePreferences() {}
        });
    </script>
@endsection
