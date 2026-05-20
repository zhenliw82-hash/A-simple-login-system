<?php
require_once 'pdo_connect.php';
require_once 'test_input.php';
session_start();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = test_input($_POST['username'] ?? '');
    $email    = test_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $role = 'common user';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = '邮箱格式不正确';
    } elseif ($username === '' || $password === '') {
        $msg = '用户名和密码不能为空';
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$username, $email, $hashedPassword, $role])) {
                $msg = '注册成功！请返回登录页登录';
            } else {
                $msg = '注册失败，请稍后重试';
            }
        } catch (PDOException $e) {
            if ($e->errorInfo[1] == 1062) {
                if (strpos($e->getMessage(), 'username') !== false) {
                    $msg = '用户名已被注册，请换一个';
                } elseif (strpos($e->getMessage(), 'email') !== false) {
                    $msg = '邮箱已被注册，请换一个';
                } else {
                    $msg = '用户名或邮箱已存在';
                }
            } else {
                $msg = '数据库错误，请稍后重试';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>用户注册</title>
    <style>
        /* 全局样式：重置所有元素默认样式 */
        * {
            margin: 0;            /* 清除所有元素默认外边距 */
            padding: 0;           /* 清除所有元素默认内边距 */
            box-sizing: border-box;/* 内边距和边框不会撑开元素宽度 */
            font-family: "Microsoft YaHei", sans-serif; /* 统一设置字体：微软雅黑 */
        }

        /* 页面整体背景与布局样式 */
        body {
            background-image: url("t0.jpg"); /* 设置页面背景图片 */
            background-size: cover;          /* 背景图片自动铺满整个屏幕 */
            background-position: center;     /* 背景图片居中显示 */
            background-repeat: no-repeat;    /* 背景图片不重复平铺 */
            background-attachment: fixed;   /* 滚动页面时背景固定不动 */
            min-height: 100vh;              /* 页面最小高度等于屏幕高度 */
            display: flex;                  /* 弹性布局，方便居中 */
            flex-direction: column;         /* 子元素垂直排列 */
            align-items: center;            /* 水平居中 */
            justify-content: center;        /* 垂直居中 */
            padding: 20px;                  /* 页面边距，防止小屏幕贴边 */
        }

        /* 注册表单容器：半透明毛玻璃效果 */
        .register-box {
            background: rgba(255, 255, 255, 0.85); /* 白色背景，透明度 0.85 */
            padding: 40px 50px;          /* 内边距：上下40px，左右50px */
            border-radius: 12px;         /* 边框圆角 12px，让边角变圆 */
            box-shadow: 0 0 20px rgba(0,0,0,0.2); /* 盒子阴影：黑色、透明度0.2、模糊20px */
            backdrop-filter: blur(5px);  /* 背景模糊 5px，实现毛玻璃效果 */
            text-align: center;          /* 盒子内文字默认居中 */
            width: 100%;                 /* 宽度占满父容器 */
            max-width: 420px;            /* 最大宽度 420px，避免在大屏上过宽 */
        }

        /* 标题样式 */
        h2 {
            color: #333;                 /* 文字颜色：深灰色 */
            margin-bottom: 25px;        /* 底部外边距 25px，与下方内容拉开距离 */
            font-size: 26px;            /* 字体大小 26px */
        }

        /* 提示信息样式（错误/成功） */
        .msg {
            color: #e63946;              /* 默认文字颜色：红色（错误提示） */
            font-weight: bold;           /* 文字加粗 */
            margin-bottom: 15px;        /* 底部外边距 15px */
            font-size: 15px;             /* 字体大小 15px */
        }

        /* 成功提示信息单独样式 */
        .msg.success {
            color: #2a9d8f;              /* 成功信息文字颜色：绿色 */
        }

        /* 段落通用样式 */
        p {
            margin-bottom: 18px;        /* 底部外边距 18px */
            text-align: left;           /* 文字左对齐 */
        }

        /* 输入框样式：文本、邮箱、密码框 */
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;                 /* 宽度占满父容器 */
            padding: 12px 15px;          /* 内边距：上下12px，左右15px */
            border: 1px solid #ddd;      /* 边框：1px 实线 浅灰色 */
            border-radius: 6px;          /* 边框圆角 6px */
            font-size: 15px;             /* 字体大小 15px */
            outline: none;               /* 去掉点击时默认的蓝色高亮边框 */
            transition: border 0.3s;     /* 边框颜色变化时 0.3 秒平滑过渡 */
        }

        /* 输入框获得焦点（点击）时的样式 */
        input:focus {
            border-color: #457b9d;       /* 边框颜色变为蓝色 */
        }

        /* 注册提交按钮样式 */
        input[type="submit"] {
            width: 100%;                 /* 宽度占满 */
            padding: 12px;               /* 内边距 12px */
            background: #457b9d;         /* 背景颜色：蓝色 */
            color: #fff;                 /* 文字颜色：白色 */
            border: none;                /* 去掉默认边框 */
            border-radius: 6px;          /* 圆角 6px */
            font-size: 16px;             /* 字体大小 16px */
            cursor: pointer;             /* 鼠标移上去变成小手形状 */
            transition: background 0.3s; /* 背景色变化 0.3 秒平滑过渡 */
        }

        /* 按钮鼠标悬浮时的样式 */
        input[type="submit"]:hover {
            background: #1d3557;         /* 背景色变深，提升交互效果 */
        }

        /* 链接（返回登录）样式 */
        a {
            color: #457b9d;              /* 文字颜色：蓝色 */
            text-decoration: none;        /* 去掉默认下划线 */
            font-size: 14px;             /* 字体大小 14px */
        }

        /* 链接鼠标悬浮时的样式 */
        a:hover {
            text-decoration: underline;  /* 显示下划线 */
        }
    </style>
</head>
<body>
<div class="register-box">
    <h2>用户注册</h2>

    <?php if ($msg): ?>
        <p class="msg <?php echo str_contains($msg, '成功') ? 'success' : '' ?>">
            <?php echo test_input($msg) ?>
        </p>
    <?php endif; ?>

    <form method="post">
        <p>用户名：<input type="text" name="username" required></p>
        <p>邮箱：<input type="email" name="email" required></p>
        <p>密码：<input type="password" name="password" required></p>

        <p><input type="submit" value="注册"></p>
        <p><a href="login.php">返回登录页</a></p>
    </form>
</div>
</body>
</html>