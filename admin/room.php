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
        
        .form-container {
            background: var(--card-bg);
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 40px;
            border: 1px solid #333;
        }
        .form-container h2 { font-size: 1.2rem; color: var(--primary); margin-bottom: 20px; }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        .form-group { display: flex; flex-direction: column; gap: 5px; }
        .form-group label { font-size: 0.8rem; color: var(--text-muted); }
        .form-group input, .form-group select {
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #333;
            background: #0a0a0a;
            color: white;
            outline: none;
        }
        .btn-add {
            background: var(--primary);
            color: black;
            border: none;
            padding: 10px;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            align-self: flex-end;
        }

        
        .table-wrapper {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; padding: 15px; border-bottom: 2px solid #333; }
        td { padding: 15px; border-bottom: 1px solid #2a2a2a; vertical-align: middle; }
        
        .room-img { width: 80px; height: 50px; object-fit: cover; border-radius: 5px; border: 1px solid #444; }
        .status-badge { padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
        .status-dispo { background: rgba(46, 204, 113, 0.2); color: var(--success); }
        .status-maint { background: rgba(255, 77, 77, 0.2); color: var(--danger); }

        .btn-action {
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 0.8rem;
            border: none;
            cursor: pointer;
            color: white;
            margin-right: 5px;
        }
        .btn-edit { background: #333; }
        .btn-delete { background: var(--danger); }
    </style>
</head>
<body>

<aside class="sidebar">
        <div class="sidebar-header">
            <h2>Sky Admin</h2>
        </div>
        <nav>
            <a href="dashboard.php" class="nav-link">Tableau de bord</a>
            <a href="reservations.php" class="nav-link">Réservations</a>
            <a href="#" class="nav-link active">Chambres</a>
            <a href="client.php" class="nav-link ">Bases Clients</a>
            <a href="parametre.php" class="nav-link">Paramètres</a>
            
            <a href="../index.php" class="nav-link" style="margin-top: 50px; color: var(--primary);">Retour au site</a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="header-section">
            <h1>Gestion du Parc Hôtelier</h1>
        </div>

        <section class="form-container">
            <h2>Ajouter une nouvelle chambre</h2>
            <form class="form-grid">
                <div class="form-group">
                    <label>Numéro</label>
                    <input type="text" placeholder="ex: 101">
                </div>
                <div class="form-group">
                    <label>Type</label>
                    <select>
                        <option>Chambre Simple</option>
                        <option>Chambre Double</option>
                        <option>Suite Luxe</option>
                        <option>Suite Sky</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Prix (DH)</label>
                    <input type="number" placeholder="ex: 1200">
                </div>
                <div class="form-group">
                    <label>Image (URL)</label>
                    <input type="text" placeholder="photo/room1.jpg">
                </div>
                <button type="button" class="btn-add">Ajouter</button>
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
                    <tr>
                        <td><img src="photo/sky1.png" class="room-img" alt="Room"></td>
                        <td><strong>101</strong></td>
                        <td>Suite Sky</td>
                        <td>2,500 DH</td>
                        <td><span class="status-badge status-dispo">Disponible</span></td>
                        <td>
                            <button class="btn-action btn-edit">Éditer</button>
                            <button class="btn-action btn-delete">Retirer</button>
                        </td>
                    </tr>
                    <tr>
                        <td><img src="photo/sky2.png" class="room-img" alt="Room"></td>
                        <td><strong>204</strong></td>
                        <td>Chambre Double</td>
                        <td>950 DH</td>
                        <td><span class="status-badge status-maint">Maintenance</span></td>
                        <td>
                            <button class="btn-action btn-edit">Éditer</button>
                            <button class="btn-action btn-delete">Retirer</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>