<?php
session_start();
require_once "test_input.php";

if (empty($_SESSION['username'])) {
    header("refresh:3;url=login.php");
    echo '<p style="color:red">你未进行登录!!</p>';
    exit();
}

if(isset($_GET['logout'])){
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <title>欢迎页面</title>
    <meta charset="UTF-8">
    <style>
        /* 全局样式：重置所有元素默认样式 */
        * {
            margin: 0;            /* 清除所有元素默认外边距 */
            padding: 0;           /* 清除所有元素默认内边距 */
            box-sizing: border-box;/* 边框和内边距不会撑开盒子宽度 */
            font-family: "Microsoft YaHei", sans-serif; /* 统一使用微软雅黑字体 */
        }

        /* 页面主体样式 */
        body {
            background-image: url("t1.jpg"); /* 设置页面背景图片 */
            background-size: cover;          /* 背景图片自动铺满整个屏幕 */
            background-position: center;     /* 背景图片居中显示 */
            background-repeat: no-repeat;    /* 背景图片不重复平铺 */
            background-attachment: fixed;   /* 页面滚动时背景固定不动 */
            min-height: 100vh;              /* 最小高度等于屏幕高度 */
            display: flex;                  /* 弹性布局，方便居中 */
            flex-direction: column;         /* 子元素垂直排列 */
            align-items: center;            /* 水平居中 */
            justify-content: center;        /* 垂直居中 */
            padding: 20px;                  /* 页面边距，防止小屏幕贴边 */
        }

        /* 欢迎页面容器盒子 */
        .welcome-box {
            background: rgba(255, 255, 255, 0.85); /* 白色半透明背景，透明度0.85 */
            padding: 50px 60px;          /* 内边距：上下50px，左右60px */
            border-radius: 12px;         /* 边框圆角12px，边角变圆 */
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2); /* 盒子阴影：黑色、透明度0.2、模糊20px */
            backdrop-filter: blur(5px);  /* 背景模糊5px，毛玻璃效果 */
            text-align: center;          /* 盒子内文字居中 */
            width: 100%;                 /* 宽度占满父容器 */
            max-width: 550px;            /* 最大宽度550px，避免大屏过宽 */
        }

        /* 提示文字样式 */
        .tip {
            font-size: 18px;             /* 字体大小18px */
            margin-bottom: 30px;        /* 底部外边距30px */
            line-height: 1.6;           /* 行高1.6倍，文字更舒展 */
        }

        /* 管理员绿色提示 */
        .tip.green {
            color: #2a9d8f;              /* 文字颜色：绿色 */
            font-weight: bold;           /* 文字加粗 */
        }

        /* 普通用户红色提示 */
        .tip.red {
            color: #e63946;              /* 文字颜色：红色 */
            font-weight: bold;           /* 文字加粗 */
        }

        /* 按钮通用样式 */
        .btn {
            padding: 12px 24px;          /* 内边距：上下12px，左右24px */
            margin: 8px;                 /* 外边距8px，按钮之间留空隙 */
            border: none;                /* 去掉默认边框 */
            border-radius: 6px;          /* 按钮圆角6px */
            font-size: 16px;             /* 字体大小16px */
            cursor: pointer;             /* 鼠标悬浮变成小手 */
            transition: all 0.3s;        /* 所有样式变化0.3秒平滑过渡 */
        }

        /* 退出登录按钮（红色） */
        .btn-logout {
            background: #e63946;         /* 背景色：红色 */
            color: #fff;                 /* 文字颜色：白色 */
        }

        /* 管理员面板按钮（蓝色） */
        .btn-admin {
            background: #457b9d;         /* 背景色：蓝色 */
            color: #fff;                 /* 文字颜色：白色 */
        }

        /* 留言板按钮（绿色） */
        .btn-message {
            background: #2a9d8f;         /* 背景色：绿色 */
            color: #fff;                 /* 文字颜色：白色 */
        }

        /* 修改密码按钮（橙色） */
        .btn-reset {
            background: #f4a261;         /* 背景色：橙色 */
            color: #fff;                 /* 文字颜色：白色 */
        }

        /* 按钮鼠标悬浮效果 */
        .btn:hover {
            opacity: 0.9;                /* 透明度变为0.9，稍微变暗 */
            transform: translateY(-2px); /* 按钮向上移动2px，悬浮动效 */
        }
    </style>
</head>
<body>

<div class="welcome-box">
    <?php if ($_SESSION['char'] === "admin"): ?>
        <p class="tip green">你好，管理员 <?php echo test_input($_SESSION["username"]); ?>，欢迎登录</p>
    <?php else: ?>
        <p class="tip red">欢迎 <?php echo test_input($_SESSION["username"]); ?> 登录</p>
        <button class="btn btn-message" onclick="window.location.href='message.php'">留言板</button>
        <button class="btn btn-reset" onclick="window.location.href='change.php'">修改密码</button>
        <button class="btn btn-logout" onclick="window.location.href='?logout=1'">退出登录</button>
        <br><br>
    <?php endif; ?>

    <?php if ($_SESSION['char'] === "admin"): ?>
        <button class="btn btn-admin" onclick="window.location.href='admin.php'">管理员面板</button>
    <?php endif; ?>
</div>

</body>
</html>