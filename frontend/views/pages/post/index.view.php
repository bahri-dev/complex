<?php

    if ( ! defined('CORRECT_PATH')) exit();

?>
<div class="container">
    <h1 class="my-3">All Post</h1>

    <div class="row">
        <ul class="list-group w-100 mt-3 mb-5">
            <?php foreach($view->getData('data') as $data) { ?>
                <a 
                    href="<?php echo (($data->getAttribute('post_category')->getAttribute('id') == 1) ? $view->getData('WEB_PATH') . 'post/audio/' . $data->getAttribute('slug') : $view->getData('WEB_PATH') . 'post/' . $data->getAttribute('slug')); ?>" 
                    class="list-group-item list-group-item-action flex-column align-items-start"
                >
                    <div class="d-flex w-100 justify-content-between align-items-center">
                        <h5 class="mb-1">
                            <?php echo $data->getAttribute('title'); ?>
                        </h5>
                        <span class="badge badge-primary">
                            <?php echo $data->getAttribute('post_category')->getAttribute('title'); ?>
                        </span>
                    </div>
                    <p class="mb-1"><?php echo $data->getShortContent(); ?></p>
                    <div class="d-flex w-100 justify-content-between">
                        <small><?php echo $data->getAttribute('user')->getAttribute('email'); ?></small>
                        <small><?php echo $data->getBeforeDate(); ?></small>
                    </div>
                </a>
            <?php } ?>
        </ul>
    </div>
</div>