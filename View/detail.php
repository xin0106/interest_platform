<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>手账部落 - 详情页</title>
    <link rel="stylesheet" href="../Public/style.css">
</head>
<body>
    <!-- 导航栏 -->
<nav class="nav">
    <a href="../Controller/TribeController.php?action=recommend" class="nav-logo">兴趣部落</a>
    <div class="nav-list">
        <a href="../Controller/TribeController.php?action=recommend">首页</a>
        <a href="../Controller/TribeController.php?action=list">部落列表</a>
        <a href="../Controller/PostController.php?action=showPublish">发布动态</a>
        <a href="../Controller/UserController.php?action=myCenter">个人中心</a>
        <a href="../View/about.php">关于我们</a> 
    </div>
</nav>v

   <!-- 部落头部信息 -->
<div class="detail-header">
    <img src="<?php echo $tribe['cover']; ?>" alt="<?php echo $tribe['name']; ?>" class="detail-cover">
    <div class="detail-info">
        <h1><?php echo $tribe['name']; ?></h1>
        <p>成立时间：<?php echo $tribe['create_time']; ?></p>
        <p>成员数量：<?php echo $tribe['member_count']; ?>人</p>
        <p>部落简介：<?php echo $tribe['intro']; ?></p>
        <?php
$userId = 1; // 测试用户ID
$tribeModel = new TribeModel();
$isJoined = $tribeModel->isJoined($userId, $tribe['id']);
?>
<?php if ($isJoined) : ?>
    <button class="btn join-btn" disabled>已加入部落</button>
<?php else : ?>
    <a href="../Controller/TribeController.php?action=join&tribe_id=<?php echo $tribe['id']; ?>" class="btn join-btn">加入部落</a>
<?php endif; ?>
    </div>
</div>

<!-- 部落动态 -->
<div class="detail-posts">
    <h2>部落最新动态</h2>
    <?php foreach ($posts as $post) : ?>
    <div class="post-item">
        <div class="post-header">
            <img src="<?php echo $post['avatar']; ?>" alt="<?php echo $post['username']; ?>" class="post-avatar">
            <div class="post-author">
                <h3><?php echo $post['username']; ?></h3>
                <p><?php echo $post['publish_time']; ?></p>
            </div>
        </div>
        <div class="post-content">
            <p><?php echo $post['content']; ?></p>
            <?php if (!empty($post['img'])) : ?>
            <img src="<?php echo $post['img']; ?>" alt="动态图片" class="post-img">
            <?php endif; ?>
        </div>
        <div class="post-footer">
            <span>点赞(<?php echo $post['like_count']; ?>)</span> | <span>评论(<?php echo $post['comment_count']; ?>)</span>
        </div>
    </div>
    <?php endforeach; ?>
</div>

    <!-- 页脚 -->
    <footer class="footer">
        <p>校园小众兴趣部落平台 © lrx 版权所有</p>
    </footer>
</body>
</html>