<?php
require_once '../Model/UserModel.php';
require_once '../Model/PostModel.php';

class UserController {
    // 显示个人中心
    public function showMyCenter() {
        $userId = 1; // 固定测试用户ID（小团子）
        $userModel = new UserModel();
        $postModel = new PostModel();
        $userInfo = $userModel->getUserById($userId); // 查询用户信息
        $myPosts = $postModel->getPostsByUserId($userId); // 查询用户发布的动态
        require_once '../View/my-center.php';
    }
}

// 接收请求
$userController = new UserController();
if (isset($_GET['action']) && $_GET['action'] === 'myCenter') {
    $userController->showMyCenter();
}
?>