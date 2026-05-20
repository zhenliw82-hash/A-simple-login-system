<?php

include("pdo_connect.php");

$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'common user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

$result = $pdo->exec($sql);
if ($result !== false) {
    echo "users表创建成功";
} else {
    $error = $pdo->errorInfo();
    echo "users表创建失败：" . $error[2];
}
?>