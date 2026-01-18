<?php
// 引入数据库连接
require_once '../Config/db.php';

// 用户模型类：处理用户相关的数据库操作
class UserModel {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    // 方法：根据用户ID查询用户信息（给个人中心用）
    public function getUserById($id) {
        $sql = "SELECT * FROM users WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC); // 返回用户的所有信息（用户名、头像等）
    }
}
?>