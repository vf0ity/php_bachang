<?php
$file = $_GET['file'] ?? '';

$base_dir = realpath(__DIR__ . '/vulns');
$target_file = realpath(__DIR__ . '/vulns/' . $file);

if ($target_file && strpos($target_file, $base_dir) === 0 && file_exists($target_file)) {
    $code = file_get_contents($target_file);
} else {
    $code = "Access Denied or File Not Found.";
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>源码查看 - <?= htmlspecialchars($file) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/github.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/languages/php.min.js"></script>
    <style>body{font-family:'Inter',sans-serif;}</style>
</head>
<body class="bg-gray-50 min-h-screen p-6">
    <div class="max-w-5xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <a href="javascript:history.back()" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 text-sm font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    返回上一页
                </a>
                <h1 class="text-xl font-bold text-gray-900 mt-2">源码查看</h1>
            </div>
            <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-lg text-sm font-mono"><?= htmlspecialchars($file) ?></span>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="bg-gray-50 border-b border-gray-200 px-4 py-2 flex items-center gap-2">
                <div class="flex gap-1.5">
                    <span class="w-3 h-3 rounded-full bg-red-400"></span>
                    <span class="w-3 h-3 rounded-full bg-yellow-400"></span>
                    <span class="w-3 h-3 rounded-full bg-green-400"></span>
                </div>
                <span class="text-xs text-gray-500 ml-2"><?= htmlspecialchars($file) ?></span>
            </div>
            <pre class="p-0 m-0"><code class="language-php text-sm leading-relaxed"><?= htmlspecialchars($code) ?></code></pre>
        </div>
    </div>
    <script>hljs.highlightAll();</script>
</body>
</html>
