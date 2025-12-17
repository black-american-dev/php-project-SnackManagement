<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Document</title>
    <link rel="stylesheet" href="index.css" />
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <aside class="sidebar" id="sidebar">
            <button id="menuToggle">☰</button>
            <a href="index.html">🏠 Home</a>
            <a href="index.html">📦 Products</a>
            <a href="#">ℹ️ About</a>
            <a href="#">📞 Contact</a>
        </aside>
        <div class="main-content" id="mainContent">
            <header>
                <h1>Name of Website</h1>
                <div class="form">
                    <input class="input" placeholder="Searsh" type="text">
                    <span class="input-border"></span>
                </div>
                <div class="logoSignIN">
                    <button class="value" id="btnSingIN">
                        <svg id="svgAccount" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32">
                        <path d="M16 14c-3.86 0-7-3.14-7-7s3.14-7 7-7 7 3.14 7 7-3.14 7-7 7zm0-12c-2.757 0-5 2.243-5 5s2.243 5 5 5 5-2.243 5-5-2.243-5-5-5zM27 32a1 1 0 0 1-1-1v-6.115a6.95 6.95 0 0 0-6.942-6.943h-6.116A6.95 6.95 0 0 0 6 24.885V31a1 1 0 1 1-2 0v-6.115c0-4.93 4.012-8.943 8.942-8.943h6.116c4.93 0 8.942 4.012 8.942 8.943V31a1 1 0 0 1-1 1z"/>
                        </svg>
                        Sign in
                    </button>
                </div>
                <div class="modal" id="loginModal">
                    <div class="modal-content login">
                        <div class="h1">Login</div>
                        <form action="handleLogIn.php" method="post">
                            <input placeholder="Email" id="email" name="email" type="text">
                            <input placeholder="Password" id="password" name="password" type="password">
                            <div class="error-messages">
                                <?php
                                if (isset($_GET["error"])) {
                                    echo "<script>localStorage.setItem('showModal', 'true');</script>";
                                    $listErrors = explode('|', $_GET["error"]);
                                    foreach ($listErrors as $e) {
                                        echo "<p>" . htmlspecialchars($e) .  "</p>";
                                    }
                                }
                                ?>
                            </div>
                            <a class="sighInBTN" href="signIn.php">Don't have an Account  ?</a>
                            <input class="btn" type="submit">
                        </form>
                        
                    </div>
                </div>
            </header>
            <nav class="menu">
                <a href="#">Home</a>
                <a href="#">Best seling</a>
                <a href="#">Tacos</a>
                <a href="#">Burger</a>
                <a href="#">Healthy</a>
                <a href="#">Testy</a>
                <a href="#">Pizza</a>
                <a href="#">For Family</a>
                <a href="#">Tradition</a>
                <a href="#">Sales</a>
                <a href="#">New</a>
                <a href="#">Spageti</a>
                <a href="#">Special Edition</a>
                <a href="#">Burger</a>
            </nav><br><br><br>
            <div class="card shadow">
                <h1>Sign in to get all plats .</h1>
            </div>
        </div>
    </div>
</body>
<script>
    const toggleButton = document.getElementById("menuToggle");
    const sidebar = document.getElementById("sidebar");
    toggleButton.addEventListener("click", () => {
        sidebar.classList.toggle("collapsed");
    });
    const loginModal = document.getElementById("loginModal");
    const signInBtn = document.getElementById("btnSingIN");

    signInBtn.addEventListener("click", () => {
        loginModal.classList.add("show");
        document.body.classList.add("modal-open");
    });
    loginModal.addEventListener("click", (e) => {
        if (e.target === loginModal) {
            loginModal.classList.remove("show");
            document.body.classList.remove("modal-open");
        }
    });
    window.addEventListener("DOMContentLoaded", () => {
        if (localStorage.getItem("showModal") === "true") {
            loginModal.classList.add("show");
            document.body.classList.add("modal-open");
            localStorage.removeItem("showModal");
        }
    });
</script>
</html>
