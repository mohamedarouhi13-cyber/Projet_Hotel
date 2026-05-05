<?php
session_start();
require "../configue.php"; 

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$res = null;
$client_nom = "";
$room_num = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $sql = "SELECT r.*, c.nom as client_nom, rm.numero as room_num 
            FROM reservations r
            JOIN clients c ON r.client_id = c.id
            JOIN rooms rm ON r.room_id = rm.id
            WHERE r.id = :id";
            
    $stmt = $conn->prepare($sql);
    $stmt->execute([':id' => $id]); 
    $res = $stmt->fetch();

    if (!$res) {
        header("Location: dashboard.php");
        exit();
    }
} else {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Réservation | Sky Hotel</title>
    <link rel="icon" type="image/png" href="../photo/icon.png">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #d4af37;
            --bg-dark: #0a0a0a;
            --card-bg: #151515;
            --text-light: #e0e0e0;
            --text-muted: #a0a0a0;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-light);
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .form-container {
            background: var(--card-bg);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.7);
            border: 1px solid #222;
            width: 100%;
            max-width: 500px;
        }

        .form-container h2 {
            font-family: 'Cinzel', serif;
            color: var(--primary);
            text-align: center;
            margin-bottom: 30px;
            font-size: 1.8rem;
            letter-spacing: 2px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: var(--text-muted);
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid #333;
            background: #0d0d0d;
            color: white;
            font-size: 1rem;
            box-sizing: border-box;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary);
        }

        .readonly-field {
            background: #1a1a1a !important;
            color: #777 !important;
            cursor: not-allowed;
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: var(--primary);
            color: black;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.85rem;
        }

        input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1); 
            cursor: pointer;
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

    <div class="form-container">
        
        <h2>Modifier Réservation</h2>
     
        <form action="update_process.php" method="POST">

            <input type="hidden" name="res_id" value="<?= $res['id'] ?>">

            <div class="form-group">
                <label for="client">Nom du Client</label>
                <input type="text" id="client" class="readonly-field" value="<?= htmlspecialchars($res['client_nom']) ?>" readonly>
            </div>

            <div class="form-group">
                <label for="room_number">Numéro de Chambre</label>
             
                <input type="number" id="room_number" name="room_number" value="<?= htmlspecialchars($res['room_num']) ?>">
            </div>

            <div class="form-group">
                <label for="date_debut">Date d'arrivée</label>
                <input type="date" id="date_debut" name="date_debut" value="<?= $res['date_debut'] ?>">
            </div>

            <div class="form-group">
                <label for="date_fin">Date de départ</label>
                <input type="date" id="date_fin" name="date_fin" value="<?= $res['date_fin'] ?>">
            </div>

            <button type="submit" class="btn-submit">Enregistrer les modifications</button>
            <a href="dashboard.php" class="btn-back">Annuler et retourner au tableau de bord</a>
        </form>
    </div>

</body>
</html>