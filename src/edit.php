<?php
require_once '../config/database.php';

require_once '../functions/user.php';

$user_id = $_GET["user_id"] ?? 1;

if ($user_id === null || !is_numeric($user_id) || $user_id <= 0) {
    http_response_code(400);
    ?>
    <h1>Bad Request</h1>
    <?php
    exit;
}

$user = get_user_by_id($pdo, $user_id);

if (!$user) {
    http_response_code(404);
    ?>
    <h1>Utilisateur introuvable</h1>
    <?php
    exit;
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Edition</title>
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
        <h1 class="text-5xl font-extrabold">Page d'édition du Portfolio</h1>
        <div class="mt-6">
            <span class="inline-block px-7 py-2 border border-gray-500 rounded-full text-ml">Cette page a pour utiliter d'editer nos portfolios en un clic</span>
        </div>

        <div class="mt-12 px-8 flex gap-6 justify-center flex-wrap">
            <div class="grid grid-cols-2 gap-6">
<!--Contact-->
                <div class="bg-[#2C2C32] border border-[#525252] rounded-lg p-8 max-w-2xl">
                    <div class="flex items-center gap-6">
                        <i data-lucide="at-sign" class="w-40 h-32 rounded-lg object-cover"></i>
                        <div class="text-left">
                            <h3 class="text-2xl font-bold mb-2">Contact</h3>
                            <input type="email" name="email" placeholder="Email" class="w-full bg-[#1D1E23] border border-[#525252] rounded-lg px-4 py-2 text-white placeholder-gray-500"></input>
                            <input type="phone" name="tel" placeholder="Téléphone" class="w-full bg-[#1D1E23] border border-[#525252] rounded-lg mt-2 px-4 py-2 text-white placeholder-gray-500"></input>
                            <button class="mt-4 px-6 py-2 bg-white text-black rounded-lg font-semibold hover:bg-gray-200 transition ml-auto block">Edit</button>
                        </div>
                    </div>
                </div>

<!--Edit Image-->
                <div class="bg-[#2C2C32] border border-[#525252] rounded-lg p-8 max-w-2xl">
                    <div class="flex items-center gap-6">
                        <i data-lucide="image-down" class="w-40 h-32 rounded-lg object-cover"></i>
                        <div class="text-left flex-1">
                            <h3 class="text-2xl font-bold mb-2">Photo</h3>
                            <input type="text" name="url" placeholder="Url de l'image" class="w-full bg-[#1D1E23] border border-[#525252] rounded-lg mt-2 px-4 py-2 text-white placeholder-gray-500"></input>
                            <button class="mt-4 px-6 py-2 bg-white text-black rounded-lg font-semibold hover:bg-gray-200 transition ml-auto block">Configurer</button>
                        </div>
                    </div>
                </div>

<!--Ajouter Skill-->
                <div class="bg-[#2C2C32] border border-[#525252] rounded-lg p-8 max-w-2xl">
                    <div class="flex items-center gap-6">
                        <i data-lucide="plus" class="w-40 h-32 rounded-lg object-cover"></i>
                        <div class="text-left">
                            <h3 class="text-2xl font-bold mb-2">Ajouter Skill</h3>
                            <input type="text" name="techno" placeholder="Langage/Technologie" class="w-full bg-[#1D1E23] border border-[#525252] rounded-lg px-4 py-2 text-white placeholder-gray-500"></input>
                            <input type="text" name="desc" placeholder="Description/Projet" class="w-full bg-[#1D1E23] border border-[#525252] rounded-lg mt-2 px-4 py-2 text-white placeholder-gray-500"></input>
                            <button class="mt-4 px-6 py-2 bg-white text-black rounded-lg font-semibold hover:bg-gray-200 transition ml-auto block">Ajouter</button>
                        </div>
                    </div>
                </div>

<!--Supprimer Skill-->
                <div class="bg-[#2C2C32] border border-[#525252] rounded-lg p-8 max-w-2xl">
                    <div class="flex items-center gap-6">
                        <i data-lucide="trash" class="w-40 h-32 rounded-lg object-cover"></i>
                        <div class="text-left">
                            <h3 class="text-2xl font-bold mb-2">Supprimer Skill</h3>
                            <input type="text" name="techno" placeholder="Langage/Technologie" class="w-full bg-[#1D1E23] border border-[#525252] rounded-lg px-4 py-2 text-white placeholder-gray-500"></input>
                            <input type="text" name="desc" placeholder="Description/Projet" class="w-full bg-[#1D1E23] border border-[#525252] rounded-lg mt-2 px-4 py-2 text-white placeholder-gray-500"></input>
                            <button class="mt-4 px-6 py-2 bg-white text-black rounded-lg font-semibold hover:bg-gray-200 transition ml-auto block">Supprimer</button>
                        </div>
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