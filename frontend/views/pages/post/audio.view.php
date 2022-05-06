<?php

    if ( ! defined('CORRECT_PATH')) exit();
    $post = $view->getData('post');
    $posts = $view->getData('posts');

?>
<div class="container mt-5 mb-5">
    <h1 class="audio-title">
        <?php echo ($post ? $post->getAttribute('title') : ""); ?>
    </h1>

    <div class="row mt-3">
        <audio 
            src="<?php echo ($post ? $post->getAttribute('file_path') : ""); ?>" 
            class="w-100" id="audio-player" controls autoplay <?php echo ($post ? "loop" : ""); ?>
        >
            Your browser does not support the <audio> element.   
        </audio>
    </div>

    <div class="d-flex flex-row-reverse mt-3">
        <div class="btn-group border border-success bg-light rounded" role="group" aria-label="Controllers of Player">
            <a 
                href="<?php echo ($view->getData('prev_post') ? ($view->getData('WEB_PATH') . 'post/audio/' . $view->getData('prev_post')->getAttribute('slug')) : "#") ?>" 
                id="btn-play-preview"
                class="btn btn-sm" 
                title="<?php echo ($view->getData('prev_post') ? $view->getData('prev_post')->getAttribute('title') : "Play Preview") ?>"
                data-toggle="tooltip" data-placement="bottom"
            >
                <i class="fa fa-step-backward"></i>
            </a>
            <a 
                href="<?php echo ($view->getData('next_post') ? ($view->getData('WEB_PATH') . 'post/audio/' . $view->getData('next_post')->getAttribute('slug')) : "#") ?>" 
                id="btn-play-next"
                class="btn btn-sm" 
                title="<?php echo ($view->getData('next_post') ? $view->getData('next_post')->getAttribute('title') : "Play Next") ?>"
                data-toggle="tooltip" data-placement="bottom"
            >
                <i class="fa fa-step-forward"></i>
            </a>
            <a 
                href="#" 
                id="btn-random-play"
                class="btn btn-sm disabled" title="Random"
                data-toggle="tooltip" data-placement="bottom"
            >
                <i class="fa fa-random"></i>
            </a>
            <a 
                href="#" 
                id="btn-order-play"
                class="btn btn-sm disabled" title="Order"
                data-toggle="tooltip" data-placement="bottom"
            >
                <i class="fa fa-sync"></i>
            </a>
            <a 
                href="<?php echo $view->getData('WEB_PATH') ?>post/audios" 
                class="btn btn-sm" title="Go to list"
                data-toggle="tooltip" data-placement="bottom"
            >
                <i class="fa fa-list"></i>
            </a>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-12">
            <?php echo ($post ? $post->getAttribute('content') : ""); ?>
        </div>
    </div>
</div>

<?php if ($posts) { ?>
    <script>
        var audioPaths = <?php echo $posts; ?>;;
    </script>
<?php } ?>