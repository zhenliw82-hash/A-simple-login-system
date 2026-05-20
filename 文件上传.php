<?php
require_once "test_input.php";

const UPLOAD_PATH = 'uploads/';
const MAX_FILE_SIZE = 20 * 1024 * 1024; // 20MB

const ALLOWED_FILE_TYPES = [
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'gif'  => 'image/gif',
];

if (!is_dir(UPLOAD_PATH)) {
    mkdir(UPLOAD_PATH, 0755, true);
}

$uploadMessage = '';



function handleFileUpload(): string
{
    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        return "未选择文件或上传失败，请检查文件大小、服务器限制后重试！";
    }
    $file = $_FILES['file'];
    $originalName = $file['name'];
    $tempPath     = $file['tmp_name'];
    $fileSize     = $file['size'];


    if ($fileSize > MAX_FILE_SIZE) {
        return "文件大小超出限制！仅允许上传不超过 20MB 的图片。";
    }


    $extension = strtolower(trim(pathinfo($originalName, PATHINFO_EXTENSION)));
    $finfo     = new finfo(FILEINFO_MIME_TYPE);
    $detectedMime = $finfo->file($tempPath);

    if (!array_key_exists($extension, ALLOWED_FILE_TYPES) ||
            $detectedMime !== ALLOWED_FILE_TYPES[$extension]) {
        return "文件类型不合法！仅允许上传：jpg、jpeg、png、gif 格式的图片。";
    }


    $newFileName = bin2hex(random_bytes(16)) . '.' . $extension;
    $savePath    = UPLOAD_PATH . $newFileName;

    if (move_uploaded_file($tempPath, $savePath)) {
        return "文件上传成功！保存路径为：" . $savePath;
    }

    return "文件移动失败，请检查 " . UPLOAD_PATH . " 目录权限！";
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uploadMessage = handleFileUpload();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>文件上传</title>
    <meta charset="UTF-8">
    <style>
        /* 全局样式：清除所有元素默认样式 */
        * {
            margin: 0;            /* 清除元素默认外边距 */
            padding: 0;           /* 清除元素默认内边距 */
            box-sizing: border-box;/* 边框和内边距不会撑开盒子宽度 */
            font-family: "Microsoft Yahei", Arial, sans-serif; /* 统一字体：微软雅黑 */
        }

        /* 页面主体样式 */
        body {
            min-height: 100vh;              /* 最小高度占满整个屏幕 */
            background: url("t1.jpg") no-repeat center center; /* 背景图 + 不重复 + 居中 */
            background-size: cover;          /* 背景图铺满屏幕 */
            display: flex;                  /* 弹性布局 */
            justify-content: center;        /* 水平居中 */
            align-items: center;            /* 垂直居中 */
            flex-direction: column;         /* 子元素垂直排列 */
            padding: 20px;                  /* 页面边距，防止小屏幕贴边 */
        }

        /* 上传表单容器 */
        .upload-box {
            background: rgba(255, 255, 255, 0.92); /* 白色半透明背景，透明度0.92 */
            width: 100%;                 /* 宽度100%自适应 */
            max-width: 500px;            /* 最大宽度500px */
            padding: 40px 35px;          /* 内边距：上下40px，左右35px */
            border-radius: 15px;         /* 边框圆角15px */
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2); /* 盒子阴影：黑色、透明度0.2、模糊30px */
            backdrop-filter: blur(5px);  /* 背景模糊5px，毛玻璃效果 */
            text-align: center;          /* 文字居中 */
        }

        /* 上传标题样式 */
        .upload-title {
            font-size: 24px;             /* 字体大小24px */
            color: #333;                 /* 文字颜色：深灰色 */
            margin-bottom: 30px;        /* 底部外边距30px */
            font-weight: 600;            /* 字体加粗 */
        }

        /* 文件选择框样式 */
        input[type="file"] {
            width: 100%;                 /* 宽度占满父容器 */
            padding: 12px;               /* 内边距12px */
            border: 2px dashed #409eff;  /* 边框：2px 蓝色虚线 */
            border-radius: 8px;          /* 边框圆角8px */
            background: #f7fcff;         /* 背景色：淡蓝色 */
            cursor: pointer;             /* 鼠标悬浮变成小手 */
            margin-bottom: 25px;        /* 底部外边距25px */
            transition: all 0.3s;        /* 所有变化0.3秒平滑过渡 */
        }

        /* 文件选择框鼠标悬浮效果 */
        input[type="file"]:hover {
            border-color: #2979ff;       /* 边框颜色变深 */
            background: #e8f4ff;         /* 背景色加深 */
        }

        /* 上传提交按钮 */
        input[type="submit"] {
            width: 100%;                 /* 宽度占满 */
            padding: 14px;               /* 内边距14px */
            background: linear-gradient(135deg, #409eff, #2979ff); /* 背景：蓝色渐变 */
            color: #fff;                 /* 文字颜色：白色 */
            border: none;                /* 去掉默认边框 */
            border-radius: 8px;          /* 圆角8px */
            font-size: 16px;             /* 字体大小16px */
            cursor: pointer;             /* 鼠标悬浮变小手 */
            transition: all 0.3s;        /* 所有变化0.3秒平滑过渡 */
        }

        /* 按钮鼠标悬浮效果 */
        input[type="submit"]:hover {
            transform: translateY(-2px); /* 按钮向上移动2px */
            box-shadow: 0 5px 15px rgba(64, 158, 255, 0.3); /* 增加阴影 */
        }

        /* 提示信息样式 */
        .msg {
            margin-top: 25px;           /* 顶部外边距25px */
            font-size: 15px;             /* 字体大小15px */
            line-height: 1.6;           /* 行高1.6倍，文字更舒展 */
            padding: 12px 15px;          /* 内边距：上下12px，左右15px */
            border-radius: 6px;          /* 圆角6px */
            background: #fff0f0;         /* 背景色：淡红色 */
        }
    </style>
</head>
<body>
<div class="upload-box">
    <div class="upload-title">安全文件上传（≤20MB）</div>
    <form method="POST" action="" enctype="multipart/form-data">
        <input type="file" name="file" required>
        <input type="submit" value="上传文件">
    </form>
    <?php if (!empty($uploadMessage)): ?>
        <div class="msg" style="color: red;"><?php echo test_input($uploadMessage); ?></div>
    <?php endif; ?>
    <br><br>
    <a href="admin.php">← 返回首页</a>
</div>
</body>
</html>