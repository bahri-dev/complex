<?php

    if ( ! defined('CORRECT_PATH')) exit();

?>
<div class="container">
    <h1>Post Item Page</h1>

    <div class="row">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><?php echo $view->getData('data')->getAttribute('title'); ?></h5>
                <p class="card-text"><?php echo $view->getData('data')->getAttribute('content'); ?></p>
            </div>
        </div>
    </div>
</div>