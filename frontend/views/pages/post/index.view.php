<?php

    if ( ! defined('CORRECT_PATH')) exit();

?>
<div class="container">
    <h1>Post List Page</h1>

    <div class="row">
        <?php foreach($view->getData('data') as $data) { ?>

            <div class="col-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $data->getAttribute('title'); ?></h5>
                        <p class="card-text"><?php echo $data->getAttribute('content'); ?></p>
                    </div>
                </div>
            </div>

        <?php } ?>
    </div>
</div>