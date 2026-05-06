<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /koperasi-mbg/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Koperasi MBG</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
        rel="stylesheet">
    <script src="/koperasi-mbg/includes/notifications.js"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50">

    <?php include 'sidebar.php'; ?>

    <div class="md:ml-64 flex flex-col min-h-screen">
        <header
            class="h-16 bg-white/80 backdrop-blur-md border-b border-slate-200 sticky top-0 z-40 flex items-center justify-between px-8 text-slate-600">
            <div class="flex items-center">
                <span class="text-xs font-bold bg-slate-100 px-3 py-1 rounded-full uppercase tracking-tighter">Server
                    Time: <?= date('H:i') ?></span>
            </div>
            <div class="flex items-center space-x-4">
                <button id="burger-btn"
                    class="p-2 hover:bg-slate-800 md:hidden rounded-xl transition-colors focus:ring-2 focus:ring-emerald-500 outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>
                
                <!-- Notification Bell -->
                <div class="relative">
                    <button id="notification-btn" class="p-2 hover:bg-slate-100 rounded-lg relative">
                        <span class="text-xl">🔔</span>
                        <span id="notification-badge" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center hidden">0</span>
                    </button>
                    
                    <!-- Notification Dropdown -->
                    <div id="notification-dropdown" class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-lg border border-slate-200 hidden z-50">
                        <div class="p-4 border-b border-slate-200">
                            <h3 class="font-semibold text-slate-800">Notifikasinya</h3>
                        </div>
                        <div id="notification-list" class="max-h-96 overflow-y-auto">
                            <div class="p-4 text-center text-slate-500">
                                <div class="text-2xl mb-2">🔔</div>
                                <div class="text-sm">Belum ada notifikasi</div>
                            </div>
                        </div>
                        <div class="p-3 border-t border-slate-200">
                            <button onclick="clearAllNotifications()" class="text-xs text-slate-500 hover:text-slate-700">Hapus semua notifikasi</button>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden"></div>
        <main class="p-8">