<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../../../login.php");
    exit();
}

require_once '../../../../db/db_connect.php';
require_once '../../../../db/progress_functions.php';

// Get user's current level for Python
$currentLevel = getCurrentLevel($_SESSION['user_id'], 'python');

// Define the levels and their challenges
$levels = [
    1 => [
        'title' => 'Hello World',
        'description' => 'Print "Hello, World!" to the console.',
        'difficulty' => 'Beginner'
    ],
    2 => [
        'title' => 'Variables and Data Types',
        'description' => 'Create variables of different data types and perform basic operations.',
        'difficulty' => 'Beginner'
    ],
    3 => [
        'title' => 'Control Flow',
        'description' => 'Work with if statements and loops to control program flow.',
        'difficulty' => 'Beginner'
    ],
    4 => [
        'title' => 'Functions',
        'description' => 'Create and use functions to organize your code.',
        'difficulty' => 'Intermediate'
    ],
    5 => [
        'title' => 'Lists and Arrays',
        'description' => 'Work with lists and perform array operations.',
        'difficulty' => 'Intermediate'
    ],
    6 => [
        'title' => 'Dictionaries',
        'description' => 'Use dictionaries to store and manipulate key-value pairs.',
        'difficulty' => 'Intermediate'
    ],
    7 => [
        'title' => 'File Handling',
        'description' => 'Read from and write to files using Python.',
        'difficulty' => 'Advanced'
    ],
    8 => [
        'title' => 'Exception Handling',
        'description' => 'Learn to handle errors and exceptions in Python.',
        'difficulty' => 'Advanced'
    ],
    9 => [
        'title' => 'Object-Oriented Programming',
        'description' => 'Create classes and objects in Python.',
        'difficulty' => 'Advanced'
    ],
    10 => [
        'title' => 'Advanced Python Features',
        'description' => 'Work with decorators, generators, and advanced Python concepts.',
        'difficulty' => 'Expert'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Python Learning Path - BYTEMe</title>
    <link rel="stylesheet" href="../../../../assets/css/style.css">
    <link rel="stylesheet" href="../../../css/home.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="main-nav">
        <button class="nav-logo" onclick="window.location.href='../../../index.php'">
            BYTEMe
        </button>
        <div class="nav-links">
            <a href="../../../challenges/index.php">Daily Challenges</a>
            <a href="../../index.php" class="active">Languages</a>
            <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="../../../../admin.php">Admin</a>
            <?php endif; ?>
        </div>        <div class="nav-profile">
            <a href="../../../profile.php" class="nav-btn">Profile</a>
            <a href="../../../../logout.php" class="nav-btn logout">Logout</a>
        </div>
    </nav>    <main class="python-container">
        <button onclick="window.location.href='../../index.php'" style="position: absolute; top: 100px; left: 20px; padding: 8px 15px; border: none; border-radius: 5px; background: #f0f0f0; cursor: pointer; display: flex; align-items: center; gap: 5px;">
            <span style="font-size: 20px;">&larr;</span> Back to Languages
        </button>        <h1 style="margin-top: 300px; margin-left: 240px">Python Learning Path</h1>
        <p class="intro-text">Master Python through progressive challenges</p>
        <div class="levels-grid" id="levelGrid">
    <?php
    // Render 10 level buttons with locked/unlocked state using $currentLevel
    for ($level = 1; $level <= 10; $level++):
        $unlocked = ($level <= max(1, (int)$currentLevel));
        $btnClass = 'level-btn' . ($unlocked ? '' : ' locked');
        $label = $unlocked ? $level : '🔒';
    ?>
        <button class="<?php echo $btnClass; ?>" data-level="<?php echo $level; ?>" data-unlocked="<?php echo $unlocked ? '1' : '0'; ?>">
            <?php echo $label; ?>
        </button>
    <?php endfor; ?>
</div>

<!-- Feedback boxes -->
<div id="box1" class="box"></div>
<div id="box2" class="box"></div>

<script>
    // highestUnlocked seeded from PHP current level
    const highestUnlocked = <?php echo json_encode(max(1, (int)$currentLevel)); ?>;
    // We'll use a mutable variable inside the script
    let unlockedCount = highestUnlocked;
    let box1Clicked = false;

    const levelButtons = document.querySelectorAll(".level-btn");
    const box1 = document.getElementById("box1");
    const box2 = document.getElementById("box2");

    // initialize visual unlocked state (in case)
    levelButtons.forEach(btn => {
        const lvl = parseInt(btn.dataset.level, 10);
        if (lvl <= unlockedCount) {
            btn.classList.remove('locked');
            btn.textContent = lvl;
            btn.style.background = ''; // keep CSS default
        } else {
            btn.classList.add('locked');
        }
    });

    levelButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            const level = parseInt(btn.dataset.level, 10);
            const isUnlocked = (level <= unlockedCount);

            // reset boxes
            box1Clicked = false;
            box1.className = 'box';
            box2.className = 'box';
            box2.style.visibility = 'hidden';

            if (!isUnlocked) {
                // show locked feedback briefly
                box1.style.visibility = 'visible';
                box1.className = 'box red';
                box1.textContent = 'Locked!';
                setTimeout(() => {
                    box1.style.visibility = 'hidden';
                }, 500);
                return;
            }

            // unlocked → navigate to quiz page
            window.location.href = 'lvlsquiz.php?level=' + level;
        });
    });

    // Optional: If you want the two-step "Correct -> Continue -> unlock next" flow inside this page,
    // you can enable the handlers below. Currently navigation happens immediately for unlocked levels.
    // The handlers are kept for future UX toggle; they do nothing unless you change click behavior above.

    box1.addEventListener('click', () => {
        if (box1.textContent === 'Locked!') return;

        if (!box1Clicked) {
            box1Clicked = true;
            box1.className = 'box green';

            setTimeout(() => {
                box2.style.visibility = 'visible';
                box2.textContent = 'Continue';
            }, 300);
        }
    });

    box2.addEventListener('click', () => {
        if (!box1Clicked) return;

        box2.className = 'box green';

        setTimeout(() => {
            box1.style.visibility = 'hidden';
            box2.style.visibility = 'hidden';

            if (unlockedCount < 10) {
                unlockedCount++;
                // visually unlock next
                const nextBtn = document.querySelector(`button[data-level='${unlockedCount}']`);
                if (nextBtn) {
                    nextBtn.classList.remove('locked');
                    nextBtn.textContent = unlockedCount;
                    nextBtn.style.background = '';
                    nextBtn.style.cursor = 'pointer';
                }
            }
        }, 400);
    });
</script>
    </main>

    <footer class="site-footer">
        <p>BYTEMe</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>
