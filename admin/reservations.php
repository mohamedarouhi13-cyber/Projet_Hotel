
<?php
session_start();
require "../configue.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

/* TEST IMPORTANT */
if (!isset($conn)) {
    die("CONNECTION ERROR: configue.php not loaded correctly");
}

/* FILTER */
$filter = $_GET['filter'] ?? 'toutes';

$where = "";

if ($filter == "aujourdhui") {
    $where = "WHERE DATE(r.date_debut) = CURDATE()";
} elseif ($filter == "passe") {
    $where = "WHERE r.date_fin < CURDATE()";
}

/* QUERY */
$sql = "SELECT r.id, c.nom, ch.numero,
               r.date_debut, r.date_fin
        FROM reservations r
        LEFT JOIN clients c ON r.client_id = c.id
        LEFT JOIN rooms ch ON r.room_id = ch.id
        $where
        ORDER BY r.date_debut ASC";

// delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $del = $conn->prepare("DELETE FROM reservations WHERE id = ?");
    $del->execute([$id]);

    header("Location: reservations.php");
    exit();
}


$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("SQL PREPARE ERROR");
}

$stmt->execute();
$result = $stmt->fetchAll();
?>


<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sky Hotel | Gestion Réservations</title>
<link rel="icon" type="image/png" href="../photo/icon.png">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">


    <style>
        .filter-tabs {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
        }

        .tab {
            padding: 10px 20px;
            background: var(--card-bg);
            border: 1px solid #333;
            border-radius: 30px;
            color: var(--text-muted);
            cursor: pointer;
            transition: 0.3s;
            font-size: 0.9rem;
            text-decoration: none;
            display: inline-block;
        }

        .tab.active {
            background: var(--primary);
            color: #000;
            border-color: var(--primary);
        }

        .table-wrapper {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            color: white;
            font-size: 1rem;
            
            text-transform: uppercase;
            padding: 15px;
            border-bottom: 2px solid #333;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #2a2a2a;
            font-size: 0.9rem;
        }
        .btn {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 0.85rem;
    text-decoration: none;
    border: 1px solid transparent;
    transition: 0.3s;
    white-space: nowrap;
}

/* DELETE BUTTON */
.delete {
    color: #ff4d4d;
    border: 1px solid #ff4d4d;
    background: transparent;
}

.delete:hover {
    background: #ff4d4d;
    color: #000;
    box-shadow: 0 0 10px rgba(255, 77, 77, 0.4);
}

/* UPDATE BUTTON */
.update {
    color: #f5c542;
    border: 1px solid #f5c542;
    background: transparent;
}

.update:hover {
    background: #f5c542;
    color: #000;
    box-shadow: 0 0 10px rgba(245, 197, 66, 0.4);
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

<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-header">
        <h2>Sky Admin</h2>
    </div>
    <nav>
        <a href="dashboard.php" class="nav-link">Tableau de bord</a>
        <a href="#" class="nav-link active">Réservations</a>
        <a href="room.php" class="nav-link">Chambres</a>
        <a href="client.php" class="nav-link">Bases Clients</a>
        <a href="parametre.php" class="nav-link">Paramètres</a>
        <a href="../index.php" class="nav-link" style="margin-top:50px;color:var(--primary);">Retour au site</a>
    </nav>
</aside>

<!-- Main -->
<main class="main-content">

    <div class="header-section">
        <h1>Registre des Réservations</h1>
    </div>

    <!-- FILTERS -->
    <div class="filter-tabs">
        <a href="?filter=toutes" class="tab <?= ($filter=='toutes')?'active':'' ?>">Toutes</a>
        <a href="?filter=aujourdhui" class="tab <?= ($filter=='aujourdhui')?'active':'' ?>">Aujourd'hui</a>
        <a href="?filter=passe" class="tab <?= ($filter=='passe')?'active':'' ?>">Déjà passé</a>
    </div>

    <!-- TABLE -->
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Room</th>
                    <th>Date début</th>
                    <th>Date fin</th>
                    <th>Delete</th>
                    <th>Update</th>

                </tr>
            </thead>

<tbody>
<?php if (count($result) > 0): ?>
    <?php foreach ($result as $row): ?>
        <tr>
            <td><?= $row['nom']; ?></td>
            <td><?= $row['numero']; ?></td>
            <td><?= $row['date_debut']; ?></td>
            <td><?= $row['date_fin']; ?></td>
            <td>
                <a class="btn delete" href="?delete=<?= $row['id']; ?>"
                   onclick="return confirm('Tu veux vraiment supprimer ?')">
                    Supprimer
                </a>
            </td>

            <td>
                <a class="btn update" href="edit_reservation.php?id=<?= $row['id']; ?>">
                    Modifier
                </a>
            </td>



        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="4">Aucune réservation</td>
    </tr>
<?php endif; ?>
</tbody>

        </table>
    </div>

</main>

</body>
</html>