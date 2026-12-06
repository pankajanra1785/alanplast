<?php
/**
 * Desktop Navigation + Mega Menu
 */
global $main_menu, $categories, $products;
$current = current_page();
?>
<nav class="main-nav" aria-label="Primary">
    <ul class="main-nav__list">
        <?php foreach ($main_menu as $item): ?>
        <li class="main-nav__item <?= !empty($item['mega']) ? 'has-mega' : '' ?> <?= is_active($item['page']) ? 'is-active' : '' ?>">
            <a href="<?= e($item['url']) ?>" class="main-nav__link">
                <?= e($item['label']) ?>
                <?php if (!empty($item['mega']) || !empty($item['children'])): ?>
                <svg class="nav-chevron" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                <?php endif; ?>
            </a>

            <?php if (!empty($item['mega'])): ?>
            <div class="mega-menu">
                <div class="container">
                    <div class="mega-menu__grid">
                        <?php foreach ($categories as $cat): ?>
                        <div class="mega-menu__col">
                            <a href="<?= site_url('category-details.php?slug=' . rawurlencode($cat['slug'])) ?>" class="mega-menu__title">
                                <?= e($cat['name']) ?>
                            </a>
                            <ul>
                                <?php
                                $megaProducts = products_by_category($cat['slug']);
                                $i = 0;
                                foreach ($megaProducts as $p):
                                    if ($i++ >= 5) break;
                                ?>
                                <li><a href="<?= site_url('product-details.php?slug=' . rawurlencode($p['slug'])) ?>"><?= e($p['name']) ?></a></li>
                                <?php endforeach; ?>
                                <?php unset($megaProducts, $p, $i); ?>
                            </ul>
                            <a href="<?= site_url('category-details.php?slug=' . rawurlencode($cat['slug'])) ?>" class="mega-menu__more">View all →</a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php elseif (!empty($item['children'])): ?>
            <ul class="dropdown-menu-custom">
                <?php foreach ($item['children'] as $child): ?>
                <li><a href="<?= e($child['url']) ?>"><?= e($child['label']) ?></a></li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </li>
        <?php endforeach; ?>
    </ul>
</nav>
