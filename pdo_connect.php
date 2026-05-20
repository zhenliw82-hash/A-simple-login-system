<?php
$host = "localhost";
$dbname = "web考核";
$username = "root";
$password = "root";
$charset = "utf8mb4";
$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,//表明错误模式：静默/警告/抛出异常
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,//pdo从数据库查询数据之后，默认返回类型：关联数组/
    PDO::ATTR_EMULATE_PREPARES => false,//禁止模拟预处理
];
try{
    $pdo = new PDO($dsn, $username, $password, $options);
    echo "数据库连接成功";
}catch (PDOException $e){
    die("数据库连接失败".$e->getMessage());
}