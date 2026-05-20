<?php
session_start();
require_once 'pdo_connect.php';
require_once 'test_input.php';

if (empty($_SESSION['username'])) {
    header("refresh:3;url=login.php");
    echo "<p style='color:red'>请先登录！</p>";
    exit();
}

$current_user = $_SESSION['username'];

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($new_password === '' || $confirm_password === '') {
        $msg = '密码不能为空';
    } elseif ($new_password !== $confirm_password) {
        $msg = '两次输入的密码不一致';
    } else {
        $stmt = $pdo->prepare("SELECT password FROM users WHERE username = ?");
        $stmt->execute([$current_user]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (password_verify($new_password, $user['password'])) {
            $msg = '新密码不能与旧密码相同，请更换！';
        } else {
            $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
            $updateStmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = ?");
            $updateStmt->execute([$hashedPassword, $current_user]);

            $msg = '密码修改成功！';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>修改密码</title>
    <style>
        /* 全局样式：重置所有元素默认样式 */
        * {
            margin: 0;            /* 清除元素默认外边距 */
            padding: 0;           /* 清除元素默认内边距 */
            box-sizing: border-box;/* 边框和内边距不撑开盒子 */
            font-family: "Microsoft YaHei", sans-serif; /* 统一字体：微软雅黑 */
        }

        /* 页面主体样式 */
        body {
            background-image: url("t0.jpg"); /* 设置背景图片 */
            background-size: cover;          /* 背景图铺满整个屏幕 */
            background-position: center;     /* 背景图居中显示 */
            background-repeat: no-repeat;    /* 背景图不重复平铺 */
            background-attachment: fixed;   /* 滚动页面时背景固定不动 */
            min-height: 100vh;              /* 最小高度占满屏幕高度 */
            display: flex;                  /* 弹性布局，方便居中 */
            flex-direction: column;         /* 子元素垂直排列 */
            align-items: center;            /* 水平居中 */
            justify-content: center;        /* 垂直居中 */
            padding: 20px;                  /* 页面边距，防止小屏幕贴边 */
        }

        /* 表单容器盒子（修改密码区域） */
        .box {
            background: rgba(255, 255, 255, 0.85); /* 白色半透明背景，透明度0.85 */
            padding: 45px 50px;          /* 内边距：上下45px，左右50px */
            border-radius: 12px;         /* 边框圆角12px，让边角变圆 */
            box-shadow: 0 0 20px rgba(0,0,0,0.2); /* 盒子阴影：黑色、透明度0.2、模糊20px */
            backdrop-filter: blur(5px);  /* 背景模糊5px，实现毛玻璃效果 */
            text-align: center;          /* 盒子内文字居中 */
            width: 100%;                 /* 宽度占满父容器 */
            max-width: 420px;            /* 最大宽度420px，避免大屏过宽 */
        }

        /* 标题样式 */
        h2 {
            margin-bottom: 25px;        /* 底部外边距25px，与下方内容拉开距离 */
            color: #333;                 /* 文字颜色：深灰色 */
        }

        /* 当前用户信息样式 */
        .user-info {
            font-size: 16px;             /* 字体大小16px */
            color: #2a9d8f;              /* 文字颜色：绿色 */
            font-weight: bold;           /* 文字加粗 */
            margin-bottom: 20px;        /* 底部外边距20px */
        }

        /* 提示信息默认样式（错误提示） */
        .msg {
            font-weight: bold;           /* 文字加粗 */
            margin-bottom: 15px;        /* 底部外边距15px */
            color: #e63946;              /* 文字颜色：红色 */
        }

        /* 成功提示信息样式 */
        .msg.success {
            color: #2a9d8f;              /* 文字颜色：绿色 */
        }

        /* 段落通用样式 */
        p {
            margin-bottom: 18px;        /* 底部外边距18px */
            text-align: left;           /* 文字左对齐 */
        }

        /* 所有输入框通用样式 */
        input {
            width: 100%;                 /* 宽度占满父容器 */
            padding: 12px 15px;          /* 内边距：上下12px，左右15px */
            border: 1px solid #ddd;      /* 边框：1px 浅灰色实线 */
            border-radius: 6px;          /* 边框圆角6px */
            font-size: 15px;             /* 字体大小15px */
            outline: none;               /* 去掉点击后的默认高亮边框 */
        }

        /* 输入框获得焦点（点击）时的样式 */
        input:focus {
            border-color: #457b9d;       /* 边框颜色变为蓝色 */
        }

        /* 提交按钮样式 */
        button {
            width: 100%;                 /* 宽度占满父容器 */
            padding: 12px;               /* 内边距12px */
            background: #457b9d;         /* 背景颜色：蓝色 */
            color: #fff;                 /* 文字颜色：白色 */
            border: none;                /* 去掉默认边框 */
            border-radius: 6px;          /* 圆角6px */
            font-size: 16px;             /* 字体大小16px */
            cursor: pointer;             /* 鼠标移上去变成小手 */
            transition: 0.3s;            /* 所有变化0.3秒平滑过渡 */
        }

        /* 按钮鼠标悬浮时 */
        button:hover {
            background: #1d3557;         /* 背景色变深 */
        }

        /* 返回首页链接样式 */
        a {
            display: inline-block;      /* 让链接可以设置上下边距 */
            margin-top: 15px;           /* 顶部外边距15px */
            color: #457b9d;              /* 文字颜色：蓝色 */
            text-decoration: none;        /* 去掉默认下划线 */
        }

        /* 链接鼠标悬浮时 */
        a:hover {
            text-decoration: underline;  /* 显示下划线 */
        }
    </style>
</head>
<body>
<div class="box">
    <h2>修改密码</h2>
    <p class="user-info">当前用户：<?php echo test_input($current_user); ?></p>

    <?php if ($msg): ?>
        <p class="msg <?php echo str_contains($msg, '成功') ? 'success' : '' ?>">
            <?php echo test_input($msg) ?>
        </p>
    <?php endif; ?>

    <form method="post">
        <p>新密码：<input type="password" name="new_password" required></p>
        <p>确认密码：<input type="password" name="confirm_password" required></p>
        <p><button type="submit">确认修改</button></p>
    </form>

    <a href="welcome.php">返回首页</a>
</div>
</body>
</html>