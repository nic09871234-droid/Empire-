<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$categorySlug = isset($_GET['category']) ? trim((string) $_GET['category']) : null;
$search       = isset($_GET['q']) ? trim((string) $_GET['q']) : null;
$page         = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$perPage      = ITEMS_PER_PAGE;

$categories       = pe_get_categories();
$totalPromptCount = array_sum(array_column($categories, 'prompt_count'));

require __DIR__ . '/includes/header.php';
?>

<main class="pe-main">
  <div class="pe-container">
    <div id="pe-results">
      <?php require __DIR__ . '/includes/results.php'; ?>
    </div>
  </div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
