<?php
require_once __DIR__ . '/../config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Villa Florence</title>
    <link rel="stylesheet" href="/hotel/assets/css/style.css">
    <style>
        body {
            background: #020617;
            color: #e5e7eb;
        }
        .admin-shell {
            min-height: 100vh;
            display: grid;
            grid-template-rows: auto 1fr;
        }
        .admin-header-bar {
            background: #020617;
            border-bottom: 1px solid #111827;
        }
        .admin-header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.9rem 1.5rem;
            max-width: 1120px;
            margin: 0 auto;
        }
        .admin-nav a {
            font-size: 0.9rem;
            margin-left: 1rem;
            color: #9ca3af;
        }
        .admin-nav a:hover {
            color: #fbbf24;
        }
        .admin-main {
            padding: 2rem 0 3rem;
        }
        .admin-container {
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }
        .admin-card {
            background: #020617;
            border-radius: 1rem;
            border: 1px solid #1f2937;
            padding: 1.5rem 1.25rem;
            box-shadow: 0 18px 40px rgba(0,0,0,0.6);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
        }
        th, td {
            padding: 0.5rem 0.55rem;
            border-bottom: 1px solid #1f2937;
        }
        th {
            text-align: left;
            font-weight: 600;
            color: #e5e7eb;
            white-space: nowrap;
        }
        td {
            color: #d1d5db;
        }
        tr:nth-child(even) td {
            background: #030712;
        }
        .badge {
            display: inline-block;
            padding: 0.1rem 0.45rem;
            border-radius: 999px;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .badge-booking {
            background: #1e3a8a;
            color: #dbeafe;
        }
        .badge-restaurant {
            background: #7c2d12;
            color: #fed7aa;
        }
        .admin-stat-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .admin-stat {
            background: #020617;
            border-radius: 0.9rem;
            border: 1px solid #1f2937;
            padding: 1rem 1rem;
        }
        .admin-stat-label {
            font-size: 0.8rem;
            color: #9ca3af;
            margin-bottom: 0.2rem;
        }
        .admin-stat-value {
            font-size: 1.4rem;
            font-weight: 600;
        }
        .admin-page-title {
            margin: 0 0 0.75rem;
        }
        .admin-page-subtitle {
            margin: 0 0 1.5rem;
            color: #9ca3af;
            font-size: 0.9rem;
        }
        @media (max-width: 960px) {
            .admin-stat-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }
    </style>
</head>
<body>
<div class="admin-shell">
    <header class="admin-header-bar">
        <div class="admin-header-inner">
            <div>
                <strong>Villa Florence Admin</strong>
            </div>
            <nav class="admin-nav">
                <a href="/hotel/admin/dashboard.php">Dashboard</a>
                <a href="/hotel/admin/bookings.php">Bookings</a>
                <a href="/hotel/admin/rooms.php">Rooms</a>
                <a href="/hotel/admin/menu_items.php">Food Menu</a>
                <a href="/hotel/admin/restaurant_reservations.php">Restaurant</a>
                <a href="/hotel/admin/logout.php">Logout</a>
            </nav>
        </div>
    </header>
    <main class="admin-main">
        <div class="admin-container">


