<x-app-layout>
    @section('content')

    <!-- HERO AVEC GRADIENT + BLUR -->
    <section class="relative text-center py-40 px-4 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-purple-600 via-pink-500 to-orange-400 opacity-20 blur-3xl"></div>
        <h1 class="relative text-6xl md:text-8xl font-bold mb-6 tracking-tight"> Découvrez les talents de demain </h1>
        <p class="relative max-w-2xl mx-auto text-lg md:text-xl mb-10 opacity-80"> Explorez une nouvelle vague d'artistes indépendants et enrichissez votre univers musical. </p>
        <div class="relative flex justify-center gap-4"> <a href="/artistes" class="px-8 py-4 rounded-xl bg-white text-black font-semibold hover:scale-105 transition"> Explorer </a> <a href="#apropos" class="px-8 py-4 rounded-xl border border-white hover:bg-white hover:text-black transition"> En savoir plus </a> </div>
    </section>

    <!-- SECTION FEATURES MODERNE -->
    <section id="benefits" class="py-24 px-4 max-w-7xl mx-auto">
        <h2 class="text-4xl md:text-5xl font-bold text-center mb-16"> Pourquoi choisir notre plateforme </h2>
        <div class="grid md:grid-cols-3 gap-10">
            <div class="p-8 rounded-2xl backdrop-blur-lg bg-white/5 border border-white/10 hover:scale-105 transition">
                <h3 class="text-2xl mb-3">🎧 Découverte intelligente</h3>
                <p class="opacity-70">Un algorithme simple pour te proposer des artistes adaptés à tes goûts.</p>
            </div>
            <div class="p-8 rounded-2xl backdrop-blur-lg bg-white/5 border border-white/10 hover:scale-105 transition">
                <h3 class="text-2xl mb-3">🚀 Boost des talents</h3>
                <p class="opacity-70">Une vraie vitrine pour les artistes indépendants en quête de visibilité.</p>
            </div>
            <div class="p-8 rounded-2xl backdrop-blur-lg bg-white/5 border border-white/10 hover:scale-105 transition">
                <h3 class="text-2xl mb-3">🔥 Sélections hebdo</h3>
                <p class="opacity-70">Chaque semaine, une nouvelle playlist fraîche et inspirante.</p>
            </div>
        </div>
    </section>

    <!-- SECTION ARTISTES PREVIEW -->
    <section class="py-24 px-4 bg-white/5">
        <h2 class="text-4xl text-center mb-16">Artistes en lumière</h2>
        <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <div class="group relative overflow-hidden rounded-2xl"> <img src="https://source.unsplash.com/400x400/?artist" class="w-full h-80 object-cover group-hover:scale-110 transition duration-500" />
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center"> <span class="text-xl">Voir profil</span> </div>
            </div>
            <div class="group relative overflow-hidden rounded-2xl"> <img src="https://source.unsplash.com/401x400/?singer" class="w-full h-80 object-cover group-hover:scale-110 transition duration-500" />
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center"> <span class="text-xl">Voir profil</span> </div>
            </div>
            <div class="group relative overflow-hidden rounded-2xl"> <img src="https://source.unsplash.com/402x400/?dj" class="w-full h-80 object-cover group-hover:scale-110 transition duration-500" />
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center"> <span class="text-xl">Voir profil</span> </div>
            </div>
        </div>
    </section>

    <section id="sponsors" class="py-24 px-4 max-w-7xl mx-auto text-center">

        <h2 class="text-4xl font-subtitle mb-12">
            Ils nous font confiance
        </h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-10 items-center">

            <!-- Sponsor -->
            <div class="opacity-70 hover:opacity-100 hover:scale-110 transition">
                <img src="/images/sponsors/sponsor.png" alt="Sponsor" class="mx-auto h-12">
            </div>

            <div class="opacity-70 hover:opacity-100 hover:scale-110 transition">
                <img src="/images/sponsors/sponsor1.png" alt="Sponsor 1" class="mx-auto h-12">
            </div>

            <div class="opacity-70 hover:opacity-100 hover:scale-110 transition">
                <img src="/images/sponsors/sponsor2.png" alt="Sponsor 2" class="mx-auto h-12">
            </div>

            <div class="opacity-70 hover:opacity-100 hover:scale-110 transition">
                <img src="/images/sponsors/sponsor3.png" alt="Sponsor 3" class="mx-auto h-12">
            </div>

        </div>

    </section>



    @endsection
</x-app-layout>