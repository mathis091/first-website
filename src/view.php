<?php
require_once '../config/database.php';

require_once '../functions/user.php';
require_once '../functions/skill.php';
require_once '../functions/education.php';
require_once '../functions/experience.php';

$user_id = $_GET["user_id"] ?? 1;

if ($user_id === null || !is_numeric($user_id) || $user_id <= 0) {
    http_response_code(400);
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Erreur</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-[#1D1E23] text-white flex items-center justify-center min-h-screen">
        <script src="https://unpkg.com/lucide@latest"></script>
        <div class="text-center">
            <div class="flex items-center justify-center gap-4 mb-4">
                <i data-lucide="alert-circle" class="w-16 h-16 text-red-500 flex-shrink-0"></i>
            </div>
            <p class="text-2xl text-white mb-6">Mauvaise requête</p>
            <a href="index.php" class="px-6 py-2 bg-white text-black rounded-lg font-semibold hover:bg-gray-200">Retour</a>
        </div>
        <script>lucide.createIcons();</script>
    </body>
    </html>
    <?php
    exit;
}

$user = get_user_by_id($pdo, $user_id);

if (!$user) {
    http_response_code(404);
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Erreur</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-[#1D1E23] text-white flex items-center justify-center min-h-screen">
        <script src="https://unpkg.com/lucide@latest"></script>
        <div class="text-center">
            <div class="flex items-center justify-center gap-4 mb-4">
                <i data-lucide="user-x" class="w-16 h-16 text-red-500 flex-shrink-0"></i>
            </div>
            <p class="text-2xl text-white mb-6">Utilisateur introuvable</p>
            <a href="index.php" class="px-6 py-2 bg-white text-black rounded-lg font-semibold hover:bg-gray-200">Retour</a>
        </div>
        <script>lucide.createIcons();</script>
    </body>
    </html>
    <?php
    exit;
}

$skills = get_user_skill($pdo, $user_id);
$educations = get_user_education($pdo, $user_id);
$experiences = get_user_experience($pdo, $user_id);

function formate_date($date) {
    if (!$date) return "Présent";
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
    <header class="flex justify-center py-4 sm:py-6">
        <nav class="flex items-center bg-[#2C2C32] rounded-full px-4 sm:px-8 h-10 sm:h-12 border border-[#525252]">
            <ul class="flex items-center gap-3 sm:gap-8 text-xs sm:text-sm lg:text-base">
                <li class="hover:text-gray-400"><a href="index.php">Accueil</a></li>
                <li class="hover:text-gray-400"><a href="view.php?user_id=1">Mathis</a></li>
                <li class="hover:text-gray-400"><a href="view.php?user_id=2">Kilian</a></li>
                <!--si t'aime bien on le met-->
                <li class="hover:text-gray-400"><a href="edit.php?user_id=<?php echo $user["id"] ?>"><i data-lucide="pen-line" class="w-4 h-5"></i></a></li>
            </ul>
        </nav>
    </header>

    <main class="w-full flex flex-col min-h-[650px] px-3 sm:px-6 pb-6 gap-6">
        <div class="flex flex-col lg:flex-row flex-1 gap-4 sm:gap-6">

        <!-- profil colonne gauche -->
        <div class="bg-[#2C2C32] rounded-xl w-full lg:w-1/3 lg:h-full lg:min-h-[650px] p-4 sm:p-6 lg:p-8">

            <!-- pdp -->
            <div class="flex justify-center mb-4 sm:mb-6">
                <img
                    src="<?php echo htmlspecialchars($user["picture"]) ?>"
                    alt="Photo de profil"
                    class="w-28 h-28 sm:w-40 sm:h-40 rounded-full border-4 border-[#525252]"
                >
            </div>

            <!-- nomprenom -->
            <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-center mb-2">
                <?php echo $user["firstname"] . " " . $user["lastname"] ?>
            </h1>

            <!-- desc -->
            <p class="text-center text-xs sm:text-sm lg:text-base text-gray-400 mb-4 sm:mb-6">
                Étudiant Développeur Web
            </p>

            <hr class="border-[#525252] mb-4 sm:mb-6">

            <!-- infos de contact -->
            <div class="space-y-3 sm:space-y-4">

                <!-- mail -->
                <div class="flex items-center justify-center gap-2 sm:gap-3">
                    <i data-lucide="mail" class="w-4 h-4 sm:w-5 sm:h-5 text-gray-400 flex-shrink-0"></i>
                    <a
                        href="mailto:<?php echo htmlspecialchars($user["email"]) ?>"
                        class="text-blue-400 hover:text-blue-300 transition break-all text-xs sm:text-sm lg:text-base"
                    >
                        <?php echo htmlspecialchars($user["email"]) ?>
                    </a>
                </div>

                <!-- tel -->
                <div class="flex items-center justify-center gap-2 sm:gap-3">
                    <i data-lucide="phone" class="w-4 h-4 sm:w-5 sm:h-5 text-gray-400 flex-shrink-0"></i>
                    <a
                        href="#"
                        class="hover:text-gray-300 transition text-xs sm:text-sm lg:text-base"
                    >
                        <?php echo htmlspecialchars($user["phone"]) ?>
                    </a>
                </div>

            </div>

            <hr class="border-[#525252] mb-4 sm:mb-6 mt-4 sm:mt-6">

            <!-- skill -->
            <h2 class="text-lg sm:text-xl font-bold text-center mb-3 sm:mb-4">
                SKILLS
            </h2>

            <div class="flex flex-col gap-1 items-center">
                <?php foreach ($skills as $skill): ?>
                    <p class="text-xs sm:text-sm lg:text-base">
                        <strong>- <?php echo htmlspecialchars($skill["name"]) ?>: </strong>
                        <?php echo htmlspecialchars($skill["level"]) ?>
                    </p>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- colonne droite -->
        <div class="flex flex-col w-full lg:w-2/3 gap-4 sm:gap-6">
            <!-- bloc haut droite -->
            <div class="bg-[#2C2C32] rounded-xl lg:h-1/2">
                <h2 class="p-2 sm:p-3 text-base sm:text-lg lg:text-xl font-bold tracking-wide">EDUCATION</h2>
                <div class="flex flex-col">
                    <?php foreach ($educations as $education): ?>
                    <div class="flex flex-col sm:flex-row p-2 sm:p-3 gap-2 sm:gap-4 text-xs sm:text-sm lg:text-base">
                        <div class="sm:w-1/6 flex-shrink-0">[<?php echo formate_date($education["startdate"]);?> - <?php echo formate_date($education["enddate"]);?>]</div>
                        <div class="sm:w-5/6"><?php echo htmlspecialchars($education["name"]);?> - <?php echo htmlspecialchars($education["description"]);?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- bloc bas droite -->
            <div class="bg-[#2C2C32] rounded-xl lg:h-1/2">
                <h2 class="p-2 sm:p-3 text-base sm:text-lg lg:text-xl font-bold tracking-wide">EXPERIENCES</h2>
                <div class="flex flex-col">
                    <?php foreach ($experiences as $experience): ?>
                    <div class="flex flex-col sm:flex-row p-2 sm:p-3 gap-2 sm:gap-4 text-xs sm:text-sm lg:text-base">
                        <div class="sm:w-1/6 flex-shrink-0">[<?php echo formate_date($experience["startdate"]);?> - <?php echo formate_date($experience["enddate"]);?>]</div>
                        <div class="sm:w-5/6"><?php echo htmlspecialchars($experience["name"]);?> - <?php echo htmlspecialchars($experience["description"]);?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        </div>
    </main>
    

    <footer class="flex justify-center items-center gap-2 py-6 sm:py-8 px-4 flex-wrap text-xs sm:text-base">
        <i data-lucide="sparkles" class="w-6 sm:w-8 h-4 sm:h-5"></i>
        <p>Projet réalisé par <span class="font-extrabold">MONNIN Mathis</span> et <span class="font-extrabold">PUCHE Kilian.</span></p>
    </footer>
</body>
  <script>
    lucide.createIcons();
  </script>
</html>