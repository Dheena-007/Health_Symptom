<?php
// Function to check if the current page is the active one
function is_active($page_name) {
    return basename($_SERVER['PHP_SELF']) == $page_name ? 'active' : '';
}
?>
<aside class="sidebar">
    <div class="brand">
        <a href="index.php"><i class="fas fa-stethoscope"></i> AI Health Checker</a>
    </div>
    <nav>
        <ul class="sidebar-nav">
            <li>
                <a href="index.php" class="<?= is_active('index.php') ?>">
                    <i class="fas fa-fw fa-heart-pulse"></i>
                    <span>Symptom Checker</span>
                </a>
            </li>
            <li>
                <a href="history.php" class="<?= is_active('history.php') ?>">
                    <i class="fas fa-fw fa-clock-rotate-left"></i>
                    <span>Checkup History</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>