<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$base = '/DinocoSports';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dinoco Sports</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f4f6fb; }
        .navbar { background: #1a1a2e !important; }
        .navbar-brand { font-weight: 800; letter-spacing: 1px; color: #ff6600 !important; font-size: 1.4rem; }
        .navbar-brand span { color: #fff; }
        .nav-link { color: #ccc !important; }
        .nav-link:hover { color: #ff6600 !important; }
        .sidebar { min-height: 100vh; background: #1a1a2e; padding-top: 1rem; }
        .sidebar .nav-link { color: #ccc; padding: .55rem 1rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #ff6600; background: rgba(255,102,0,0.1); border-radius: 6px; }
        .sidebar .nav-link i { margin-right: 8px; }
        .sidebar .sidebar-heading { color: #888; font-size: .7rem; text-transform: uppercase; letter-spacing: 1px; padding: .5rem 1rem; margin-top: .5rem; }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.07); }
        .btn-primary { background: #ff6600; border-color: #ff6600; }
        .btn-primary:hover { background: #e05500; border-color: #e05500; }
        .btn-outline-primary { color: #ff6600; border-color: #ff6600; }
        .btn-outline-primary:hover { background: #ff6600; border-color: #ff6600; }
        .product-card img { height: 220px; object-fit: cover; border-radius: 10px 10px 0 0; }
        .product-card { transition: transform .2s; }
        .product-card:hover { transform: translateY(-4px); }
        .cart-badge { position: absolute; top: -6px; right: -10px; font-size: 11px; }
        .stat-card { border-left: 4px solid #ff6600; }
        .hero-section { background: linear-gradient(135deg, #1a1a2e 60%, #ff6600 100%); color: #fff; padding: 80px 0 60px; }
        .hero-section h1 { font-weight: 800; font-size: 2.8rem; }
        .table th { background: #1a1a2e; color: #fff; }
        .badge-admin { background: #ff6600; }
        .badge-cliente { background: #1a1a2e; }
        footer { background: #1a1a2e; color: #aaa; }
        .price-tag { color: #ff6600; font-weight: 700; font-size: 1.2rem; }
    </style>
</head>
<body>
