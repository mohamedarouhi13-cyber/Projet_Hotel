<?php
session_start();

require "configue.php";

if(
    !isset($_SESSION['validated']) ||
    empty($_SESSION['dateD']) ||
    empty($_SESSION['dateF'])
){
    header("Location: index.php");
    exit();
}

if(time() - $_SESSION['time'] > 300){
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}

$dateD = $_SESSION['dateD'] ?? null ;
$dateF = $_SESSION['dateF'] ?? null ;

if(!isset($dateD) || !isset($dateF)){
    header("Location:index.php");
    exit;
}

$category = $_GET['category'] ?? '';

$sql = "SELECT * FROM rooms r WHERE status = 'disponible' 
    AND r.id NOT IN (
    SELECT room_id FROM reservations
    WHERE date_debut < :dateF
    AND date_fin > :dateD
    )";

if ($category != '') {
    $sql .= " AND r.type = :category";
}

$stmt = $conn->prepare($sql);

$params = [
    ':dateF' => $dateF,
    ':dateD' => $dateD,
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
    <link rel="icon" href="photo/icon.png">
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
        background-color: black;
        color: var(--dark);
        line-height: 1.6;
        overflow-x: hidden;  
    }

 
    header {
        min-height: 60vh;
        height: 80vh;
        background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), 
                    url('photo/sky2.png') center/cover no-repeat;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: var(--white);
        text-align: center;
        padding: 20px;
    }

    header h1 {
        font-family: 'Cinzel', serif;
        font-size: clamp(2.5rem, 8vw, 5rem); /* S'adapte à la taille de l'écran */
        letter-spacing: 5px;
        margin-bottom: 10px;
        text-transform: uppercase;
    }

    header p {
        font-size: clamp(0.9rem, 2vw, 1.2rem);
        font-weight: 300;
        letter-spacing: 2px;
    }

    .logo {
        position: absolute;
        top: 30px;
        left: 20px;
        width: 120px;
        transition: var(--transition);
    }

   
    .container {
        max-width: 1200px;
        margin: -50px auto 80px; 
        padding: 0 20px;
    }

    .filter-container {
        background: white;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 30px;
        display: flex;
        justify-content: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }

    .filter-form {
        display: flex;
        gap: 15px;
        align-items: center;
        flex-wrap: wrap;  
        justify-content: center;
    }

    .filter-form select {
        padding: 10px 20px;
        border-radius: 5px;
        border: 1px solid #ddd;
        outline: none;
        font-family: 'Poppins';
        min-width: 200px;
    }

    .btn-filter {
        padding: 10px 25px;
        background: var(--dark);
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: var(--transition);
        font-weight: 600;
    }

    .btn-filter:hover {
        background: var(--primary);
    }   

     
    .section-title {
        text-align: center;
        margin-bottom: 40px;
        font-family: 'Cinzel', serif;
        font-size: clamp(1.5rem, 5vw, 2rem);
        color : white;
    }

    .rooms-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); 
        gap: 30px;
    }

    .room-card {
        background: var(--dark);
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 20px rgba(0,0,0,0.08);
        transition: var(--transition);
        width: 100%;
    }

    .room-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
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
        transition: var(--transition);
    }

    .room-content {
        padding: 20px;
        text-align: center;
        color:var(--white)
    }

    .room-content h3 {
        font-family: 'Cinzel', serif;
        margin-bottom: 10px;
        font-size: 1.2rem;
    }

    .price {
        color: var(--primary);
        font-weight: 600;
        font-size: 1.2rem;
        margin-bottom: 20px;
    }

    .btn-book {
        display: inline-block;
        padding: 12px 30px;
        background-color: #CFA44A;
        color: var(--dark);
        text-decoration: none;
        border-radius: 50px;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
        border: 2px solid var(--dark);
        transition: var(--transition);
    }

    .btn-book:hover {
        background-color: transparent;
        color: var(--white);
        border-color: var(--primary);
    }
 
    footer {
        background: var(--dark);
        color: var(--white);
        text-align: center;
        padding: 40px 20px;
        font-size: 0.9rem;
        border-top: 1px solid #333;
    }
 
    @media (max-width: 768px) {
        header { height: 60vh; }
        
        .logo {
            position: relative !important;
            top: 0 !important;
            left: 0 !important;
            margin: 0 auto 20px !important;
            display: block;
            width: 100px !important;
        }

        .container { 
            margin-top: 20px; 
            padding: 0 15px;
        }

        .filter-form { 
            flex-direction: column; 
            width: 100%; 
        }

        .filter-form select, .btn-filter {
            width: 100% !important; 
        }

        .rooms-grid {
            gap: 20px;
        }
    }

    @media (max-width: 320px) {
        header h1 { font-size: 2rem; }
        .section-title { font-size: 1.4rem; }
        .room-image { height: 200px; }
        .room-content { padding: 15px; }
    }
</style>
</head>
<body>

    <header>
        <img src="photo/icon.png" alt="Sky Hotel Logo" class="logo" width="120">
        <h1>Sky Hotel</h1>
        <p>L'excellence au-dessus des nuages</p>
    </header>

    <div class="container">
        
        <div class="filter-container">
            <form method="GET" class="filter-form">
                <select name="category">
                    <option value="">Toutes les catégories</option>
                    <option value="standard" <?= $category == 'standard' ? 'selected' : '' ?>>Standard</option>
                    <option value="Deluxe" <?= $category == 'Deluxe' ? 'selected' : '' ?>>Deluxe</option>
                    <option value="suite" <?= $category == 'suite' ? 'selected' : '' ?>>Suite</option>
                    <option value="suite sky" <?= $category == 'suite sky' ? 'selected' : '' ?>>Suite Sky</option>
                </select>
                <button type="submit" class="btn-filter">Filtrer</button>
            </form>
        </div>
        <h2 class="section-title">Nos Chambres</h2>
        
        <div class="rooms-grid">
        
            <?php 
            if(!empty($rooms)):?>
                    <?php foreach($rooms as $room):?>
                    <div class="room-card">
                    <div class="room-image">
                        <img src="<?= $room['image']?>" alt="Room Image">
                    </div>
                    <div class="room-content">
                        <h3>Room <?= $room['numero'] ?> - <?= $room['type']?></h3>
                        <p class="price"><?= number_format($room['prix'], 2) ?> DH</p>
                        <a href="book.php?id=<?= $room['id'] ?>" class="btn-book">Book Now</a>
                    </div>
                </div>
                <?php endforeach ;?>
            <?php else : ?>
                <div style="grid-column: 1/-1; text-align: center; color: white; padding: 40px;">
                    <p>Aucune chambre disponible dans cette catégorie pour cette période.</p>
                    <a href="affichage.php" style="color: var(--primary);">Voir toutes les catégories</a>
                </div>
            <?php endif ;?>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Sky Hotel - Tous droits réservés.</p>
    </footer>

</body>
</html>