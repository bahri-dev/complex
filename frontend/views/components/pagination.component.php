<?php

    if ( ! defined('CORRECT_PATH')) exit();

    if ($view->getData('pagination') && is_array($view->getData('pagination'))) {
?>
<!-- Start of Pagination -->
<nav aria-label="Page navigation">
    <ul class="pagination justify-content-center">
        <li class="page-item <?php echo ($view->getData('pagination')['current'] <= $view->getData('pagination')['start'] ? "disabled" : ""); ?>">
            <a class="page-link" href="<?php echo $view->getData('pagination')['base_url'] . "1"; ?>"><i class="fa fa-angle-double-left"></i></a>
        </li>
        <li class="page-item <?php echo ($view->getData('pagination')['current'] <= $view->getData('pagination')['start'] ? "disabled" : ""); ?>">
            <a class="page-link" href="<?php echo $view->getData('pagination')['base_url'] . ($view->getData('pagination')['current'] - 1); ?>"><i class="fa fa-angle-left"></i></a>
        </li>
        <?php for ($p = $view->getData('pagination')['start']; $p <= $view->getData('pagination')['end']; $p++) { ?>
        <li class="page-item <?php echo ($p == $view->getData('pagination')['current'] ? "active" : ""); ?>">
            <a class="page-link" href="<?php echo $view->getData('pagination')['base_url'] . $p; ?>"><?php echo $p; ?></a>
        </li>
        <?php } ?>
        <li class="page-item <?php echo ($view->getData('pagination')['current'] >= $view->getData('pagination')['end'] ? "disabled" : ""); ?>">
            <a class="page-link" href="<?php echo $view->getData('pagination')['base_url'] . ($view->getData('pagination')['current'] + 1); ?>"><i class="fa fa-angle-right"></i></a>
        </li>
        <li class="page-item <?php echo ($view->getData('pagination')['current'] >= $view->getData('pagination')['end'] ? "disabled" : ""); ?>">
            <a class="page-link" href="<?php echo $view->getData('pagination')['base_url'] . ($view->getData('pagination')['total']); ?>"><i class="fa fa-angle-double-right"></i></a>
        </li>
    </ul>
</nav>
<!-- End of Pagination -->
<?php
    }
?>