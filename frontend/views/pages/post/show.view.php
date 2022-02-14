<?php

    if ( ! defined('CORRECT_PATH')) exit();

?>
<div class="container">
    <div class="row">
        <div class="card my-3 w-100">
            <?php if ($view->getData('data')->getAttribute('file_path') != "") { ?>
                <div class="card-header">
                    <audio 
                        src="<?php echo $view->getData('data')->getAttribute('file_path'); ?>" 
                        class="w-100" id="audio-player" controls autoplay loop
                    >
                        Your browser does not support the <audio> element.   
                    </audio>
                </div>
            <?php } ?>
            <div class="card-body">
                <h5 class="card-title"><?php echo $view->getData('data')->getAttribute('title'); ?></h5>
                <p class="card-text"><?php echo $view->getData('data')->getAttribute('content'); ?></p>
            </div>
        </div>
    </div>
</div>