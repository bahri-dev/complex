<?php

    if ( ! defined('CORRECT_PATH')) exit();

?>
<div class="container mt-5 mb-5">
    <h1><?php echo $view->getData('title'); ?></h1>

    <div class="row">
        <?php foreach($view->getData('posts') as $data) { ?>

            <div class="col-6">
                <div class="card m-2">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $data->getAttribute('title'); ?></h5>
                        <a href="<?php echo $view->getData('WEB_PATH') . 'post/audio/' . $data->getAttribute('slug') ?>" class="card-link">
                            <i class="fa fa-play"></i>
                        </a>
                    </div>
                </div>
            </div>

        <?php } ?>
    </div>

    <div class="row">
        <?php if (count($view->getData('posts')) > 0) { ?>
            <div class="col-6">
                <div class="card m-2">
                    <div class="card-body">
                        <h5 class="card-title">Play all audios</h5>
                        <a href="<?php echo $view->getData('WEB_PATH') . 'post/audio/play-all' ?>" class="card-link">
                            <i class="fa fa-play"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>