<?php
session_start();
require "configue.php";

$dateD = $_SESSION['dateD'] ?? null;
$dateF = $_SESSION['dateF'] ?? null;

/* Redirection if dates not set */
if (!$dateD || !$dateF) {
    header("Location: index.php");
    exit;
}

/* Category filter */
$category = $_GET['category'] ?? '';

/* Base SQL */
$sql = "SELECT * FROM rooms r 
        WHERE r.status = 'disponible'
        AND r.id NOT IN (
            SELECT res.room_id 
            FROM reservations res
            WHERE (res.date_debut < :dateF
            AND res.date_fin > :dateD)
        )";

/* Add category filter if selected */
if ($category != '') {
    $sql .= " AND r.type = :category";
}

$stmt = $conn->prepare($sql);

/* Bind params */
$params = [
    ':dateF' => $dateF,
    ':dateD' => $dateD
];

if ($category != '') {
    $params[':category'] = $category;
}

$stmt->execute($params);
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
        body {
            margin: 0;
            font-family: Poppins;
            background: #111;
            color: white;
        }

        header {
            height: 60vh;
            background: url('https://images.unsplash.com/photo-1566073771259-6a8506099945') center/cover;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 50px;
            font-weight: bold;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 20px;
        }

        .search-box {
            margin: 20px 0;
        }

        .rooms-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .room-card {
            background: #222;
            border-radius: 10px;
            overflow: hidden;
        }

        .room-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .room-content {
            padding: 15px;
            text-align: center;
        }

        .price {
            color: gold;
            margin: 10px 0;
        }

        .btn-book {
            display: inline-block;
            padding: 10px 20px;
            background: gold;
            color: black;
            text-decoration: none;
            border-radius: 20px;
        }
    </style>
</head>

<body>

<header>
    Sky Hotel
</header>

<div class="container">

    <form method="GET" class="search-box">
        <select name="category">
            <option value="">All categories</option>
            <option value="standard">Standard</option>
            <option value="Deluxe">Deluxe</option>
            <option value="suite">Suite</option>
            <option value="suite sky">Suite Sky</option>
        </select>

        <button type="submit">Search</button>
    </form>

    <div class="rooms-grid">

        <?php if (!empty($rooms)): ?>
            <?php foreach ($rooms as $room): ?>
                <div class="room-card">
                    <img src="<?= $room['image'] ?>" alt="">
                    <div class="room-content">
                        <h3>Room <?= $room['numero'] ?> - <?= $room['type'] ?></h3>
                        <p class="price"><?= $room['prix'] ?> DH / nuit</p>
                        <a href="book.php?id=<?= $room['id'] ?>" class="btn-book">Book</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align:center;">Aucune chambre disponible</p>
        <?php endif; ?>

    </div>
</div>

</body>
</html>