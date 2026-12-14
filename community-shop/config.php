
<?php

function db() {
    static $pdo = null;

    if ($pdo === null) {
        $host = "localhost";
        $dbname = "community_basket_shop";
        $username = "root";
        $password = "";

        try {
            $pdo = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $username,
                $password
            );

            $pdo->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $pdo->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

        } catch (PDOException $error) {
            die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ");
        }
    }

    return $pdo;
}

function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function money($amount) {
    return number_format((float)$amount, 2) . ' บาท';
}

?>
