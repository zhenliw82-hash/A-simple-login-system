<?php
require_once 'pdo_connect.php';
require_once 'test_input.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = test_input($_POST['username'] ?? '');
    $email    = test_input($_POST['email'] ?? '');
    $newPassword = $_POST['new_password'] ?? '';

    if ($username === '' || $email === '' || $newPassword === '') {
        $msg = '用户名、邮箱、新密码都不能为空！';
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = '邮箱格式不正确！';
    }
    else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND email = ?");
        $stmt->execute([$username, $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $msg = '用户名与邮箱不匹配或不存在！';
        } else {
            if (password_verify($newPassword, $user['password'])) {
                $msg = '新密码不能与旧密码相同，请更换新密码！';
            } else {
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                $updateStmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = ?");
                $updateStmt->execute([$hashedPassword, $username]);

                $msg = '密码重置成功！请返回登录！';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>重置密码</title>
    <style>
        /* 全局样式：统一所有标签的默认样式 */
        * {
            margin: 0;            /* 清除标签默认外边距 */
            padding: 0;           /* 清除标签默认内边距 */
            box-sizing: border-box;/* 边框和内边距不撑开盒子 */
            font-family: "Microsoft YaHei", sans-serif; /* 统一字体：微软雅黑 */
        }

        /* 页面整体样式 */
        body {
            background-image: url("t0.jpg"); /* 设置背景图片 */
            background-size: cover;          /* 背景图铺满屏幕 */
            background-position: center;     /* 背景图居中 */
            background-repeat: no-repeat;    /* 背景图不重复 */
            background-attachment: fixed;   /* 滚动页面时背景不动 */
            min-height: 100vh;              /* 最小高度 = 屏幕高度 */
            display: flex;                  /* 弹性布局 */
            flex-direction: column;         /* 子元素垂直排列 */
            align-items: center;            /* 水平居中 */
            justify-content: center;        /* 垂直居中 */
            padding: 20px;                  /* 页面边距，防止小屏幕贴边 */
        }

        /* 重置密码盒子样式 */
        .reset-box {
            background: rgba(255, 255, 255, 0.85); /* 白色半透明背景（0.85不透明度） */
            padding: 45px 50px;          /* 内边距：上下45px，左右50px */
            border-radius: 12px;         /* 边框圆角12px */
            box-shadow: 0 0 20px rgba(0,0,0,0.2); /* 盒子阴影：黑色、透明度0.2、模糊20px */
            backdrop-filter: blur(5px);  /* 背景模糊5px（毛玻璃效果） */
            text-align: center;          /* 文字居中 */
            width: 100%;                 /* 宽度100%自适应 */
            max-width: 420px;            /* 最大宽度420px */
        }

        /* 标题样式 */
        h2 {
            color: #333;                 /* 文字颜色：深灰色 */
            margin-bottom: 25px;        /* 底部外边距25px */
            font-size: 24px;            /* 字体大小24px */
        }

        /* 提示信息默认样式（错误提示） */
        .msg {
            font-weight: bold;           /* 文字加粗 */
            margin-bottom: 15px;        /* 底部外边距15px */
            color: #e63946;              /* 文字颜色：红色 */
        }

        /* 成功提示样式 */
        .msg.success {
            color: #2a9d8f;              /* 文字颜色：绿色 */
        }

        /* 段落通用样式 */
        p {
            margin-bottom: 18px;        /* 底部外边距18px */
            text-align: left;           /* 文字左对齐 */
        }

        /* 输入框样式（文本、邮箱、密码） */
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;                 /* 宽度占满父容器 */
            padding: 12px 15px;          /* 内边距：上下12px，左右15px */
            border: 1px solid #ddd;      /* 边框：1px 浅灰色实线 */
            border-radius: 6px;          /* 边框圆角6px */
            font-size: 15px;             /* 字体大小15px */
            outline: none;               /* 去掉点击后的默认高亮边框 */
            transition: border 0.3s;     /* 边框颜色0.3秒平滑过渡 */
        }

        /* 输入框获得焦点（点击）时 */
        input:focus {
            border-color: #457b9d;       /* 边框变为蓝色 */
        }

        /* 提交按钮样式 */
        input[type="submit"] {
            width: 100%;                 /* 宽度100% */
            padding: 12px;               /* 内边距12px */
            background: #457b9d;         /* 背景色：蓝色 */
            color: #fff;                 /* 文字颜色：白色 */
            border: none;                /* 去掉默认边框 */
            border-radius: 6px;          /* 圆角6px */
            font-size: 16px;             /* 字体大小16px */
            cursor: pointer;             /* 鼠标悬浮变成小手 */
            transition: background 0.3s; /* 背景色0.3秒平滑过渡 */
        }

        /* 按钮鼠标悬浮时 */
        input[type="submit"]:hover {
            background: #1d3557;         /* 背景色变深 */
        }

        /* 链接样式 */
        a {
            color: #457b9d;              /* 文字颜色：蓝色 */
            text-decoration: none;        /* 去掉下划线 */
            font-size: 14px;             /* 字体大小14px */
            margin: 0 6px;               /* 左右外边距6px */
        }

        /* 链接鼠标悬浮时 */
        a:hover {
            text-decoration: underline;  /* 显示下划线 */
        }
    </style>
</head>
<body>
<div class="reset-box">
    <h2>重置密码</h2>
    <?php if ($msg): ?>
        <p class="msg <?php echo str_contains($msg, '成功') ? 'success' : ''; ?>">
            <?php echo test_input($msg); ?>
        </p>
    <?php endif; ?>

    <form method="post">
        <p>用户名：<input type="text" name="username" required></p>
        <p>邮箱：<input type="email" name="email" required></p>
        <p>新密码：<input type="password" name="new_password" required></p>
        <p><input type="submit" value="重置密码"></p>
    </form>
    <p><a href="login.php">返回登录</a> | <a href="register.php">注册账号</a></p>
</div>
</body>
</html>