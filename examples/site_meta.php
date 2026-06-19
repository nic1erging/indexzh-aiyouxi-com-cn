<?php
/**
 * 站点元信息管理
 * 集合站点基础数据并提供描述生成功能
 */

$site_meta = [
    'title'       => '爱游戏',
    'domain'      => 'https://indexzh-aiyouxi.com.cn',
    'keywords'    => ['爱游戏', '游戏资讯', '攻略', '评测'],
    'description' => '爱游戏是专注于游戏内容的综合平台，提供最新游戏资讯与深度评测。',
    'author'      => 'Admin',
    'version'     => '1.0.3',
    'lang'        => 'zh-CN',
];

/**
 * 生成站点简介文本，包含域名、标题和关键词
 *
 * @param array $meta 站点元数据
 * @return string 简短描述
 */
function generateSiteDescription(array $meta): string
{
    $domain = isset($meta['domain']) ? $meta['domain'] : '';
    $title  = isset($meta['title']) ? $meta['title'] : '';
    $keywords = isset($meta['keywords']) ? $meta['keywords'] : [];

    $parts = [];
    if (!empty($title)) {
        $parts[] = '站点：' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    }
    if (!empty($domain)) {
        $parts[] = '地址：' . htmlspecialchars($domain, ENT_QUOTES, 'UTF-8');
    }
    if (!empty($keywords)) {
        $kwStr = implode('、', array_map(function ($kw) {
            return htmlspecialchars($kw, ENT_QUOTES, 'UTF-8');
        }, $keywords));
        $parts[] = '关键词：' . $kwStr;
    }

    return implode('；', $parts);
}

/**
 * 输出元信息页面
 *
 * @param array $meta 站点元数据
 * @return void
 */
function renderMetaPage(array $meta): void
{
    $description = generateSiteDescription($meta);
    ?>
    <!DOCTYPE html>
    <html lang="zh-CN">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo htmlspecialchars($meta['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?> - 站点元信息</title>
        <style>
            body { font-family: sans-serif; margin: 2rem; background: #f5f5f5; }
            .meta-card { background: #fff; padding: 1.5rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); max-width: 600px; }
            h1 { color: #333; }
            .desc { color: #555; line-height: 1.6; }
        </style>
    </head>
    <body>
        <div class="meta-card">
            <h1><?php echo htmlspecialchars($meta['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h1>
            <p class="desc"><?php echo nl2br(htmlspecialchars($description, ENT_QUOTES, 'UTF-8')); ?></p>
            <p><strong>版本：</strong><?php echo htmlspecialchars($meta['version'] ?? '未知', ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>语言：</strong><?php echo htmlspecialchars($meta['lang'] ?? '未知', ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
    </body>
    </html>
    <?php
}

// 示例调用
$output = generateSiteDescription($site_meta);
echo "描述信息：\n" . $output . "\n\n";

// 取消下面注释即可渲染页面
// renderMetaPage($site_meta);