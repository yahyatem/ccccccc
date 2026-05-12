<?php
// =======================================================
//[ TCG PORTAL - OCTOPUS HEAD (PIXEL PERFECT) ]
// =======================================================
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track My Parcel | The Courier Guy</title>
    
    <!-- Official Font (Montserrat) -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* [ CORE VARIABLES ] */
        :root {
            --tcg-dark: #1b2956;       /* Official Dark Navy */
            --tcg-active: #6aa3d8;     /* Light Blue Active Tab */
            --bg-main: #f4f6f8;        /* Main Background */
            --sidebar-w: 240px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; outline: none; }
        
        body { 
            font-family: 'Montserrat', sans-serif; 
            background-color: var(--bg-main); 
            display: flex; 
            min-height: 100vh;
            color: #333;
            overflow-x: hidden;
        }

        /* =========================================
           [ DESKTOP SIDEBAR ]
           ========================================= */
        .sidebar {
            width: var(--sidebar-w);
            background: #fff;
            height: 100vh;
            position: fixed;
            left: 0; top: 0;
            border-right: 1px solid #e9ecef;
            display: flex;
            flex-direction: column;
            padding: 20px;
            z-index: 100;
            transition: transform 0.3s ease;
        }

        .logo-box {
            padding: 5px 0 30px 0;
            text-align: left;
        }
        .logo-box img { width: 140px; }

        .nav-links {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .nav-link {
            text-decoration: none;
            color: #222;
            padding: 12px 15px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 15px;
            border-radius: 6px;
            transition: 0.2s;
        }
        .nav-link i { font-size: 15px; width: 20px; text-align: center; color: #111; }
        .nav-link:hover { background-color: #f8f9fa; }

        /* ACTIVE TAB (Like Screenshot) */
        .nav-link.active {
            background-color: var(--tcg-active);
            font-weight: 600;
            color: #111;
        }

        .spacer { flex-grow: 1; }

        .help-link { margin-top: 20px; }

        .version {
            text-align: right;
            font-size: 11px;
            color: #888;
        }

        /* =========================================
           [ MOBILE HEADER ]
           ========================================= */
        .mob-header {
            display: none;
            background: #fff;
            height: 60px;
            padding: 0 20px;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #e9ecef;
            position: fixed;
            width: 100%;
            top: 0; z-index: 101;
            box-shadow: 0 2px 5px rgba(0,0,0,0.02);
        }
        .mob-header img { height: 35px; }
        .burger { font-size: 22px; color: #333; cursor: pointer; }

        .mob-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5); z-index: 99; display: none;
        }
        .mob-overlay.show { display: block; }

        /* =========================================
           [ MAIN CONTENT AREA ]
           ========================================= */
        .main-wrap {
            margin-left: var(--sidebar-w);
            width: calc(100% - var(--sidebar-w));
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        /* =========================================
           [ BOTTOM FOOTER TEXT (EXACT MATCH) ]
           ========================================= */
        .tcg-bottom-info {
            text-align: center;
            font-size: 14px;
            color: #333;
            line-height: 1.6;
            margin-top: 40px;
            padding-bottom: 50px;
        }
        .tcg-bottom-info a {
            color: var(--tcg-dark);
            font-weight: 700;
            text-decoration: none;
        }

        /* =========================================
           [ CHAT WIDGET (EXACT MATCH) ]
           ========================================= */
        .chat-widget-wrapper {
            position: fixed;
            bottom: 30px;
            right: 30px;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 15px;
            z-index: 9999;
        }

        .chat-tooltip-row {
            display: flex;
            align-items: center;
            gap: 10px;
            animation: fadeIn 0.5s ease-out;
        }

        .btn-close-chat {
            width: 32px;
            height: 32px;
            background: #fff;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            border: 1px solid #eee;
            color: #555;
            font-size: 14px;
            transition: 0.2s;
        }
        .btn-close-chat:hover { background: #f8f9fa; color: #000; }

        .help-pill {
            background: #fff;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 500;
            color: #111;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            border: 1px solid #eee;
        }

        .chat-icon-btn {
            width: 65px;
            height: 65px;
            background-color: var(--tcg-dark); /* Dark Navy */
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
            font-size: 28px;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(27, 41, 86, 0.4);
            transition: transform 0.2s;
        }
        .chat-icon-btn:hover { transform: scale(1.05); }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* =========================================
           [ RESPONSIVE ]
           ========================================= */
        @media (max-width: 900px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); box-shadow: 5px 0 20px rgba(0,0,0,0.1); }
            .main-wrap { margin-left: 0; width: 100%; padding-top: 60px; }
            .mob-header { display: flex; }
            .chat-widget-wrapper { bottom: 20px; right: 20px; transform: scale(0.9); }
        }
    </style>
</head>
<body>

    <!-- MOBILE HEADER -->
    <div class="mob-header">
        <img src="https://ik.imagekit.io/shiplogic/logos/provider_7_be501b82-695a-48b7-87d9-098d6b0dc907.png" alt="TCG">
        <i class="fa-solid fa-bars burger" onclick="toggleMenu()"></i>
    </div>

    <!-- OVERLAY MOBILE -->
    <div id="mob-overlay" class="mob-overlay" onclick="toggleMenu()"></div>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="logo-box">
            <img src="https://ik.imagekit.io/shiplogic/logos/provider_7_be501b82-695a-48b7-87d9-098d6b0dc907.png" alt="The Courier Guy">
        </div>

        <nav class="nav-links">
            <a href="https://portal.thecourierguy.co.za/quick-quote" class="nav-link">
                <i class="fa-solid fa-receipt"></i> Quick quote
            </a>

            <!-- ACTIVE TRAP -->
            <a href="#" class="nav-link active">
                <i class="fa-solid fa-location-crosshairs"></i> Track my parcel
            </a>

            <a href="https://portal.thecourierguy.co.za/login" class="nav-link">
                <i class="fa-solid fa-right-to-bracket"></i> Log in
            </a>
            
            <div class="help-link">
                <a href="https://thecourierguy.co.za/help" class="nav-link">
                    <i class="fa-solid fa-circle-question"></i> Help centre
                </a>
            </div>
        </nav>

        <div class="spacer"></div>
        <div class="version">3.28</div>
    </aside>

    <!-- MAIN CONTENT WRAPPER START -->
    <div class="main-wrap">

<?php
// =======================================================
//[ FOOTER FUNCTION - CLOSES THE OCTOPUS ]
// =======================================================
function get_footer() {
?>
        
        <!-- THE QUERIES TEXT YOU ASKED FOR -->
        <div class="tcg-bottom-info">
            For any queries about your parcel, contact us at<br>
            <a href="mailto:support@thecourierguy.co.za">support@thecourierguy.co.za</a> or <a href="tel:+27861203203">+27 86 120 3203</a>.
        </div>

        <!-- THE CHAT WIDGET (EXACT MATCH) -->
        <div class="chat-widget-wrapper">
            <div class="chat-tooltip-row" id="chatRow">
                <!-- X Button -->
                <div class="btn-close-chat" onclick="document.getElementById('chatRow').style.display='none'">
                    <i class="fa-solid fa-xmark"></i>
                </div>
                <!-- Need any help? Pill -->
                <div class="help-pill">Need any help?</div>
            </div>
            
            <!-- Chat Icon -->
            <div class="chat-icon-btn" onclick="window.open('https://thecourierguy.co.za/contact', '_blank')">
                <i class="fa-solid fa-comment"></i>
            </div>
        </div>

    </div> <!-- End .main-wrap -->

    <script>
        function toggleMenu() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('mob-overlay').classList.toggle('show');
        }
    </script>
</body>
</html>
<?php
}
?>