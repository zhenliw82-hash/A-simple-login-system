<?php
session_start();
require_once 'test_input.php';

const MESSAGE_FILE = '留言板.xml';
const PAGE_SIZE = 10;
const REDIRECT_DELAY = 3; // 秒


if (empty($_SESSION['username'])) {
    header("refresh:" . REDIRECT_DELAY . ";url=login.php");
    echo '<p style="color:red">你未进行登录!!</p>';
    exit();
}

$currentUser = test_input($_SESSION['username']);


function loadMessageXml(string $filePath): SimpleXMLElement
{
    if (!file_exists($filePath)) {
        file_put_contents($filePath, '<?xml version="1.0" encoding="UTF-8"?><messages></messages>');
    }
    return simplexml_load_file($filePath);
}


function xmlToMessagesArray(SimpleXMLElement $xml): array
{
    $messages = [];
    foreach ($xml->message as $msg) {
        array_unshift($messages, [
                'time'    => (string)$msg->time,
                'name'    => (string)$msg->name,
                'content' => (string)$msg->content,
        ]);
    }
    return $messages;
}


function addMessageToXml(SimpleXMLElement $xml, string $username, string $content, string $filePath): bool
{
    $newMsg = $xml->addChild('message');
    $newMsg->addChild('time', date('Y-m-d H:i:s'));
    $newMsg->addChild('name', $username);
    $newMsg->addChild('content', $content);
    return (bool)$xml->asXML($filePath);
}


function deleteOwnMessage(SimpleXMLElement $xml, string $delTime, string $username, string $filePath): bool
{
    foreach ($xml->message as $msg) {
        if ((string)$msg->time === $delTime && (string)$msg->name === $username) {
            $dom = dom_import_simplexml($msg);
            $dom->parentNode->removeChild($dom);
            return (bool)$xml->asXML($filePath);
        }
    }
    return false;
}


function paginateMessages(array $messages, int $page, int $pageSize): array
{
    $total     = count($messages);
    $totalPage = max(1, ceil($total / $pageSize));
    $page      = max(1, min($page, $totalPage));
    $offset    = ($page - 1) * $pageSize;
    $data      = array_slice($messages, $offset, $pageSize);

    return [
            'data'       => $data,
            'total'      => $total,
            'totalPage'  => $totalPage,
            'currentPage' => $page,
    ];
}



$xml         = loadMessageXml(MESSAGE_FILE);
$messages    = xmlToMessagesArray($xml);
$errors      = '';
$success     = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = test_input($_POST['content'] ?? '');
    if (empty($content)) {
        $errors = '留言内容不能为空';
    } else {
        if (addMessageToXml($xml, $currentUser, $content, MESSAGE_FILE)) {
            $success = '留言提交成功';
            // 重新加载 XML 以更新当前页面的留言列表
            $xml      = loadMessageXml(MESSAGE_FILE);
            $messages = xmlToMessagesArray($xml);
        } else {
            $errors = '保存留言失败，请检查文件权限';
        }
    }
}


if (isset($_GET['del'])) {
    $delTime = urldecode($_GET['del']);
    deleteOwnMessage($xml, $delTime, $currentUser, MESSAGE_FILE);
    header('Location: message.php');
    exit;
}


$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$pagination  = paginateMessages($messages, $currentPage, PAGE_SIZE);
$pageData    = $pagination['data'];
$totalPage   = $pagination['totalPage'];
$page        = $pagination['currentPage'];
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <title>留言板</title>
    <style>
        /* 全局样式：清除所有元素默认样式 */
        * {
            margin: 0;            /* 清除元素默认外边距 */
            padding: 0;           /* 清除元素默认内边距 */
            box-sizing: border-box;/* 边框和内边距不会撑开盒子宽度 */
            font-family: "Microsoft YaHei", sans-serif; /* 统一字体：微软雅黑 */
        }

        /* 页面主体样式 */
        body {
            background-image: url("t1.jpg"); /* 设置页面背景图片 */
            background-size: cover;          /* 背景图片自动铺满整个屏幕 */
            background-position: center;     /* 背景图片居中显示 */
            min-height: 100vh;              /* 最小高度占满屏幕高度 */
            padding: 30px;                  /* 页面内边距 */
            display: flex;                  /* 弹性布局 */
            flex-direction: column;         /* 子元素垂直排列 */
            align-items: center;            /* 水平居中 */
        }

        /* 留言板容器盒子 */
        .board-box {
            background: rgba(255,255,255,0.9); /* 白色半透明背景，透明度0.9 */
            padding: 40px;                    /* 内边距40px */
            border-radius: 12px;             /* 边框圆角12px */
            width: 100%;                     /* 宽度100%自适应 */
            max-width: 600px;                /* 最大宽度600px */
            box-shadow: 0 0 20px rgba(0,0,0,0.1); /* 盒子阴影：黑色、透明度0.1、模糊20px */
        }

        /* 标题样式 */
        h1, h3 {
            margin-bottom: 20px;        /* 底部外边距20px */
            text-align: center;         /* 文字居中 */
        }

        /* 表单样式 */
        form {
            margin-bottom: 30px;        /* 底部外边距30px */
        }

        /* 输入框 & 文本域通用样式 */
        input, textarea {
            width: 100%;                 /* 宽度占满父容器 */
            padding: 10px;               /* 内边距10px */
            margin: 8px 0;               /* 上下外边距8px，左右0 */
            border: 1px solid #ddd;      /* 边框：1px 浅灰色实线 */
            border-radius: 6px;          /* 边框圆角6px */
            font-size: 15px;             /* 字体大小15px */
        }

        /* 按钮通用样式 */
        button {
            background: #457b9d;         /* 背景颜色：蓝色 */
            color: #fff;                 /* 文字颜色：白色 */
            border: none;                /* 去掉默认边框 */
            padding: 10px 20px;          /* 内边距：上下10px，左右20px */
            border-radius: 6px;          /* 圆角6px */
            cursor: pointer;             /* 鼠标悬浮变成小手 */
        }

        /* 提示信息样式 */
        .msg {
            padding: 10px;               /* 内边距10px */
            margin: 10px 0;               /* 上下外边距10px */
            font-weight: bold;           /* 文字加粗 */
        }

        /* 成功提示颜色 */
        .success { color: #2a9d8f; }

        /* 错误提示颜色 */
        .error { color: #e63946; }

        /* 单条留言项样式 */
        .item {
            padding: 15px;               /* 内边距15px */
            border-bottom: 1px solid #eee; /* 底部边框：1px 浅灰色实线 */
            position: relative;          /* 相对定位，用于子元素绝对定位 */
        }

        /* 删除按钮样式 */
        .del-btn {
            position: absolute;          /* 绝对定位 */
            top: 15px;                   /* 距离顶部15px */
            right: 15px;                 /* 距离右侧15px */
            background: #e63946;         /* 背景颜色：红色 */
            color: #fff;                 /* 文字颜色：白色 */
            border: none;                /* 无边框 */
            padding: 5px 10px;           /* 内边距：上下5px，左右10px */
            border-radius: 4px;          /* 圆角4px */
            font-size: 12px;             /* 字体大小12px */
            cursor: pointer;             /* 鼠标悬浮变小手 */
        }

        /* 链接通用样式 */
        a {
            display: inline-block;      /* 行内块元素 */
            margin-top: 20px;           /* 顶部外边距20px */
            color: #457b9d;              /* 文字颜色：蓝色 */
            text-decoration: none;        /* 去掉下划线 */
            margin: 0 5px;               /* 左右外边距5px */
        }

        /* 留言列表区域（可滚动） */
        .message-list {
            height: 400px;               /* 固定高度400px */
            overflow-y: auto;            /* 垂直方向超出内容自动显示滚动条 */
            margin-bottom: 15px;        /* 底部外边距15px */
        }

        /* 分页栏样式 */
        .pagination {
            text-align: center;          /* 文字居中 */
            margin: 10px 0;               /* 上下外边距10px */
        }
    </style>
</head>
<body>
<div class="board-box">
    <h1>留言板</h1>

    <?php if ($success): ?>
        <div class="msg success"><?php echo test_input($success); ?></div>
    <?php endif; ?>
    <?php if ($errors): ?>
        <div class="msg error"><?php echo test_input($errors); ?></div>
    <?php endif; ?>

    <form method="post">
        <label>当前登录用户：</label>
        <input type="text" value="<?php echo $currentUser; ?>" disabled><br><br>

        <label>留言内容：</label>
        <textarea name="content" rows="4" placeholder="请输入留言内容"></textarea>
        <br>
        <button type="submit">提交留言</button>
    </form>

    <hr style="margin:15px 0">
    <h3>留言列表</h3>

    <div class="message-list">
        <?php if (empty($pageData)): ?>
            <p>暂无留言</p>
        <?php endif; ?>

        <?php foreach ($pageData as $item): ?>
            <div class="item">
                时间：<?php echo test_input($item['time']); ?><br>
                用户：<?php echo test_input($item['name']); ?><br>
                留言：<?php echo test_input($item['content']); ?>

                <?php if ($item['name'] === $currentUser): ?>
                    <button class="del-btn" onclick="if(confirm('确定删除这条留言？')){ location.href='?del=<?php echo urlencode($item['time']); ?>'; }">删除</button>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($totalPage > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=1">首页</a>
                <a href="?page=<?php echo $page - 1; ?>">上一页</a>
            <?php endif; ?>

            <span>第 <?php echo $page; ?> / <?php echo $totalPage; ?> 页</span>

            <?php if ($page < $totalPage): ?>
                <a href="?page=<?php echo $page + 1; ?>">下一页</a>
                <a href="?page=<?php echo $totalPage; ?>">末页</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <a href="welcome.php" style="text-align:center; display:block; margin-top:20px">← 返回首页</a>
</div>
</body>
</html>