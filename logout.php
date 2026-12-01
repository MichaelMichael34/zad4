<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuwanie sesji</title>
</head>

<?php
session_start();
session_unset();
session_destroy();
header("Location: login.php");
exit;

?>

</html>