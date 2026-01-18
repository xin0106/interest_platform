<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>个人中心</title>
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
</nav>

   <!-- 个人信息 -->
<div class="user-info">
    <img src="<?php echo $userInfo['avatar']; ?>" alt="<?php echo $userInfo['username']; ?>" class="user-avatar">
    <div class="user-detail">
        <h1>用户名：<?php echo $userInfo['username']; ?></h1>
        <p>加入时间：<?php echo $userInfo['join_time']; ?></p>
        <p>加入部落：<?php echo $userInfo['join_tribes']; ?></p>
        <p>发布动态：<?php echo $userInfo['post_count']; ?>条 | 获赞：<?php echo $userInfo['like_count']; ?>次</p>
        <button class="btn edit-btn">编辑资料</button>
    </div>
</div>

<!-- 我的动态 -->
<div class="my-posts">
    <h2>我的发布动态</h2>
    <?php foreach ($myPosts as $post) : ?>
    <div class="post-item">
        <div class="post-content">
            <h3><?php echo $post['title']; ?></h3>
            <p><?php echo $post['publish_time']; ?></p>
            <?php if (!empty($post['img'])) : ?>
            <img src="<?php echo $post['img']; ?>" alt="我的动态图片" class="post-img">
            <?php endif; ?>
            <div class="post-footer">
                <span>点赞(<?php echo $post['like_count']; ?>)</span> | <span>评论(<?php echo $post['comment_count']; ?>)</span> | <a href="#" class="edit-post">编辑</a> | <a href="#" class="delete-post">删除</a>
            </div>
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