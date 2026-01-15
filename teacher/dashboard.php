<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['teacher']);
require_once __DIR__ . '/../includes/header.php';
?>
<h1>Teacher Dashboard</h1>
<p>Welcome, <?=htmlspecialchars($_SESSION['username'])?></p>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
