<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logowanie się</title>
</head>

<body>
    <form action="" method="POST">
        <label>Login:</label>
        <input type="text" name="login" placeholder="nazwa logowania" required><br>
        <label>Hasło: </label>
        <input type="password" name="haslo" placeholder="wpisz haslo" required><br>
        <label>Zapamiętaj mnie: <input type="checkbox" name="zapamietaj"></label>
        <button type="submit" name="przycisk">Sprawdz</button>
    </form>

    <?php
    session_start();
    if (isset($_POST['przycisk'])) {
        $login1 = $_POST['login'];
        $haslo = $_POST['haslo'];
        if ($login1 === "admin" && $haslo === "1234") {
            $_SESSION['login']=$login1;
            header("Location: panel.php");
            exit;
        } else {
            echo "nie są poprawne";
        }  
        }

        if(isset($_COOKIE['login'])){
            $login2 = $_COOKIE['login'];
        }else{
            $login2= "";
        }
    
    ?>
</body>

</html>