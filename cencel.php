<?php
session_start();
require "configue.php";

 
if (isset($_GET['delete_id']) && isset($_SESSION['current_client_id'])) {
    $id = $_GET['delete_id'];
    $client_id = $_SESSION['current_client_id'];  
 
    $sql = "DELETE FROM reservations WHERE id = :id AND client_id = :c_id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':id' => $id,
        ':c_id' => $client_id
    ]);

    echo "<script>alert('Réservation supprimée');window.location='index.php';</script>";
    exit();
}
 
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && !isset($_GET['delete_id'])) {
    header("Location: index.php");
    exit();
}
 
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $nom   = trim($_POST['nom']);
    $tel   = trim($_POST['tel']);

    $sql = "SELECT * FROM clients WHERE email = :email AND nom = :nom AND telephone = :tel";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':email' => $email, ':nom' => $nom, ':tel' => $tel]);
    $client = $stmt->fetch();

    if (!$client) {
        echo "<script>alert('Client non trouvé');window.location='index.php';</script>";
        exit();
    }
 
    $_SESSION['current_client_id'] = $client['id'];

    $sql = "SELECT reservations.*, rooms.image AS room_image, rooms.prix AS room_prix
            FROM reservations
            JOIN rooms ON reservations.room_id = rooms.id
            WHERE reservations.client_id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':id' => $client['id']]);
    $reservation = $stmt->fetchAll();

    if (!$reservation) {
        echo "<script>alert('Aucune réservation trouvée');window.location='index.php';</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Annulation</title>
    <link rel="icon" type="image/png" href="photo/icon.png">
<style>
/* --- Variables o l-Alwan --- */
:root {
    --bg-overlay: rgba(0, 0, 0, 0.9);
    --primary: #ff3b3b;
    --text: #ffffff;
    --accent: #ff9800;
}

/* --- Tashi7at l-Asas --- */
* { 
    box-sizing: border-box; 
}

body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    min-height: 100vh;
    display: flex;
    flex-direction: column; /*[cite: 7] */
    align-items: center;
    background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                url('photo/sky2.png') center/cover no-repeat fixed;
    color: var(--text);
    overflow-x: hidden;
}

/* --- Header o Logo --- */
.logo {
    width: 100px;
    margin: 20px auto;
    display: block; /*[cite: 7] */
}

/* --- Container dial l-Jadwal --- */
.container {
    width: 95%; /*[cite: 7] */
    max-width: 1000px; /* Bach tkon was3a f PC[cite: 7] */
    background: var(--bg-overlay);
    padding: 25px;
    border-radius: 20px;
    backdrop-filter: blur(10px); /* Effet Glassmorphism[cite: 7] */
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    margin-bottom: 40px;
}

h1 { font-size: 1.4rem; color: var(--accent); text-align: center; }
h2 { font-size: 1.1rem; text-align: center; opacity: 0.8; margin-bottom: 20px; }

/* --- Style dial l-Table --- */
table {
    width: 100%; /*[cite: 7] */
    border-collapse: collapse;
    margin-top: 10px;
}

th {
    background: var(--primary); /*[cite: 7] */
    padding: 15px;
    text-align: center;
    font-size: 14px;
    text-transform: uppercase;
}

td {
    padding: 15px;
    text-align: center;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    vertical-align: middle;
}

td img {
    width: 90px;
    height: 65px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid rgba(255,255,255,0.2);
}

/* --- Bouton dial Annulation --- */
.btn-cancel {
    background: var(--primary);
    color: white;
    padding: 10px 20px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: bold;
    display: inline-block;
    transition: 0.3s; /*[cite: 7] */
}

.btn-cancel:hover {
    background: #b30000;
    transform: scale(1.05);
}

/* --- Footer Identique --- */
footer {
    background: #1a1a1a; /* Lon ghame9 b7al book.php[cite: 7] */
    color: white;  
    text-align: center;  
    padding: 30px 0;  
    font-size: 0.9rem;  
    width: 100%;  
    margin-top: auto; /* Dima l-teht[cite: 7] */
}

/* --- Responsive Design (Mobile) --- */
@media (max-width: 700px) {
    table thead { display: none; } /* Khbi l-header f mobile[cite: 7] */

    table, tbody, tr, td {
        display: block;
        width: 100%;
    }

    tr {
        margin-bottom: 20px;
        border: 1px solid rgba(255,255,255,0.2);
        border-radius: 15px;
        background: rgba(255,255,255,0.05);
        padding: 10px;
    }

    td {
        text-align: right; 
        padding-left: 50%;
        position: relative;
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }

    td::before {
        content: attr(data-label); /* Zid l-label mn data-label attribute[cite: 7] */
        position: absolute;
        left: 15px;
        width: 45%;
        text-align: left;
        font-weight: bold;
        color: var(--accent);
    }

    td:last-child { border-bottom: none; text-align: center; padding-left: 15px; }
    
    td img { width: 120px; height: 80px; }
    
    .btn-cancel { width: 100%; }
}

@media (max-width: 400px) {
    h1 { font-size: 1.2rem; }
    td { font-size: 0.85rem; }
}
</style>
</head>
<body><header>
    <img src="photo/icon.png" class="logo">
</header>

<div class="container">
    <h1>Bonjour, <?= htmlspecialchars($client['nom']) ?></h1>
    <h2>Mes Réservations</h2>

    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Prix</th>
                <th>Date Début</th>
                <th>Date Fin</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($reservation)): ?>
            <?php foreach ($reservation as $res): ?>
                <tr>
                    <td data-label="Image">
                        <img src="<?= $res['room_image'] ?>" alt="Room">
                    </td>
                    <td data-label="Prix" style="color: var(--accent); font-weight: bold;">
                        <?= $res['room_prix'] ?> DH
                    </td>
                    <td data-label="Date Début"><?= $res['date_debut'] ?></td>
                    <td data-label="Date Fin"><?= $res['date_fin'] ?></td>
                    <td data-label="Action">
                        <a href="?delete_id=<?= $res['id'] ?>" 
                           class="btn-cancel"
                           onclick="return confirm('Supprimer cette réservation ?')">
                            Annuler
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5">Aucune réservation.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
    <footer>
        <p>&copy; 2026 Sky Hotel - Tous droits réservés.</p>
    </footer>
</body>
</html>
