<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Sign Up</title>
<style>
    :root {
    /* General UI */
    --color-bg: #212121;
    --color-primary: #ff0000;
    --color-text: #ffffff;
    --color-hover: #ffcc00;
    --color-border: #ffe00c;
    --color-placeholder: #a1887f;

    /* Sidebar Specific */
    --sidebar-bg: #1a1a1a;
    --sidebar-text: #ffffff;
    --sidebar-hover: #2e2e2e;
    --sidebar-highlight: #a259ff;

    --font: 'Baloo 2', cursive;
    }

    body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
        background-color: var(--color-bg);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .signup-container {
        background-color: var(--sidebar-bg);
        padding: 30px;
        border-radius: 10px;
        box-shadow:
            inset 0 -3em 3em rgba(0, 0, 0, 0.3),
            0 0 0 2px black,
            0.3em 0.3em 1em rgba(0, 0, 0, 0.6);
        width: 100%;
        max-width: 400px;
        color: var(--color-text);
    }

    h1 {
        text-align: center;
        margin-bottom: 20px;
        color: var(--color-text);
    }

    .button {
        width: 100%;
        padding: 10px;
        margin: 8px 0;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-weight: bold;
        font-size: 16px;
    }

    .apple {
        background-color: black;
        color: white;
    }

    .google {
        background-color: #db4437;
        color: white;
    }

    .magic-link {
        background-color: #4CAF50;
        color: white;
    }

    input[type="email"],
    input[type="password"],
    input[type="text"],
    input[type="number"],
    input[type="date"] {
        width: 95%;
        padding: 12px;
        margin: 8px 0;
        border-radius: 8px;
        border: 1px solid white;
        background-color: var(--color-bg);
        color: var(--color-text);
    }

    input[type="radio"] {
        margin: 0 8px 0 4px;
        accent-color: var(--color-primary);
    }

    .sign-in {
        background-color: var(--color-primary);
        color: white;
        height: 60px;
    }

    .sign-in:hover {
        background-color: var(--color-hover);
        color: white;
    }

    .genre-label {
        font-weight: bold;
        margin-top: 12px;
        display: block;
    }

    p {
        text-align: center;
    }

    a {
        text-decoration: none;
    }
</style>
</head>
<body>
    <form action="hundelSignIn.php" method="post" class="signup-container">
        <h1>Sign in to HABIBSITE</h1>

        <button type="button" class="button apple">Continue with Apple</button>
        <button type="button" class="button google">Continue with Google</button>
        <button type="button" class="button magic-link">Continue with Magic Link</button>

        <p>or sign in with email</p>

        <input type="email" placeholder="Email" name="email" >
        <input type="password" placeholder="Password" name="password" >
        <input type="text" placeholder="Your username"  name="username">

        <label class="genre-label">Date de naissance :</label>
        <input type="date" name="date" >

        <label class="genre-label">Genre :</label>
        <label for="homme">Homme</label>
        <input type="radio" name="genre" id="homme" value="homme">
        <label for="femme">Femme</label>
        <input type="radio" name="genre" id="femme" value="femme">
        <?php
        if(isset($_GET["errorSignIn"])) {
            $listError = explode("|",$_GET["errorSignIn"]);
            foreach($listError as $s) {
                echo "<p style='color:red;'>".htmlspecialchars($s)."</p>";
            }
        }
        ?>
        <button class="button sign-in">SIGN IN</button>
    </form>
</body>
</html>
