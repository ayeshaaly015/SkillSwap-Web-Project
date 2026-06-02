<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user_name = $_SESSION['user_name'] ?? 'User';

$current_page = basename($_SERVER['PHP_SELF']);
?>

<style>

/* SIDEBAR */
.sidebar{
    width:270px;
    height:100vh;
    position:fixed;
    left:0;
    top:0;
    background:linear-gradient(180deg,#1e3a8a,#1d4ed8);
    padding:22px 18px;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
    box-shadow:5px 0 30px rgba(0,0,0,.08);
    z-index:1000;
}

/* LOGO */
.sidebar-top{
    width:100%;
}

.sidebar-logo{
    display:flex;
    align-items:center;
    gap:14px;
    margin-bottom:35px;
    padding:10px;
}

.logo-icon{
    width:52px;
    height:52px;
    border-radius:16px;
    background:rgba(255,255,255,.12);
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:22px;
}

.logo-text{
    color:white;
    font-size:30px;
    font-weight:700;
}

.logo-text span{
    color:#93c5fd;
}

/* SECTION TITLE */
.sidebar-title{
    color:#bfdbfe;
    font-size:12px;
    text-transform:uppercase;
    letter-spacing:1px;
    margin-bottom:18px;
    padding-left:10px;
}

/* MENU */
.sidebar-nav{
    list-style:none;
}

.sidebar-nav li{
    margin-bottom:12px;
}

.sidebar-nav a{
    text-decoration:none;
    display:flex;
    align-items:center;
    gap:15px;
    color:#dbeafe;
    padding:15px;
    border-radius:20px;
    transition:.3s;
    font-size:15px;
    font-weight:500;
}

.sidebar-nav a:hover{
    background:rgba(255,255,255,.12);
    color:white;
    transform:translateX(4px);
}

/* ACTIVE MENU */
.sidebar-nav li.active a{
    background:rgba(255,255,255,.15);
    color:white;
    box-shadow:0 10px 25px rgba(0,0,0,.1);
}

/* ICON BOX */
.nav-icon{
    width:44px;
    height:44px;
    border-radius:14px;
    background:rgba(255,255,255,.12);
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:18px;
}

/* LOGOUT */
.logout-item{
    margin-top:15px;
}

.logout-item a{
    color:#fecaca;
}

.logout-item a:hover{
    background:rgba(239,68,68,.15);
}

/* USER FOOTER */
.sidebar-footer{
    background:rgba(255,255,255,.08);
    border-radius:22px;
    padding:14px;
    margin-top:20px;
}

.sidebar-user{
    display:flex;
    align-items:center;
    gap:12px;
}

.user-avatar{
    width:50px;
    height:50px;
    border-radius:16px;
    background:white;
    color:#2563eb;
    font-size:20px;
    font-weight:700;
    display:flex;
    justify-content:center;
    align-items:center;
}

.user-info h4{
    color:white;
    font-size:14px;
    font-weight:600;
}

.user-info p{
    color:#cbd5e1;
    font-size:12px;
}

/* RESPONSIVE */
@media(max-width:850px){

.sidebar{
    width:90px;
}

.logo-text,
.sidebar-title,
.user-info{
    display:none;
}

.sidebar-nav a{
    justify-content:center;
}

.sidebar-footer{
    padding:10px;
}

}

</style>

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="sidebar-top">

        <!-- LOGO -->
        <div class="sidebar-logo">

            <div class="logo-icon">
                <i class="fa-solid fa-shuffle"></i>
            </div>

            <div class="logo-text">
                Skill<span>Swap</span>
            </div>

        </div>

        <div class="sidebar-title">
            Main Menu
        </div>

        <!-- MENU -->
        <ul class="sidebar-nav">

            <li class="<?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
                <a href="dashboard.php">
                    <span class="nav-icon">
                        <i class="fa-solid fa-house"></i>
                    </span>
                    Dashboard
                </a>
            </li>

            <li class="<?= ($current_page == 'profile_management.php') ? 'active' : '' ?>">
                <a href="profile_management.php">
                    <span class="nav-icon">
                        <i class="fa-solid fa-user-pen"></i>
                    </span>
                    Profile Management
                </a>
            </li>

            <li class="<?= ($current_page == 'skill_management.php') ? 'active' : '' ?>">
                <a href="skill_management.php">
                    <span class="nav-icon">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                    </span>
                    Skill Management
                </a>
            </li>

            <li class="<?= ($current_page == 'exchange_requests.php') ? 'active' : '' ?>">
                <a href="exchange_requests.php">
                    <span class="nav-icon">
                        <i class="fa-solid fa-arrow-right-arrow-left"></i>
                    </span>
                    Exchange Requests
                </a>
            </li>

            <li class="<?= ($current_page == 'request_information.php') ? 'active' : '' ?>">
                <a href="request_information.php">
                    <span class="nav-icon">
                        <i class="fa-solid fa-circle-info"></i>
                    </span>
                    Request Information
                </a>
            </li>

            <li class="<?= ($current_page == 'messages.php') ? 'active' : '' ?>">
                <a href="messages.php">
                    <span class="nav-icon">
                        <i class="fa-solid fa-message"></i>
                    </span>
                    Chat / Messages
                </a>
            </li>

            <li class="<?= ($current_page == 'reviews.php') ? 'active' : '' ?>">
                <a href="reviews.php">
                    <span class="nav-icon">
                        <i class="fa-solid fa-star"></i>
                    </span>
                    Ratings & Reviews
                </a>
            </li>

            <li class="logout-item">
                <a href="logout.php">
                    <span class="nav-icon">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </span>
                    Logout
                </a>
            </li>

        </ul>

    </div>

    <!-- FOOTER USER -->
    <div class="sidebar-footer">

        <div class="sidebar-user">

            <div class="user-avatar">
                <?php echo strtoupper(substr($user_name,0,1)); ?>
            </div>

            <div class="user-info">
                <h4>
                    <?php echo htmlspecialchars($user_name); ?>
                </h4>
                <p>SkillSwap Member</p>
            </div>

        </div>

    </div>

</aside>