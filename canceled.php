<?php
session_start();
require "configue.php";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Annuler une Réservation</title>
    <link rel="icon" type="image/png" href="photo/icon.png">

<style>
    :root {
        --bg-overlay: rgba(0, 0, 0, 0.8);
        --primary: #ff3b3b;
        --text: #ffffff;
        --radius: 30px; /* Mo7id l-input o l-bouton */
    }

    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Arial, sans-serif;
        min-height: 100vh;
        
        /* Tashi7 l-flexbox bach l-header o footer ykono m9adin */
        display: flex;
        flex-direction: column; 
        justify-content: center;
        align-items: center;

        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                    url('photo/sky2.png') center/cover no-repeat fixed;
        color: var(--text);
    }

    /* Logo Positioning */
    .logo {
        position: absolute;
        top: 20px;
        left: 20px;
        width: 120px;
        z-index: 10;
    }

    .container {
        width: 90%;
        max-width: 400px;
        background: var(--bg-overlay);
        padding: 40px 30px;
        border-radius: 20px;
        backdrop-filter: blur(10px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.5);
        margin: 40px 20px; /* Space l-header o l-footer */
    }

    h1 {
        text-align: center;
        margin-bottom: 25px;
        font-size: 24px;
        color: var(--primary);
    }

    .form-group {
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: bold;
    }

    input {
        width: 100%;
        padding: 14px;
        border: 1px solid rgba(255,255,255,0.2);
        border-radius: var(--radius);
        outline: none;
        background: rgba(255,255,255,0.9);
        color: #333;
        font-size: 16px;
    }

    button {
        width: 100%;
        padding: 14px;
        margin-top: 10px;
        border: none;
        border-radius: var(--radius);
        background: var(--primary);
        color: white;
        font-weight: bold;
        font-size: 16px;
        cursor: pointer;
        transition: transform 0.2s, background 0.3s;
    }

    button:hover {
        background: #d32f2f;
        transform: translateY(-2px);
    }

    footer {
        width: 100%;
        text-align: center;
        padding: 20px;
        font-size: 14px;
        background: rgba(0,0,0,0.3);
        margin-top: auto; /* Kif3 l-footer l-teht gha3 */
    }

    /* Tashi7 Responsive f wahed l-makan */
    @media (max-width: 768px) {
        .logo {
            position: relative;
            top: 20px;
            left: 0;
            margin: 0 auto 20px auto;
            display: block;
        }

        body {
            justify-content: flex-start; /* Bach n-scrolliw f telfon */
        }

        .container {
            margin-top: 40px;
            padding: 25px;
        }
    }
</style>
</head>

<body>
<header>
 <img src="photo/icon.png" class="logo">
<header>
<main class="container">
    <h1>Annuler une Réservation</h1>

    <form action="cencel.php" method="POST">

        <div class="form-group">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" placeholder="john doe" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="john@gmail.com" required>
        </div>
        
        <div class="form-group">
            <label for="tel">Tel</label>
            <input type="tel" id="tel" name="tel" placeholder="0789466754" required>
        </div>
        <button type="submit">Voir les réservations</button>

    </form>

</main>
    <footer>
        <p>&copy; 2026 Sky Hotel - Tous droits réservés.</p>
    </footer>


</body>
</html>