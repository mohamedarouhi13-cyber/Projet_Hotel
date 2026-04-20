<?php
session_start();

require "configue.php";
$dateD = $_SESSION['dateD'] ?? null ;
$dateF = $_SESSION['dateF'] ?? null ;
if(!$dateD || !$dateF){
    header("Location:index.php");
    exit;
}
$sql = "SELECT * FROM rooms r WHERE status = 'disponible' 
 AND r.id NOT IN (
    SELECT room_id FROM reservations
    WHERE date_debut < :dateF
    AND date_fin > :dateD
)";

$stmt = $conn->prepare($sql);
$stmt->execute([
    ':dateF' => $dateF,
    ':dateD' => $dateD,
]);

$rooms = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sky Hotel | Luxury Stay</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #d4af37; 
            --dark: #1a1a1a;
            --white: #ffffff;
            --gray: #f4f4f4;
            --transition: all 0.3s ease-in-out;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--gray);
            color: var(--dark);
            line-height: 1.6;
        }

        /* --- HEADER & HERO --- */
        header {
            height: 80vh;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), 
                        url('https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80') center/cover no-repeat;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: var(--white);
            text-align: center;
        }

        header h1 {
            font-family: 'Cinzel', serif;
            font-size: clamp(3rem, 8vw, 5rem);
            letter-spacing: 5px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        header p {
            font-size: 1.2rem;
            font-weight: 300;
            letter-spacing: 2px;
        }

        /* --- SECTION ROOMS --- */
        .container {
            max-width: 1200px;
            margin: -50px auto 80px; /* Chevauchement sur le hero */
            padding: 0 20px;
        }

        .section-title {
            text-align: center;
            margin-bottom: 40px;
            font-family: 'Cinzel', serif;
            font-size: 2rem;
            color : white;
        }

        /* Grid System */
        .rooms-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        /* Room Card */
        .room-card {
            background: var(--white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
            transition: var(--transition);
        }

        .room-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }

        /* Image Zoom Effect */
        .room-image {
            width: 100%;
            height: 250px;
            overflow: hidden;
        }

        .room-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .room-card:hover .room-image img {
            transform: scale(1.1);
        }

        /* Card Content */
        .room-content {
            padding: 20px;
            text-align: center;
        }

        .room-content h3 {
            font-family: 'Cinzel', serif;
            margin-bottom: 10px;
            font-size: 1.4rem;
        }

        .price {
            color: var(--primary);
            font-weight: 600;
            font-size: 1.2rem;
            margin-bottom: 20px;
        }

        /* Button Style */
        .btn-book {
            display: inline-block;
            padding: 12px 30px;
            background-color: var(--dark);
            color: var(--white);
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9rem;
            border: 2px solid var(--dark);
            transition: var(--transition);
            cursor: pointer;
        }

        .btn-book:hover {
            background-color: transparent;
            color: var(--dark);
            border-color: var(--primary);
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: var(--white);
            text-align: center;
            padding: 40px 0;
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            header { height: 60vh; }
            .container { margin-top: 20px; }
        }
    </style>
</head>
<body>

    <header>
        <h1>Sky Hotel</h1>
        <p>L'excellence au-dessus des nuages</p>
    </header>

    <div class="container">
        <h2 class="section-title">Nos Chambres</h2>
        
        <div class="rooms-grid">
        
            <?php 
            if(!empty($rooms)):?>
                    <?php foreach($rooms as $room):?>
                    <div class="room-card">
                    <div class="room-image">
                        <img src="<?= $room['image']?>" alt="Suite Royale">
                    </div>
                    <div class="room-content">
                        <h3>Room <?= $room['numero'] ?> - <?= $room['type']?></h3>
                        <p class="price"><?= $room['prix'] ?> DH</p>
                        <a href="book.php?id=<?= $room['id'] ?>" class="btn-book">Book Now</a>
                    </div>
                </div>

                <?php endforeach ;?>
            <?php else : ?>
                <script> alert('Aucune chambre disponible pour cette periode') ;
                window.location.href = "index.php";</script>
            <?php endif ;?>
        </div>
    </div>
    <footer>
        <p>&copy; 2026 Sky Hotel - Tous droits réservés.</p>
    </footer>

</body>
</html>