<?php
require_once '../config/database.php';

require_once '../functions/user.php';
require_once '../functions/skill.php';

$user_id = $_GET["user"] ?? 1;

$user = get_user_by_id($pdo, $user_id);
$skills = get_user_skill($pdo, $user_id);

function formate_date($date) {
    if (!$date) return "Maintenant";
    $d = new DateTime($date);
    return $d->format('Y');
}
?>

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
                <li class="hover:text-gray-400"><a href="view.php?user=1">Mathis</a></li>
                <li class="hover:text-gray-400"><a href="view.php?user=2">Kilian</a></li>
                <!--si t'aime bien on le met-->
                <li class="hover:text-gray-400"><a href="edit.php"><i data-lucide="pen-line" class="w-4 h-5"></i></a></li>
            </ul>
        </nav>
    </header>

    <main class="w-full flex flex-col min-h-[650px] px-6 pb-6">
        <div class="flex flex-1 gap-6">
            
        <!-- profil colonne gauche -->
        <div class="bg-[#2C2C32] rounded-xl w-1/3 h-full min-h-[650px] p-8">
            
            <!-- pdp -->
            <div class="flex justify-center mb-6">
                <img 
                    src="<?php echo htmlspecialchars($user["picture"]) ?>" 
                    alt="Photo de profil"
                    class="w-40 h-40 rounded-full border-4 border-[#525252]"
                >
            </div>
            
            <!-- nomprenom -->
            <h1 class="text-3xl font-bold text-center mb-2">
                <?php echo $user["firstname"] . " " . $user["lastname"] ?>
            </h1>
            
            <!-- desc -->
            <p class="text-center text-gray-400 mb-6">
                Étudiant Développeur Web
            </p>
            
            <hr class="border-[#525252] mb-6">
            
            <!-- infos de contact -->
            <div class="space-y-4">
                
                <!-- mail -->
                <div class="flex items-center justify-center gap-3">
                    <i data-lucide="mail" class="w-5 h-5 text-gray-400"></i>
                    <a 
                        href="mailto:<?php echo htmlspecialchars($user["email"]) ?>"
                        class="text-blue-400 hover:text-blue-300 transition break-all"
                    >
                        <?php echo htmlspecialchars($user["email"]) ?>
                    </a>
                </div>
                
                <!-- tel -->
                <div class="flex items-center justify-center gap-3">
                    <i data-lucide="phone" class="w-5 h-5 text-gray-400"></i>
                    <a 
                        href="#"
                        class="hover:text-gray-300 transition"
                    >
                        <?php echo htmlspecialchars($user["phone"]) ?>
                    </a>
                </div>

            </div>

            <hr class="border-[#525252] mb-6 mt-6">
                        
            <!-- skill -->
            <h2 class="text-xl font-bold text-center mb-4">
                SKILLS
            </h2>

            <div class="flex flex-col gap-1 items-center">
                <?php foreach ($skills as $skill): ?>
                    <p>
                        <strong>- <?php echo htmlspecialchars($skill["name"]) ?>: </strong>
                        <?php echo htmlspecialchars($skill["level"]) ?>
                    </p>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- colonne droite -->
        <div class="flex flex-col w-2/3 gap-6">
            <!-- bloc haut droite -->
            <div class="bg-[#2C2C32] rounded-xl h-1/2">
                <h2 class="p-3 text-xl font-bold tracking-wide">EDUCATION</h2>
                <div class="flex flex-col">
                    <div class="flex p-3 gap-4">
                        <div class="w-1/6">[2021-2023]</div>
                        <div class="w-5/6">Epitech Montpellier - Développeur Web: études de développement web en cours et c'est tres bien et tres cool</div>
                    </div>
                    <div class="flex p-3 gap-4">
                        <div class="w-1/6">[2023 - Présent]</div>
                        <div class="w-5/6">Epitech Montpellier - Développeur Web</div>
                    </div>
                    <div class="flex p-3 gap-4">
                        <div class="w-1/6">[2021 - 2023]</div>
                        <div class="w-5/6">DUT Informatique - IUT de Montpellier</div>
                    </div>
                    <div class="flex p-3 gap-4">
                        <div class="w-1/6">[2018 - 2021]</div>
                        <div class="w-5/6">Baccalauréat Scientifique - Lycée Joffre</div>
                    </div>
                </div>
            </div>

            <!-- bloc bas droite -->
            <div class="bg-[#2C2C32] rounded-xl h-1/2">
                <h2 class="p-3 text-xl font-bold tracking-wide">EXPERIENCES</h2>
                <div class="flex flex-col">
                    <div class="flex p-3 gap-4">
                        <div class="w-1/6">[2021-2023]</div>
                        <div class="w-5/6">Epitech Montpellier - Développeur Web: études de développement web en cours et c'est tres bien et tres cool</div>
                    </div>
                    <div class="flex p-3 gap-4">
                        <div class="w-1/6">[2023 - Présent]</div>
                        <div class="w-5/6">Epitech Montpellier - Développeur Web</div>
                    </div>
                    <div class="flex p-3 gap-4">
                        <div class="w-1/6">[2021 - 2023]</div>
                        <div class="w-5/6">DUT Informatique - IUT de Montpellier</div>
                    </div>
                    <div class="flex p-3 gap-4">
                        <div class="w-1/6">[2018 - 2021]</div>
                        <div class="w-5/6">Baccalauréat Scientifique - Lycée Joffre</div>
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