<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sous Cote</title>

    <!-- Vite doit compiler ton CSS Tailwind -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-mainbg text-maintxt font-text flex flex-col min-h-screen">

    <!-- HEADER -->
    <header class="bg-[#6d0430] text-maintxt text-center py-6 mt-10">
        <h1 class="text-5xl font-title tracking-widest">Sous Cote</h1>
        <nav class="mt-4 space-x-6">
            <a href="/" class="hover:underline">Accueil</a>
            <a href="/artistes" class="hover:underline">Artistes</a>
            <a href="/top" class="hover:underline">Top</a>
            <a href="/contact" class="hover:underline">Contact</a>
        </nav>
    </header>

    <!-- CONTENU PRINCIPAL -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-[#6d0430] text-maintxt text-center py-6 mt-10">
        <p>&copy; 2026 Sous Cote. Tous droits réservés.</p>
        <div class="mt-2 space-x-4">
            <a href="#" class="hover:underline">Mentions légales</a>
            <a href="#" class="hover:underline">Politique de confidentialité</a>
            <a href="#" class="hover:underline">Contact</a>
        </div>
    </footer>

</body>

</html>