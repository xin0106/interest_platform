<?php
// 引入对应的模型
require_once '../Model/TribeModel.php';
require_once '../Model/PostModel.php';

class TribeController {
    // 1. 显示所有部落（对应部落列表页）
    public function showAllTribes() {
        $tribeModel = new TribeModel(); // 实例化模型
        $tribes = $tribeModel->getAllTribes(); // 调用模型查询数据
        // 把数据传给视图，然后加载视图
        require_once '../View/interest-list.php';
    }

    // 2. 显示单个部落详情（对应详情页）
    public function showTribeDetail($id) {
        $tribeModel = new TribeModel();
        $postModel = new PostModel();
        $tribe = $tribeModel->getTribeById($id); // 查询部落信息
        $posts = $postModel->getPostsByTribeId($id); // 查询该部落的动态
        require_once '../View/detail.php';
    }

    // 3. 显示首页推荐部落
    public function showRecommendTribes() {
        $tribeModel = new TribeModel();
        $recommendTribes = $tribeModel->getRecommendTribes();
        require_once '../View/index.php';
    }

    // 4. 处理用户加入部落
    public function joinTribe() {
        $userId = 1; // 测试用户ID（固定为1，对应数据库users表的小团子）
        $tribeId = $_GET['tribe_id']; // 从页面获取部落ID

        $tribeModel = new TribeModel();
        // 检查是否已加入
        if ($tribeModel->isJoined($userId, $tribeId)) {
            echo "<script>alert('你已加入该部落！');window.history.back();</script>";
            exit;
        }
        // 执行加入操作
        $result = $tribeModel->joinTribe($userId, $tribeId);
        if ($result) {
            echo "<script>alert('加入部落成功！');window.history.back();</script>";
        } else {
            echo "<script>alert('加入失败，请稍后再试！');window.history.back();</script>";
        }
    }

    // 接收用户请求（所有case都在这里，内部调用类的方法）
    public function dispatch() {
        if (isset($_GET['action'])) {
            $action = $_GET['action'];
            switch ($action) {
                case 'list': // 显示部落列表
                    $this->showAllTribes();
                    break;
                case 'detail': // 显示部落详情
                    $id = $_GET['id']; // 接收部落ID
                    $this->showTribeDetail($id);
                    break;
                case 'recommend': // 首页推荐部落
                    $this->showRecommendTribes();
                    break;
                case 'join': // 处理加入部落
                    $this->joinTribe();
                    break;
                default: // 默认跳首页
                    $this->showRecommendTribes();
                    break;
            }
        } else {
            // 没有action参数时，默认显示首页
            $this->showRecommendTribes();
        }
    }
}

// 实例化控制器并执行请求分发
$tribeController = new TribeController();
$tribeController->dispatch();
?>