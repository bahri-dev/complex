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
        <a 
            href="<?php echo $view->getData('WEB_PATH') ?>post/audios" 
            class="text-dark" title="Go to list"
            data-toggle="tooltip" data-placement="bottom"
        >
            <i class="fa fa-list"></i>
        </a>
        <a 
            href="#" id="btn-play-next"
            class="text-dark mr-3" title="Play Next"
            data-toggle="tooltip" data-placement="bottom"
        >
            <i class="fa fa-step-forward"></i>
        </a>
        <a 
            href="#" id="btn-play-preview"
            class="text-dark mr-3" title="Play Preview"
            data-toggle="tooltip" data-placement="bottom"
        >
            <i class="fa fa-step-backward"></i>
        </a>
    </div>
</div>

<?php if ($posts) { ?>
    <script>
        var audioPaths = <?php echo $posts; ?>;;
    </script>
<?php } ?>