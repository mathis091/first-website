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

$edit_mode = false;
$skill_to_edit = null;

if (isset($_GET['edit_skill'])) {
    $skill_to_edit = get_skill_by_id($pdo, $_GET['edit_skill']);
    if ($skill_to_edit) {
        $edit_mode = true;
    }
}

$educations = get_user_education($pdo, $user_id);

$edit_mode_education = false;
$education_to_edit = null;

if (isset($_GET['edit_education'])) {
    $education_to_edit = get_education_by_id($pdo, $_GET['edit_education']);
    if ($education_to_edit) {
        $edit_mode_education = true;
    }
}

$experiences = get_user_experience($pdo, $user_id);

$edit_mode_experience = false;
$experience_to_edit = null;

if (isset($_GET['edit_experience'])) {
    $experience_to_edit = get_experience_by_id($pdo, $_GET['edit_experience']);
    if ($experience_to_edit) {
        $edit_mode_experience = true;
    }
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
            </ul>
        </nav>
    </header>

    <main class="text-center mt-10">
        <h1 class="text-5xl font-extrabold">Page d'édition du Portfolio</h1>
        <div class="mt-6">
            <span class="inline-block px-7 py-2 border border-gray-500 rounded-full text-ml">Cette page a pour utiliter d'editer nos portfolios en un clic</span>
        </div>

        <!-- section skills -->
        <div class="bg-[#2C2C32] rounded-xl p-6 mt-10 mx-8" id="skills">
            <h2 class="text-2xl font-bold mb-4">Compétences</h2>

            <div class="space-y-2 mb-6 text-left">
                <?php foreach ($skills as $skill): ?>
                <div class="flex items-center justify-between bg-[#3C3C42] p-4 rounded-lg">
                    <div>
                        <strong><?php echo htmlspecialchars($skill['name']); ?></strong>
                        <span class="text-gray-400 ml-2">(<?php echo htmlspecialchars($skill['level']); ?>)</span>
                    </div>
                    <div class="flex gap-2">
                        <!-- btn modif -->
                        <a 
                            href="?user_id=<?php echo $user_id; ?>&edit_skill=<?php echo $skill['id']; ?>#skills"
                            class="bg-blue-600 hover:bg-blue-700 px-3 py-1 rounded text-sm">
                            <i data-lucide="edit" class="w-4 h-4"></i>
                        </a>
                        <!-- btn delete -->
                        <a 
                            href="../actions/skill_delete.php?id=<?php echo $skill['id']; ?>&user_id=<?php echo $user_id; ?>"
                            onclick="return confirm('Supprimer cette compétence ?')"
                            class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded text-sm inline-block"
                        >
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <form action="<?php echo $edit_mode ? '../actions/skill_update.php' : '../actions/skill_add.php'; ?>" method="post" class="bg-[#3C3C42] p-4 rounded-lg">
                <h3 class="text-lg font-bold mb-3"><?php echo $edit_mode ? 'Modifier la compétence' : 'Ajouter une compétence'; ?></h3>
                
                <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">

                <?php if ($edit_mode): ?>
                    <input type="hidden" name="skill_id" value="<?php echo $skill_to_edit['id']; ?>">
                <?php endif; ?>

                <div class="flex flex-col gap-4 mb-4">
                    <div>
                        <input 
                            type="text" 
                            name="name" 
                            required
                            value="<?php echo $edit_mode ? htmlspecialchars($skill_to_edit['name']) : ''; ?>"
                            placeholder="Nom ex: PHP"
                            class="w-full bg-[#2C2C32] border border-gray-600 rounded px-3 py-2 focus:outline-none focus:border-blue-500"
                        >
                    </div>
                    <div>
                        <input 
                            type="text" 
                            name="level" 
                            required
                            value="<?php echo $edit_mode ? htmlspecialchars($skill_to_edit['level']) : ''; ?>"
                            placeholder="Niveau ex: Expert"
                            class="w-full bg-[#2C2C32] border border-gray-600 rounded px-3 py-2 focus:outline-none focus:border-blue-500"
                        >
                    </div>

                    <button type="submit" class="bg-green-600 hover:bg-green-700 px-6 py-2 rounded">
                        <?php echo $edit_mode ? 'Modifier' : 'Ajouter'; ?>
                    </button>
                </div>
            </form>
        </div>

        <!-- section education -->
        
        <div class="bg-[#2C2C32] rounded-xl p-6 mt-10 mx-8" id="edu">
            <h2 class="text-2xl font-bold mb-4">Education</h2>

            <div class="space-y-2 mb-6 text-left">
                <?php foreach ($educations as $education): ?>
                <div class="flex items-center justify-between bg-[#3C3C42] p-4 rounded-lg">
                    <div>
                        <strong><?php echo htmlspecialchars($education['name']); ?></strong>
                        <span class="text-gray-400 ml-2">(<?php echo htmlspecialchars($education['description']); ?>)</span>
                    </div>
                    <div class="flex gap-2">
                        <!-- btn modif -->
                        <a 
                            href="?user_id=<?php echo $user_id; ?>&edit_education=<?php echo $education['id']; ?>#edu"
                            class="bg-blue-600 hover:bg-blue-700 px-3 py-1 rounded text-sm">
                            <i data-lucide="edit" class="w-4 h-4"></i>
                        </a>
                        <!-- btn delete -->
                        <a 
                            href="../actions/education_delete.php?id=<?php echo $education['id']; ?>&user_id=<?php echo $user_id; ?>"
                            onclick="return confirm('Supprimer cette éducation ?')"
                            class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded text-sm inline-block"
                        >
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <form action="<?php echo $edit_mode_education ? '../actions/education_update.php' : '../actions/education_add.php'; ?>" method="post" class="bg-[#3C3C42] p-4 rounded-lg">
                <h3 class="text-lg font-bold mb-3"><?php echo $edit_mode_education ? 'Modifier l\'éducation' : 'Ajouter une éducation'; ?></h3>

                <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">

                <?php if ($edit_mode_education): ?>
                    <input type="hidden" name="education_id" value="<?php echo $education_to_edit['id']; ?>">
                <?php endif; ?>

                <div class="flex flex-col gap-4 mb-4">
                    <div>
                        <input 
                            type="text" 
                            name="name" 
                            required
                            value="<?php echo $edit_mode_education ? htmlspecialchars($education_to_edit['name']) : ''; ?>"
                            placeholder="Nom ex: Epitech"
                            class="w-full bg-[#2C2C32] border border-gray-600 rounded px-3 py-2 focus:outline-none focus:border-blue-500"
                        >
                    </div>
                    <div>
                        <input 
                            type="text" 
                            name="description" 
                            required
                            value="<?php echo $edit_mode_education ? htmlspecialchars($education_to_edit['description']) : ''; ?>"
                            placeholder="Description ex: Bachelor"
                            class="w-full bg-[#2C2C32] border border-gray-600 rounded px-3 py-2 focus:outline-none focus:border-blue-500"
                        >
                    </div>
                    <div>
                        <input 
                            type="date" 
                            name="startdate" 
                            required
                            value="<?php echo $edit_mode_education ? htmlspecialchars($education_to_edit['startdate']) : ''; ?>"
                            class="w-full bg-[#2C2C32] border border-gray-600 rounded px-3 py-2 focus:outline-none focus:border-blue-500 text-white"
                        >
                    </div>
                    <div>
                        <input 
                            type="date" 
                            name="enddate" 
                            value="<?php echo $edit_mode_education ? htmlspecialchars($education_to_edit['enddate']) : ''; ?>"
                            class="w-full bg-[#2C2C32] border border-gray-600 rounded px-3 py-2 focus:outline-none focus:border-blue-500 text-white"
                        >
                    </div>

                    <button type="submit" class="bg-green-600 hover:bg-green-700 px-6 py-2 rounded">
                        <?php echo $edit_mode_education ? 'Modifier' : 'Ajouter'; ?>
                    </button>
                </div>
            </form>
        </div>

        <!-- section exp -->
        <div class="bg-[#2C2C32] rounded-xl p-6 mt-10 mx-8" id="exp">
            <h2 class="text-2xl font-bold mb-4">Expériences</h2>

            <div class="space-y-2 mb-6 text-left">
                <?php foreach ($experiences as $experience): ?>
                <div class="flex items-center justify-between bg-[#3C3C42] p-4 rounded-lg">
                    <div>
                        <strong><?php echo htmlspecialchars($experience['name']); ?></strong>
                        <span class="text-gray-400 ml-2">(<?php echo htmlspecialchars($experience['description']); ?>)</span>
                    </div>
                    <div class="flex gap-2">
                        <!-- btn modif -->
                        <a 
                            href="?user_id=<?php echo $user_id; ?>&edit_experience=<?php echo $experience['id']; ?>#exp"
                            class="bg-blue-600 hover:bg-blue-700 px-3 py-1 rounded text-sm">
                            <i data-lucide="edit" class="w-4 h-4"></i>
                        </a>
                        <!-- btn delete -->
                        <a 
                            href="../actions/experience_delete.php?id=<?php echo $experience['id']; ?>&user_id=<?php echo $user_id; ?>"
                            onclick="return confirm('Supprimer cette expérience ?')"
                            class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded text-sm inline-block"
                        >
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <form action="<?php echo $edit_mode_experience ? '../actions/experience_update.php' : '../actions/experience_add.php'; ?>" method="post" class="bg-[#3C3C42] p-4 rounded-lg">
                <h3 class="text-lg font-bold mb-3"><?php echo $edit_mode_experience ? 'Modifier l\'expérience' : 'Ajouter une expérience'; ?></h3>

                <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">

                <?php if ($edit_mode_experience): ?>
                    <input type="hidden" name="experience_id" value="<?php echo $experience_to_edit['id']; ?>">
                <?php endif; ?>

                <div class="flex flex-col gap-4 mb-4">
                    <div>
                        <input 
                            type="text" 
                            name="name" 
                            required
                            value="<?php echo $edit_mode_experience ? htmlspecialchars($experience_to_edit['name']) : ''; ?>"
                            placeholder="Nom ex: Stage développeur web"
                            class="w-full bg-[#2C2C32] border border-gray-600 rounded px-3 py-2 focus:outline-none focus:border-blue-500"
                        >
                    </div>
                    <div>
                        <input 
                            type="text" 
                            name="description" 
                            required
                            value="<?php echo $edit_mode_experience ? htmlspecialchars($experience_to_edit['description']) : ''; ?>"
                            placeholder="Description ex: Développement d'une application web"
                            class="w-full bg-[#2C2C32] border border-gray-600 rounded px-3 py-2 focus:outline-none focus:border-blue-500"
                        >
                    </div>
                    <div>
                        <input 
                            type="date" 
                            name="startdate" 
                            required
                            value="<?php echo $edit_mode_experience ? htmlspecialchars($experience_to_edit['startdate']) : ''; ?>"
                            class="w-full bg-[#2C2C32] border border-gray-600 rounded px-3 py-2 focus:outline-none focus:border-blue-500 text-white"
                        >
                    </div>
                    <div>
                        <input 
                            type="date" 
                            name="enddate" 
                            value="<?php echo $edit_mode_experience ? htmlspecialchars($experience_to_edit['enddate']) : ''; ?>"
                            class="w-full bg-[#2C2C32] border border-gray-600 rounded px-3 py-2 focus:outline-none focus:border-blue-500 text-white"
                        >
                    </div>

                    <button type="submit" class="bg-green-600 hover:bg-green-700 px-6 py-2 rounded">
                        <?php echo $edit_mode_experience ? 'Modifier' : 'Ajouter'; ?>
                    </button>
                </div>
            </form>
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