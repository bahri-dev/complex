<?php

    if ( ! defined('CORRECT_PATH')) exit();

?>
<div class="container">
    <h1 class="my-3">All Blogs</h1>

    <div class="row mb-5">
        <div id="accordion" class="w-100">
            <?php foreach($view->getData('blogs') as $blog) { ?>
                <div class="card">
                    <div class="card-header" id="card-head-<?php echo $blog->getAttribute('id'); ?>">
                        <h5 class="mb-0">
                            <button class="btn btn-link" data-toggle="collapse" data-target="#collapse-<?php echo $blog->getAttribute('id'); ?>" aria-expanded="true" aria-controls="collapse-<?php echo $blog->getAttribute('id'); ?>">
                                <?php echo $blog->getAttribute('title'); ?>
                            </button>
                        </h5>
                    </div>

                    <div id="collapse-<?php echo $blog->getAttribute('id'); ?>" class="collapse" aria-labelledby="card-head-<?php echo $blog->getAttribute('id'); ?>" data-parent="#accordion">
                        <div class="card-body">
                            <?php echo $blog->getAttribute('content'); ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>