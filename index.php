<?php
// 最新实测数据 — DeepSeek-chat (2026-06-03 v2.0 scoring)
$json_file = '/tmp/agent_bench_report.json';
if (file_exists($json_file)) {
    $report = json_decode(file_get_contents($json_file), true);
    $demo = [
        'total_score'  => $report['total_score'] ?? 71.0,
        'total_grade'  => $report['total_grade'] ?? 'B ⚠️',
        'timestamp'    => date('Y-m-d H:i', filemtime($json_file)),
        'model'        => 'DeepSeek-chat',
        'server'       => 'Alibaba Cloud 2核Xeon / 1.8GB / 40G SSD',
        'roundtrip'    => ['p50' => $report['roundtrip']['p50'] ?? 4.29, 'p95' => $report['roundtrip']['p95'] ?? 4.35],
        'success_rate' => ['rate_pct' => $report['success_rate']['success_rate_pct'] ?? 100],
        'stress'       => ['decay_pct' => $report['stress']['decay_pct'] ?? -2.3],
        'baseline'     => ['mem_total_mb' => $report['baseline']['mem_total_mb'] ?? 1870, 'mem_avail_mb' => $report['baseline']['mem_avail_mb'] ?? 874],
        'python_import'=> ['elapsed' => $report['python_import']['elapsed'] ?? 0.736],
        'disk_io'      => ['write' => $report['disk_io']['write'] ?? '1.8 GB/s'],
        'scores'       => $report['scores'] ?? [],
    ];
} else {
    // 兜底默认值
    $demo = [
        'total_score'  => 71.0,
        'total_grade'  => 'B ⚠️',
        'timestamp'    => '2026-06-03',
        'model'        => 'DeepSeek-chat',
        'server'       => 'Alibaba Cloud 2核Xeon / 1.8GB / 40G SSD',
        'roundtrip'    => ['p50' => 4.29, 'p95' => 4.35],
        'success_rate' => ['rate_pct' => 100],
        'stress'       => ['decay_pct' => -2.3],
        'baseline'     => ['mem_total_mb' => 1870, 'mem_avail_mb' => 874],
        'python_import'=> ['elapsed' => 0.736],
        'disk_io'      => ['write' => '1.8 GB/s'],
        'scores'       => [
            'speed'     => ['score' => 15.2, 'grade' => 'D ❌', 'weight' => 0.3],
            'stability' => ['score' => 120.0,'grade' => 'S++ 🏆', 'weight' => 0.25],
            'stress'    => ['score' => 113.1,'grade' => 'S+ 🥇', 'weight' => 0.2],
            'resource'  => ['score' => 60.0, 'grade' => 'B ⚠️', 'weight' => 0.15],
            'toolchain' => ['score' => 48.4, 'grade' => 'C 🔻', 'weight' => 0.1],
        ],
    ];
}
?>
<!DOCTYPE html><html lang="zh-CN">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<meta name="description" content="LLM Agent 性能评分系统 v2.0 — 5 维量化评测，可下载脚本自测">
<title>🧪 Agent 性能评分系统 - Fegrous</title>
<link rel="stylesheet" href="/css/style.css?v=47"><link rel="icon" href="/favicon.ico">
<script>(function(){var n=Math.floor(Math.random()*10)+1,d=document.createElement('style');d.textContent='body::before{content:\"\";position:fixed;top:0;left:0;right:0;bottom:0;background:url(/img/background'+n+'.webp) center/cover;filter:brightness(0.4);z-index:-1}';document.head.appendChild(d)})();</script>
<style>
.container { max-width: 800px; margin: 0 auto; padding: 2rem 1.5rem; }
.card { background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12); border-radius: 16px; padding: 2rem; margin-bottom: 1.5rem; backdrop-filter: blur(6px); }
.card h2 { color: #fff; font-size: 1.3rem; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem; }
.card p, .card li, .card table { color: rgba(255,255,255,0.85); font-size: 0.95rem; line-height: 1.7; }
.card ul { padding-left: 1.2rem; margin: 0.5rem 0; }
.card li { margin-bottom: 0.3rem; }
.card table { width: 100%; border-collapse: collapse; margin: 0.8rem 0; display: block; overflow-x: auto; word-break: break-word; }
.card th, .card td { padding: 0.4rem 0.6rem; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); font-size: 0.85rem; white-space: nowrap; }
.card th:last-child, .card td:last-child { white-space: normal; word-break: break-all; }
.card th { color: rgba(255,255,255,0.6); font-weight: 600; }
.card td { color: rgba(255,255,255,0.85); }
.card code { background: rgba(255,255,255,0.1); padding: 0.15rem 0.4rem; border-radius: 4px; font-size: 0.85em; color: #a29bfe; word-break: break-all; }
.card pre { background: rgba(0,0,0,0.3); padding: 1rem; border-radius: 8px; overflow-x: auto; margin: 0.8rem 0; font-size: 0.82rem; white-space: pre-wrap; word-break: break-all; }
.card pre code { background: none; color: #dfe6e9; }
.card .badge { display: inline-block; background: rgba(108,92,231,0.4); color: #fff; font-size: 0.75rem; padding: 2px 8px; border-radius: 10px; }
h1 { color: #fff; font-size: 2rem; font-weight: 700; margin-bottom: 0.3rem; display: flex; align-items: center; gap: 0.5rem; }
.subtitle { color: rgba(255,255,255,0.6); font-size: 0.95rem; margin-bottom: 1.5rem; }

/* 总分台 */
.score-podium { text-align: center; padding: 2rem 0; }
.score-podium .big-number { font-size: 4rem; font-weight: 800; color: #fff; line-height: 1; }
.score-podium .big-grade { font-size: 2rem; margin: 0.3rem 0; }
.score-podium .score-date { color: rgba(255,255,255,0.5); font-size: 0.8rem; }
/* 仪表盘格点 */
.gauge-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.8rem; }
@media (max-width: 600px) { .gauge-grid { grid-template-columns: 1fr; } }
.gauge-item { background: rgba(255,255,255,0.05); border-radius: 12px; padding: 1rem; text-align: center; }
.gauge-item .label { color: rgba(255,255,255,0.6); font-size: 0.8rem; margin-bottom: 0.2rem; }
.gauge-item .val { font-size: 1.8rem; font-weight: 700; color: #fff; }
.gauge-item .grade { font-size: 0.85rem; margin-top: 0.2rem; }

/* 公式表格 */
.formula-table td:first-child { white-space: nowrap; color: rgba(255,255,255,0.7); }
.formula-table td:last-child { font-family: 'SF Mono', 'Fira Code', monospace; font-size: 0.85rem; }
.download-btn { display: inline-block; background: #6c5ce7; color: #fff; padding: 0.75rem 1.8rem; border-radius: 50px; text-decoration: none; font-weight: 600; font-size: 0.95rem; transition: all 0.25s; border: none; cursor: pointer; }
.download-btn:hover { background: #5a4bd1; transform: translateY(-2px); box-shadow: 0 4px 15px rgba(108,92,231,0.3); }
.code-block { background: rgba(0,0,0,0.4); border-radius: 10px; padding: 1.2rem; margin: 0.8rem 0; }
.code-block code { color: #dfe6e9; font-size: 0.85rem; }
</style>
</head>
<body class="glass">

<header><nav><a href="/about.php" class="logo"><img src="/img/icon/logo.png" style="width:32px;height:32px;border-radius:50%;vertical-align:middle;margin-right:6px"></a>
<div class="nav-links"><a href="/">首页</a><a href="/blog.php">博客</a><a href="/sites.php">小站</a><a href="/genshin/">管理</a></div></nav></header>

<main>
<div class="container">

<!-- ===== 标题 ===== -->
<h1>🧪 Agent 性能评分系统</h1>
<p class="subtitle">LLM Agent Runtime Benchmark — 5 维量化评分，Python 自测脚本，stdlib only</p>

<!-- ===== 总分台 ===== -->
<div class="card" style="padding:1.5rem;">
<div class="score-podium">
    <div class="big-number"><?= $demo['total_score'] ?></div>
    <div class="big-grade"><?= $demo['total_grade'] ?></div>
    <div class="score-date">最新实测 · <?= $demo['timestamp'] ?> · <?= $demo['model'] ?></div>
</div>
<div class="gauge-grid">
<?php
$dims = [
    ['icon'=>'🚀','name'=>'响应速度','key'=>'speed','unit'=>'P50 '.($demo['roundtrip']['p50']??'?').'s'],
    ['icon'=>'✅','name'=>'稳定性','key'=>'stability','unit'=>($demo['success_rate']['rate_pct']??'?').'%'],
    ['icon'=>'📊','name'=>'压力表现','key'=>'stress','unit'=>'衰减 '.($demo['stress']['decay_pct']??'?').'%'],
    ['icon'=>'💾','name'=>'资源效率','key'=>'resource','unit'=>'内存 '.($demo['baseline']['mem_avail_mb']??'?').'MB/'.($demo['baseline']['mem_total_mb']??'?').'MB'],
    ['icon'=>'🔧','name'=>'工具链','key'=>'toolchain','unit'=>'Py导入 '.($demo['python_import']['elapsed']??'?').'s'],
];
foreach ($dims as $d): $s = $demo['scores'][$d['key']]??[]; ?>
<div class="gauge-item">
    <div class="label"><?= $d['icon'] ?> <?= $d['name'] ?></div>
    <div class="val"><?= $s['score'] ?? '—' ?></div>
    <div class="grade"><?= $s['grade'] ?? '—' ?> · <?= $d['unit'] ?></div>
</div>
<?php endforeach; ?>
</div>
</div>

<!-- ===== 一键下载 ===== -->
<div class="card" style="text-align:center">
<h2 style="justify-content:center">📥 立即体验</h2>
<p style="margin-bottom:1.2rem">下载脚本，在服务器上运行即得评分卡</p>
<div style="display:flex;gap:0.8rem;justify-content:center;flex-wrap:wrap">
<a href="bench_agent.py" class="download-btn" download>⬇️ 下载 bench_agent.py</a>
</div>
|<div class="code-block"><pre># 完整输出
python3 bench_agent.py

# 精简输出（适合聊天框）
python3 bench_agent.py --brief

# 静默模式（仅写 JSON 文件）
python3 bench_agent.py --json</pre></div>
</div>

<!-- ===== 5 维评分标准 ===== -->
<div class="card">
<h2>📐 五维评分体系</h2>
<table class="formula-table">
<tr><th>维度</th><th>权重</th><th>指标</th><th>S级门槛</th><th>计分</th></tr>
<tr><td>🚀 响应速度</td><td>30%</td><td>P50 单次往返</td><td>≤ 0.8s</td><td>线性内插</td></tr>
<tr><td>✅ 稳定性</td><td>25%</td><td>成功率 %</td><td>≥ 99%</td><td>直接取百分比</td></tr>
<tr><td>📊 压力表现</td><td>20%</td><td>衰减率 %</td><td>≤ 0%</td><td>线性内插</td></tr>
<tr><td>💾 资源效率</td><td>15%</td><td>min(CPU分, 内存分)</td><td>≥ 90分</td><td>两指标取低</td></tr>
<tr><td>🔧 工具链</td><td>10%</td><td>min(Python分, 磁盘分)</td><td>≥ 90分</td><td>两指标取低</td></tr>
</table>
</div>

<!-- ===== 等级表（0~120 分制） ===== -->
<div class="card">
<h2>🏅 等级标准</h2>
<table>
<tr><th>总分</th><th>评级</th><th>含义</th></tr>
<tr><td>108~120</td><td>S+ 🥇</td><td>极致</td></tr>
<tr><td>90~107</td><td>S 🏆</td><td>顶配</td></tr>
<tr><td>75~89</td><td>A ✅</td><td>优良</td></tr>
<tr><td>60~74</td><td>B ⚠️</td><td>及格</td></tr>
<tr><td>30~59</td><td>C 🔻</td><td>需优化</td></tr>
<tr><td>< 30</td><td>D ❌</td><td>严重</td></tr></table>
</table>
</div>

<!-- ===== 速度分级 ===== -->
<div class="card">
<h2>🚀 响应速度评分公式</h2>
<table class="formula-table">
<tr><th>等级</th><th>P50</th><th>计分公式</th></tr>
<tr><td>S 🏆</td><td>≤ 0.8s</td><td>100 - (P50/0.8) × 10</td></tr>
<tr><td>A ✅</td><td>0.8~1.5s</td><td>89 - (P50-0.8)/0.7 × 14</td></tr>
<tr><td>B ⚠️</td><td>1.5~3.0s</td><td>74 - (P50-1.5)/1.5 × 14</td></tr>
<tr><td>C 🔻</td><td>3.0~6.0s</td><td>59 - (P50-3.0)/3.0 × 19</td></tr>
<tr><td>D ❌</td><td>> 6.0s</td><td>max(35, 40-(P50-6)/24×5)</td></tr>
</table>
</div>

<!-- ===== JSON 结构 ===== -->
<div class="card">
<h2>📄 输出格式</h2>
<p>脚本输出 JSON 到 <code>/tmp/agent_bench_report.json</code>，供其他程序/Agent 读取：</p>
<div class="code-block"><pre>{
  "scores": {
    "speed":      {"score": 39.9, "grade": "D ❌", "weight": 0.3},
    "stability":  {"score": 100,  "grade": "S 🏆", "weight": 0.25},
    "stress":     {"score": 76.8, "grade": "A ✅", "weight": 0.2},
    "resource":   {"score": 48.1, "grade": "C ❌", "weight": 0.15},
    "toolchain":  {"score": 85.6, "grade": "A ✅", "weight": 0.1}
  },
  "total_score": 68.1,
  "total_grade": "B ⚠️"
}</pre></div>
<p style="margin-top:0.5rem">其他 Agent 直接 <code>load('/tmp/agent_bench_report.json')</code> 就能解读评分。</p>
</div>

</div>
</main>

<footer><p>Copyright &copy; 2025 - <span id="fy"></span> | <a href="https://github.com/fegrous" target="_blank" style="color:rgba(255,255,255,0.6)">Fegrous</a></p>
<script>document.getElementById("fy").textContent=(new Date()).getFullYear()</script></footer>
</body>
</html>
