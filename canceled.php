<?php
session_start();
require "configue.php";

// if($_SERVER['REQUEST_METHOD']=='POST'){
//     $email = $_POST['email'];
//     $nom = $_POST['nom'];
//     $tel = $_POST['tel'];
    
//     $sql = ("SELECT * FROM clients WHERE email = :email AND nom = :nom AND tel = :tel");
//     $stmt = $conn->prepare($sql);
//     $stmt->execute([
//         ':email' => $email,
//         ':nom' => $nom,
//         ':tel' => $tel
//     ]);
//     $client = $stmt->fetch();
//     $id_client = $client['id'];
//     $sql = ("SELECT * FROM reservations WHERE client_id = :id ");
//     $stmt = $conn->prepare($sql);
//     $stmt->execute([
//         ':id' => $client_id
//     ]);
//     $reservation = $stmt->fetchAll();
//     $room_id = $reservation['room_id'];
    
//     if (!$email && !$nom && !$tel){
 //    
           


//         header("location : index.php");
//         exit();
//     }
//     $sql = ("SELECT * FROM rooms WHERE id = :id");
//     $stmt = $conn->prepare($sql);
//     $stmt->execute([
//         ':id' => $room_id
//     ]);
//     $room = $stmt->fetchAll();

// }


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
            --bg-overlay: rgba(0, 0, 0, 0.75);
            --primary: #ff3b3b;
            --text: #ffffff;
            --radius: 12px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            min-height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;

            background: url('photo/sky2.png') center/cover no-repeat;
            color: var(--text);
        }

        .container {
            width: 100%;
            max-width: 400px;
            background: var(--bg-overlay);
            padding: 30px;
            border-radius: 40px;
            backdrop-filter: blur(5px);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 22px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 30px;
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border: none;
            border-radius: 30px;
            background: var(--primary);
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .logo{
            position: absolute;
            top: 30px;
            left: 20px;
            width: 120px;
        }


        button:hover {
            background: darkred;
        }

        @media (max-width: 480px) {
            .container {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
 <img src="photo/icon.png" class="logo">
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



</body>
</html>