<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        Admin Panel
    </title>

    <link
        rel="stylesheet"
        href="assets/css/global.css">

    <link
        rel="stylesheet"
        href="assets/css/dashboard.css">

    <link
        rel="stylesheet"
        href="assets/css/cards.css">
     <link
        rel="stylesheet"
        href="modules/profile/profile.css">
        
            <style>
        .index-back-button {
    position: relative;
    z-index: 10;
    margin-bottom: 12px;
}

.back-btn {
    display: inline-block;
    padding: 8px 18px;
    background: white;
    color: #fff;
    text-decoration: none;
    font-size: 18px;
    font-weight: 600;
    border-radius: 10px;
    transition: background 0.2s ease;
    color:black
}

.back-btn:hover {
    background: #1d55cf;
}

.page-header {
    position: relative;
    margin-top: 0;
}
    </style>


</head>

<body>
    


    <div class="admin-container">

        <?php
            include 'components/header.php';
        ?>

    <div class="index-back-button">
    <a href="../index.php" class="back-btn">
        ← Back
    </a>
</div>
        <?php
            include 'components/cards-grid.php';
        ?>
        <div id="moduleContainer"
            style="display:none;">

            <?php
                include
                'modules/profile/profile-page.php';
            ?>

        </div>

    </div>

    <script
        src="assets/js/dashboard.js">
    </script>
    <script src="assets/js/api.js"></script>
    <script
        src="modules/profile/profile.js">
    </script>

</body>

</html>