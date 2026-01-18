<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>兴趣部落列表</title>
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
    <!-- 页面标题 -->
    <h1 class="page-title">全部兴趣部落</h1>

<!-- 部落列表表格 -->
<table border="1" cellpadding="10" cellspacing="0" class="interest-table">
    <tr>
        <th>部落名称</th>
        <th>成立时间</th>
        <th>成员数量</th>
        <th>部落简介</th>
        <th>最新活动</th>
        <th>操作</th>
    </tr>
    <?php foreach ($tribes as $tribe) : ?>
    <tr>
        <td><?php echo $tribe['name']; ?></td>
        <td><?php echo $tribe['create_time']; ?></td>
        <td><?php echo $tribe['member_count']; ?>人</td>
        <td><?php echo $tribe['intro']; ?></td>
        <td><?php echo $tribe['latest_activity']; ?></td>
        <td><a href="TribeController.php?action=detail&id=<?php echo $tribe['id']; ?>" class="btn small-btn">进入部落</a></td>
    </tr>
    <?php endforeach; ?>
</table>

    <!-- 页脚 -->
    <footer class="footer">
        <p>校园小众兴趣部落平台 © lrx 版权所有</p>
    </footer>
</body>
</html>