<?php
session_start();
require "configue.php";


if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];

    $sql = "DELETE FROM reservations WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':id' => $id]);

    echo "<script>alert('Réservation supprimée');window.location='index.php';</script>";
    exit();
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = trim($_POST['email']);
    $nom   = trim($_POST['nom']);
    $tel   = trim($_POST['tel']);

    // client
    $sql = "SELECT * FROM clients 
            WHERE email = :email AND nom = :nom AND telephone = :tel";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':email' => $email,
        ':nom'   => $nom,
        ':tel'   => $tel
    ]);

    $client = $stmt->fetch();

    if (!$client) {
        echo "<script>alert('Client non trouvé');window.location='index.php';</script>";
        exit();
    }

    // reservations + rooms
    $sql = "SELECT reservations.*, 
                   rooms.image AS room_image, 
                   rooms.prix AS room_prix
            FROM reservations
            JOIN rooms ON reservations.room_id = rooms.id
            WHERE reservations.client_id = :id";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':id' => $client['id']
    ]);

    $reservation = $stmt->fetchAll();

    if (!$reservation) {
        echo "<script>alert('Aucune réservation');window.location='index.php';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Annulation</title>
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

.table-container {
    max-width: 900px;
    border-radius: 20px;
}

h2 {
    text-align: center;
    margin-bottom: 20px;
}


table {
    width: 100%;
    border-collapse: collapse;
    overflow: hidden;
    border-radius: 15px;
}


th {
    background: var(--primary);
    padding: 12px;
    font-size: 14px;
}


td {
    text-align: center;
    padding: 10px;
    background: rgba(255,255,255,0.05);
}


tr:hover td {
    background: rgba(255,255,255,0.1);
}


td img {
    width: 100px;
    height: 70px;
    object-fit: cover;
    border-radius: 10px;
}


.btn-delete {
    display: inline-block;
    padding: 8px 12px;
    background: var(--primary);
    color: white;
    border-radius: 20px;
    text-decoration: none;
    font-size: 13px;
    transition: 0.3s;
}

.btn-delete:hover {
    background: darkred;
}


@media (max-width: 768px) {
    table {
        font-size: 12px;
    }

    td img {
        width: 70px;
        height: 50px;
    }
}

.logo{
position: absolute;
top: 30px;
left: 20px;
width: 120px;
}
    </style>
</head>
<body>
<img src="photo/icon.png" class="logo">
<br><br>
<div class="container table-container">
    <h1>bonjour <?= $client['nom'] ?></h1>
<h2>Mes Réservations</h2>

<table border="1">
    <tr>
        <th>Image</th>
        <th>Prix</th>
        <th>Date Début</th>
        <th>Date Fin</th>
        <th>Action</th>
    </tr>

<?php if (!empty($reservation)): ?>
    <?php foreach ($reservation as $res): ?>
        <tr>
            <td>
                <img src="<?= $res['room_image'] ?>" width="100">
            </td>
            <td><?= $res['room_prix'] ?> DH</td>
            <td><?= $res['date_debut'] ?></td>
            <td><?= $res['date_fin'] ?></td>
            <td>
                <a href="?delete_id=<?= $res['id'] ?>" 
                   onclick="return confirm('Supprimer cette réservation ?')">
                    Annuler
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
<?php endif; ?>

</table>
</div>
</body>
</html>
