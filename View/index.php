<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>校园小众兴趣部落 - 首页</title>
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

    <!-- 滚动文字链接 -->
    <marquee behavior="scroll" direction="left" scrollamount="5" class="scroll-text">
        <a href="../Controller/TribeController.php?action=detail&id=1">手账部落新活动上线啦！参与打卡赢取定制贴纸~</a> | 
        <a href="../Controller/PostController.php?action=showPublish">发布你的小众兴趣作品，累计3篇可兑换校园周边礼品~</a> |
        <a href="../Controller/TribeController.php?action=detail&id=2">复古相机部落摄影展将于本周六在图书馆举办，欢迎围观！</a>
    </marquee>

    <!-- 动态图片轮播 -->
    <div class="slider">
        <div class="slides">
            <img src="../Public/images/1.jpg" alt="兴趣部落宣传图1">
            <img src="../Public/images/2.jpg" alt="兴趣部落宣传图2">
            <img src="../Public/images/3.jpg" alt="兴趣部落宣传图3">
            <img src="../Public/images/4.jpg" alt="兴趣部落宣传图4">
            <img src="../Public/images/5.jpg" alt="兴趣部落宣传图5">
        </div>
    </div>

    <!-- 功能按钮 -->
    <div class="btn-group">
        <a href="../Controller/TribeController.php?action=list" class="btn">探索部落</a>
        <a href="../Controller/PostController.php?action=showPublish" class="btn">发布动态</a>
        <a href="../Controller/UserController.php?action=myCenter" class="btn">我的中心</a>
    </div>

   <!-- 热门部落推荐 -->
<div class="hot-interest">
    <h2>热门部落推荐</h2>
    <div class="hot-list">
        <?php foreach ($recommendTribes as $tribe) : ?>
        <div class="hot-item">
            <img src="<?php echo $tribe['recommend_img'] ?? '../Public/images/default.jpg'; ?>" alt="<?php echo $tribe['name']; ?>">
            <h3><a href="../Controller/TribeController.php?action=detail&id=<?php echo $tribe['id']; ?>"><?php echo $tribe['name']; ?></a></h3>
            <p>成员：<?php echo $tribe['member_count']; ?>人 | 动态：<?php echo rand(50, 200); ?>条</p>
        </div>
        <?php endforeach; ?>
    </div>
</div>

    <!-- 页脚 -->
    <footer class="footer">
        <p>校园小众兴趣部落平台 © lrx 版权所有</p>
    </footer>
</body>
</html>