<?php
session_start();
require "../configue.php";


if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$error_msg = "";
$res_id = $_POST['res_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $room_num   = $_POST['room_number'] ?? null;
    $date_debut = $_POST['date_debut'] ?? null;
    $date_fin   = $_POST['date_fin'] ?? null;

    if ($res_id && $room_num && $date_debut && $date_fin) {
        try {

            $sqlRoom = "SELECT id FROM rooms WHERE numero = :num LIMIT 1";
            $stmtRoom = $conn->prepare($sqlRoom);
            $stmtRoom->execute([':num' => $room_num]);
            $room = $stmtRoom->fetch();

            if ($room) {
                $real_room_id = $room['id'];

                if ($date_debut < $date_fin) {
                    $sql = "UPDATE reservations 
                            SET room_id = :room_id, 
                                date_debut = :debut, 
                                date_fin = :fin 
                            WHERE id = :id";
                    
                    $stmt = $conn->prepare($sql);
                    $result = $stmt->execute([
                        ':room_id' => $real_room_id,
                        ':debut'   => $date_debut,
                        ':fin'     => $date_fin,
                        ':id'      => $res_id
                    ]);

                    if ($result) {
                        header("Location: dashboard.php?msg=update_success");
                        exit();
                    } else {
                        $error_msg = "Erreur lors de la mise à jour.";
                    }
                } else {
   
                    echo "<script> 
                            alert('Veuillez entrer une date logique !!');
                            window.location.href='modifier.php?id=$res_id'; 
                          </script>";
                    exit();
                }
            } else {
                $error_msg = "Le numéro de chambre $room_num n'existe pas.";
            }
        } catch (PDOException $e) {
            $error_msg = "Erreur de base de données : " . $e->getMessage();
        }
    } else {
        $error_msg = "Veuillez remplir tous les champs.";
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
    <title>Erreur de traitement | Sky Hotel</title>
    <link rel="icon" type="image/png" href="../photo/icon.png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #0a0a0a;
            color: white;
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .error-card {
            background: #151515;
            padding: 30px;
            border-radius: 12px;
            border-left: 5px solid #e74c3c;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            text-align: center;
            max-width: 400px;
        }
        h2 { color: #e74c3c; margin-top: 0; }
        p { color: #a0a0a0; line-height: 1.6; }
        .btn-back {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #d4af37;
            color: black;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
        }
      
@media screen and (max-width: 992px) {
    
    body {
        display: flex !important;
        flex-direction: column !important;
        overflow-x: hidden !important;
    }

    
    .sidebar {
        width: 100% !important;
        height: auto !important;
        min-height: auto !important;
        position: relative !important; 
        display: flex !important;
        flex-direction: column !important;
        padding: 15px !important;
        border-right: none !important;
        border-bottom: 2px solid #333 !important;
    }

    
    .sidebar nav {
        display: flex !important;
        flex-direction: row !important;
        overflow-x: auto !important;
        white-space: nowrap !important;
        gap: 15px !important;
        padding-bottom: 10px !important;
    }

    .sidebar nav a {
        margin: 0 !important; 
    }

   
    .main-content {
        width: 100% !important;
        margin-left: 0 !important; 
        padding: 15px !important;
        box-sizing: border-box !important;
    }

    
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

    
    .stats-grid {
        grid-template-columns: 1fr !important; 
        gap: 15px !important;
    }


    .table-container {
        width: 100% !important;
        padding: 15px !important;
        box-sizing: border-box !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch !important;
    }

    table {
        min-width: 700px !important; 
    }
}
    </style>
</head>
<body>
    <div class="error-card">
        <h2>Oups !</h2>
        <p><?php echo $error_msg; ?></p>
        <a href="modifier.php?id=<?php echo $res_id; ?>" class="btn-back">Réessayer</a>
    </div>
</body>
</html>