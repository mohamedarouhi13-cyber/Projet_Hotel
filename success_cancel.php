<?php

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Annulation - Sky Hotel</title>
    <link rel="icon" type="image/png" href="photo/icon.png">

    <style>
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                url('photo/sky3.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .cancel-card {
            padding: 50px;
            border-radius: 20px;
            border: 3px solid #ffffff; 
            box-shadow: 0 25px 50px rgba(0,0,0,0.6);
            width: 100%;
            max-width: 550px;
            color: white;
            text-align: center;
            backdrop-filter: blur(10px);
        }

        .brand-name {
            font-family: 'Georgia', serif;
            font-size: 4rem;
            font-weight: bold;
            letter-spacing: 10px; 
            margin: 0 0 15px 0;
            text-transform: uppercase;
            color: #ffffff;
            text-shadow: 4px 4px 10px rgba(0,0,0,0.5);
        }

        h2 {
            font-weight: bold;
            font-size: 1.8rem;
            margin-bottom: 5px;
            letter-spacing: 1px;
            color: #ffffff;
        }

        p {
            font-weight:900;
            font-size: 0.95rem;
            margin-bottom: 35px;
            color: #ffffff;
        }

        .home-link {
            display: inline-block;
            padding: 12px 30px;
            background-color: #d4af37;
            color: #1a1a1a;
            text-decoration: none;
            font-weight: bold;
            border-radius: 5px;
            transition: background-color 0.3s ease-in-out;
        }
        .home-link:hover {
            background-color: #b38f24;
        }
                .logo{
            position: absolute;
            top: 30px;
            left: 20px;
            width: 120px;
        }
        @media (max-width: 600px) {
        .logo {
            position: static; 
            margin: 20px auto;
            display: block;
    }
}
    /* Empêche le scroll horizontal et rend les images flexibles */
body {
    overflow-x: hidden;
}

img {
    max-width: 100%;
    height: auto;
}

/* Fix pour le logo qui cache le texte sur mobile */
@media (max-width: 768px) {
    .logo {
        position: relative !important; /* Il n'est plus au-dessus du texte */
        top: 0 !important;
        left: 0 !important;
        margin: 20px auto !important;
        display: block;
        width: 100px !important;
    }
}
    </style>
</head>
<body>
     <img src="photo/icon.png" class="logo">
    <div class="cancel-card">
        <h1 class="brand-name">Sky Hotel</h1>
        <h2>Réservation Annulée</h2>
        <p>Votre réservation a été annulée avec succès. Nous espérons vous revoir bientôt !</p>
        <a href="index.php" class="home-link">Retour à l'accueil</a>
    </div>
</body>
</html>








































