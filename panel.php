<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel</title>
</head>

<body>
    <h1>aktywna sejsa session PANEL</h1>

    <?php

    session_start();
    if (isset($_SESSION['login'])) {
        echo "Witaj admin! Jeżeli chcesz sie wylogować nacisnij przycisk pod tekstem: <br>";
    } else {
        header("Location: login.php");
        exit;
    }

    if (isset($_POST['wyloguj'])) {
        header("Location: logout.php");
        exit;
    } else {
        echo "";
    }


    ?>
    <form action="" method="post">
    <button type="submit" name="wyloguj">Wyloguj</button>
    </form><br>
    <button><a href="login.php">Wróc do logowania</a></button>
</body>

</html>