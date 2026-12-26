<section class="hero">
    <h2>Delete post?</h2>
    <p>“<?= $escape($post->title) ?>” will be permanently deleted. This cannot be undone.</p>
    <form method="post" action="/posts/delete?id=<?= $post->id ?>" class="post-actions">
        <input type="hidden" name="csrf" value="<?= $escape($_SESSION['post_csrf']) ?>">
        <button type="submit" class="danger">Delete post</button>
        <a href="/posts/show?id=<?= $post->id ?>">Cancel</a>
    </form>
</section>
