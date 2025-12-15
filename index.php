<?php
require_once '../config.php';

if(!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Get statistics
$totalAnime = $pdo->query("SELECT COUNT(*) FROM anime")->fetchColumn();
$totalEpisodes = $pdo->query("SELECT COUNT(*) FROM episodes")->fetchColumn();
$hotAnime = $pdo->query("SELECT COUNT(*) FROM anime WHERE is_hot = 1")->fetchColumn();
$newAnime = $pdo->query("SELECT COUNT(*) FROM anime WHERE is_new = 1")->fetchColumn();

// Get recent anime
$recentAnime = $pdo->query("SELECT * FROM anime ORDER BY created_at DESC LIMIT 10")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://unpkg.com/lucide@latest/dist/umd/lucide.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
        }
        
        .admin-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .admin-header-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-logo {
            color: #fff;
            font-size: 24px;
            font-weight: bold;
        }
        
        .admin-logo i {
            margin-right: 10px;
        }
        
        .admin-user {
            display: flex;
            align-items: center;
            gap: 20px;
            color: #fff;
        }
        
        .admin-user span {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .admin-user a {
            color: #fff;
            text-decoration: none;
            background: rgba(255,255,255,0.2);
            padding: 8px 20px;
            border-radius: 8px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .admin-user a:hover {
            background: rgba(255,255,255,0.3);
        }
        
        .admin-container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: #fff;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #fff;
            flex-shrink: 0;
        }
        
        .stat-icon.purple {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .stat-icon.orange {
            background: linear-gradient(135deg, #FF6B35 0%, #F7931E 100%);
        }
        
        .stat-icon.green {
            background: linear-gradient(135deg, #4ECDC4 0%, #44A08D 100%);
        }
        
        .stat-icon.red {
            background: linear-gradient(135deg, #FF416C 0%, #FF4B2B 100%);
        }
        
        .stat-info h3 {
            font-size: 32px;
            margin-bottom: 5px;
            line-height: 1;
        }
        
        .stat-info p {
            color: #666;
            font-size: 14px;
        }
        
        .quick-actions {
            background: #fff;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }
        
        .quick-actions h2 {
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .action-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .action-btn {
            padding: 15px 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            text-decoration: none;
            border-radius: 10px;
            text-align: center;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-weight: 600;
        }
        
        .action-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102,126,234,0.4);
        }
        
        .recent-table {
            background: #fff;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        
        .recent-table h2 {
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .table-wrapper {
            overflow-x: auto;
            border-radius: 10px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }
        
        th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #333;
            white-space: nowrap;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            white-space: nowrap;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            display: inline-block;
            margin: 2px;
        }
        
        .badge.hot {
            background: #fee;
            color: #c33;
        }
        
        .badge.new {
            background: #efe;
            color: #3c3;
        }
        
        .table-actions {
            display: flex;
            gap: 10px;
        }
        
        .table-actions a {
            color: #667eea;
            text-decoration: none;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: #f0f0f0;
            transition: all 0.3s;
        }
        
        .table-actions a:hover {
            color: #fff;
            background: #667eea;
        }
        
        /* Lucide icon specific styles */
        .icon {
            width: 1em;
            height: 1em;
            stroke-width: 1.5;
        }
        
        .admin-logo .icon,
        .admin-user .icon,
        .action-btn .icon,
        .recent-table h2 .icon,
        .table-actions .icon {
            stroke: currentColor;
        }
        
        /* ========== RESPONSIVE DESIGN ========== */
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }
            
            .action-buttons {
                grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            }
        }
        
        @media (max-width: 992px) {
            .admin-container {
                padding: 0 15px;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
            
            .stat-card {
                padding: 20px;
            }
            
            .action-buttons {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            .admin-header {
                padding: 15px 0;
            }
            
            .admin-header-content {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            
            .admin-user {
                width: 100%;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 10px;
            }
            
            .admin-user span {
                width: 100%;
                margin-bottom: 10px;
            }
            
            .admin-user a {
                flex: 1;
                min-width: 140px;
                justify-content: center;
                padding: 10px 15px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .stat-card {
                padding: 20px 15px;
                gap: 15px;
            }
            
            .stat-icon {
                width: 50px;
                height: 50px;
                font-size: 20px;
            }
            
            .stat-info h3 {
                font-size: 28px;
            }
            
            .quick-actions {
                padding: 20px 15px;
            }
            
            .action-buttons {
                grid-template-columns: 1fr;
                gap: 12px;
            }
            
            .action-btn {
                padding: 15px 20px;
                font-size: 15px;
            }
            
            .recent-table {
                padding: 20px 15px;
            }
            
            .recent-table h2 {
                font-size: 20px;
            }
            
            .table-wrapper {
                margin: 0 -15px;
                padding: 0 15px;
            }
            
            table {
                min-width: 700px;
            }
            
            th, td {
                padding: 12px 10px;
                font-size: 14px;
            }
            
            .table-actions {
                gap: 8px;
            }
            
            .table-actions a {
                width: 32px;
                height: 32px;
                font-size: 16px;
            }
        }
        
        @media (max-width: 576px) {
            .admin-logo {
                font-size: 20px;
            }
            
            .admin-user {
                flex-direction: column;
                align-items: stretch;
            }
            
            .admin-user a {
                min-width: 100%;
            }
            
            .stat-card {
                flex-direction: column;
                text-align: center;
                gap: 15px;
                padding: 20px;
            }
            
            .stat-info h3 {
                font-size: 24px;
            }
            
            .stat-info p {
                font-size: 13px;
            }
            
            .quick-actions h2 {
                font-size: 18px;
            }
            
            .recent-table h2 {
                font-size: 18px;
            }
            
            th, td {
                padding: 10px 8px;
                font-size: 13px;
            }
            
            .badge {
                padding: 4px 8px;
                font-size: 10px;
            }
            
            .table-actions {
                flex-direction: column;
                gap: 5px;
            }
            
            .table-actions a {
                width: 100%;
                height: 30px;
            }
        }
        
        @media (max-width: 480px) {
            .admin-container {
                margin: 20px auto;
            }
            
            .stats-grid {
                gap: 12px;
            }
            
            .stat-card {
                padding: 15px;
            }
            
            .stat-icon {
                width: 45px;
                height: 45px;
                font-size: 18px;
            }
            
            .stat-info h3 {
                font-size: 22px;
            }
            
            .action-btn {
                padding: 14px 18px;
                font-size: 14px;
            }
            
            table {
                min-width: 600px;
            }
            
            th, td {
                padding: 8px 6px;
                font-size: 12px;
            }
        }
        
        /* Small mobile devices */
        @media (max-width: 360px) {
            .admin-logo {
                font-size: 18px;
            }
            
            .stat-info h3 {
                font-size: 20px;
            }
            
            .stat-info p {
                font-size: 12px;
            }
            
            .action-btn {
                padding: 12px 15px;
                font-size: 13px;
            }
            
            .quick-actions h2,
            .recent-table h2 {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <div class="admin-header-content">
            <div class="admin-logo">
                <i data-lucide="shield"></i>ADMIN
            </div>
            <div class="admin-user">
                <span><i data-lucide="user"></i> <?php echo $_SESSION['admin_username']; ?></span>
                <a href="/" target="_blank"><i data-lucide="external-link"></i> View Site</a>
                <a href="logout.php"><i data-lucide="log-out"></i> Logout</a>
            </div>
        </div>
    </header>
    
    <div class="admin-container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon purple">
                    <i data-lucide="clapperboard"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $totalAnime; ?></h3>
                    <p>Total Anime</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon orange">
                    <i data-lucide="play"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $totalEpisodes; ?></h3>
                    <p>Total Episodes</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon red">
                    <i data-lucide="flame"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $hotAnime; ?></h3>
                    <p>Hot Series</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon green">
                    <i data-lucide="zap"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $newAnime; ?></h3>
                    <p>New Series</p>
                </div>
            </div>
        </div>
        
        <div class="quick-actions">
            <h2><i data-lucide="zap"></i> Quick Actions</h2>
            <div class="action-buttons">
                <a href="anime-add.php" class="action-btn">
                    <i data-lucide="plus"></i> Add Anime
                </a>
                <a href="anime-edit.php" class="action-btn">
                    <i data-lucide="pencil"></i> Edit Anime
                </a>
                <a href="anime-list.php" class="action-btn">
                    <i data-lucide="list"></i> Manage Anime
                </a>
                <a href="episode-add.php" class="action-btn">
                    <i data-lucide="video"></i> Add Episode
                </a>
                <a href="episode-edit.php" class="action-btn">
                    <i data-lucide="film"></i> Edit Episode
                </a>
                <a href="settings.php" class="action-btn">
                    <i data-lucide="settings"></i> Settings
                </a>
                <a href="manage_users.php" class="action-btn">
                    <i data-lucide="users"></i> Users
                </a>
            </div>
        </div>
        
        <div class="recent-table">
            <h2><i data-lucide="clock"></i> Recent Anime</h2>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Tags</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recentAnime as $anime): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($anime['title']); ?></td>
                            <td><?php echo ucfirst($anime['status']); ?></td>
                            <td>
                                <?php if($anime['is_hot']): ?>
                                    <span class="badge hot">HOT</span>
                                <?php endif; ?>
                                <?php if($anime['is_new']): ?>
                                    <span class="badge new">NEW</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($anime['created_at'])); ?></td>
                            <td class="table-actions">
                                <a href="anime-edit.php?id=<?php echo $anime['id']; ?>" title="Edit">
                                    <i data-lucide="edit"></i>
                                </a>
                                <a href="episode-add.php?anime_id=<?php echo $anime['id']; ?>" title="Add Episode">
                                    <i data-lucide="plus-circle"></i>
                                </a>
                                <a href="anime-delete.php?id=<?php echo $anime['id']; ?>" title="Delete" onclick="return confirm('Are you sure?')">
                                    <i data-lucide="trash-2"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>