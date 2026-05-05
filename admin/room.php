<?php
session_start();
require "../configue.php";
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
if (isset($_POST['add_room'])) {
    $stmt = $conn->prepare("
        INSERT INTO rooms (numero, type, prix, image, status)
        VALUES (?, ?, ?, ?, 'Disponible')
    ");
    $stmt->execute([
        $_POST['numero'],
        $_POST['type'],
        $_POST['prix'],
        $_POST['image']
    ]);
    header("Location: room.php");
    exit;
}
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("
        DELETE FROM rooms
        WHERE id = ?
    ");
    $stmt->execute([
        (int)$_GET['delete']
    ]);
    header("Location: room.php");
    exit;
}
if (isset($_POST['update_status'])) {
    $stmt = $conn->prepare("
        UPDATE rooms
        SET status = ?
        WHERE id = ?
    ");
    $stmt->execute([
        $_POST['status'],
        (int)$_POST['id']
    ]);
    header("Location: room.php");
    exit;
}
$stmt = $conn->query("
    SELECT * FROM rooms
");
$rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sky Hotel | Gestion Chambres</title>
    <link rel="icon" type="image/png" href="../photo/icon.png">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .form-container{
            background: var(--card-bg);
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 40px;
            border: 1px solid #333;
        }
        .form-container h2{
            font-size: 1.2rem;
            color: var(--primary);
            margin-bottom: 20px;
        }
        .form-grid{
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px,1fr));
            gap: 15px;
        }
        .form-group{
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        .form-group label{
            font-size: 0.8rem;
            color: var(--text-muted);
        }
        .form-group input,
        .form-group select{
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #333;
            background: #0a0a0a;
            color: white;
            outline: none;
        }
        .btn-add{
            background: linear-gradient(135deg,#c8a96a,#f5d08a);
            color: #111;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-add:hover{
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(200,169,106,0.4);
        }
        .table-wrapper{
            background: var(--card-bg);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        table{
            width: 100%;
            border-collapse: collapse;
        }
        th{
            text-align: left;
            color: var(--text-muted);
            font-size: 0.8rem;
            text-transform: uppercase;
            padding: 15px;
            border-bottom: 2px solid #333;
        }
        td{
            padding: 15px;
            border-bottom: 1px solid #2a2a2a;
            vertical-align: middle;
        }
        .room-img{
            width: 90px;
            height: 55px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #444;
        }
        .status-form{
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .status-select{
            background: #1a1a1a;
            color: white;
            border: 1px solid #c8a96a;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            outline: none;
            transition: 0.3s;
        }
        .status-select:hover{
            border-color: #f5d08a;
        }
        .btn-ok{
            background: linear-gradient(135deg,#c8a96a,#f5d08a);
            color: #111;
            border: none;
            padding: 8px 14px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-ok:hover{
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(200,169,106,0.4);
        }
        .btn-remove{
            background: linear-gradient(135deg,#ff4d4d,#cc0000);
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
            display: inline-block;
        }
        .btn-remove:hover{
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255,77,77,0.4);
        }
        /* =========================================
   FORCED RESPONSIVE DESIGN (MOBILE & TABLET)
   ========================================= */

@media screen and (max-width: 992px) {
    /* 1. N-forciw l-Body iwelli Column machi Row */
    body {
        display: flex !important;
        flex-direction: column !important;
        overflow-x: hidden !important;
    }

    /* 2. L-Sidebar yweli l-foq o yakhod l-3ard kaml */
    .sidebar {
        width: 100% !important;
        height: auto !important;
        min-height: auto !important;
        position: relative !important; /* Ila kanti dayr liha fixed, hadi ghat7yedha */
        display: flex !important;
        flex-direction: column !important;
        padding: 15px !important;
        border-right: none !important;
        border-bottom: 2px solid #333 !important;
    }

    /* L-Menu yweli Horizontal o yt-scrolla */
    .sidebar nav {
        display: flex !important;
        flex-direction: row !important;
        overflow-x: auto !important;
        white-space: nowrap !important;
        gap: 15px !important;
        padding-bottom: 10px !important;
    }

    .sidebar nav a {
        margin: 0 !important; /* N7iydo margin-top li dayr l-retour */
    }

    /* 3. L-Main Content yakhod l-Blassa li bqat */
    .main-content {
        width: 100% !important;
        margin-left: 0 !important; /* Ila knti dayr margin-left 3la 9bl sidebar */
        padding: 15px !important;
        box-sizing: border-box !important;
    }

    /* 4. L-Header o User Profile */
    .header-section {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 10px !important;
    }

    .user-profile {
        margin: 0 !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }

    /* 5. Les Stats Cards ytzahmo mzyan */
    .stats-grid {
        grid-template-columns: 1fr !important; /* Kol card tched ster bo7dha */
        gap: 15px !important;
    }

    /* 6. L-Tableau (Aham 7aja bach maykhserch l'ecran) */
    .table-container {
        width: 100% !important;
        padding: 15px !important;
        box-sizing: border-box !important;
        overflow-x: auto !important; /* Scroll horizontal l-tableau */
        -webkit-overflow-scrolling: touch !important;
    }

    table {
        min-width: 700px !important; /* L-tableau yb9a chaded l-forma dyalo o tscrollih b sbe3k */
    }
}
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header">
            <h2>Sky Admin</h2>
        </div>
        <nav>
            <a href="dashboard.php" class="nav-link">
                Tableau de bord
            </a>
            <a href="reservations.php" class="nav-link">
                Réservations
            </a>
            <a href="#" class="nav-link active">
                Chambres
            </a>
            <a href="client.php" class="nav-link">
                Bases Clients
            </a>
            <a href="parametre.php" class="nav-link">
                Paramètres
            </a>
            <a href="../index.php"
            class="nav-link"
            style="margin-top:50px;color:var(--primary);">
                Retour au site
            </a>
        </nav>
    </aside>
    <main class="main-content">
        <div class="header-section">
            <h1>Gestion du Parc Hôtelier</h1>
        </div>
        <section class="form-container">
            <h2>Ajouter une nouvelle chambre</h2>
            <form method="POST" class="form-grid">
                <div class="form-group">
                    <label>Numéro</label>
                    <input type="text"
                        name="numero"
                        placeholder="ex: 101"
                        required>
                </div>
                <div class="form-group">
                    <label>Type</label>
                    <select name="type" required>
                        <option>Chambre Simple</option>
                        <option>Chambre Double</option>
                        <option>Suite Luxe</option>
                        <option>Suite Sky</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Prix (DH)</label>
                    <input type="number"
                        name="prix"
                        placeholder="ex: 1200"
                        required>
                </div>
                <div class="form-group">
                    <label>Image (URL)</label>
                    <input type="text"
                        name="image"
                        placeholder="photo/room1.jpg"
                        required>
                </div>
                <button type="submit"
                        name="add_room"
                        class="btn-add">
                    Ajouter
                </button>
            </form>
        </section>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>N°</th>
                        <th>Catégorie</th>
                        <th>Prix / Nuit</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($rooms as $room): ?>
                    <tr>
                        <td>
                            <img src="<?= $room['image'] ?>"class="room-img">
                        </td>
                        <td>
                            <strong>
                                <?= $room['numero'] ?>
                            </strong>
                        </td>
                        <td>
                            <?= $room['type'] ?>
                        </td>
                        <td>
                            <?= $room['prix'] ?> DH
                        </td>
                        <td>
                            <form method="POST"class="status-form">
                                <input type="hidden" name="id"value="<?= $room['id'] ?>">
                                <select name="status" class="status-select">
                                    <option value="Disponible"<?= $room['status']=="Disponible" ? "selected" : "" ?>>Disponible</option>
                                    <option value="non Disponible"<?= $room['status']=="non Disponible" ? "selected" : "" ?>>non Disponible</option>
                                </select>
                                <button type="submit" name="update_status"class="btn-ok">OK</button>
                            </form>
                        </td>
                        <td>
                            <a href="room.php?delete=<?= $room['id'] ?>"onclick="return confirm('Supprimer cette room ?')"class="btn-remove">Retirer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>