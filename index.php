<?php
// --- DB CONFIG ---
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'oxytrack');

function getDB(): mysqli {
    $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($db->connect_error) die("DB Error: " . $db->connect_error);
    return $db;
}

$db = getDB();

// --- STATS ---
$stats = $db->query("SELECT SUM(trees_planted) AS total_trees, SUM(km_walked) AS total_km, COUNT(*) AS total_days FROM activities")->fetch_assoc();
$total_trees = (int)($stats['total_trees'] ?? 0);
$total_km    = (float)($stats['total_km'] ?? 0);
$total_days  = (int)($stats['total_days'] ?? 0);
$total_o2    = round($total_trees * 100);
$total_co2   = round($total_km * 0.2, 1);

// --- STREAK ---
$streak = 0;
$res = $db->query("SELECT activity_date FROM activities ORDER BY activity_date DESC");
$prev = null;
while ($row = $res->fetch_assoc()) {
    $d = new DateTime($row['activity_date']);
    if ($prev === null) {
        $diff = (new DateTime('today'))->diff($d)->days;
        if ($diff > 1) break;
    } else {
        $diff = $prev->diff($d)->days;
        if ($diff !== 1) break;
    }
    $streak++;
    $prev = $d;
}

// --- RECENT ---
$recent = $db->query("SELECT * FROM activities ORDER BY activity_date DESC LIMIT 5");
$db->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#1a3a2a">
<title>OxyTrack</title>
<link rel="stylesheet" href="style.css">
<link rel="manifest" href="manifest.json">
</head>
<body>
<header>
    <div class="logo">
        <span class="leaf">🌿</span>
        <span>OxyTrack</span>
    </div>
    <a href="add.php" class="btn-add">+ Log Today</a>
</header>

<main>
    <section class="impact-hero">
        <div class="impact-hero-bg" aria-hidden="true">
            <span class="orb orb-1"></span>
            <span class="orb orb-2"></span>
        </div>
        <div class="impact-hero-content">
            <h1 class="impact-title">🌍 Your Daily Impact Matters</h1>
            <p class="impact-sub">Track small actions. Create real environmental change.</p>
            <div class="streak-badge <?= $streak > 0 ? 'active' : '' ?>">
                🔥 <?= $streak ?> day streak
            </div>
            <?php if ($streak > 10): ?>
                <div class="streak-msg streak-hero">🌟 Eco Hero!</div>
            <?php elseif ($streak > 5): ?>
                <div class="streak-msg streak-fire">🔥 You're on fire!</div>
            <?php endif; ?>
        </div>
    </section>

    <div class="cards">
        <div class="card card-green">
            <div class="card-icon">🌳</div>
            <div class="card-value"><?= number_format($total_trees, 2) ?></div>
            <div class="card-label">Trees Planted</div>
        </div>
        <div class="card card-blue">
            <div class="card-icon">💨</div>
            <div class="card-value"><?= number_format($total_o2, 2) ?><span class="unit">kg</span></div>
            <div class="card-label">O₂ / Year</div>
        </div>
        <div class="card card-teal">
            <div class="card-icon">🚴</div>
            <div class="card-value"><?= number_format($total_km, 2) ?><span class="unit">km</span></div>
            <div class="card-label">Km Active</div>
        </div>
        <div class="card card-sage">
            <div class="card-icon">🌍</div>
            <div class="card-value"><?= number_format($total_co2, 2) ?><span class="unit">kg</span></div>
            <div class="card-label">CO₂ Saved</div>
        </div>
    </div>

    <section class="recent">
        <h2>Recent Activity</h2>
        <?php if ($recent->num_rows === 0): ?>
            <div class="empty">No activity yet. <a href="add.php">Start logging!</a></div>
        <?php else: ?>
        <ul class="activity-list">
            <?php while ($row = $recent->fetch_assoc()): ?>
            <li>
                <span class="act-date"><?= date('M j', strtotime($row['activity_date'])) ?></span>
                <span class="act-items">
                    <?php if ($row['trees_planted'] > 0): ?><span>🌳 <?= number_format((int)$row['trees_planted'], 2) ?></span><?php endif; ?>
                    <?php if ($row['km_walked'] > 0): ?><span>🚶 <?= number_format((float)$row['km_walked'], 2) ?>km</span><?php endif; ?>
                    <?php if ($row['eco_habit']): ?><span>✅ Eco</span><?php endif; ?>
                </span>
            </li>
            <?php endwhile; ?>
        </ul>
        <?php endif; ?>
    </section>
</main>

<script>
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('service-worker.js');
}
</script>
</body>
</html>
