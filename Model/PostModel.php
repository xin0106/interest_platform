<?php
// 引入数据库连接
require_once '../Config/db.php';

// 动态模型类：处理动态相关的数据库操作（查询、发布等）
class PostModel {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    // 方法1：查询某个部落的所有动态（给部落详情页用）
    public function getPostsByTribeId($tribe_id) {
        // 关联查询：动态表+用户表（获取发布者用户名和头像）
        $sql = "SELECT p.*, u.username, u.avatar FROM posts p 
                JOIN users u ON p.user_id = u.id 
                WHERE p.tribe_id = :tribe_id 
                ORDER BY p.publish_time DESC"; // 按发布时间倒序（最新的在前面）
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':tribe_id', $tribe_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 方法2：查询某个用户的所有动态（给个人中心用）
    public function getPostsByUserId($user_id) {
        $sql = "SELECT * FROM posts WHERE user_id = :user_id ORDER BY publish_time DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 方法3：发布新动态（给发布动态页用）
    public function addPost($data) {
        // SQL插入语句：把表单数据插入posts表
        $sql = "INSERT INTO posts (title, tribe_id, user_id, content, img, publish_time) 
                VALUES (:title, :tribe_id, :user_id, :content, :img, :publish_time)";
        $stmt = $this->pdo->prepare($sql);
        // 绑定所有表单数据（一一对应）
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':tribe_id', $data['tribe_id']);
        $stmt->bindParam(':user_id', $data['user_id']);
        $stmt->bindParam(':content', $data['content']);
        $stmt->bindParam(':img', $data['img']);
        $stmt->bindParam(':publish_time', $data['publish_time']);
        return $stmt->execute(); // 执行插入，返回成功（true）/失败（false）
    }
}
?>