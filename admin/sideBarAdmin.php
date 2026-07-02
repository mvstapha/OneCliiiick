<!-- FONT AWESOME -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<style>
    /* =========================
   SIDEBAR
========================= */

    .sidebar {
        width: 250px;
        height: 100vh;

        position: fixed;
        top: 0;
        left: 0;

        background: linear-gradient(180deg, #0b1220, #0f172a);

        padding: 35px 10px 14px;

        display: flex;
        flex-direction: column;

        transition: .3s ease;
        border-radius: 0 20px 20px 0;


        overflow-x: hidden;
        overflow-y: auto;

        scrollbar-width: none;
    }

    .sidebar::-webkit-scrollbar {
        display: none;
    }

    /* =========================
   COLLAPSE
========================= */

    .sidebar.collapsed {
        width: 90px;
    }

    .sidebar.collapsed .text,
    .sidebar.collapsed .subtitle {
        display: none;
    }

    .sidebar.collapsed .section-items {
        display: none;
    }

    .sidebar.collapsed .nav {
        gap: 14px;
    }

    .sidebar.collapsed .nav a,
    .sidebar.collapsed .section-title,
    .sidebar.collapsed .sidebar-footer a {
        justify-content: center;
    }

    .sidebar.collapsed .logo {
        font-size: 0;
    }

    .sidebar.collapsed .logo::before {
        content: "📚";
        font-size: 24px;
    }


    /* =========================
   HEADER
========================= */

    .sidebar-header {

        border-bottom: 1px solid rgba(255, 255, 255, .05);

        padding-bottom: 10px;

        margin-bottom: 14px;
    }

    .logo {
        color: white;
        font-size: 15px;
        font-weight: 700;
    }

    .subtitle {
        color: #94a3b8;
        font-size: 10px;
        margin-top: 4px;
    }


    /* =========================
   NAV
========================= */

    .nav {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .sidebar a,
    .section-title {

        text-decoration: none;
        color: #94a3b8;

        display: flex;
        align-items: center;

        gap: 10px;

        font-size: 12px;

        padding: 8px;

        border-radius: 12px;

        transition: .25s;
    }

    .sidebar a:hover,
    .section-title:hover {

        background: rgba(255, 255, 255, .06);

        color: white;

        transform: translateX(4px);
    }


    /* =========================
   ICONS
========================= */

    .icon {

        width: 32px;
        min-width: 32px;
        height: 32px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 50%;

        background: white;

        color: #0f172a;

        font-size: 12px;

        flex-shrink: 0;
    }


    /* =========================
   BOOK SECTION
========================= */

    .section {
        margin: 3px 0;
    }

    .section-items {

        display: flex;
        flex-direction: column;

        margin-left: 18px;

        padding-left: 12px;

        border-left: 1px solid rgba(255, 255, 255, .08);

        gap: 2px;
    }

    .section-items a {
        font-size: 11px;
        padding: 7px;
    }


    /* =========================
   FOOTER
========================= */

    .sidebar-footer {

        margin-top: auto;

        border-top: 1px solid rgba(255, 255, 255, .05);

        padding-top: 10px;

        padding-bottom: 5px;
    }


    /* =========================
   TOGGLE BUTTON
========================= */

    .toggle-btn {

        position: absolute;

        top: 10px;
        right: 10px;

        width: 26px;
        height: 26px;

        border: none;
        border-radius: 50%;

        font-size: 10px;

        background: white;

        cursor: pointer;

        box-shadow: 0 8px 15px rgba(0, 0, 0, .15);

        z-index: 999;
    }

    .toggle-btn:hover {

        transform: rotate(180deg);

        transition: .4s;
    }
</style>


<div class="sidebar" id="sidebar">

    <button class="toggle-btn" onclick="toggleSidebar()">
        <i class="fa-solid fa-bars"></i>
    </button>


    <div>

        <div class="sidebar-header">

            <div class="logo">
                📚 <span class="text">Library Admin</span>
            </div>

            <p class="subtitle">
                Management Panel
            </p>

        </div>


        <div class="nav">

            <a href="http://localhost/ALL_PROJECTS/Library/admin/dashboard.php">

                <div class="icon">
                    <i class="fa-solid fa-house"></i>
                </div>

                <span class="text">
                    Dashboard
                </span>

            </a>


            <div class="section">

                <div class="section-title">

                    <div class="icon">
                        <i class="fa-solid fa-book"></i>
                    </div>

                    <span class="text">
                        Books
                    </span>

                </div>


                <div class="section-items">

                    <a href="http://localhost/ALL_PROJECTS/Library/admin/livres/livres.php">

                        <div class="icon">
                            <i class="fa-solid fa-book-open"></i>
                        </div>

                        <span class="text">
                            Books
                        </span>

                    </a>


                    <a href="http://localhost/ALL_PROJECTS/Library/admin/manage_entities.php?type=author">

                        <div class="icon">
                            <i class="fa-solid fa-user"></i>
                        </div>

                        <span class="text">
                            Authors
                        </span>

                    </a>


                    <a href="http://localhost/ALL_PROJECTS/Library/admin/manage_entities.php?type=editor">

                        <div class="icon">
                            <i class="fa-solid fa-building"></i>
                        </div>

                        <span class="text">
                            Editors
                        </span>

                    </a>


                    <a href="http://localhost/ALL_PROJECTS/Library/admin/manage_entities.php?type=theme">

                        <div class="icon">
                            <i class="fa-solid fa-palette"></i>
                        </div>

                        <span class="text">
                            Themes
                        </span>

                    </a>

                </div>

            </div>


            <a href="http://localhost/ALL_PROJECTS/Library/admin/etudiants/etudiants.php">

                <div class="icon">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>

                <span class="text">
                    Students
                </span>

            </a>


            <a href="http://localhost/ALL_PROJECTS/Library/admin/prets/prets.php">

                <div class="icon">
                    <i class="fa-solid fa-box"></i>
                </div>

                <span class="text">
                    Loans
                </span>

            </a>

        </div>

    </div>


    <div class="sidebar-footer">

        <a href="http://localhost/ALL_PROJECTS/Library/logout.php">

            <div class="icon">
                <i class="fa-solid fa-right-from-bracket"></i>
            </div>

            <span class="text">
                Logout
            </span>

        </a>

    </div>

</div>


<script>

    function toggleSidebar() {

        document
            .getElementById("sidebar")
            .classList
            .toggle("collapsed");

    }

</script>