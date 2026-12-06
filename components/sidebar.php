<?php
/**
 * Sidebar — Product category list
 */
global $categories, $products;
$active_slug = $active_slug ?? '';
?>
<aside class="product-sidebar">
    <h3 class="sidebar-title">Product Range</h3>
    <ul class="sidebar-list">
        <?php foreach ($categories as $cat): ?>
        <li class="sidebar-cat">
            <a href="<?= site_url('category-details.php?slug=') ?><?= e($cat['slug']) ?>" class="<?= $active_slug === $cat['slug'] ? 'is-active' : '' ?>">
                <?= e($cat['name']) ?>
            </a>
            <ul>
                <?php foreach (products_by_category($cat['slug']) as $p): ?>
                <li>
                    <a href="<?= site_url('product-details.php?slug=') ?><?= e($p['slug']) ?>" class="<?= $active_slug === $p['slug'] ? 'is-active' : '' ?>">
                        <?= e($p['name']) ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </li>
        <?php endforeach; ?>
    </ul>
</aside>
