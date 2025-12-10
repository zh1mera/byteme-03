<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BYTEMe</title>    
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/main.js"></script>
</head>
<body>
    <?php
    session_start();
    ?>    <div class="welcome-text">WELCOME</div>
    
    <div class="button-container">
        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="signup.php" class="button">SIGN UP</a>
            <a href="login.php" class="button">LOG IN</a>
        <?php else: ?>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="admin.php" class="button">ADMIN DASHBOARD</a>
            <?php endif; ?>
            <a href="logout.php" class="button">LOG OUT</a>
        <?php endif; ?>
    </div>
</body>
</html> -->

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BYTEMe</title>

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #f3f3f3;
        color: #222;
    }

    /* HEADER */
    header {
        width: 100%;
        padding: 20px 20px;
        display: flex;
        justify-content: space-between;
        background: #ffffff;
        border-bottom: 1px solid #dcdcdc;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 20;
    }
    header div strong {
    font-size: 28px;
    margin-left: 50px;
    }
    header a {
        font-size: 18px;
        text-decoration: none;
        color: black;
        margin-left: 20px;
        font-weight: bold;
    }
    header b {
        margin-right: 80px; /* spacer */
    }

    /* HERO IMAGE WITH BLUR */
    .hero-container {
        margin-top: 55px; /* offset for fixed header */
        width: 100%;
        height: 400px;
        overflow: hidden;
        position: relative;
    }

    .hero-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: blur(4px) brightness(0.6);
    }

    .hero-text {
        position: absolute;
        bottom: 20px;
        right: 300px;
        color: white;
        text-align: right;
        letter-spacing: 2px;
        text-shadow: 0 0 10px black;
    }

    .hero-text .small {
        font-size: 16px;     /* smaller text */
        font-weight: normal;
    }

    .hero-text .big {
        font-size: 34px;     /* bigger BYTEME */
        font-weight: bold;
    }

    section {
        max-width: 900px;
        margin: auto;
        text-align: justify;
    }

    .small {
    font-size: 16px;     /* adjust as needed */
    font-weight: normal;
    }

    .big {
        font-size: 34px;     /* adjust as needed */
        font-weight: bold;
}

    .languages {
        display: flex;
        justify-content: center;
        gap: 70px;
        margin: 30px 0;
    }
    .languages img {
        width: 55px;
    }

    /* DEVELOPER CARDS */
    .devs {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-top: 20px;
    }
    .dev-card {
        background: #ffffff;
        border-radius: 10px;
        padding: 15px;
        text-align: center;
        box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }
    .dev-card img {
        width: 100%;
        aspect-ratio: 1 / 1; /* forces perfect square */
        object-fit: cover;   /* keeps image centered and cropped nicely */
        border-radius: 8px;
        margin-bottom: 10px;
    }
    .dev-card .name {
        font-weight: bold;
        margin-bottom: 5px;
    }
    .dev-card .desc {
        font-size: 14px;
    }

    .contact-box {
        margin: 40px auto;
        max-width: 850px;
        padding: 25px;
        background: #dcdcdc;
        text-align: center;
        border-radius: 10px;
        font-weight: bold;
        letter-spacing: 1px;
    }
</style>
</head>
<body>

<header>
    <div><strong>BYTEMe</strong></div>
    <div>
        <a href="signup.php">SIGN UP</a>
        <a href="login.php">LOG IN</a>
        <b>‎</b>
    </div>
</header>

<!-- HERO SECTION WITH BLURRED IMG -->
<div class="hero-container">
    <img src="assets\programming-languages.jpeg" class="hero-image" alt="Background">

    <div class="hero-text">
        <div class="small">WELCOME TO</div>
        <div class="big">BYTEMe</div>
    </div>
</div>

<section>
    <h2>
        <span class="small">WHAT IS</span><br>
        <span class="big">BYTEMe?</span>
    </h2>

    <p>
        ‎ ‎ BYTEMe is an interactive learning app that teaches programming through mini-games,
        puzzles, and coding challenges. It helps make learning Python, Java, JavaScript,
        and PHP enjoyable and less intimidating for beginners.
    </p>

    <div class="languages">
        <img src="assets\python.png">
        <img src="assets\java.png">
        <img src="assets\js.png">
        <img src="assets\php.png">
    </div>

    <p>
        ‎ BYTEMe provides a guided learning experience where concepts are introduced gradually
        through play. Users learn logic, syntax, and problem-solving through levels,
        challenges, and visual tools. The app tracks progress and adapts to the learner’s pace.
    </p>
</section>

<section>
    <h2 style="text-align: center; margin-bottom: 20px;">MEET THE DEVELOPERS</h2>

    <div class="devs">

        <!-- DEV 1 -->
        <div class="dev-card">
            <img src="assets/MAYUGA, CURT MARKNIEL.jpeg" alt="Developer 1">
            <div class="name">CURT MARKNIEL MAYUGA</div>
            <div class="desc">Front-end developer & UI designer.</div>
        </div>

        <!-- DEV 2 -->
        <div class="dev-card">
            <img src="assets/DIMAPILIS, JAY CARLO.jpg" alt="Developer 2">
            <div class="name">JAY CARLO DIMAPILIS</div>
            <div class="desc">Back-end developer & database manager.</div>
        </div>

        <!-- DEV 3 -->
        <div class="dev-card">
            <img src="assets/DACAYANA, JAN GABRIEL.jpg" alt="Developer 3">
            <div class="name">JAN GABRIEL DACAYANAN</div>
            <div class="desc">App logic, game design, and testing.</div>
        </div>

    </div>
</section>

<div class="contact-box">
    CONTACT US
    <br>
	<a href="https://mail.google.com/mail/?view=cm&to=raggiezm3@gmail.com" target="_blank">BYTEMe</a>
</div>

</body>
</html>
