
    <?php
    if (isset($_SESSION['inloggad'])) {
        echo ("kontakt Anna");
    } else {
        echo ("logga in först");
    }
    ?>