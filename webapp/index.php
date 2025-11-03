<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISOC2025 - Labo WebApp</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
            max-width: 800px;
            width: 100%;
        }
        
        h1 {
            color: #667eea;
            margin-bottom: 30px;
            text-align: center;
            font-size: 2.5em;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .info-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .info-card h3 {
            margin-bottom: 10px;
            font-size: 1.2em;
        }
        
        .info-card p {
            font-size: 1.1em;
            font-weight: bold;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: bold;
        }
        
        .status-success {
            background: #10b981;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: transform 0.2s, box-shadow 0.2s;
            border: none;
            cursor: pointer;
            font-size: 1em;
            margin: 5px;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .actions {
            text-align: center;
            margin-top: 30px;
        }
        
        .tech-stack {
            margin-top: 30px;
            padding-top: 30px;
            border-top: 2px solid #e5e7eb;
        }
        
        .tech-stack h2 {
            color: #667eea;
            margin-bottom: 15px;
        }
        
        .tech-items {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .tech-item {
            background: #f3f4f6;
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 0.9em;
            color: #4b5563;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 ISOC2025 Labo WebApp</h1>
        
        <div class="info-grid">
            <div class="info-card">
                <h3>PHP Version</h3>
                <p><?php echo phpversion(); ?></p>
            </div>
            
            <div class="info-card">
                <h3>Server Software</h3>
                <p><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Nginx'; ?></p>
            </div>
            
            <div class="info-card">
                <h3>Status</h3>
                <p>
                    <span class="status-badge status-success">✓ Online</span>
                </p>
            </div>
        </div>
        
        <?php
        // Test de connexion à MariaDB
        $db_host = 'mariadb';
        $db_name = 'labo_db';
        $db_user = 'labo_user';
        $db_pass = 'labo_password';
        $db_status = false;
        $db_message = '';
        
        try {
            $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
            $db_status = true;
            $db_message = 'Connexion réussie';
            
            // Test de requête
            $stmt = $pdo->query("SELECT VERSION() as version");
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $db_version = $row['version'];
        } catch (PDOException $e) {
            $db_message = 'Erreur: ' . $e->getMessage();
        }
        ?>
        
        <div style="background: <?php echo $db_status ? '#10b981' : '#ef4444'; ?>; color: white; padding: 20px; border-radius: 10px; margin-bottom: 20px;">
            <h3 style="margin-bottom: 10px;">Database Connection</h3>
            <p style="font-size: 1.1em;">
                <?php if ($db_status): ?>
                    ✓ <?php echo $db_message; ?><br>
                    <strong>MariaDB Version: <?php echo $db_version ?? 'N/A'; ?></strong>
                <?php else: ?>
                    ✗ <?php echo $db_message; ?>
                <?php endif; ?>
            </p>
        </div>
        
        <div class="tech-stack">
            <h2>📚 Stack Technique</h2>
            <div class="tech-items">
                <span class="tech-item">🐳 Docker</span>
                <span class="tech-item">📦 Docker Compose</span>
                <span class="tech-item">🌐 Nginx</span>
                <span class="tech-item">🐘 PHP <?php echo phpversion(); ?></span>
                <span class="tech-item">💾 MariaDB</span>
                <span class="tech-item">📦 Vagrant</span>
                <span class="tech-item">🎯 VirtualBox</span>
            </div>
        </div>
        
        <div class="actions">
            <a href="phpinfo.php" class="btn">View PHP Info</a>
            <a href="db-test.php" class="btn">Test Database</a>
        </div>
    </div>
</body>
</html>

