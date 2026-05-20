<?php
session_start();
require_once 'pdo_connect.php';
require_once "test_input.php";
$msg = '';

$remember_name = $_COOKIE['remember_name'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = test_input($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $is_login = false;
    $char = '';
    $user_id = '';

    if ($username === '' || $password === '') {
        $msg = '用户名和密码不能为空';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                $is_login = true;
                $user_id = $user['id'];
                $char = $user['role'];
            } else {
                $msg = '用户名或密码错误';
                $is_login = false;
            }
        } catch (PDOException $e) {
            $msg = '数据库异常，请稍后重试';
            $is_login = false;
        }
    }

    $remember = isset($_POST["remember"]) ? true : false;
    if($is_login){
        $_SESSION['user_id'] = $user_id;
        $_SESSION['username'] = $username;
        $_SESSION['char'] = $char;

        if($remember){
            setcookie("remember_name", $username, time()+3600*24*7);
        }else{
            setcookie("remember_name", "", time()-3600);
        }

        header("Location: welcome.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>用户登录</title>
    <style>
        /* 全局样式：作用于页面所有元素 */
        * {
            margin: 0;            /* 清除元素默认外边距 */
            padding: 0;           /* 清除元素默认内边距 */
            box-sizing: border-box;/* 内边距和边框不撑开元素宽度 */
            font-family: "Microsoft YaHei", sans-serif; /* 设置字体：微软雅黑 */
        }

        /* 页面主体样式 */
        body {
            background-image: url("t0.jpg"); /* 设置背景图片 */
            background-size: cover;          /* 背景图铺满整个屏幕 */
            background-position: center;     /* 背景图居中显示 */
            background-repeat: no-repeat;    /* 背景图不重复 */
            background-attachment: fixed;   /* 滚动页面时背景图固定不动 */
            min-height: 100vh;              /* 最小高度占满整个屏幕高度 */
            display: flex;                  /* 使用弹性布局 */
            flex-direction: column;         /* 子元素垂直排列 */
            align-items: center;            /* 水平居中 */
            justify-content: center;        /* 垂直居中 */
            padding: 20px;                  /* 页面边距，防止小屏幕贴边 */
        }

        /* 登录框容器样式 */
        .login-box {
            background: rgba(255, 255, 255, 0.85); /* 白色半透明背景（0.85透明度） */
            padding: 45px 50px;          /* 内边距：上下45px，左右50px */
            border-radius: 12px;         /* 边框圆角：12px */
            box-shadow: 0 0 20px rgba(0,0,0,0.2); /* 阴影：模糊20px，黑色透明度0.2 */
            backdrop-filter: blur(5px);  /* 背景模糊5px（毛玻璃效果） */
            text-align: center;          /* 文字居中 */
            width: 100%;                 /* 宽度占满父容器 */
            max-width: 420px;            /* 最大宽度420px（防止太宽） */
        }

        /* 标题样式 */
        h2 {
            color: #333;                 /* 文字颜色：深灰色 */
            margin-bottom: 25px;        /* 底部外边距25px（和下面内容拉开距离） */
            font-size: 26px;            /* 字体大小26px */
        }

        /* 错误提示信息样式 */
        .msg {
            color: #e63946;              /* 文字颜色：红色 */
            font-weight: bold;           /* 文字加粗 */
            margin-bottom: 15px;        /* 底部外边距15px */
        }

        /* 段落通用样式 */
        p {
            margin-bottom: 18px;        /* 底部外边距18px */
            text-align: left;           /* 文字左对齐 */
        }

        /* 文本框 & 密码框样式 */
        input[type="text"],
        input[type="password"] {
            width: 100%;                 /* 宽度占满父容器 */
            padding: 12px 15px;          /* 内边距：上下12px，左右15px */
            border: 1px solid #ddd;      /* 边框：1px 实线 浅灰色 */
            border-radius: 6px;          /* 边框圆角6px */
            font-size: 15px;             /* 字体大小15px */
            outline: none;               /* 去掉点击时默认的高亮边框 */
            transition: border 0.3s;     /* 边框变化时0.3秒平滑过渡 */
        }

        /* 输入框获得焦点时的样式 */
        input:focus {
            border-color: #457b9d;       /* 边框颜色变成蓝色 */
        }

        /* 提交按钮样式 */
        input[type="submit"] {
            width: 100%;                 /* 宽度占满 */
            padding: 12px;               /* 内边距12px */
            background: #457b9d;         /* 背景色：蓝色 */
            color: #fff;                 /* 文字颜色：白色 */
            border: none;                /* 去掉默认边框 */
            border-radius: 6px;          /* 圆角6px */
            font-size: 16px;             /* 字体大小16px */
            cursor: pointer;             /* 鼠标移上去变成小手 */
            transition: background 0.3s; /* 背景色变化0.3秒平滑过渡 */
        }

        /* 按钮鼠标悬浮样式 */
        input[type="submit"]:hover {
            background: #1d3557;         /* 背景色变深 */
        }

        /* 链接样式 */
        a {
            color: #457b9d;              /* 文字颜色蓝色 */
            text-decoration: none;        /* 去掉下划线 */
            font-size: 14px;             /* 字体大小14px */
            margin: 0 6px;               /* 左右外边距6px */
        }

        /* 链接鼠标悬浮样式 */
        a:hover {
            text-decoration: underline;  /* 显示下划线 */
        }
    </style>
</head>
<body>
<div class="login-box">
    <h2>用户登录</h2>
    <?php if ($msg) echo "<p class='msg'>$msg</p>"; ?>
    <form method="post">
        <p>用户名：<input type="text" name="username" value="<?php echo htmlspecialchars($remember_name) ?>" required></p>
        <p>密码：<input type="password" name="password" required></p>
        <p><label><input type="checkbox" name="remember" <?php if($remember_name) echo 'checked' ?> /> 记住我7天</label></p>
        <p><input type="submit" value="登录"></p>
    </form>
    <p><a href="register.php">注册账号</a> | <a href="change_password.php">重置密码</a></p>
</div>
</body>
</html>
