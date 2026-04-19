<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'oxytrack');

function getDB(): mysqli {
    $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($db->connect_error) die("DB Error: " . $db->connect_error);
    return $db;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date      = $_POST['date'] ?? date('Y-m-d');
    $trees     = max(0, (int)($_POST['trees'] ?? 0));
    $km        = max(0, (float)($_POST['km'] ?? 0));
    $eco_habit = isset($_POST['eco_habit']) ? 1 : 0;

    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        $error = 'Invalid date.';
    } else {
        $db = getDB();
        $stmt = $db->prepare("INSERT INTO activities (activity_date, trees_planted, km_walked, eco_habit)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE trees_planted=VALUES(trees_planted), km_walked=VALUES(km_walked), eco_habit=VALUES(eco_habit)");
        $stmt->bind_param('sdii', $date, $trees, $km, $eco_habit);
        if ($stmt->execute()) {
            $success = 'Activity added successfully!';
        } else {
            $error = 'Failed to save. Try again.';
        }
        $db->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#1a3a2a">
<title>Log Activity – OxyTrack</title>
<link rel="stylesheet" href="style.css">
<link rel="manifest" href="manifest.json">
</head>
<body>
<header>
    <a href="index.php" class="back">← Dashboard</a>
    <div class="logo"><span class="leaf">🌿</span><span>OxyTrack</span></div>
    <span></span>
</header>

<main>
    <section class="hero">
        <p class="hero-sub">What did you do for the planet today?</p>
    </section>

    <?php if ($success): ?>
        <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" action="add.php">
            <div class="field">
                <label for="date">📅 Date</label>
                <input type="date" id="date" name="date" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="field">
                <label for="trees">🌳 Trees Planted</label>
                <div class="input-hint">1 tree = 100 kg O₂/year</div>
                <input type="number" id="trees" name="trees" min="0" max="9999" placeholder="0" value="0">
            </div>

            <div class="field">
                <label for="km">🚴 Walk / Cycle (km)</label>
                <div class="input-hint">1 km = 0.2 kg CO₂ saved</div>
                <input type="number" id="km" name="km" min="0" max="9999" step="0.1" placeholder="0.0" value="0">
            </div>

            <div class="field field-check">
                <label class="check-label">
                    <input type="checkbox" name="eco_habit" id="eco_habit">
                    <span class="checkmark"></span>
                    <span>✅ Completed daily eco habit</span>
                </label>
            </div>

            <button type="submit" class="btn-submit">Save Activity 🌱</button>
        </form>
    </div>
</main>
</body>
</html>
