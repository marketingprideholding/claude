<?php
declare(strict_types=1);

require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/data.php';

$pageTitle = 'Pride Group | Diversified Private Network of Companies, Dubai';
$formStatus = $_GET['enquiry'] ?? null; // set by contact-submit.php when JavaScript is off

require __DIR__ . '/includes/header.php';
?>

<main id="main">

  <!-- ================= HERO ================= -->
  <section class="hero" aria-labelledby="hero-title">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <p class="eyebrow">Pride Group · Headquartered in Dubai</p>
          <h1 id="hero-title" class="hero-title">A diverse-interest private network of companies, <span class="text-brand">headquartered in Dubai.</span></h1>
          <p class="lead hero-lead">Pride Group is a non-banking, private network of multi-national companies offering investment management, financial services and software development.</p>
          <div class="d-flex flex-wrap gap-3 mt-4 hero-actions">
            <a class="btn btn-brand btn-lg" href="#companies">Explore our companies <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            <a class="btn btn-outline-ink btn-lg" href="#about">About Pride Group</a>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="hero-media">
            <?= picture('assets/img/hero.jpg', 'Pride Group headquarters, Dubai', 'Hero image', 'ratio-hero') ?>
            <div class="hero-tag">
              <span class="label">Chairperson</span>
              <strong>H.E. Shaikha Moaza Obaid Suhail Al Maktoum</strong>
            </div>
          </div>
        </div>
      </div>

      <div class="facts row g-0" role="list" aria-label="Key facts">
        <?php foreach ($facts as $f): ?>
          <div class="col-6 col-lg-3 fact" role="listitem">
            <div class="fact-num"><span class="js-count" data-target="<?= e($f['value']) ?>"><?= e($f['value']) ?></span><?php if ($f['suffix']): ?><sup><?= e($f['suffix']) ?></sup><?php endif; ?></div>
            <div class="fact-label"><?= e($f['label']) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
      <p class="facts-source">Figures as stated on the Pride Group Our Profile page.</p>
    </div>
  </section>

  <!-- ================= ABOUT ================= -->
  <section class="section bg-surface" id="about" aria-labelledby="about-title">
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-5">
          <p class="eyebrow">Our Profile</p>
          <h2 id="about-title" class="section-title">From a small UAE investment firm to a multi-national group</h2>
          <div class="mt-4"><?= picture('assets/img/about.jpg', 'Pride Group corporate office', 'Profile image') ?></div>
        </div>
        <div class="col-lg-7 about-body">
          <p class="about-lead">Pride Group is one of the most forward-thinking and rapidly growing businesses headquartered in Dubai, United Arab Emirates.</p>
          <p>Pride Group began its journey as a small financial-intermediary investment firm in the UAE in 1987 and has grown to a thriving conglomerate of over 10,000 employees in over 43 countries and across 5 continents.</p>
          <p>We have incorporated an innovative approach, a customer-centric stance and ethical standards into our corporate DNA. Chaired by Her Excellency Shaikha Moaza Obaid Suhail Al Maktoum, the group operates as a non-banking, private network of companies across investment management, financial services and software development.</p>

          <div class="row g-0 pillars">
            <div class="col-md-4 pillar">
              <h3>Innovative approach</h3>
              <p>Applied across exchanges, trading technology and financial education.</p>
            </div>
            <div class="col-md-4 pillar">
              <h3>Customer-centric stance</h3>
              <p>Built into how each affiliate serves its clients.</p>
            </div>
            <div class="col-md-4 pillar">
              <h3>Ethical standards</h3>
              <p>Governed by a code of ethics that applies at every level.</p>
            </div>
          </div>
          <a class="link-arrow mt-4" href="#about">Read our full profile <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= LEADERSHIP ================= -->
  <section class="section" id="leadership" aria-labelledby="leadership-title">
    <div class="container">
      <div class="row section-head g-4 align-items-end">
        <div class="col-lg-5">
          <p class="eyebrow">Our Leadership</p>
          <h2 id="leadership-title" class="section-title">Leadership</h2>
        </div>
        <div class="col-lg-6 offset-lg-1">
          <p class="section-intro">The group is led by its Chairperson and Chief Executive Officer. Their full messages are available on the leadership pages.</p>
        </div>
      </div>
      <div class="row g-4 g-xl-5">
        <?php foreach ($leaders as $l): ?>
          <div class="col-lg-6">
            <article class="leader row g-4">
              <div class="col-sm-5"><?= picture($l['photo'], 'Portrait of ' . $l['name'], 'Portrait', 'ratio-4x5', 'light') ?></div>
              <div class="col-sm-7 d-flex flex-column align-items-start">
                <span class="leader-role"><?= e($l['role']) ?></span>
                <h3 class="leader-name"><?= e($l['name']) ?></h3>
                <p><?= e($l['text']) ?></p>
                <a class="link-arrow mt-auto" href="#leadership"><?= e($l['link']) ?> <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ================= COMPANIES ================= -->
  <section class="section" id="companies" aria-labelledby="companies-title">
    <div class="container">
      <div class="row section-head g-4 align-items-end">
        <div class="col-lg-5">
          <p class="eyebrow">Affiliates &amp; Subsidiaries</p>
          <h2 id="companies-title" class="section-title">Our group companies</h2>
        </div>
        <div class="col-lg-6 offset-lg-1">
          <p class="section-intro">Pride Group's affiliates span commodity exchanges, trading technology, financial education, hospitality, retail and real estate.</p>
        </div>
      </div>

      <div class="filters" role="group" aria-label="Filter companies by sector">
        <button type="button" class="chip active" data-filter="all" aria-pressed="true">All companies</button>
        <?php foreach ($sectors as $key => $label): ?>
          <button type="button" class="chip" data-filter="<?= e($key) ?>" aria-pressed="false"><?= e($label) ?></button>
        <?php endforeach; ?>
      </div>

      <div class="row g-0 company-grid" id="companyGrid">
        <?php foreach ($companies as $c): ?>
          <div class="col-12 col-sm-6 col-lg-4 col-xl-3 company-col" data-sector="<?= e($c['sector']) ?>">
            <a class="company-card" href="#companies">
              <span class="company-logo"><?php
                $logoFile = 'assets/img/companies/' . strtolower(preg_replace('/[^a-z0-9]+/i', '-', $c['name'])) . '.png';
                echo is_file(__DIR__ . '/' . $logoFile) ? '<img src="' . e($logoFile) . '" alt="' . e($c['name']) . ' logo">' : 'Company logo';
              ?></span>
              <span class="company-meta"><?= e($c['meta']) ?></span>
              <h3><?= e($c['name']) ?></h3>
              <p><?= e($c['text']) ?> <?= !empty($c['verify']) ? verify('Description to supply') : '' ?></p>
              <span class="company-more">Visit company <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
            </a>
          </div>
        <?php endforeach; ?>
        <div class="col-12 col-sm-6 col-lg-4 col-xl-3 company-col" data-sector="all-only">
          <a class="company-card company-card--all" href="#companies">
            <span class="company-meta">Full directory</span>
            <h3>View all affiliates &amp; subsidiaries</h3>
            <p>Browse every company in the Pride Group network.</p>
            <span class="company-more">Open directory <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
          </a>
        </div>
      </div>
      <p class="small text-muted-2 mt-4 mb-0">Sector groupings are a navigation aid and follow each company's own description.</p>
    </div>
  </section>

  <!-- ================= GLOBAL PRESENCE ================= -->
  <section class="section bg-night" aria-labelledby="hq-title">
    <div class="container">
      <div class="row section-head g-4 align-items-end">
        <div class="col-lg-5">
          <p class="eyebrow">Global Presence</p>
          <h2 id="hq-title" class="section-title">Regional headquarters</h2>
        </div>
        <div class="col-lg-6 offset-lg-1">
          <p class="section-intro">Headquartered in Dubai, Pride Group operates through regional headquarters in eight countries, with presence in over 43 countries across 5 continents.</p>
        </div>
      </div>
      <ol class="row g-0 hq-list list-unstyled mb-0">
        <?php foreach ($headquarters as $i => $country): ?>
          <li class="col-12 col-sm-6 col-lg-3">
            <span class="hq-num"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
            <span class="hq-country"><?= e($country) ?><?php if ($country === 'United Arab Emirates'): ?> <span class="hq-badge">Group HQ</span><?php endif; ?></span>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

  <!-- ================= RESPONSIBILITY ================= -->
  <section class="section" id="responsibility" aria-labelledby="resp-title">
    <div class="container">
      <div class="row section-head g-4 align-items-end">
        <div class="col-lg-5">
          <p class="eyebrow">Responsibility</p>
          <h2 id="resp-title" class="section-title">Social responsibility and corporate governance</h2>
        </div>
        <div class="col-lg-6 offset-lg-1">
          <p class="section-intro">Wellness Programme, Community Initiatives and Environment &amp; Sustainability Initiatives form the three core pillars of our Corporate Responsibility.</p>
        </div>
      </div>
      <div class="row g-5">
        <div class="col-lg-6">
          <article class="panel">
            <?= picture('assets/img/csr.jpg', 'Pride Group community programme', 'CSR image', 'ratio-16x9') ?>
            <h3>Social Responsibility</h3>
            <p>Pride Group encourages its staff members to show a sense of social responsibility and take part in community life.</p>
            <ul class="ticks">
              <li>Support for various small villages in African countries and India, including water and food projects</li>
              <li>Helped reinstate the homes of several tsunami victims in Sri Lanka during 2005</li>
              <li>Wellness, community, and environment &amp; sustainability initiatives</li>
            </ul>
            <a class="link-arrow" href="#responsibility">Social responsibility <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
          </article>
        </div>
        <div class="col-lg-6">
          <article class="panel">
            <?= picture('assets/img/governance.jpg', 'Pride Group boardroom', 'Governance image', 'ratio-16x9', 'light') ?>
            <h3>Corporate Governance</h3>
            <p>Our corporate governance policy promotes ethical business practices and honest conduct throughout the group.</p>
            <ul class="ticks">
              <li>The Code of Ethics and Business Conduct applies equally to upper management and employees at all levels</li>
              <li>Audit, Compensation and Governance Committees each include independent directors</li>
            </ul>
            <a class="link-arrow" href="#responsibility">Corporate governance <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
          </article>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= NEWS ================= -->
  <section class="section bg-surface" id="news" aria-labelledby="news-title">
    <div class="container">
      <div class="row section-head g-4 align-items-end">
        <div class="col-lg-5">
          <p class="eyebrow">Media Room</p>
          <h2 id="news-title" class="section-title">News &amp; articles</h2>
        </div>
        <div class="col-lg-6 offset-lg-1">
          <p class="section-intro">Announcements and events from across Pride Group and its affiliates.</p>
        </div>
      </div>
      <div class="row g-4 g-xl-5">
        <?php $feature = $news[0]; ?>
        <div class="col-lg-7">
          <a class="news-feature" href="#news">
            <?= picture($feature['image'], $feature['title'], 'News image', 'ratio-16x9') ?>
            <div class="news-feature-body">
              <div class="news-meta"><span class="news-cat"><?= e($feature['category']) ?></span><?= $feature['date'] ? '<span>' . e($feature['date']) . '</span>' : verify('Date to confirm') ?></div>
              <h3><?= e($feature['title']) ?></h3>
              <p><?= e($feature['text']) ?></p>
            </div>
          </a>
        </div>
        <div class="col-lg-5">
          <div class="news-list">
            <?php foreach (array_slice($news, 1) as $n): ?>
              <a class="news-item" href="#news">
                <div class="news-meta"><span class="news-cat"><?= e($n['category']) ?></span><?= $n['date'] ? '<span>' . e($n['date']) . '</span>' : verify('Date to confirm') ?></div>
                <h3><?= e($n['title']) ?></h3>
              </a>
            <?php endforeach; ?>
            <a class="link-arrow mt-4" href="#news">All news &amp; articles <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= CAREERS ================= -->
  <section class="section" id="careers" aria-labelledby="careers-title">
    <div class="container">
      <div class="careers-band row g-0">
        <div class="col-lg-7 careers-body">
          <p class="eyebrow">Careers</p>
          <h2 id="careers-title" class="section-title">Join a team of over 10,000 people</h2>
          <p>Our employees are individuals who are committed and honest. We look for people who share our superlative standards, innovation and team spirit.</p>
          <a class="btn btn-outline-light btn-lg" href="#careers">View job opportunities <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        </div>
        <div class="col-lg-5 careers-media">
          <?= picture('assets/img/careers.jpg', 'Pride Group team at work', 'Careers image', 'ratio-careers') ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= CONTACT ================= -->
  <section class="section section-tight-top" id="contact" aria-labelledby="contact-title">
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-5">
          <p class="eyebrow">Contact Us</p>
          <h2 id="contact-title" class="section-title">Get in touch with Pride Group</h2>
          <div class="offices">
            <?php foreach ($offices as $o): ?>
              <div class="office">
                <span class="office-country<?= !empty($o['hq']) ? ' is-hq' : '' ?>"><?= e($o['country']) ?></span>
                <address>
                  <strong><?= e($o['city']) ?></strong>
                  <?= e($o['address']) ?> <?= !empty($o['verify']) ? verify($o['verify']) : '' ?>
                  <?php if (!empty($o['phones']) || !empty($o['email'])): ?>
                    <span class="office-lines">
                      <?php foreach ($o['phones'] ?? [] as $p): ?><a href="tel:<?= e(tel($p)) ?>"><i class="bi bi-telephone" aria-hidden="true"></i> <?= e($p) ?></a><?php endforeach; ?>
                      <?php if (!empty($o['email'])): ?><a href="mailto:<?= e($o['email']) ?>"><i class="bi bi-envelope" aria-hidden="true"></i> <?= e($o['email']) ?></a><?php endif; ?>
                    </span>
                  <?php endif; ?>
                </address>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="col-lg-7">
          <form class="enquiry-form needs-validation" id="enquiryForm" action="contact-submit.php" method="post" novalidate>
            <h3>Send an enquiry</h3>
            <p class="form-intro">Tell us how we can help and the right team will respond.</p>

            <div class="alert alert-success<?= $formStatus === 'sent' ? '' : ' d-none' ?>" id="formSuccess" role="status">Thank you. Your enquiry has been sent and our team will be in touch.</div>
            <div class="alert alert-danger<?= $formStatus === 'error' ? '' : ' d-none' ?>" id="formError" role="alert">We couldn't send your enquiry. Please check the fields and try again, or email <?= e(CONTACT['email']) ?>.</div>

            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <div class="hp-field" aria-hidden="true">
              <label for="f-website">Leave this field empty</label>
              <input type="text" id="f-website" name="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="row g-4">
              <div class="col-md-6">
                <label for="f-name" class="form-label">Full name</label>
                <input type="text" class="form-control" id="f-name" name="name" autocomplete="name" required maxlength="120">
                <div class="invalid-feedback">Enter your full name.</div>
              </div>
              <div class="col-md-6">
                <label for="f-email" class="form-label">Email address</label>
                <input type="email" class="form-control" id="f-email" name="email" autocomplete="email" required maxlength="160">
                <div class="invalid-feedback">Enter an email address like name@company.com.</div>
              </div>
              <div class="col-md-6">
                <label for="f-phone" class="form-label">Phone <span class="opt">(optional)</span></label>
                <input type="tel" class="form-control" id="f-phone" name="phone" autocomplete="tel" maxlength="40" pattern="[0-9+()\-\s]{6,40}">
                <div class="invalid-feedback">Use digits, spaces, + or brackets only.</div>
              </div>
              <div class="col-md-6">
                <label for="f-topic" class="form-label">Enquiry type</label>
                <select class="form-select" id="f-topic" name="topic" required>
                  <option value="">Select a topic</option>
                  <?php foreach (ENQUIRY_TYPES as $t): ?><option><?= e($t) ?></option><?php endforeach; ?>
                </select>
                <div class="invalid-feedback">Choose an enquiry type.</div>
              </div>
              <div class="col-12">
                <label for="f-message" class="form-label">Message</label>
                <textarea class="form-control" id="f-message" name="message" rows="5" required minlength="10" maxlength="3000"></textarea>
                <div class="invalid-feedback">Write a short message (at least 10 characters) so we can route your enquiry.</div>
              </div>
            </div>

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-4">
              <small class="text-muted-2">We use your details only to respond to this enquiry.</small>
              <button class="btn btn-brand btn-lg" type="submit" id="formSubmit">
                <span class="btn-text">Send enquiry <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
                <span class="spinner-border spinner-border-sm d-none" aria-hidden="true"></span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
