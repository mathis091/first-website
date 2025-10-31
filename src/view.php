<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio View</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-[#1D1E23] text-white font-poppins">
    <header class="flex justify-center py-6">
        <nav class="flex items-center bg-[#2C2C32] rounded-full px-8 h-12 border border-[#525252]">
            <ul class="flex items-center gap-8">
                <li class="hover:text-gray-400"><a href="index.php">Accueil</a></li>
                <li class="hover:text-gray-400"><a href="view.php?user=">Mathis</a></li>
                <li class="hover:text-gray-400"><a href="view.php?">Kilian</a></li>
                <!--si t'aime bien on le met-->
                <li class="hover:text-gray-400"><a href="edit.php"><i data-lucide="pen-line" class="w-4 h-5"></i></a></li>
            </ul>
        </nav>
    </header>

    <main class="w-full flex flex-col min-h-[650px] px-6 pb-6">
        <div class="flex flex-1 gap-6">
            
        <div class="bg-[#2C2C32] rounded-xl w-1/3 h-full min-h-[650px]"></div>

        <div class="flex flex-col w-2/3 gap-6">
            <div class="bg-[#2C2C32] rounded-xl h-1/2"></div>
            <div class="bg-[#2C2C32] rounded-xl h-1/2"></div>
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