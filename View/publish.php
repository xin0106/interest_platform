<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>发布动态</title>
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

   <!-- 发布表单 -->
<div class="publish-container">
    <h1 class="page-title">发布部落动态</h1>
    <form action="../Controller/PostController.php?action=doPublish" method="post" class="publish-form" enctype="multipart/form-data">
        <div class="form-item">
            <label for="title">动态标题：</label>
            <input type="text" id="title" name="title" required placeholder="请输入动态标题（10-30字）">
        </div>
        <div class="form-item">
            <label for="interest-type">所属部落：</label>
            <select id="interest-type" name="interest-type" required>
                <option value="">请选择部落</option>
                <option value="1">手账部落</option> 
                <option value="2">复古相机部落</option>
                <option value="3">植物养护部落</option>
                <option value="4">小众书籍部落</option>
                <option value="5">手工皮具部落</option>
            </select>
        </div>
        <div class="form-item">
            <label for="content">动态内容：</label>
            <textarea id="content" name="content" rows="10" required placeholder="分享你的作品、技巧或感悟吧～"></textarea>
        </div>
        <div class="form-item">
            <label for="img">上传图片（可选）：</label>
            <input type="file" id="img" name="img" accept="image/jpg,image/png,image/jpeg" class="img-upload">
            <p class="tip">支持JPG、PNG格式，单张图片不超过5MB</p>
        </div>
        <div class="form-item">
            <label for="tags">添加标签（可选）：</label>
            <input type="text" id="tags" name="tags" placeholder="多个标签用逗号分隔，如：手账,排版,素材">
        </div>
        <div class="form-btn">
            <input type="submit" value="发布动态" class="btn">
            <input type="reset" value="重置内容" class="btn reset-btn">
        </div>
    </form>
</div>

    <!-- 页脚 -->
    <footer class="footer">
        <p>校园小众兴趣部落平台 © lrx 版权所有</p>
    </footer>
</body>
</html>