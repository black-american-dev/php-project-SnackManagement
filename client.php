<?php
session_start();
require_once "connection.php";

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'] ?? '';
$password = $_SESSION['password'] ?? '';
$role = $_SESSION['role'] ?? '';

$sql = "SELECT * FROM snacks";
$result = $pdo->query($sql);
$plats = $result->fetchAll(PDO::FETCH_ASSOC);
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
    ::-webkit-scrollbar {
    width: 10px;
    }
    ::-webkit-scrollbar-track {
    background: var(--color-bg);
    }
    ::-webkit-scrollbar-thumb {
    background-color: var(--color-primary);
    border-radius: 6px;
    border: 2px solid var(--color-border);
    }
    ::-webkit-scrollbar-thumb:hover {
    background-color: var(--color-hover);
    }
    * {
        scrollbar-width: thin;
        scrollbar-color: var(--color-primary) var(--color-bg);
    }
    #cart {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 15px;
        padding: 20px;
        max-height: 400px;
        overflow-y: auto;
        background-color: var(--color-bg);
        border-radius: 10px;
        border: 2px solid var(--color-border);
    }
    .cart-item {
        border: 1px solid var(--color-border);
        background: #2a2a2a;
        padding: 10px;
        border-radius: 8px;
        text-align: center;
        font-family: 'Baloo 2', cursive;
        box-shadow: 0 2px 6px rgba(255, 255, 255, 0.1);
        color: var(--color-text);
        transition: transform 0.2s ease;
    }
    .cart-item:hover {
        transform: scale(1.02);
        background-color: var(--color-hover);
        color: #000;
    }
    .cart-item img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        margin-bottom: 10px;
        border-radius: 6px;
        border: 1px solid var(--color-border);
    }
    .cart-total {
        margin-top: 20px;
        font-size: 18px;
        font-weight: bold;
        text-align: right;
        color: var(--color-text);
        padding-right: 10px;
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
            <header>
                <h1>SnackUp</h1>
                <div class="form">
                    <input id="search" class="input" placeholder="Searsh" type="text">
                    <span class="input-border"></span>
                    <div id="searchResults"></div>
                </div>
                <div class="logoSignIN">
                    <button class="value" id="btnSingIN">
                        <svg version="1.1" id="ecommerce_1_" xmlns="http://www.w3.org/2000/svg" x="0" y="0" viewBox="0 0 115 115" style="enable-background:new 0 0 115 115" xml:space="preserve"><style>.st0{fill:#ffeead}.st1{fill:#c9b77d}.st2{fill:#99734a}.st3{fill:#ff6f69}.st4{fill:#96ceb4}.st7{fill:#71a58a}.st11{fill:#e05858}.st17{fill:#7c5c3c}</style><g id="shopping_cart_1_"><path class="st7" d="M31.058 101.123c-1.122-1.648.06-3.154.46-3.583l7.021-7.021-2.656-2.656-7.041 7.041c-1.861 1.92-3.392 6.013.02 9.424l.55.55h67.48v-3.756H31.058z"/><path class="st11" d="M100.28 102.899a8.635 8.635 0 0 0-15.494 0c-.586 1.186.284 2.58 1.607 2.58h12.281c1.322 0 2.192-1.394 1.606-2.58z"/><circle class="st17" cx="92.532" cy="106.731" r="6.051"/><circle class="st1" cx="92.532" cy="106.731" r="3.023"/><path class="st11" d="M53.959 102.899a8.635 8.635 0 0 0-15.494 0c-.586 1.186.284 2.58 1.607 2.58h12.281c1.322 0 2.192-1.394 1.606-2.58z"/><circle class="st17" cx="46.211" cy="106.731" r="6.051"/><circle class="st1" cx="46.211" cy="106.731" r="3.023"/><path class="st4" d="M24.995 101.266c-1.321-1.941.071-3.715.542-4.221l8.27-8.271-3.128-3.128-8.294 8.294c-2.192 2.261-3.995 7.083.024 11.102l.648.648h79.49v-4.425H24.995z"/><path class="st3" d="M110.011 103.357a10.172 10.172 0 0 0-9.126-5.676 10.17 10.17 0 0 0-9.126 5.676c-.691 1.398.334 3.04 1.893 3.04h14.466c1.558 0 2.583-1.642 1.893-3.04z"/><circle class="st2" cx="100.884" cy="107.872" r="7.128"/><circle class="st0" cx="100.884" cy="107.872" r="3.561"/><g><path class="st3" d="M48.497 103.357a10.172 10.172 0 0 0-9.126-5.676 10.17 10.17 0 0 0-9.126 5.676c-.691 1.398.334 3.04 1.893 3.04h14.466c1.559 0 2.584-1.642 1.893-3.04z"/><circle class="st2" cx="39.371" cy="107.872" r="7.128"/><circle class="st0" cx="39.371" cy="107.872" r="3.561"/></g><g><path class="st4" d="M26.717 37.924h-14.85a2.582 2.582 0 0 0-2.574 2.574 2.582 2.582 0 0 0 2.574 2.574h14.85a2.582 2.582 0 0 0 2.575-2.574 2.583 2.583 0 0 0-2.575-2.574z"/></g><g><path class="st7" d="m100.918 44.564-1.353 11.645H86.848l.45-12.054h-3.772l-.45 12.054H71.644V44.254h-3.772v11.955H54.605L53.47 44.461h-3.772l1.135 11.748H35.501l-3.015-11.606h-3.772L39.782 87.21h3.772l-3.519-13.545h12.483l1.308 13.545h3.772L56.29 73.665h11.581V87.21h3.772V73.665h10.779l-.504 13.545h3.772l.506-13.545h11.341L95.963 87.21h3.772l4.956-42.647h-3.773zM39.09 70.026l-2.644-10.178h14.738l.983 10.178H39.09zm28.782 0H55.939l-.983-10.178h12.916v10.178zm14.687 0H71.644V59.848h11.295l-.38 10.178zm15.401 0H86.331l.38-10.178h12.431L97.96 70.026z"/></g><g><path class="st4" d="m105.313 42.366-1.532 12.857H89.384l.51-13.308h-4.27l-.51 13.308h-12.94V42.024h-4.27v13.199H52.885L51.6 42.253h-4.27l1.285 12.971H31.258L27.846 42.41h-4.27l12.529 47.04h4.27l-3.983-14.954h14.131l1.481 14.954h4.27l-1.481-14.954h13.11V89.45h4.27V74.496h12.202l-.572 14.954h4.27l.573-14.954h12.839L99.703 89.45h4.27l5.61-47.084h-4.27zM35.322 70.478l-2.993-11.237h16.684l1.113 11.237H35.322zm32.582 0H54.395l-1.113-11.237h14.621v11.237zm16.626 0H72.174V59.241H84.96l-.43 11.237zm17.434 0H88.8l.43-11.237h14.072l-1.338 11.237z"/></g><g><path class="st7" d="M27.846 42.41h-4.271l2.752 10.331h4.27zM51.6 42.253h-4.27l1.039 10.488h4.27zM105.313 42.366l-1.236 10.375h3.278c.353 0 .688-.065 1.011-.156l1.218-10.219h-4.271zM67.904 42.024h4.27v10.717h-4.27zM85.624 41.915l-.415 10.826h4.27l.415-10.826z"/></g><g><path class="st3" d="M102.993 82.822H34.055a3.969 3.969 0 0 0-3.969 3.969v1.813a3.969 3.969 0 0 0 3.969 3.969h68.938a3.969 3.969 0 0 0 3.969-3.969v-1.813a3.969 3.969 0 0 0-3.969-3.969z"/></g><g><path class="st3" d="M107.354 37.539H24.09a3.73 3.73 0 0 0-3.729 3.729v4.784a3.73 3.73 0 0 0 3.729 3.729h83.265a3.73 3.73 0 0 0 3.729-3.729v-4.784a3.73 3.73 0 0 0-3.73-3.729z"/></g><g><circle class="st3" cx="9.292" cy="39.23" r="5.376"/></g><g><path class="st3" d="M74.68 8.591h-4.352V2.488A2.49 2.49 0 0 0 67.839 0h-5.121a2.488 2.488 0 0 0-2.488 2.488v6.103h-4.352c-1.875 0-3.077 1.996-2.198 3.653l9.401 17.737c.935 1.764 3.462 1.764 4.397 0l9.401-17.737c.877-1.657-.324-3.653-2.199-3.653z"/></g></g></svg>
                        cart
                    </button><br>
                    <div class="profileDIV">
                        <button id="profile" class="value2">
                            <svg id="svgAccount" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32">
                            <path d="M16 14c-3.86 0-7-3.14-7-7s3.14-7 7-7 7 3.14 7 7-3.14 7-7 7zm0-12c-2.757 0-5 2.243-5 5s2.243 5 5 5 5-2.243 5-5-2.243-5-5-5zM27 32a1 1 0 0 1-1-1v-6.115a6.95 6.95 0 0 0-6.942-6.943h-6.116A6.95 6.95 0 0 0 6 24.885V31a1 1 0 1 1-2 0v-6.115c0-4.93 4.012-8.943 8.942-8.943h6.116c4.93 0 8.942 4.012 8.942 8.943V31a1 1 0 0 1-1 1z"/>
                            </svg>
                        </button>
                        <div id="logout" class="logout">
                            <p><a href="profile.php">Profile</a></p>
                            <p><a href="logOut.php">Log out</a></p>
                        </div>
                    </div>
                </div>
                <div class="modal" id="loginModal">
                    <div class="modal-content login" id="cart">
                        
                    </div>
                </div>
            </header><br>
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
            <div class="grid-container">
                <?php foreach($plats as $plat): ?>
                    <div class="grid-item">
                        <div class="card shadow">
                            <img class="imgPlat" src="<?= htmlspecialchars($plat['image']) ?>" alt="plat image" ><br>
                            <h1><?= htmlspecialchars($plat["name"]) ?></h1>
                            <p><?= htmlspecialchars($plat["description"]) ?></p>
                                <p class="price"><?= htmlspecialchars($plat["price"])?> $</p><br>
                                <button class="priceBuy" data-img="<?= htmlspecialchars($plat['image']) ?>" data-id="<?=htmlspecialchars($plat["id"])?>" data-name="<?=htmlspecialchars($plat["name"])?>" data-price="<?=htmlspecialchars($plat["price"])?>">
                                    <svg version="1.1" id="ecommerce_1_" xmlns="http://www.w3.org/2000/svg" x="0" y="0" viewBox="0 0 115 115" style="enable-background:new 0 0 115 115" xml:space="preserve"><style>.st0{fill:#ffeead}.st1{fill:#c9b77d}.st2{fill:#99734a}.st3{fill:#ff6f69}.st4{fill:#96ceb4}.st7{fill:#71a58a}.st11{fill:#e05858}.st17{fill:#7c5c3c}</style><g id="shopping_cart_1_"><path class="st7" d="M31.058 101.123c-1.122-1.648.06-3.154.46-3.583l7.021-7.021-2.656-2.656-7.041 7.041c-1.861 1.92-3.392 6.013.02 9.424l.55.55h67.48v-3.756H31.058z"/><path class="st11" d="M100.28 102.899a8.635 8.635 0 0 0-15.494 0c-.586 1.186.284 2.58 1.607 2.58h12.281c1.322 0 2.192-1.394 1.606-2.58z"/><circle class="st17" cx="92.532" cy="106.731" r="6.051"/><circle class="st1" cx="92.532" cy="106.731" r="3.023"/><path class="st11" d="M53.959 102.899a8.635 8.635 0 0 0-15.494 0c-.586 1.186.284 2.58 1.607 2.58h12.281c1.322 0 2.192-1.394 1.606-2.58z"/><circle class="st17" cx="46.211" cy="106.731" r="6.051"/><circle class="st1" cx="46.211" cy="106.731" r="3.023"/><path class="st4" d="M24.995 101.266c-1.321-1.941.071-3.715.542-4.221l8.27-8.271-3.128-3.128-8.294 8.294c-2.192 2.261-3.995 7.083.024 11.102l.648.648h79.49v-4.425H24.995z"/><path class="st3" d="M110.011 103.357a10.172 10.172 0 0 0-9.126-5.676 10.17 10.17 0 0 0-9.126 5.676c-.691 1.398.334 3.04 1.893 3.04h14.466c1.558 0 2.583-1.642 1.893-3.04z"/><circle class="st2" cx="100.884" cy="107.872" r="7.128"/><circle class="st0" cx="100.884" cy="107.872" r="3.561"/><g><path class="st3" d="M48.497 103.357a10.172 10.172 0 0 0-9.126-5.676 10.17 10.17 0 0 0-9.126 5.676c-.691 1.398.334 3.04 1.893 3.04h14.466c1.559 0 2.584-1.642 1.893-3.04z"/><circle class="st2" cx="39.371" cy="107.872" r="7.128"/><circle class="st0" cx="39.371" cy="107.872" r="3.561"/></g><g><path class="st4" d="M26.717 37.924h-14.85a2.582 2.582 0 0 0-2.574 2.574 2.582 2.582 0 0 0 2.574 2.574h14.85a2.582 2.582 0 0 0 2.575-2.574 2.583 2.583 0 0 0-2.575-2.574z"/></g><g><path class="st7" d="m100.918 44.564-1.353 11.645H86.848l.45-12.054h-3.772l-.45 12.054H71.644V44.254h-3.772v11.955H54.605L53.47 44.461h-3.772l1.135 11.748H35.501l-3.015-11.606h-3.772L39.782 87.21h3.772l-3.519-13.545h12.483l1.308 13.545h3.772L56.29 73.665h11.581V87.21h3.772V73.665h10.779l-.504 13.545h3.772l.506-13.545h11.341L95.963 87.21h3.772l4.956-42.647h-3.773zM39.09 70.026l-2.644-10.178h14.738l.983 10.178H39.09zm28.782 0H55.939l-.983-10.178h12.916v10.178zm14.687 0H71.644V59.848h11.295l-.38 10.178zm15.401 0H86.331l.38-10.178h12.431L97.96 70.026z"/></g><g><path class="st4" d="m105.313 42.366-1.532 12.857H89.384l.51-13.308h-4.27l-.51 13.308h-12.94V42.024h-4.27v13.199H52.885L51.6 42.253h-4.27l1.285 12.971H31.258L27.846 42.41h-4.27l12.529 47.04h4.27l-3.983-14.954h14.131l1.481 14.954h4.27l-1.481-14.954h13.11V89.45h4.27V74.496h12.202l-.572 14.954h4.27l.573-14.954h12.839L99.703 89.45h4.27l5.61-47.084h-4.27zM35.322 70.478l-2.993-11.237h16.684l1.113 11.237H35.322zm32.582 0H54.395l-1.113-11.237h14.621v11.237zm16.626 0H72.174V59.241H84.96l-.43 11.237zm17.434 0H88.8l.43-11.237h14.072l-1.338 11.237z"/></g><g><path class="st7" d="M27.846 42.41h-4.271l2.752 10.331h4.27zM51.6 42.253h-4.27l1.039 10.488h4.27zM105.313 42.366l-1.236 10.375h3.278c.353 0 .688-.065 1.011-.156l1.218-10.219h-4.271zM67.904 42.024h4.27v10.717h-4.27zM85.624 41.915l-.415 10.826h4.27l.415-10.826z"/></g><g><path class="st3" d="M102.993 82.822H34.055a3.969 3.969 0 0 0-3.969 3.969v1.813a3.969 3.969 0 0 0 3.969 3.969h68.938a3.969 3.969 0 0 0 3.969-3.969v-1.813a3.969 3.969 0 0 0-3.969-3.969z"/></g><g><path class="st3" d="M107.354 37.539H24.09a3.73 3.73 0 0 0-3.729 3.729v4.784a3.73 3.73 0 0 0 3.729 3.729h83.265a3.73 3.73 0 0 0 3.729-3.729v-4.784a3.73 3.73 0 0 0-3.73-3.729z"/></g><g><circle class="st3" cx="9.292" cy="39.23" r="5.376"/></g><g><path class="st3" d="M74.68 8.591h-4.352V2.488A2.49 2.49 0 0 0 67.839 0h-5.121a2.488 2.488 0 0 0-2.488 2.488v6.103h-4.352c-1.875 0-3.077 1.996-2.198 3.653l9.401 17.737c.935 1.764 3.462 1.764 4.397 0l9.401-17.737c.877-1.657-.324-3.653-2.199-3.653z"/></g></g></svg>
                                </button>
                                <?php if($role == "admin"): ?>
                                    <form method="POST" action="deletePlat.php" style="display:inline;">
                                        <input type="hidden" name="id" value="<?= htmlspecialchars($plat['id']) ?>">
                                        <button class="deletplat">
                                            🗑️ remove this plat
                                    </button>
                                    </form>
                                <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</body>
<script>
/*======= add to cart ========*/
let cart = [];
const ADDcart = document.getElementById("cart");
const totalElement = document.createElement("div");
totalElement.className = "cart-total";
totalElement.textContent = "Total: 0 $";
ADDcart.appendChild(totalElement);
function updateTotal() {
    let total = cart.reduce((sum, item) => sum + parseFloat(item.price), 0);
    totalElement.textContent = `Total: ${total.toFixed(2)} $`;
}
document.querySelectorAll(".priceBuy").forEach(button => {
    button.addEventListener("click", () => {
        const img = button.dataset.img;
        const id = button.dataset.id;
        const name = button.dataset.name;
        const price = button.dataset.price;
        const item = { img, id, name, price };
        const exists = cart.find(i => i.id === id);
        if (!exists) {
            cart.push(item);
            const divCart = document.createElement("div");
            divCart.className = "cart-item";
            divCart.innerHTML = `
                <img src="${item.img}" alt="plat image">
                <p><strong>${item.name}</strong></p>
                <p>${item.price} $</p>
            `;
            ADDcart.insertBefore(divCart, totalElement); 
            updateTotal();
            alert(`${name} added to cart!`);
        } else {
            alert(`${name} is already in the cart!`);
        }
    });
});
/*====== log out =======*/
const profile = document.getElementById("profile")
const logout = document.getElementById("logout")
profile.addEventListener("click", () => {
    logout.classList.toggle("show")
})
/*====== search in database =======*/
    const search = document.getElementById("search")
    const searchResults = document.getElementById("searchResults")
    search.addEventListener("keyup",()=>{
        const input = search.value.toLowerCase()
        if(input ==="") {
            searchResults.innerHTML = ""
            return
        }
        fetch(`searchPlates.php?query=${encodeURIComponent(input)}`)
            .then(res => res.json())
            .then(plates =>{
                searchResults.innerHTML = ""
                plates.forEach(name => {
                    const div = document.createElement("div");
                    div.textContent = name;
                    searchResults.appendChild(div);
                })
            })
    })
/*========= menu bar ========== */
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
</script>
</html>
