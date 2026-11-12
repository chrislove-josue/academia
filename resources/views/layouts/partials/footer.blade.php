<!DOCTYPE html>
<html>

<head>
    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.13.5/cdn.min.js"></script>
    <style>
        .cookie-modal {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 50;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            padding: 1rem;
        }

        .cookie-modal-content {
            background: white;
            border-radius: 0.5rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 42rem;
            margin-bottom: 1rem;
        }

        .cookie-modal-body {
            padding: 1.5rem;
        }

        .cookie-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .cookie-text {
            color: #4B5563;
            line-height: 1.5;
            margin-bottom: 1rem;
        }

        .cookie-list li {
            margin: 0.5rem 0;
        }

        .cookie-buttons {
            display: flex;
            gap: 0.75rem;
            margin-top: 1.5rem;
            flex-wrap: wrap;
        }

        .btn {
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .btn-primary {
            background-color: #01B17A;
            color: white;
            border: none;
        }

        .btn-primary:hover {
            background-color: #01B17A;
        }

        .btn-secondary {
            background-color: #FFF;
            color: #253036;
        }

        .btn-secondary:hover {
            background-color: #FFF;
            color: #253036;
        }

        .cookie-options {
            margin-top: 1rem;
        }

        .cookie-option {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem;
            background-color: #F9FAFB;
            border-radius: 0.375rem;
            margin: 0.5rem 0;
        }

        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 3rem;
            height: 1.5rem;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #E5E7EB;
            transition: .4s;
            border-radius: 1.5rem;
        }

        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 1.25rem;
            width: 1.25rem;
            left: 0.125rem;
            bottom: 0.125rem;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked+.toggle-slider {
            background-color: #01B17A;
        }

        input:checked+.toggle-slider:before {
            transform: translateX(1.5rem);
        }

        /* Alignement du champ email et du bouton de la newsletter */
        #footer .footer-top .footer-newsletter .newsletter-fields {
            display: flex;
            align-items: stretch;
            width: 100%;
        }

        #footer .footer-top .footer-newsletter .newsletter-fields input[type="email"] {
            flex: 1 1 auto;
            width: auto;
            min-width: 0;
            border: 0;
            padding: 8px 10px;
        }

        #footer .footer-top .footer-newsletter .newsletter-fields input[type="submit"] {
            flex: 0 0 auto;
            float: none;
            margin-top: 0;
            width: auto;
            padding: 8px 14px;
        }

        @media (max-width: 360px) {
            #footer .footer-top .footer-newsletter .newsletter-fields {
                flex-wrap: wrap;
            }

            #footer .footer-top .footer-newsletter .newsletter-fields input[type="submit"] {
                width: 100%;
                margin-top: 6px;
            }
        }
    </style>
</head>

<body>
    <div x-data="cookieConsent()" x-show="show" x-cloak class="cookie-modal">
        <div class="cookie-modal-content">
            <div class="cookie-modal-body">
                <h2 class="cookie-title">Cookies et choix publicitaires</h2>

                <template x-if="!showCustomize">
                    <div>
                        <p class="cookie-text" style="text-align: justify">
                            Nous utilisons des cookies et des outils similaires (ci-après dénommés collectivement les «
                            cookies ») pour les objectifs décrits ci-dessous. Des tiers approuvés peuvent également
                            utiliser des cookies à des fins publicitaires limitées, comme indiqué ci-dessous. Vos
                            préférences en matière de cookies seront appliquées sur notre plateforme de formation,
                            lorsque vous êtes connecté. Si vous n'êtes pas
                            connecté, nous pourrions vous demander à nouveau vos préférences. Pour plus d'informations
                            sur les cookies et leur utilisation, veuillez consulter notre <a
                                href="{{ route('root_cookies') }}" target="_blank" rel="noopener noreferrer"> politique
                                relative aux
                                cookies.</a>
                        </p>

                        <p class="cookie-text" style="text-align: justify">
                            Nous personnalisons également les publicités que nous vous présentons en utilisant vos
                            informations personnelles. Nous pourrons également utiliser des
                            informations personnelles provenant de tiers (comme des informations démographiques, par
                            exemple).
                        </p>

                        <div class="cookie-buttons">
                            <button @click="acceptAll()" class="btn btn-primary">
                                Accepter
                            </button>
                            <button @click="rejectAll()" class="btn btn-secondary">
                                Refuser
                            </button>
                            <button @click="showCustomize = true" class="btn btn" style="background: #FFF">
                                Personnaliser
                            </button>
                        </div>
                    </div>
                </template>

                <template x-if="showCustomize">
                    <div class="cookie-options">
                        <div class="cookie-option">
                            <span>Cookies fonctionnels (Requis)</span>
                            <label class="toggle-switch">
                                <input type="checkbox" checked disabled>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="cookie-option">
                            <span>Cookies de performance</span>
                            <label class="toggle-switch">
                                <input type="checkbox" x-model="preferences.performance">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="cookie-option">
                            <span>Cookies analytiques</span>
                            <label class="toggle-switch">
                                <input type="checkbox" x-model="preferences.analytics">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="cookie-option">
                            <span>Cookies publicitaires</span>
                            <label class="toggle-switch">
                                <input type="checkbox" x-model="preferences.advertising">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="cookie-buttons">
                            <button @click="savePreferences()" class="btn btn-primary">
                                Enregistrer mes préférences
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
    
    <footer id="footer">
        <div class="footer-top">
            <div class="container">
                <div class="row">
    
                    <div class="col-lg-4 col-md-6 footer-links">
                        <h4>Liens</h4>
                        <ul>
                            <li><i class="ion-ios-arrow-right"></i> <a href="{{ route('root_accueil_site') }}">Acceuil</a>
                            </li>
                            <li><i class="ion-ios-arrow-right"></i> <a href="{{ route('root_formations') }}">Formations</a>
                            </li>
                            <li><i class="ion-ios-arrow-right"></i> <a
                                    href="{{ route('root_index_session_ouverte') }}">Actualité</a></li>
                            <li><i class="ion-ios-arrow-right"></i> <a href="technodatasolutions.bj">TDS</a></li>
                            <li><i class="ion-ios-arrow-right"></i> <a href="">Contact</a></li>
                        </ul>
                    </div>
    
                    <div class="col-lg-4 col-md-6 footer-contact" style="color: #253036">
                        <h4>Nous Contacter</h4>
                        <p>
                            Akpakpa Sodjèatinmey, lot 112 Immeuble Technodata en face de la SOBEBRA COTONOU BENIN <br>
                            <strong>Phone:</strong> +229 91 43 55 55<br>
                            <strong>Email:</strong> info@technodatasolutions.bj <br>
                        </p>
    
                        <div class="social-links">
                            <a href="https://twitter.com/TechnodataB" class="twitter"><i class="fa fa-twitter"></i></a>
                            <a href="https://www.facebook.com/technodataacadmia/" class="facebook"><i
                                    class="fa fa-facebook"></i></a>
                            <a href="https://www.instagram.com/technodatasolutions/" class="instagram"><i
                                    class="fa fa-instagram"></i></a>
                            <a href="https://www.linkedin.com/company/technodata-solutions" class="google-plus"><i
                                    class="fa fa-linkedin"></i></a>
                        </div>
    
                    </div>
    
                    <div class="col-lg-4 col-md-6 footer-newsletter">
                        <h4 class='mb-5'>Newsletter</h4>
                        <form id="newsletter" action="{{ route('root_create_newsletter') }}" method="POST">
                            @csrf
                            <div class="newsletter-fields">
                                <input type="email" name="newsletter"
                                    class="{{ $errors->has('newsletter') ? 'is-invalid' : '' }}">
                                <input type="submit" value="Je m'abonne">
                            </div>
                            {!! $errors->first('newsletter', '<p class="text-danger">:message</p>') !!}
                        </form>
                    </div>
                </div>
            </div>
        </div>
    
        <div class="container">
            <div class="copyright">
                &copy; {{ date('Y') }} Copyright <strong>TECHNODATA ACADEMIA</strong>. Tous droits réservés
            </div>
        </div>
    </footer>
    <script>
        function cookieConsent() {
            return {
                show: false, // Par défaut caché
                showCustomize: false,
                preferences: {
                    functional: true,
                    performance: true,
                    analytics: true,
                    advertising: true
                },

                init() {
                    // Vérifie le localStorage ET le cookie serveur
                    const localConsent = localStorage.getItem('cookie_consent');
                    const serverConsent = this.getCookie('cookie_consent');

                    // Si aucun consentement n'est trouvé, affiche le modal
                    if (!localConsent && !serverConsent) {
                        this.show = true;
                    } else {
                        // Charge les préférences sauvegardées si elles existent
                        const savedPreferences = localConsent ? JSON.parse(localConsent) : JSON.parse(serverConsent);
                        this.preferences = savedPreferences.preferences;
                    }
                },

                // Fonction pour lire un cookie par son nom
                getCookie(name) {
                    const value = `; ${document.cookie}`;
                    const parts = value.split(`; ${name}=`);
                    if (parts.length === 2) return decodeURIComponent(parts.pop().split(';').shift());
                    return null;
                },

                acceptAll() {
                    this.saveConsent('accept', {
                        functional: true,
                        performance: true,
                        analytics: true,
                        advertising: true
                    });
                },

                rejectAll() {
                    this.saveConsent('reject', {
                        functional: true,
                        performance: false,
                        analytics: false,
                        advertising: false
                    });
                },

                savePreferences() {
                    this.saveConsent('custom', this.preferences);
                },

                saveConsent(type, preferences) {
                    const consentData = {
                        type: type,
                        preferences: preferences,
                        timestamp: new Date().toISOString()
                    };

                    // Sauvegarde dans localStorage
                    localStorage.setItem('cookie_consent', JSON.stringify(consentData));

                    // Envoie au serveur
                    fetch('/cookie-consent', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify(consentData)
                    });

                    this.show = false;
                }
            }
        }
    </script>
</body>

</html>
