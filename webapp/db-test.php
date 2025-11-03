<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Test - ISOC2025 Labo</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
            max-width: 1000px;
            margin: 0 auto;
        }
        h1 {
            color: #667eea;
            text-align: center;
            margin-bottom: 30px;
        }
        .back-btn {
            display: inline-block;
            padding: 10px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .success {
            background: #10b981;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .error {
            background: #ef4444;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .info {
            background: #3b82f6;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background: #667eea;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9fafb;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-btn">← Retour</a>
        <h1>🗄️ Database Test</h1>
        
        <?php
        $db_host = 'mariadb';
        $db_name = 'labo_db';
        $db_user = 'labo_user';
        $db_pass = 'labo_password';
        
        try {
            $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            echo '<div class="success">✓ Connexion à la base de données réussie!</div>';
            
            // Affichage des informations de la base de données
            echo '<div class="info">';
            echo '<h3>Informations de connexion:</h3>';
            echo '<p><strong>Host:</strong> ' . $db_host . '</p>';
            echo '<p><strong>Database:</strong> ' . $db_name . '</p>';
            echo '<p><strong>User:</strong> ' . $db_user . '</p>';
            echo '</div>';
            
            // Liste des tables
            $stmt = $pdo->query("SHOW TABLES");
            $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            echo '<h3>Tables disponibles:</h3>';
            if (empty($tables)) {
                echo '<div class="info">Aucune table trouvée dans la base de données.</div>';
            } else {
                echo '<ul>';
                foreach ($tables as $table) {
                    echo '<li>' . htmlspecialchars($table) . '</li>';
                }
                echo '</ul>';
            }
            
            // Test de création de table et insertion
            echo '<h3>Test CRUD:</h3>';
            
            $pdo->exec("CREATE TABLE IF NOT EXISTS test_users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                email VARCHAR(100) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");
            
            // Insertion de données de test
            $pdo->exec("INSERT INTO test_users (name, email) VALUES 
                ('ANOUSSI KAMLA Yanick', 'anoussixxx@gmail.com'),
                ('DIMODI DIPOKO Nicolas Junior', 'dipokoxxx@gmail.com'),
                ('Kennedy DJIKOLMBAIBET', 'kennedyxxx@gmail.com'),
                ('FANKOUA NKUILANG Alvine', 'fankouaxxx@gmail.com'),
                ('FOFANA Mohamed', 'mhdfofanaxxx@gmail.com'),
                ('FOTSO NJINE Pliya', 'dfotsoxxx@gmail.com'),
                ('Anthelme Florent LOMBO MBOG', 'lomboxxx@gmail.com'),
                ('Emmanuel NGUENTO NOUBA-ASRA', 'mayanaxxx@gmail.com'),
                ('KIENDREBEOGO Pêguedwendé Thierry Junior', 'thierryxxx@gmail.com'),
                ('RILWANOU GARBA', 'rilwanouxxx@gmail.com'),
                ('KAMDEM Verlin', 'verlinxxx@gmail.com'),
                ('WILMORE Jole', 'jolexxx@gmail.com')
                ON DUPLICATE KEY UPDATE name=name");
            
            echo '<div class="success">✓ Table créée et données insérées avec succès!</div>';
            
            // Affichage des données
            $stmt = $pdo->query("SELECT * FROM test_users ORDER BY id");
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (!empty($users)) {
                echo '<table>';
                echo '<thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Created At</th></tr></thead>';
                echo '<tbody>';
                foreach ($users as $user) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($user['id']) . '</td>';
                    echo '<td>' . htmlspecialchars($user['name']) . '</td>';
                    echo '<td>' . htmlspecialchars($user['email']) . '</td>';
                    echo '<td>' . htmlspecialchars($user['created_at']) . '</td>';
                    echo '</tr>';
                }
                echo '</tbody></table>';
            }
            
            // Statistiques de la base de données
            echo '<h3>Statistiques de la base de données:</h3>';
            $stmt = $pdo->query("SELECT 
                table_schema AS 'Database',
                ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS 'Size (MB)'
                FROM information_schema.tables 
                WHERE table_schema = '$db_name'
                GROUP BY table_schema");
            $stats = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($stats) {
                echo '<p><strong>Taille de la base de données:</strong> ' . $stats['Size (MB)'] . ' MB</p>';
            }
            
        } catch (PDOException $e) {
            echo '<div class="error">✗ Erreur de connexion: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
        ?>
    </div>
</body>
</html>

