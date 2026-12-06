<?php
/**
 * AlanPlast — Navigation Menu
 */

declare(strict_types=1);

$main_menu = [
    ['label' => 'Home', 'url' => site_url(), 'page' => 'home'],
    [
        'label'   => 'About',
        'url'     => site_url('about-us.php'),
        'page'    => 'about-us',
        'children'=> [
            ['label' => 'Company Overview', 'url' => site_url('about-us.php')],
            ['label' => 'Mission & Vision', 'url' => site_url('about-us.php') . '#mission'],
            ['label' => 'Infrastructure', 'url' => site_url('about-us.php') . '#infrastructure'],
            ['label' => 'Quality', 'url' => site_url('about-us.php') . '#quality'],
        ],
    ],
    [
        'label'    => 'Products',
        'url'      => site_url('products.php'),
        'page'     => 'products',
        'mega'     => true,
    ],
    ['label' => 'Infrastructure', 'url' => site_url('about-us.php') . '#infrastructure', 'page' => 'infrastructure'],
    ['label' => 'Quality', 'url' => site_url('about-us.php') . '#quality', 'page' => 'quality'],
    ['label' => 'Contact', 'url' => site_url('contact-us.php'), 'page' => 'contact-us'],
];

$footer_links = [
    'company' => [
        ['label' => 'Home', 'url' => site_url()],
        ['label' => 'About Us', 'url' => site_url('about-us.php')],
        ['label' => 'Products', 'url' => site_url('products.php')],
        ['label' => 'Contact Us', 'url' => site_url('contact-us.php')],
    ],
];
