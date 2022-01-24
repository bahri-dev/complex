<?php

    if ( ! defined('CORRECT_PATH')) exit();

?>
<div class="container">
    <h1><?php echo $view->getData('title'); ?></h1>

    <div class="row">
        <?php foreach($view->getData('posts') as $data) { ?>

            <div class="col-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $data->getAttribute('title'); ?></h5>
                        <p class="card-text">
                            <audio src = "<?php echo $data->getAttribute('content'); ?>" controls autoplay>
                                Your browser does not support the <audio> element.   
                            </audio>
                        </p>
                    </div>
                </div>
            </div>

        <?php } ?>
    </div>
</div>