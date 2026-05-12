<?php
/**
 * Project: TCG ZA - The Octopus Router
 * Coded by: L'Bichir (Red Team Sanbox)
 */

session_start();
error_reporting(0);

// --- [ 1. SYSTEM LOADING ] ---
// Include Config mn l'Root
if (file_exists('../config.php')) { 
    include '../config.php'; 
}

// Include Moteur d l'Envoi (Telegram)
if (file_exists('../core.txt')) { 
    include '../core.txt'; 
}
// app/index.php

if ($page == 'info') {
    // Ila rje3 l'page d l'billing, n-khwiw l'hissab dyal l'OTP
    $_SESSION['otp_tries'] = 0;
}

// --- [ 2. ROUTING LOGIC ] ---
// Default step hiya 'info' (Billing)
$page = isset($_GET['p']) ? $_GET['p'] : 'info';

// L'Allowlist dyal l'pages (Bach t-7mi rasek mn LFI)
$allowed_pages = [
    'info',       // Step 1: Billing
    'boxid',      // Step 2: CC Info
    'ap',         // Step 3: Loading / BIN Routing
    'donee',      // Step 4: Final Stalling
    // -- Bnouk ZA jayin mn bins_db.php --
    'absa', 
    'capitec', 
    'default', 
    'discovery', 
    'fnb', 
    'investec', 
    'nedbank', 
    'standard', 
    'tymebank'
];

// Ila dahiya tbe9chcha f l'URL, rj3o l 'info'
if (!in_array($page, $allowed_pages)) {
    $page = 'info';
}

// --- [ 3. RENDER UI ] ---

// A. Include Header (Montserrat + TCG Sidebar)
if (file_exists('head.php')) {
    include 'head.php';
} else {
    die("Error: head.php is missing in app/ folder!");
}

// B. Include Dynamic Content (L'Hbrra d l'page)
$target_file = $page . '.php';

if (file_exists($target_file)) {
    include $target_file;
} else {
    // Ila l'fichier mamsawbtich (matalan discovery.php), lo7 lih default error
    echo "
    <div style='background:#fff; padding:50px; text-align:center; border-radius:12px; border:1px solid #eee;'>
        <i class='fa-solid fa-triangle-exclamation' style='font-size:40px; color:#f37021;'></i>
        <h2 style='margin-top:20px; color:#002664;'>System Maintenance</h2>
        <p style='color:#666;'>The secure portal for this bank is currently undergoing an update. Please try again in 2 hours.</p>
        <br>
        <a href='index.php?p=info' style='color:#f37021; font-weight:700;'>Return to Details</a>
    </div>";
}

// --- [ 4. CLOSE HTML WRAPPERS ] ---
// Hadchi darouri bach t-kml l'bniya dyal head.php
?>
        </main> <!-- Closes .content-body mn head.php -->
    </div> <!-- Closes .main-container mn head.php -->

    <!-- [ GLOBAL SCRIPTS ] -->
    <script>
        // L'Bichir Anti-Inspect (Conceptual for the documentary)
        document.onkeydown = function(e) {
            if(e.keyCode == 123) { return false; }
            if(e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)) { return false; }
        };
    </script>
</body>
</html>