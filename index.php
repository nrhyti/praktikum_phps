<!DOCTYPE html>
<html lang="en">
<head>
    <?php include "components/head.php" ?>
</head>

<style>
.sidebar {
    transition: all 0.3s ease;
}

.sidebar.toggled {
    width: 90px !important;
    overflow: hidden;
}

.sidebar.toggled .sidebar-brand-text,
.sidebar.toggled .collapse-inner,
.sidebar.toggled .nav-link span,
.sidebar.toggled .sidebar-heading {
    display: none !important;
}

.sidebar.toggled .nav-item {
    text-align: center;
}

.sidebar.toggled .nav-link {
    padding: 15px;
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const toggleBtn = document.getElementById("sidebarToggle");
    const sidebar = document.querySelector(".sidebar");

    toggleBtn.addEventListener("click", function () {

        sidebar.classList.toggle("toggled");

    });

});
</script>

<body id="page-top">
    <div id="wrapper">
        <?php include "components/sidebar.php" ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php include "components/nav.php" ?>
                <div class="container-fluid">
                    <h1 class="h3 mb-4 text-gray-800">
                        <?php include "routes.php" ?>
                    </h1>
                </div>
            </div>
            <?php include "components/footer.php" ?>
        </div>
    </div>
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>
    <?php include "components/logout.php" ?>
    <?php include "components/scripts.php" ?>
</body>
</html>