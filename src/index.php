<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Partagé</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-[#1D1E23] text-white font-poppins">
    <header class="flex justify-center py-6">
        <nav class="flex items-center bg-[#2C2C32] rounded-full px-8 h-12 border border-[#525252]">
            <ul class="flex items-center gap-8">
                <li class="hover:text-gray-400"><a href="index.php">Accueil</a></li>
                <li class="hover:text-gray-400"><a href="view.php?user_id=1">Mathis</a></li>
                <li class="hover:text-gray-400"><a href="view.php?user_id=2">Kilian</a></li>
                <!--si t'aime bien on le met-->
                <li class="hover:text-gray-400"><a href="edit.php"><i data-lucide="pen-line" class="w-4 h-5"></i></a></li>
            </ul>
        </nav>
    </header>
    
    <main class="text-center mt-10">
        <h1 class="text-5xl font-extrabold">Bienvenue</h1>
        <h2 class="text-5xl mt-7 font-extrabold">sur notre Porfolio Partagé</h2>
        <div class="mt-6">
            <span class="inline-block px-7 py-2 border border-gray-500 rounded-full text-ml">Projet final de présentation de nos compétences</span>
        </div>

        <div class="mt-12 flex justify-center">
            <div class="bg-[#2C2C32] border border-[#525252] rounded-lg p-8 max-w-2xl transition duration-500 hover:scale-105">
                <div class="flex items-center gap-6">
                    <img src="https://companieslogo.com/img/orig/epitech-eu-28fcad28.png?t=1720244494" alt="Placeholder" class="w-40 h-32 rounded-lg object-cover">
                    <div class="text-left">
                        <h3 class="text-2xl font-bold mb-2">YOUR FIRST FULLSTACK WEBSITE_</h3>
                        <p class="text-gray-400">Projet final de notre piscine web, qui a pour but de résumer nos compétences et de les valider.<br>Notre objectif est de faire un portfolio full-stack et d'utiliser les langages que nous avons appris.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="flex justify-center py-8">
        <i data-lucide="sparkles" class="w-8 h-5"></i>
        <p>Projet réalisé par <span class="font-extrabold">MONNIN Mathis</span> et <span class="font-extrabold">PUCHE Kilian.</span></p>
    </footer>
</body>

  <script>
    lucide.createIcons();
  </script>
</html>