<?php
session_start();
require_once "test_input.php";
require_once "pdo_connect.php";

if (empty($_SESSION['username'])) {
    header("refresh:3;url=login.php");
    echo '<p style="color:red">你未进行登录!!</p>';
    exit();
}

if ($_SESSION['char'] !== 'admin') {
    header("refresh:3;url=welcome.php");
    echo '<p style="color:red">权限不足，只有管理员可访问！</p>';
    exit();
}

if(isset($_GET['logout'])){
    session_destroy();
    header("refresh:0;url=login.php");
    exit();
}

if (isset($_GET['change_role_id'])) {
    $id = test_input($_GET['change_role_id']);

    $stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $newRole = ($user['role'] === 'admin') ? 'common user' : 'admin';
        $updateStmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
        $updateStmt->execute([$newRole, $id]);
    }

    header("Location: admin.php");
    exit;
}

if (isset($_GET['del_id'])) {
    $delId = test_input($_GET['del_id']);

    $checkSql = "SELECT username, role FROM users WHERE id = ?";
    $checkStmt = $pdo->prepare($checkSql);
    $checkStmt->execute([$delId]);
    $delUser = $checkStmt->fetch(PDO::FETCH_ASSOC);

    if ($delUser && $delUser['username'] !== 'admin') {
        $delSql = "DELETE FROM users WHERE id = ?";
        $delStmt = $pdo->prepare($delSql);
        $delStmt->execute([$delId]);
    }

    header("Location: admin.php");
    exit();
}

$sql = "SELECT id, username, email, role FROM users";
$stmt = $pdo->query($sql);
$userList = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<head>
    <title>管理员面板</title>
    <meta charset="UTF-8">
    <style>
        /* 全局样式：清除所有标签默认样式 */
        * {
            margin: 0;            /* 清除默认外边距 */
            padding: 0;           /* 清除默认内边距 */
            box-sizing: border-box;/* 边框和内边距不撑开盒子 */
            font-family: "Microsoft YaHei", sans-serif; /* 统一字体：微软雅黑 */
        }

        /* 页面主体背景与布局 */
        body {
            background-image: url("t2.jpg"); /* 设置背景图片 */
            background-size: cover;          /* 背景图铺满屏幕 */
            background-position: center;     /* 背景图居中 */
            background-repeat: no-repeat;    /* 背景图不重复 */
            background-attachment: fixed;   /* 滚动页面时背景固定 */
            min-height: 100vh;              /* 最小高度占满屏幕 */
            padding: 30px;                  /* 页面内边距 */
            display: flex;                  /* 弹性布局 */
            align-items: center;            /* 垂直居中 */
            justify-content: center;        /* 水平居中 */
        }

        /* 主容器（白色半透明卡片） */
        .container {
            background: rgba(255, 255, 255, 0.92); /* 白色背景，透明度0.92 */
            max-width: 900px;            /* 最大宽度900px */
            width: 100%;                 /* 宽度自适应100% */
            margin: 0 auto;              /* 水平居中 */
            padding: 45px 40px;          /* 内边距：上下45px，左右40px */
            border-radius: 16px;         /* 边框大圆角16px */
            box-shadow: 0 8px 32px rgba(0,0,0,0.15); /* 阴影：偏移0，模糊32px */
            backdrop-filter: blur(8px);  /* 背景模糊8px（毛玻璃） */
            border: 1px solid rgba(255,255,255,0.2); /* 半透明边框 */
        }

        /* 标题文字样式 */
        .title {
            color: #d83a3a;              /* 文字颜色：红色 */
            font-size: 24px;             /* 字体大小24px */
            margin-bottom: 25px;        /* 底部外边距25px */
            font-weight: 600;            /* 字体加粗 */
        }

        /* 按钮通用样式 */
        .btn {
            padding: 11px 22px;          /* 内边距：上下11px，左右22px */
            border: none;                /* 无边框 */
            border-radius: 8px;          /* 按钮圆角8px */
            cursor: pointer;             /* 鼠标悬浮变小手 */
            font-size: 15px;             /* 字体大小15px */
            transition: all 0.3s ease;   /* 所有效果0.3秒平滑过渡 */
            margin-right: 10px;          /* 右侧外边距10px */
            margin-bottom: 20px;        /* 底部外边距20px */
        }

        /* 文件上传按钮（蓝色） */
        .btn-upload {
            background: #409eff;         /* 背景色：蓝色 */
            color: #fff;                 /* 文字颜色：白色 */
        }
        /* 上传按钮悬浮效果 */
        .btn-upload:hover {
            background: #2979ff;         /* 背景色变深 */
            transform: translateY(-2px); /* 向上移动2px */
            box-shadow: 0 4px 12px rgba(64, 158, 255, 0.2); /* 增加阴影 */
        }

        /* 退出登录按钮 */
        .logout-btn {
            background: #457b9d;         /* 背景色 */
            color: #fff;                 /* 文字白色 */
        }
        /* 退出按钮悬浮效果 */
        .logout-btn:hover {
            background: #1d3557;         /* 背景变深 */
            transform: translateY(-2px); /* 上移 */
            box-shadow: 0 4px 12px rgba(29, 53, 87, 0.2);
        }

        /* 二级标题 */
        h3 {
            color: #333;                 /* 深灰色 */
            margin-bottom: 18px;        /* 底部间距 */
            font-size: 19px;             /* 字体大小 */
            font-weight: 600;            /* 加粗 */
        }

        /* 表格样式 */
        table{
            border-collapse: collapse;   /* 合并边框 */
            width: 100%;                 /* 宽度100% */
            background: #fff;            /* 白色背景 */
            border-radius: 10px;         /* 表格圆角 */
            overflow: hidden;            /* 隐藏圆角外内容 */
            box-shadow: 0 2px 8px rgba(0,0,0,0.08); /* 轻微阴影 */
        }
        /* 单元格通用样式 */
        th,td{
            border: none;                /* 无边框 */
            padding: 14px 15px;          /* 内边距 */
            text-align: center;          /* 文字居中 */
        }
        /* 表头样式 */
        th {
            background: #f8f9fa;         /* 浅灰色背景 */
            font-weight: 600;            /* 加粗 */
            color: #444;                 /* 文字颜色 */
        }
        /* 行悬浮效果 */
        tr:hover {
            background: #f5f7fa;         /* 行背景变浅灰 */
        }

        /* 删除按钮样式 */
        .del{
            color: #e63946;              /* 红色文字 */
            text-decoration:none;        /* 去掉下划线 */
            font-weight: 600;            /* 加粗 */
            padding: 5px 10px;           /* 内边距 */
            border-radius: 5px;          /* 圆角 */
            transition: all 0.2s;        /* 过渡效果 */
        }
        /* 删除按钮悬浮 */
        .del:hover {
            background: #fff0f0;         /* 浅红背景 */
            color: #c1121f;              /* 深红文字 */
        }

        /* 修改身份按钮 */
        .role-btn {
            color: #0288d1;              /* 蓝色文字 */
            text-decoration: none;        /* 无下划线 */
            font-weight: 600;            /* 加粗 */
            padding: 5px 10px;           /* 内边距 */
            border-radius: 5px;          /* 圆角 */
            transition: all 0.2s;        /* 过渡 */
        }
        /* 修改身份悬浮 */
        .role-btn:hover {
            background: #e3f2fd;         /* 浅蓝背景 */
            color: #01579b;              /* 深蓝文字 */
        }

        /* 普通链接样式 */
        a {
            display: inline-block;      /* 行内块元素 */
            margin-top: 22px;           /* 顶部间距 */
            color: #457b9d;              /* 蓝色 */
            text-decoration: none;        /* 无下划线 */
            font-size: 15px;             /* 字体大小 */
        }
        /* 链接悬浮 */
        a:hover {
            color: #1d3557;              /* 深蓝色 */
            text-decoration: underline;  /* 显示下划线 */
        }
    </style>
</head>
<body>
<div class="container">
    <p class="title">欢迎管理员 <?php echo test_input($_SESSION["username"]); ?> 登录</p>

    <button class="btn btn-upload" onclick="window.location.href='文件上传.php'">文件上传</button>
    <button class="btn btn-upload" onclick="window.location.href='change.php'">修改密码</button>
    <h3>所有注册用户信息</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>用户名</th>
            <th>邮箱</th>
            <th>是否管理员</th>
            <th>操作</th>
        </tr>
        <?php foreach($userList as $user): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo test_input($user['username']); ?></td>
                <td><?php echo test_input($user['email']); ?></td>
                <td>
                    <?php
                    $ischar = ($user['role'] === 'admin') ? '是' : '否';
                    echo $ischar;
                    ?>
                </td>
                <td>
                    <a class="role-btn" href="?change_role_id=<?php echo $user['id']; ?>"
                       onclick="return confirm('确定要切换该用户身份吗？')">
                        修改身份
                    </a>
                    |
                    <a class="del"
                       href="?del_id=<?php echo $user['id']; ?>"
                       onclick="return confirm('确定要删除该用户吗？')">
                        删除
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <br>
    <button class="btn logout-btn" onclick="window.location.href='?logout=1'">退出登录</button>
</div>
</body>
</html>