<?php
include 'inc/header.php';

$pdo = getDBConnection();
$dbOk = $pdo !== null;
?>

<div class="max-w-6xl mx-auto">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl p-8 mb-8 text-white">
        <h1 class="text-3xl font-bold mb-2">欢迎来到 PHP-Bachang</h1>
        <p class="text-blue-100 text-lg">基于 PHP 8 构建的 Web 安全漏洞练习靶场</p>
        <div class="flex items-center gap-4 mt-4">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-sm <?= $dbOk ? 'bg-green-500/20 text-green-100' : 'bg-red-500/20 text-red-200' ?>">
                <span class="w-2 h-2 rounded-full <?= $dbOk ? 'bg-green-400' : 'bg-red-400' ?>"></span>
                数据库: <?= $dbOk ? '已连接' : '未连接' ?>
            </span>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-sm bg-white/10">
                当前难度: <?= getDifficultyBadge() ?>
            </span>
        </div>
        <?php if (!$dbOk): ?>
            <a href="setup.php" class="inline-block mt-4 px-5 py-2 bg-white text-blue-600 font-semibold rounded-lg hover:bg-blue-50 transition">初始化数据库</a>
        <?php endif; ?>
    </div>

    <!-- Environment Info -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="text-sm text-gray-500 mb-1">PHP 版本</div>
            <div class="text-lg font-semibold text-gray-900"><?= phpversion() ?></div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="text-sm text-gray-500 mb-1">服务器</div>
            <div class="text-lg font-semibold text-gray-900"><?= htmlspecialchars($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') ?></div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="text-sm text-gray-500 mb-1">操作系统</div>
            <div class="text-lg font-semibold text-gray-900"><?= php_uname('s') . ' ' . php_uname('r') ?></div>
        </div>
    </div>

    <!-- Vulnerability Modules Grid -->
    <h2 class="text-xl font-bold text-gray-900 mb-4">漏洞模块</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
        <?php
        $modules = [
            ['SQL 注入 - 联合查询', '通过 UNION SELECT 获取数据库信息', '/vulns/sqli/index.php?id=1', 'red'],
            ['SQL 注入 - 布尔盲注', '通过页面布尔响应猜解数据', '/vulns/sqli/blind.php?id=1', 'red'],
            ['SQL 注入 - 二次注入', '利用存储的恶意数据进行注入', '/vulns/sqli/second_order.php', 'red'],
            ['反射型 XSS', '通过 URL 参数注入脚本', '/vulns/xss/reflected.php', 'orange'],
            ['存储型 XSS', '恶意脚本持久存储在数据库中', '/vulns/xss/stored.php', 'orange'],
            ['命令注入', '在服务器上执行任意系统命令', '/vulns/rce/index.php', 'purple'],
            ['命令注入 - 过滤绕过', '绕过黑名单过滤执行命令', '/vulns/rce/bypass.php', 'purple'],
            ['文件上传', '上传恶意文件获取 WebShell', '/vulns/upload/index.php', 'yellow'],
            ['本地文件包含', '包含服务器上的任意文件', '/vulns/lfi/index.php', 'yellow'],
            ['任意文件下载', '下载服务器上的敏感文件', '/vulns/file_download/index.php', 'yellow'],
            ['SSRF 请求伪造', '让服务器发起任意网络请求', '/vulns/ssrf/index.php', 'blue'],
            ['XXE 实体注入', '利用 XML 解析读取文件', '/vulns/xxe/index.php', 'blue'],
            ['CSRF 跨站请求', '伪造用户请求执行操作', '/vulns/csrf/index.php', 'blue'],
            ['变量覆盖', '利用 extract() 覆盖关键变量', '/vulns/audit/index.php', 'green'],
            ['反序列化', '利用 unserialize() 执行代码', '/vulns/audit/unserialize.php', 'green'],
            ['越权漏洞', '水平/垂直越权访问数据', '/vulns/auth_bypass/index.php', 'green'],
        ];

        $colorMap = [
            'red' => 'border-l-red-500 hover:border-l-red-600',
            'orange' => 'border-l-orange-500 hover:border-l-orange-600',
            'purple' => 'border-l-purple-500 hover:border-l-purple-600',
            'yellow' => 'border-l-amber-500 hover:border-l-amber-600',
            'blue' => 'border-l-blue-500 hover:border-l-blue-600',
            'green' => 'border-l-emerald-500 hover:border-l-emerald-600',
        ];

        foreach ($modules as $mod):
            $borderClass = $colorMap[$mod[3]] ?? 'border-l-gray-500';
        ?>
        <a href="<?= $mod[2] ?>" class="group bg-white rounded-xl border border-gray-200 border-l-4 <?= $borderClass ?> p-5 hover:shadow-md transition-all">
            <h3 class="font-semibold text-gray-900 group-hover:text-blue-600 transition-colors"><?= $mod[0] ?></h3>
            <p class="text-sm text-gray-500 mt-1"><?= $mod[1] ?></p>
        </a>
        <?php endforeach; ?>
    </div>

    <!-- Quick Start -->
    <div class="bg-white rounded-xl border border-gray-200 p-6 mb-8">
        <h2 class="text-lg font-bold text-gray-900 mb-3">快速开始</h2>
        <ol class="list-decimal list-inside space-y-2 text-gray-600">
            <li>点击顶部导航栏的 <strong>环境安装</strong> 按钮初始化数据库</li>
            <li>使用默认账号登录（admin/admin 或 user/123456）</li>
            <li>在顶部选择难度级别（建议从 Low 开始）</li>
            <li>从左侧导航栏选择漏洞模块开始练习</li>
            <li>点击每个页面底部的 <strong>查看源码</strong> 按钮审计代码</li>
        </ol>
        <div class="mt-4 p-3 bg-amber-50 border border-amber-200 rounded-lg text-sm text-amber-700">
            <strong>注意：</strong>本靶场仅供学习和研究使用，请勿用于非法用途。
        </div>
    </div>
</div>

<?php include 'inc/footer.php'; ?>
