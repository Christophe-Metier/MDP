<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Notre nom</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background: #f5f5f5;
            color: #333;
        }

        header,
        footer {
            background: #222;
            color: #fff;
            padding: 20px;
            text-align: center;
        }

        nav a {
            color: #fff;
            margin: 0 10px;
            text-decoration: none;
        }

        section {
            padding: 40px 20px;
            max-width: 900px;
            margin: auto;
            background: #fff;
            margin-bottom: 20px;
        }

        .benefits {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .artist,
        .top-artist,
        .benefit {
            border: 1px solid #ccc;
            padding: 15px;
            width: 250px;
            text-align: center;
            background: #fafafa;
        }

        img {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
        }

        h1,
        h2,
        h3,
        h4 {
            margin-top: 0;
        }

        a.button {
            display: inline-block;
            padding: 10px 15px;
            background: #222;
            color: #fff;
            text-decoration: none;
            margin-top: 10px;
            border-radius: 3px;
        }

        a.button:hover {
            background: #555;
        }
    </style>
</head>

<body>

    <header>
        <h1>Notre nom</h1>
        <nav>
            <a href="#artistes">Artistes</a>
            <a href="#top">Top Émergents</a>
            <a href="#apropos">À propos</a>
            <a href="#benefits">Pourquoi nous</a>
            <a href="#contact">Contact</a>
        </nav>
    </header>

    <section id="hero">
        <h2>Découvrez les talents de demain</h2>
        <p>Plongez dans la musique émergente et soutenez les artistes indépendants. Chaque semaine, de nouvelles pépites sont mises en avant pour enrichir votre playlist.</p>
        <a href="#artistes" class="button">Voir les artistes</a>
    </section>

    <section id="apropos">
        <h3>À propos de notre projet</h3>
        <p>Notre mission est de donner une véritable visibilité aux artistes émergents. Nous voulons offrir aux auditeurs un espace où découvrir de nouveaux talents facilement et rapidement.</p>
    </section>

    <section id="benefits">
        <h3>Pourquoi nous choisir ?</h3>
        <div class="benefits">
            <div class="benefit">
                <h4>Découverte Facile</h4>
                <p>Trouvez rapidement des artistes qui correspondent à vos goûts musicaux.</p>
            </div>
            <div class="benefit">
                <h4>Soutien aux Indépendants</h4>
                <p>Aidez les artistes à se faire connaître et à développer leur carrière.</p>
            </div>
            <div class="benefit">
                <h4>Playlists Actualisées</h4>
                <p>Chaque semaine, de nouvelles sélections musicales vous attendent.</p>
            </div>
        </div>
    </section>

    <section id="contact">
        <h3>Contactez-nous</h3>
        <p>Vous êtes un artiste ou vous souhaitez nous écrire ?</p>
        <a href="mailto:contact@emergentsmusic.com" class="button">Envoyer un message</a>
    </section>

    <footer>
        &copy; 2026 Notre nom. Tous droits réservés.
    </footer>

</body>

</html>