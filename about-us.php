<?php
/**
 * About Us Page
 */
$meta_title = 'About Us | AlanPlast PVC Pipe Manufacturer Kota';
$meta_description = 'Learn about AlanPlast — PVC pipe manufacturer in Kota, Rajasthan since 2018. Mission, vision, infrastructure and quality commitment.';
$body_class = 'page-about';

require_once __DIR__ . '/inc/header.php';

$breadcrumb_items = [
    ['label' => 'Home', 'url' => site_url()],
    ['label' => 'About Us', 'url' => ''],
];
?>

<section class="page-hero" style="background-image:url('<?= asset('assets/images/about/about-banner.jpg') ?>')">
    <div class="page-hero__overlay"></div>
    <div class="container">
        <h1 data-aos="fade-up">About AlanPlast</h1>
        <?php $items = $breadcrumb_items; include BASE_PATH . '/components/breadcrumb.php'; ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-7" data-aos="fade-right">
                <div class="section-label">Our Story</div>
                <h2 class="section-title">Manufacturing piping excellence since 2018</h2>
                <p><?= e($config['about']['intro']) ?></p>
                <p><?= e($config['about']['reach']) ?></p>
            </div>
            <div class="col-lg-5" data-aos="fade-left">
                <img src="<?= asset('assets/images/about/about-main.jpg') ?>" alt="About AlanPlast" class="img-fluid rounded-img" loading="lazy">
            </div>
        </div>
    </div>
</section>

<!-- Timeline -->
<section class="section bg-light">
    <div class="container">
        <div class="section-head centred" data-aos="fade-up">
            <div class="section-label">Journey</div>
            <h2 class="section-title">Our Timeline</h2>
        </div>
        <div class="timeline">
            <?php
            $timeline = [
                ['year' => '2018', 'title' => 'Foundation', 'text' => 'AlanPlast established in Kota, Rajasthan — beginning manufacturing of PVC Garden, Suction and Braided pipes.'],
                ['year' => '2019–21', 'title' => 'Expansion', 'text' => 'Manufacturing and distribution expansion reaching ' . capacity_label() . ' capacity.'],
                ['year' => '2022+', 'title' => 'PAN India', 'text' => 'Strong customer footprint across India with expanding distribution & service network.'],
                ['year' => '2028', 'title' => 'Vision', 'text' => 'Target: INR 100 crore turnover and leadership in plastic piping systems.'],
            ];
            foreach ($timeline as $i => $t):
            ?>
            <div class="timeline-item" data-aos="<?= $i % 2 ? 'fade-left' : 'fade-right' ?>">
                <div class="timeline-year"><?= e($t['year']) ?></div>
                <div class="timeline-content">
                    <h3><?= e($t['title']) ?></h3>
                    <p><?= e($t['text']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Mission Vision -->
<section class="section" id="mission">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6" data-aos="fade-up">
                <div class="mv-card">
                    <img src="<?= asset('assets/images/about/mission.jpg') ?>" alt="Mission" loading="lazy">
                    <div class="mv-card__body">
                        <div class="section-label">Mission</div>
                        <h2>Our Mission</h2>
                        <p><?= e($config['about']['mission']) ?></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="mv-card">
                    <img src="<?= asset('assets/images/about/vision.jpg') ?>" alt="Vision" loading="lazy">
                    <div class="mv-card__body">
                        <div class="section-label">Vision</div>
                        <h2>Our Vision</h2>
                        <p><?= e($config['about']['vision']) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Infrastructure -->
<section class="section bg-light" id="infrastructure">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="section-label">Infrastructure</div>
                <h2 class="section-title">Manufacturing at RIICO Ranpur, Kota</h2>
                <p><?= e($config['about']['manufacturing']) ?></p>
                <ul class="check-list">
                    <li>Large single-location manufacturing unit</li>
                    <li>State-of-the-art infrastructure & testing</li>
                    <li>100% power backup</li>
                    <li>Greener technologies & modern machinery</li>
                    <li>Highest safety & regulatory standards</li>
                </ul>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="infra-gallery">
                    <img src="<?= asset('assets/images/about/manufacturing.jpg') ?>" alt="Facility" loading="lazy">
                    <img src="<?= asset('assets/images/gallery/gallery-1.jpg') ?>" alt="Production" loading="lazy">
                    <img src="<?= asset('assets/images/hero/hero-facility.jpg') ?>" alt="Plant" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quality -->
<section class="section" id="quality">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5" data-aos="fade-right">
                <img src="<?= asset('assets/images/about/goal.jpg') ?>" alt="Quality" class="img-fluid rounded-img" loading="lazy">
            </div>
            <div class="col-lg-7" data-aos="fade-left">
                <div class="section-label">Quality</div>
                <h2 class="section-title">Quality is non-negotiable</h2>
                <p><?= e($config['about']['aspiration']) ?></p>
                <p>We are relentless in our commitment to quality and customer service. Since inception, customer service has been our main vision and mission. We believe in conducting business with trust and quality.</p>
                <div class="quality-stats">
                    <div><strong>100%</strong><span>Assured Quality Focus</span></div>
                    <div><strong>99%</strong><span>Happy Customers Goal</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include BASE_PATH . '/components/cta.php';
include BASE_PATH . '/inc/footer.php';
