<?php
session_start();
require_once "connection.php";

$email = $_SESSION['email'] ?? '';
$password = $_SESSION['password'] ?? '';
$role = $_SESSION['role'] ?? '';

// Get and clear error/success
$error = $_SESSION['errorsModify'] ?? [];
$success = $_SESSION['successModify'] ?? false;
unset($_SESSION['errorsModify'], $_SESSION['successModify']);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Document</title>
    <link rel="stylesheet" href="index.css" />
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2&display=swap" rel="stylesheet">
</head>
<style>
    #form {
        display: grid;
        place-items: center;
        width: 300px;
        height: 472px;
        padding: 25px;
        background-color: var(--sidebar-bg);
        box-shadow: 0px 15px 60px var(--color-border);
        outline: 1px solid var(--color-accent);
        border-radius: 10px;
    }
#form-ui {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px 0;
    height: 100%;
}

#welcome-line-1 {
    color: var(--color-primary);
    font-weight: 600;
    font-size: 40px;
}

#welcome-line-2 {
    color: var(--color-placeholder);
    font-size: 18px;
    margin-top: 17px;
}

.form-inp {
    padding: 11px 25px;
    background: transparent;
    border: 1px solid var(--color-border);
    line-height: 1;
    border-radius: 8px;
}

.form-inp:focus {
    border: 1px solid var(--color-primary);
}

.form-inp input {
    width: 100%;
    height: 20px;
    background: transparent;
    font-size: 13.4px;
    color: var(--color-primary);
    border: none;
    padding: 0;
    margin: 0;
}

#submit-button {
    display: block;
    width: 100%;
    color: var(--color-primary);
    background-color: transparent;
    font-weight: 600;
    font-size: 14px;
    padding: 14px 13px 12px 13px;
    border: 0;
    outline: 1px solid var(--color-primary);
    border-radius: 8px;
    cursor: pointer;
    transition: all ease-in-out 0.3s;
}

#submit-button:hover {
    background-color: var(--color-border);
    color: var(--color-bg);
}

#forgot-pass a {
    color: var(--color-gray);
    font-size: 12px;
    text-decoration: none;
}

#bar {
    background-color: var(--color-primary);
}

#bar:before,
#bar:after {
    background-color: var(--color-light-gray);
}
input[type="file"] {
    width: 100%;
    padding: 11px 25px;
    font-size: 13.4px;
    color: var(--color-primary); /* Adjust to your main input text color */
    background-color: transparent;
    border: 1px solid var(--color-light-gray); /* Match your border */
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

input[type="file"]::file-selector-button {
    background-color: transparent;
    border: 1px solid var(--color-border);
    color: var(--color-primary);
    padding: 6px 12px;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s ease;
}

input[type="file"]::file-selector-button:hover {
    background-color: var(--color-primary);
    color: var(--color-bg);
}

</style>
<body>
    <div class="container">
        <aside class="sidebar" id="sidebar">
            <button id="menuToggle">☰</button>
            <a href="client.php">🏠 Home</a>
            <a href="client.php">📦 Products</a>
            <a href="#">ℹ️ About</a>
            <a href="#">📞 Contact</a>
            <?php if($role == "admin"): ?>
                <a href="addPlats.php">➕ add Plats</a>
                <a href="modify.php">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 226.97 172.82"><defs><style>.cls-1{fill:#58c0d8}.cls-1,.cls-2,.cls-3{stroke:#000;stroke-miterlimit:10;stroke-width:8px}.cls-2{fill:#bbdba7}.cls-3{fill:none}</style></defs><g id="Layer_2" data-name="Layer 2"><g id="Layer_1-2" data-name="Layer 1"><path class="cls-1" d="M133.2 72.35c.07-1.22.11-2.46.11-3.69a64.66 64.66 0 1 0-64.66 64.66c1.27 0 2.52 0 3.76-.12"/><path class="cls-1" d="M57.61 104.39a37.4 37.4 0 1 1 48.45-35.74c0 1.25-.06 2.48-.18 3.69"/><path class="cls-2" d="M54.43 72.35H223a32 32 0 0 1-32 32H86.46a32 32 0 0 1-32-32zM54.43 104.39H223a32 32 0 0 1-32 32H86.46a32 32 0 0 1-32-32h-.03zM157.74 168.47h33.19a32.06 32.06 0 0 0 32-32H54.43a32 32 0 0 0 32 32h39.94"/><path class="cls-3" d="M58.72 120.41h57.02M121.74 120.41h20.33"/><circle cx="142.07" cy="168.47" r="4.34"/><path d="M64.74 153.27h150.67v.37a14.84 14.84 0 0 1-14.84 14.84H76.83a12.09 12.09 0 0 1-12.09-12.09v-3.12z" style="fill:#121211;opacity:.2"/></g></g></svg>
                    Modify Plats
                </a>
                <a href="userPage.php">👤 Manage users</a>
            <?php endif;?>
        </aside>
        <div class="main-content" id="mainContent">
            <div id="form-ui">
                <form action="HundleModify.php" method="post" enctype="multipart/form-data" id="form">
                    <div id="form-body">
                        <div id="welcome-lines">
                        <div id="welcome-line-1">Add plat</div>
                        <div id="welcome-line-2">Enter the plate id you'd change :</div>
                        <div id="input-area">
                            <div class="form-inp">
                                <input placeholder="id of plat" type="text" name="id">
                            </div>
                            <?php
                                if (!empty($error['id'])) {
                                    echo "<p style='color:white;'>" . $error['id'] .  "</p>";
                                }
                            ?>
                        </div>
                        <div id="welcome-line-2">Enter info about plat :</div>
                        </div>
                        <div id="input-area">
                            <div class="form-inp">
                                <input placeholder="name of plat" type="text" name="name">
                            </div>
                            <?php
                                if (!empty($error['name'])) {
                                    echo "<p style='color:white;'>" . $error['name'] .  "</p>";
                                }
                            ?>
                            <div class="form-inp">
                                <input placeholder="Description of plat" type="text" name="description">
                            </div>
                            <?php
                                if (!empty($error['description'])) {
                                    echo "<p>" . $error['description'] .  "</p>";
                                }
                            ?>
                            <div class="form-inp">
                                <input placeholder="Prix of plat" type="number" name="prix">
                            </div>
                            <?php
                                if (!empty($error['prix'])) {
                                    echo "<p>" . $error['prix'] .  "</p>";
                                }
                            ?>
                            <input placeholder="Image of plat" type="file" name="image" ><br>
                            <?php
                                if (!empty($error['image'])) {
                                    echo "<p>" . $error['image'] .  "</p>";
                                }
                            ?>
                        </div>
                        <div id="submit-button-cvr">
                        <button id="submit-button" type="submit">Upload plat</button>
                        <?php if ($success): ?>
                            <p style="color: green;">Le plat a été modifie avec succès.</p>
                        <?php endif; ?>
                        </div>
                        <div id="bar"></div>
                    </div>
                </form>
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

    // Show login modal
    const loginModal = document.getElementById("loginModal");
    const signInBtn = document.getElementById("btnSingIN");

    signInBtn.addEventListener("click", () => {
        loginModal.classList.add("show");
        document.body.classList.add("modal-open");
    });

    // Optional: close modal on outside click
    loginModal.addEventListener("click", (e) => {
        if (e.target === loginModal) {
            loginModal.classList.remove("show");
            document.body.classList.remove("modal-open");
        }
    });

</script>
</html>