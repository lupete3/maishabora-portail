{{--
    Page de téléchargement de l'application Android Maisha Bora (APK direct),
    en attendant la publication sur le Play Store.
    Adresse FIXE : /application (route « application » dans routes/web.php).
    Variables : $version, $disponible (le fichier est-il déposé ?),
    $tailleMo, $miseAJour.
    Le fichier : public/telechargements/maishabora.apk, déposé à la main sur
    l'hébergeur (jamais dans Git).
--}}
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Application mobile - Maisha Bora Asbl</title>
    <meta name="description" content="Téléchargez l'application Android Maisha Bora : épargne, opérations et crédits des membres.">
    <link href="{{ asset('assets/vendors/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        :root {
            --brown: #4a331f;
            --green: #3a773a;
            --orange: #f2a842;
            --light-bg: #faf3e6;
        }

        body {
            background: var(--light-bg);
            color: #333;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            line-height: 1.65;
        }

        header.bandeau {
            background: var(--brown);
            color: #fff;
        }

        header.bandeau img {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            object-fit: cover;
            background: #fff;
        }

        h1,
        h2 {
            color: var(--brown);
        }

        h2 {
            font-size: 1.25rem;
            margin-top: 2rem;
        }

        .carte {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(74, 51, 31, .08);
        }

        a {
            color: var(--green);
        }

        .btn-telecharger {
            background: var(--green);
            border-color: var(--green);
            color: #fff;
            font-weight: 600;
            border-radius: 12px;
            padding: .9rem 1.6rem;
        }

        .btn-telecharger:hover,
        .btn-telecharger:focus {
            background: #2f622f;
            border-color: #2f622f;
            color: #fff;
        }

        .etapes li {
            margin-bottom: .6rem;
        }

        .note {
            background: #fff7e8;
            border-left: 4px solid var(--orange);
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <header class="bandeau py-4">
        <div class="container d-flex align-items-center gap-3" style="max-width: 860px">
            <a href="{{ route('home') }}"><img src="{{ asset('assets/images/logo.jpg') }}" alt="Maisha Bora"></a>
            <div>
                <div class="fw-bold fs-5">Maisha Bora Asbl</div>
                <div class="opacity-75">Application mobile des membres</div>
            </div>
        </div>
    </header>

    <main class="container py-5" style="max-width: 860px">
        <div class="carte p-4 p-md-5">
            <h1 class="h2 mb-2">Application mobile Maisha Bora</h1>
            <p class="mb-4">
                Consultez votre épargne, vos opérations, vos crédits et votre échéancier
                depuis votre téléphone Android.
            </p>

            @if ($disponible)
                <a href="{{ asset('telechargements/maishabora.apk') }}" class="btn btn-telecharger" download>
                    Télécharger l'application (Android)
                </a>
                <p class="text-muted small mt-2 mb-0">
                    Version {{ $version }} &middot; {{ $tailleMo }} Mo &middot; mise à jour le {{ $miseAJour }}
                    &middot; Android 7.0 ou plus récent
                </p>
            @else
                <div class="note p-3">
                    Le téléchargement sera disponible très bientôt. Revenez sur cette page dans quelques jours.
                </div>
            @endif

            <h2>Comment installer l'application</h2>
            <ol class="etapes">
                <li>Appuyez sur <strong>« Télécharger l'application »</strong> depuis votre téléphone.</li>
                <li>Une fois le téléchargement terminé, ouvrez le fichier <strong>maishabora.apk</strong>
                    (dans les notifications ou dans le dossier « Téléchargements »).</li>
                <li>Si le téléphone l'indique, autorisez votre navigateur à
                    <strong>installer des applications inconnues</strong>, puis revenez en arrière.</li>
                <li>Appuyez sur <strong>« Installer »</strong>.</li>
                <li>Ouvrez l'application et connectez-vous avec les <strong>identifiants remis par votre
                    agence</strong>. Il n'y a pas d'inscription dans l'application.</li>
            </ol>

            <h2>Mises à jour</h2>
            <p>
                Pour installer une nouvelle version, téléchargez-la sur cette page et installez-la
                par-dessus l'ancienne : vos informations restent sur votre compte.
            </p>

            <div class="note p-3 mt-4">
                <strong>Bientôt sur Google Play.</strong>
                Quand l'application sera publiée sur le Play Store, il faudra
                <strong>désinstaller une seule fois</strong> cette version avant d'installer celle
                du Play Store. Nous vous préviendrons.
            </div>

            <h2>Sécurité</h2>
            <p class="mb-0">
                Ne téléchargez l'application que depuis cette page officielle
                ({{ url('/application') }}). Maisha Bora ne vous demandera jamais votre mot de passe
                par téléphone ou par message. Pour savoir comment vos données sont traitées, lisez notre
                <a href="{{ route('confidentialite') }}">politique de confidentialité</a>.
            </p>
        </div>

        <p class="text-center text-muted small mt-4 mb-0">
            Besoin d'aide ? Rendez-vous dans votre agence ou contactez-nous :
            <a href="mailto:contact@maishaboraasbl.com">contact@maishaboraasbl.com</a> &middot;
            <a href="tel:+243975391220">+243 975 391 220</a>
        </p>
    </main>
</body>

</html>
