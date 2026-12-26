<?php
use App\Entity\Post;
use App\Services\PostService;
?>
<section class="hero">
    <h2><?= $escape($title) ?></h2>
    <?php if ($error): ?>
        <div class="alert error" role="alert"><?= $escape($error) ?></div>
    <?php endif; ?>
    <form method="post" action="<?= $post ? '/posts/edit?id=' . $post->id : '/posts/create' ?>">
        <input type="hidden" name="csrf" value="<?= $escape($_SESSION['post_csrf']) ?>">
        <div class="form-group">
            <label for="title">Title</label>
            <input id="title" name="title" dir="auto" required maxlength="<?= PostService::TITLE_LIMIT ?>"
                   value="<?= $escape($fields['title']) ?>">
        </div>
        <div class="form-group">
            <label for="category">Category</label>
            <select name="category" id="category" required>
                <?php foreach (Post::CATEGORIES as $key => $label): ?>
                    <option value="<?= $key ?>" <?= $fields['category'] === $key ? 'selected' : '' ?>>
                        <?= $escape($label) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="content">Content</label>
            <textarea name="content" id="content" rows="10" dir="auto" required
                      maxlength="<?= PostService::CONTENT_LIMIT ?>"><?= $escape($fields['content']) ?></textarea>
        </div>
        <div class="post-actions">
            <button type="submit"><?= $post ? 'Save changes' : 'Publish' ?></button>
            <a href="<?= $post ? '/posts/show?id=' . $post->id : '/posts' ?>">Cancel</a>
        </div>
    </form>
</section>
