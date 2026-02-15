<?php
require_once __DIR__ . '/../../includes/config.php';
require_login();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Sagar Damor</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --sidebar-width: 280px;
            --admin-bg: #050507;
            --admin-card: #0d0d12;
        }

        body {
            background: var(--admin-bg);
            font-family: 'Outfit', sans-serif;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar - Premium Dark */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--admin-card);
            border-right: 1px solid var(--border);
            padding: 2.5rem 1.5rem;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 0 0.5rem 3rem;
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .sidebar-nav {
            list-style: none;
        }

        .sidebar-nav li {
            margin-bottom: 0.75rem;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            padding: 1rem 1.25rem;
            color: var(--text-dim);
            text-decoration: none;
            border-radius: 1rem;
            transition: var(--transition);
            font-weight: 500;
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            background: var(--glass-bg);
            color: var(--primary);
            box-shadow: inset 0 0 20px rgba(99, 102, 241, 0.05);
        }

        .sidebar-nav i {
            width: 20px;
            font-size: 1.2rem;
            opacity: 0.8;
        }

        /* Main Content Area */
        .admin-main {
            margin-left: var(--sidebar-width);
            flex: 1;
            padding: 3rem 4rem;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 4rem;
        }

        /* Dashboard Stats Grid */
        .stat-card {
            background: var(--admin-card);
            padding: 2rem;
            border-radius: 1.5rem;
            border: 1px solid var(--border);
            transition: var(--transition);
        }

        .stat-card:hover {
            border-color: var(--primary);
            transform: translateY(-5px);
        }

        .stat-card h4 {
            color: var(--text-dim);
            font-size: 0.95rem;
            margin-bottom: 0.75rem;
            font-weight: 500;
        }

        .stat-card .value {
            font-size: 2.5rem;
            font-weight: 800;
            color: white;
            line-height: 1;
        }

        /* Modern Tables */
        .admin-table-container {
            background: var(--admin-card);
            border-radius: 1.5rem;
            border: 1px solid var(--border);
            overflow: hidden;
            margin-top: 3rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 1.5rem;
            background: rgba(255, 255, 255, 0.02);
            color: var(--text-dim);
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600;
        }

        td {
            padding: 1.5rem;
            border-top: 1px solid var(--border);
            color: var(--text-main);
            font-size: 1rem;
        }

        .action-btns {
            display: flex;
            gap: 0.75rem;
        }

        .action-btn {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.75rem;
            border: none;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-edit {
            background: rgba(99, 102, 241, 0.1);
            color: var(--primary);
        }

        .btn-delete {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }

        .form-control {
            background: #12121a;
            border: 1px solid var(--border);
            color: white;
            padding: 1rem;
            border-radius: 0.75rem;
            transition: var(--transition);
        }

        .form-control:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 4px var(--primary-glow);
        }
    </style>
</head>

<body>
    <div class="admin-wrapper">
        <aside class="sidebar">
            <div class="sidebar-brand">
                Sagar <span class="gradient-text">Admin</span>
            </div>
            <ul class="sidebar-nav">
                <li><a href="dashboard.php" id="nav-dashboard"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
                <li><a href="manage-projects.php" id="nav-projects"><i class="fa-solid fa-code"></i> Projects</a></li>
                <li><a href="manage-articles.php" id="nav-blog"><i class="fa-solid fa-newspaper"></i> Articles</a></li>
                <li><a href="manage-skills.php" id="nav-skills"><i class="fa-solid fa-bolt"></i> Skills</a></li>
                <li><a href="manage-updates.php" id="nav-timeline"><i class="fa-solid fa-clock-rotate-left"></i>
                        Timeline</a></li>
                <li><a href="manage-messages.php" id="nav-messages"><i class="fa-solid fa-envelope"></i> Messages</a>
                </li>
                <li><a href="manage-socials.php" id="nav-socials"><i class="fa-solid fa-share-nodes"></i> Social
                        Links</a></li>
                <li><a href="manage-notices.php" id="nav-notices"><i class="fa-solid fa-bullhorn"></i> Notice Board</a>
                </li>
                <li><a href="manage-videos.php" id="nav-videos"><i class="fa-solid fa-video"></i> Videos</a></li>
                <li><a href="manage-ads.php" id="nav-ads"><i class="fa-solid fa-rectangle-ad"></i> Sponsored Ads</a>
                </li>
                <li><a href="settings.php" id="nav-settings"><i class="fa-solid fa-gear"></i> Settings</a></li>
                <li style="margin-top: 2rem;"><a href="logout.php" style="color: #ef4444;"><i
                            class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            </ul>
        </aside>
        <main class="admin-main">
            <header class="admin-header">
                <div>
                    <h2 id="page-title">Dashboard</h2>
                    <p style="color: var(--text-dim); font-size: 0.9rem;">Welcome back,
                        <?php echo $_SESSION['admin_username']; ?>
                    </p>
                </div>
                <div class="header-actions">
                    <a href="../index.php" target="_blank" class="btn btn-outline"
                        style="padding: 0.6rem 1.2rem; font-size: 0.85rem;">
                        <i class="fa-solid fa-eye"></i> View Site
                    </a>
                </div>
            </header>