{{--
    Politique de confidentialité de l'application mobile Maisha Bora.
    Page publique exigée par Google Play (fiche Play Store + « Sécurité des
    données »). Adresse FIXE : /politique-de-confidentialite
    (même slug que la page WordPress par défaut, pour une migration sans
    casse). Garder ce texte cohérent avec la déclaration de la Play Console.
--}}
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Politique de confidentialité - Maisha Bora Asbl</title>
    <meta name="description" content="Politique de confidentialité de l'application mobile Maisha Bora.">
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
            <h1 class="h2 mb-1">Politique de confidentialité</h1>
            <p class="text-muted">Application « Maisha Bora » &middot; Dernière mise à jour : 7 décembre 2026</p>

            <p>
                Maisha Bora Asbl (« nous ») édite l'application mobile Maisha Bora, réservée à ses membres.
                Cette page explique quelles données l'application utilise, pourquoi, et quels sont vos droits.
            </p>

            <h2>1. Données utilisées</h2>
            <ul>
                <li><strong>Identifiants de connexion</strong> : votre identifiant de membre et votre mot de passe.
                    Le mot de passe est transmis de façon chiffrée et n'est jamais stocké en clair.</li>
                <li><strong>Informations de compte</strong> : nom, numéro de membre, numéro de téléphone et nom de
                    votre agent.</li>
                <li><strong>Informations financières</strong> : soldes de vos comptes, opérations (dépôts, retraits,
                    remboursements), crédits et échéancier.</li>
            </ul>
            <p>
                Ces données proviennent de votre dossier de membre, déjà tenu par votre agence. L'application ne
                fait que les afficher. Elle n'accède ni à votre position, ni à vos contacts, ni à vos photos, ni à
                votre micro.
            </p>

            <h2>2. Pourquoi nous les utilisons</h2>
            <ul>
                <li>Vous identifier et sécuriser l'accès à votre compte.</li>
                <li>Vous montrer vos soldes, vos opérations et vos crédits.</li>
            </ul>
            <p>Nous n'utilisons pas vos données à des fins publicitaires et l'application ne contient aucune publicité
                ni outil de suivi.</p>

            <h2>3. Partage</h2>
            <p>
                Nous ne vendons ni ne partageons vos données avec des tiers. Elles restent entre l'application et
                les serveurs de Maisha Bora Asbl, sauf obligation légale (par exemple, une demande d'une autorité
                compétente).
            </p>

            <h2>4. Sécurité</h2>
            <ul>
                <li>Tous les échanges entre l'application et nos serveurs sont chiffrés (HTTPS).</li>
                <li>Sur votre téléphone, la session est conservée dans le stockage sécurisé du système.</li>
                <li>Vos soldes sont masqués par défaut et ne s'affichent qu'après confirmation de votre mot de passe.</li>
                <li>Changer votre mot de passe déconnecte vos autres appareils.</li>
            </ul>

            <h2>5. Conservation</h2>
            <p>
                Les informations de votre compte sont conservées tant que vous êtes membre. Les opérations
                financières sont gardées pendant la durée exigée par la réglementation comptable. En vous
                déconnectant, la session enregistrée sur le téléphone est effacée.
            </p>

            <h2 id="suppression">6. Vos droits et la suppression de vos données</h2>
            <p>
                Vous pouvez demander l'accès à vos données, leur correction, ou la suppression de votre compte de
                l'application. Adressez votre demande à votre agence Maisha Bora ou écrivez-nous à
                <a href="mailto:contact@maishaboraasbl.com">contact@maishaboraasbl.com</a>.
                Après suppression, vous ne pourrez plus vous connecter à l'application. Les opérations financières
                déjà enregistrées restent conservées le temps exigé par la loi.
            </p>

            <h2>7. Enfants</h2>
            <p>L'application est destinée aux membres adultes de Maisha Bora Asbl et ne s'adresse pas aux enfants.</p>

            <h2>8. Modifications</h2>
            <p>Nous pouvons mettre à jour cette politique. La date de dernière mise à jour figure en haut de la page.</p>

            <h2>9. Contact</h2>
            <p class="mb-0">
                Maisha Bora Asbl &middot; Avenue Patrice Lumumba, Bukavu, R.D. Congo<br>
                <a href="mailto:contact@maishaboraasbl.com">contact@maishaboraasbl.com</a> &middot;
                <a href="tel:+243975391220">+243 975 391 220</a>
            </p>
        </div>
    </main>
</body>

</html>
