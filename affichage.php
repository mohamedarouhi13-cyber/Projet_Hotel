<?php
session_start();

require "configue.php";

$dateD = $_SESSION['dateD'] ?? null;
$dateF = $_SESSION['dateF'] ?? null;

$category = $_GET['category']?? '';
if($category == ''){
        
    $sql = "SELECT * FROM rooms r 
            WHERE r.status = 'disponible'
            AND r.id NOT IN (
                SELECT res.room_id 
                FROM reservations res
                WHERE (res.date_debut < :dateF
                AND res.date_fin > :dateD)
            )";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':dateF' => $dateF,
        ':dateD' => $dateD,
    ]);

    $rooms = $stmt->fetchAll();
}

else{
    
$sql = "SELECT * FROM rooms r 
        WHERE r.status = 'disponible' AND type = :category
        AND r.id NOT IN (
            SELECT res.room_id 
            FROM reservations res
            WHERE (res.date_debut < :dateF
            AND res.date_fin > :dateD)
        )";

$stmt = $conn->prepare($sql);
$stmt->execute([
    ':dateF' => $dateF,
    ':dateD' => $dateD,
    ':category' => $category
]);

$rooms = $stmt->fetchAll();
}
if (!$dateD || !$dateF) {
    header("Location:index.php");
    exit;
}


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sky Hotel | Luxury Stay</title>

    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="photo/icon.png">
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
    background: 
        linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
        url('photo/sky2.png') center/cover no-repeat fixed;
}

        header {
            height: 60vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: var(--white);
            text-align: center;
        }
        .logo{
            position: absolute;
            top: 30px;
            left: 20px;
            width: 120px;
        }

        header h1 {
            font-family: 'Cinzel', serif;
            font-size: clamp(3rem, 8vw, 5rem);
            letter-spacing: 5px;
        }

        .container {
            max-width: 1200px;
            margin: -50px auto 80px;
            padding: 0 20px;
        }

        .section-title {
            text-align: center;
            margin-bottom: 40px;
            font-family: 'Cinzel', serif;
            font-size: 2rem;
            color: white;
        }
        .search-box{
            display:flex;
            gap:10px;
            margin-bottom:20px;
        }

        .search-box select,
        .search-box button{
            padding:10px;
            border-radius:8px;
            border:1px solid linear-gradient(135deg, #4b2e1f, #8b5e3c, #c19a6b);
            transition:0.3s;
        }

        .search-box button{
            background-color:brown;
            color:white;
            border:none;
            cursor:pointer;
        }


        .search-box button:hover{
            background: linear-gradient(135deg, #4b2e1f, #8b5e3c, #c19a6b);
            transform: translateY(-2px);
            box-shadow:0 5px 15px rgba(0,0,0,0.3);
        }

        .rooms-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .room-card {
            background: var(--white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
            transition: var(--transition);
            max-width: 450px;
            margin: auto;
        }

        .room-card:hover {
            transform: translateY(-10px);
        }

        .room-image {
            width: 100%;
            height: 250px;
            overflow: hidden;
        }

        .room-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .room-content {
            padding: 20px;
            text-align: center;
        }

        .price {
            color: var(--primary);
            font-weight: 600;
        }

        .btn-book {
            display: inline-block;
            padding: 12px 30px;
            background: var(--dark);
            color: var(--white);
            text-decoration: none;
            border-radius: 50px;
            border: 1px solid transparent;
            transition: 0.3s ease;
        }

        .btn-book:hover {
            color: var(--primary);
            background: var(--white);
            border: 1px solid var(--primary);
        }

        footer {
            background: var(--dark);
            color: white;
            text-align: center;
            padding: 40px 0;
        }
    </style>
</head>

<body>

<header>
<img src="photo/icon.png" alt="Sky Hotel Logo" class="logo" width="120">
    
</header>

<div class="container">
    <h2 class="section-title">Nos Chambres</h2>

    <form action="" method="GET" class="search-box">

        <select name="category" class="option">
            <option value="">All categories</option>
            <option value="standard">Standard</option>
            <option value="Deluxe">Deluxe</option>
            <option value="suite">suite</option>
            <option value="suite sky">suite sky</option>
        </select>

        <button type="submit">Search</button>

    </form>

    <div class="rooms-grid">

        <?php if (!empty($rooms)) : ?>

            <?php foreach ($rooms as $room): ?>
                <div class="room-card">
                    <div class="room-image">
                        <img src="<?= $room['image'] ?>" alt="">
                    </div>

                    <div class="room-content">
                        <h3>Room <?= $room['numero'] ?> - <?= $room['type'] ?></h3>
                        <p class="price"><?= $room['prix'] ?> DH / Nuit</p>
                        <a href="book.php?id=<?= $room['id'] ?>" class="btn-book">Book Now</a>
                    </div>
                </div>
            <?php endforeach; ?>

        <?php else : ?>
            <script>
                alert('Aucune chambre disponible pour cette période');
                window.location.href = "index.php";
            </script>
        <?php endif; ?>

    </div>
</div>

<footer>
    <p>&copy; 2026 Sky Hotel - Tous droits réservés.</p>
</footer>

</body>
</html>