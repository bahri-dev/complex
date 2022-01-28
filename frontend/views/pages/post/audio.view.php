<?php

    if ( ! defined('CORRECT_PATH')) exit();
    $post = $view->getData('post');

?>
<div class="container mt-5 mb-5">
    <h1><?php echo $post->getAttribute('title'); ?></h1>

    <div class="row">

        <div class="col-6">
            <div class="card">
                <div class="card-body">
                    <p class="card-text">
                        <audio src = "<?php echo $post->getAttribute('file_path'); ?>" class="w-100" controls autoplay>
                            Your browser does not support the <audio> element.   
                        </audio>
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>