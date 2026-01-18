<?php
require_once '../Model/PostModel.php';

class PostController {
    // 1. 显示发布动态页面
    public function showPublishPage() {
        require_once '../View/publish.php';
    }

    // 2. 处理发布动态（接收表单提交的数据）
    public function publishPost() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // 收集表单数据
            $data = [
                'title' => $_POST['title'],
                'tribe_id' => $_POST['interest-type'],
                'user_id' => 1, // 固定测试用户ID（小团子）
                'content' => $_POST['content'],
                'img' => '../Public/images/post_' . time() . '.jpg', // 图片路径（简化处理）
                'publish_time' => date('Y-m-d H:i:s') // 当前时间
            ];

            // 调用模型插入数据
            $postModel = new PostModel();
            $result = $postModel->addPost($data);

            // 发布成功后跳转到部落列表页
            if ($result) {
                header("Location: TribeController.php?action=list");
                exit;
            } else {
                echo "发布失败！";
            }
        }
    }
}

// 接收请求
$postController = new PostController();
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    switch ($action) {
        case 'showPublish':
            $postController->showPublishPage();
            break;
        case 'doPublish':
            $postController->publishPost();
            break;
    }
}
?>