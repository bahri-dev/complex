<?php

    if ( ! defined('CORRECT_PATH')) exit();

?>
<div class="container">
    <h1>Post New Page</h1>
    <div class="row">
        <form action="<?php echo $view->getData('WEB_PATH') ?>post" class="form w-100 my-3" method="post" enctype="multipart/form-data">
            <div class="form-row">
                <div class="col-md-6 my-1">
                    <label class="sr-only" for="input-title">Title</label>
                    <input type="text" class="form-control" id="input-title" name="title" placeholder="Title">
                </div>
                <div class="col-md-6 my-1">
                    <select class="custom-select custom-select-lg mb-3" name="post_category_id">
                        <option selected disabled>Category</option>
                        <?php 
                            if ($view->getData('categories') && is_array($view->getData('categories'))) {
                                foreach ($view->getData('categories') as $category) {
                        ?>
                            <option value="<?php echo $category->getAttribute('id'); ?>">
                                <?php echo $category->getAttribute('title'); ?>
                            </option>
                        <?php } } ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <textarea name="content" id="ck-editor"></textarea>
            </div>
            <div class="form-row mb-4">
                <div class="col-md-6 my-1">
                    <label class="sr-only" for="input-filename">File Name</label>
                    <input type="text" class="form-control" id="input-filename" name="filename" placeholder="File Name">
                </div>
                <div class="col-md-6 my-1">
                    <input type="file" name="input-file" id="input-file">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</div>