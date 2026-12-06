<?php
/**
 * Breadcrumb — expects $items = [['label'=>'','url'=>''], ...]
 */
$items = $items ?? [];
if (empty($items)) return;
?>
<nav class="breadcrumb-nav" aria-label="Breadcrumb">
    <ol class="breadcrumb-list" itemscope itemtype="https://schema.org/BreadcrumbList">
        <?php foreach ($items as $i => $item): ?>
        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
            <?php if (!empty($item['url']) && $i < count($items) - 1): ?>
            <a itemprop="item" href="<?= e($item['url']) ?>"><span itemprop="name"><?= e($item['label']) ?></span></a>
            <?php else: ?>
            <span itemprop="name" class="current"><?= e($item['label']) ?></span>
            <?php endif; ?>
            <meta itemprop="position" content="<?= $i + 1 ?>">
            <?php if ($i < count($items) - 1): ?><span class="sep">/</span><?php endif; ?>
        </li>
        <?php endforeach; ?>
    </ol>
</nav>
