<?php
// 引入数据库连接配置（让模型能访问数据库）
require_once '../Config/db.php';

// 部落模型类：专门处理部落相关的数据库操作
class TribeModel {
    // 定义一个变量存数据库连接
    private $pdo;

    // 构造函数：创建模型对象时自动连接数据库
    public function __construct() {
        global $pdo; // 引用db.php里的全局数据库连接
        $this->pdo = $pdo; // 把连接赋值给当前类的变量
    }
// 用户加入部落
public function joinTribe($userId, $tribeId) {
    try {
        $sql = "INSERT INTO user_tribe (user_id, tribe_id) VALUES (:user_id, :tribe_id)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':tribe_id', $tribeId);
        $stmt->execute();
        return true; // 加入成功
    } catch(PDOException $e) {
        // 若重复加入（触发UNIQUE约束），返回false
        return false;
    }
}

// 检查用户是否已加入该部落
public function isJoined($userId, $tribeId) {
    $sql = "SELECT * FROM user_tribe WHERE user_id = :user_id AND tribe_id = :tribe_id";
    $stmt = $this->pdo->prepare($sql);
    $stmt->bindParam(':user_id', $userId);
    $stmt->bindParam(':tribe_id', $tribeId);
    $stmt->execute();
    return $stmt->rowCount() > 0; // 已加入返回true，否则false
}
    // 方法1：查询所有部落（给部落列表页用）
    public function getAllTribes() {
        // SQL语句：查询tribes表的所有数据，按ID排序
        $sql = "SELECT * FROM tribes ORDER BY id ASC";
        // 执行SQL查询
        $stmt = $this->pdo->query($sql);
        // 返回查询结果（数组格式，方便视图展示）
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 方法2：根据部落ID查询单个部落（给部落详情页用）
    public function getTribeById($id) {
        // 预处理SQL（防止SQL注入，论文里可写安全优化）
        $sql = "SELECT * FROM tribes WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id); // 绑定参数（把传入的ID替换到SQL里）
        $stmt->execute(); // 执行查询
        return $stmt->fetch(PDO::FETCH_ASSOC); // 返回单个部落数据
    }

    // 方法3：查询热门推荐部落（给首页用）
    public function getRecommendTribes() {
        // 关联查询：从tribes表和tribe_recommend表取数据（推荐3个）
        $sql = "SELECT t.*, tr.recommend_img FROM tribes t 
                JOIN tribe_recommend tr ON t.id = tr.tribe_id 
                LIMIT 3";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>