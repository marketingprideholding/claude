<?php
/** @var array $navigation */
$pageTitle = $pageTitle ?? SITE['name'];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e(SITE['description']) ?>">
  <link rel="canonical" href="<?= e(SITE['url']) ?>/">
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= e($pageTitle) ?>">
  <meta property="og:description" content="<?= e(SITE['description']) ?>">
  <meta property="og:url" content="<?= e(SITE['url']) ?>/">
  <meta name="theme-color" content="#ffffff">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Schibsted+Grotesk:wght@500;600;700&family=IBM+Plex+Sans:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="assets/css/style.css">

  <script type="application/ld+json">
  <?= json_encode([
      '@context' => 'https://schema.org',
      '@type' => 'Organization',
      'name' => SITE['name'],
      'url' => SITE['url'],
      'email' => CONTACT['email'],
      'telephone' => CONTACT['phones'][0],
      'address' => [
          '@type' => 'PostalAddress',
          'streetAddress' => 'Suite 604, City Avenue Building, Port Saeed Road',
          'addressLocality' => 'Dubai',
          'addressCountry' => 'AE',
          'postOfficeBoxNumber' => '30976',
      ],
      'sameAs' => array_values(SOCIAL),
  ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
  </script>
</head>
<body data-bs-spy="scroll" data-bs-target="#mainNav" data-bs-offset="100">

<a class="visually-hidden-focusable skip-link" href="#main">Skip to content</a>

<div class="topbar d-none d-md-block">
  <div class="container d-flex justify-content-between align-items-center">
    <div class="d-flex gap-4">
      <span><i class="bi bi-geo-alt me-1" aria-hidden="true"></i>Dubai, United Arab Emirates</span>
      <a href="tel:<?= e(tel(CONTACT['phones'][0])) ?>"><i class="bi bi-telephone me-1" aria-hidden="true"></i><?= e(CONTACT['phones'][0]) ?></a>
      <a href="mailto:<?= e(CONTACT['email']) ?>" class="d-none d-lg-inline"><i class="bi bi-envelope me-1" aria-hidden="true"></i><?= e(CONTACT['email']) ?></a>
    </div>
    <div class="d-flex gap-4">
      <a href="#careers">Careers</a>
      <a href="#news">Media Room</a>
    </div>
  </div>
</div>

<header class="site-header sticky-top" id="top">
  <nav class="navbar navbar-expand-lg" id="mainNav" aria-label="Primary">
    <div class="container">
      <a class="navbar-brand" href="index.php" aria-label="<?= e(SITE['name']) ?> home"><?= logo() ?></a>

      <!-- Desktop navigation -->
      <div class="collapse navbar-collapse d-none d-lg-flex">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <?php foreach ($navigation as $i => $item): ?>
            <?php if (!empty($item['children'])): ?>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="<?= e($item['href']) ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?= e($item['label']) ?></a>
                <ul class="dropdown-menu">
                  <?php foreach ($item['children'] as $child): ?>
                    <li><a class="dropdown-item" href="<?= e($child['href']) ?>"><?= e($child['label']) ?></a></li>
                  <?php endforeach; ?>
                </ul>
              </li>
            <?php else: ?>
              <li class="nav-item"><a class="nav-link<?= $i === 0 ? ' active' : '' ?>" href="<?= e($item['href']) ?>"<?= $i === 0 ? ' aria-current="page"' : '' ?>><?= e($item['label']) ?></a></li>
            <?php endif; ?>
          <?php endforeach; ?>
        </ul>
        <a class="btn btn-brand ms-lg-4" href="#contact">Contact Us</a>
      </div>

      <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNav" aria-controls="mobileNav" aria-label="Open menu">
        <i class="bi bi-list" aria-hidden="true"></i>
      </button>
    </div>
  </nav>
</header>

<!-- Mobile navigation -->
<div class="offcanvas offcanvas-end mobile-nav" tabindex="-1" id="mobileNav" aria-labelledby="mobileNavLabel">
  <div class="offcanvas-header">
    <span class="offcanvas-title" id="mobileNavLabel"><?= logo() ?></span>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close menu"></button>
  </div>
  <div class="offcanvas-body d-flex flex-column">
    <div class="accordion accordion-flush" id="mobileAccordion">
      <?php foreach ($navigation as $i => $item): ?>
        <?php if (!empty($item['children'])): $id = 'mnav' . $i; ?>
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $id ?>" aria-expanded="false" aria-controls="<?= $id ?>"><?= e($item['label']) ?></button>
            </h2>
            <div id="<?= $id ?>" class="accordion-collapse collapse" data-bs-parent="#mobileAccordion">
              <div class="accordion-body">
                <?php foreach ($item['children'] as $child): ?>
                  <a href="<?= e($child['href']) ?>" class="js-close-nav"><?= e($child['label']) ?></a>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        <?php else: ?>
          <a class="mobile-link js-close-nav" href="<?= e($item['href']) ?>"><?= e($item['label']) ?></a>
        <?php endif; ?>
      <?php endforeach; ?>
      <a class="mobile-link js-close-nav" href="#contact">Contact Us</a>
    </div>
    <a class="btn btn-brand w-100 mt-4 js-close-nav" href="#contact">Send an enquiry</a>
    <div class="mobile-contact mt-auto pt-4">
      <p class="mb-1"><?= e(CONTACT['address']) ?></p>
      <p class="mb-0"><a href="tel:<?= e(tel(CONTACT['phones'][0])) ?>"><?= e(CONTACT['phones'][0]) ?></a> · <a href="mailto:<?= e(CONTACT['email']) ?>"><?= e(CONTACT['email']) ?></a></p>
    </div>
  </div>
</div>
