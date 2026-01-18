<?php
// 数据库连接配置
$host = 'localhost'; // 数据库地址
$dbname = 'interest_platform'; // 数据库名
$username = 'root'; // 数据库用户名
$password = ''; // 数据库密码

try {
    // 建立数据库连接（PDO方式，简单稳定）
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    // 设置错误模式：抛出异常
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // 连接失败时提示错误
    die("数据库连接失败：" . $e->getMessage());
}
?>