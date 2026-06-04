<!DOCTYPE html>
<html>
<?php
$page = $page ?? '';
$metaTitle = $metaTitle ?? 'Sky Capital';
$metaDescription = $metaDescription ?? 'SkyCap Lending provides flexible mortgage and real estate investment financing solutions with clear communication, fast decisions, and practical loan options.';
$canonicalUrl = $canonicalUrl ?? '';
$navItems = [
  'home' => ['label' => 'Home', 'href' => 'index.php'],
  'loan-programs' => ['label' => 'Loan Programs', 'href' => 'loan-programs.php'],
  'process' => ['label' => 'Process', 'href' => 'index.php#process'],
  'success-stories' => ['label' => 'Success Stories', 'href' => 'success-stories.php'],
  'our-team' => ['label' => 'Our Team', 'href' => 'our-team.php'],
  'faq' => ['label' => 'FAQ', 'href' => 'faq.php'],
  'about' => ['label' => 'About', 'href' => 'about.php'],
  'contact' => ['label' => 'Contact', 'href' => 'contact.php'],
];
?>

<head>
    <title><?php echo htmlspecialchars($metaTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <meta charset="UTF-8">
    <meta name="description" content="<?php echo htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if ($canonicalUrl !== ''): ?>
    <link rel="canonical" href="<?php echo htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>
    <link rel="shortcut icon" href="images/bannericon.png" />
    <link href="https://site-assets.fontawesome.com/releases/v6.0.0/css/all.css" rel="stylesheet">
    <link href="css/owl.carousel.min.css" rel="stylesheet" type="text/css">
    <link href="css/owl.theme.default.css" rel="stylesheet" type="text/css">
    <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="css/animate.min.css" rel="stylesheet" type="text/css">
    <link href="css/aos.css" rel="stylesheet" type="text/css">
    <link href="css/fancybox.min.css" rel="stylesheet" type="text/css">
    <link href="css/custom.css" rel="stylesheet" type="text/css">
</head>

<body>
   <header class="top-header">
  <div class="container">
    <div class="top-bar">
      <div class="top-left">
        <span>
          <svg class="top-icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.35 1.9.66 2.8a2 2 0 0 1-.45 2.11L8.09 9.86a16 16 0 0 0 6.05 6.05l1.23-1.23a2 2 0 0 1 2.11-.45c.9.31 1.84.53 2.8.66A2 2 0 0 1 22 16.92z" />
          </svg>
          (919) 720-5875
        </span>
        <span>
          <svg class="top-icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M7 2v3M17 2v3M3.5 9h17M5.5 4h13a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2h-13a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z" />
          </svg>
          Mon-Fri 8:00 AM - 6:00 PM
        </span>
        <span>
          <svg class="top-icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M20 10c0 5.5-8 12-8 12S4 15.5 4 10a8 8 0 1 1 16 0z" />
            <path d="M12 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" />
          </svg>
          4242 Six Forks Rd, Suite 1550 Raleigh, NC 27609
        </span>
      </div>

      <div class="top-right">
        <a href="privacy-policy.php">Privacy Policy</a>
        <a href="terms-conditions.php">Terms & Conditions</a>
      </div>
    </div>
  </div>
</header>

<header class="main-header">
  <div class="container">
    <div class="header-row">
      <a href="index.php" class="logo">
         <img src="images/logo.png" class="img-fluid" alt="SKY CAPITAL">
      </a>

      <nav class="desktop-nav">
        <?php foreach ($navItems as $key => $item): ?>
          <a href="<?php echo htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8'); ?>" class="<?php echo $page === $key ? 'active' : ''; ?>"><?php echo $item['label']; ?></a>
        <?php endforeach; ?>
      </nav>

      <a href="get-qualified.php" class="header-btn">Get Qualified</a>

      <button class="mobile-toggle" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu"
        aria-controls="mobileMenu" aria-label="Open menu">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>
  </div>
</header>

<div class="offcanvas offcanvas-start mobile-drawer" tabindex="-1" id="mobileMenu">
  <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>

  <div class="offcanvas-body">
    <a href="index.php" class="drawer-logo">
      <img src="images/logo.png" class="img-fluid" alt="SKY CAPITAL">
    </a>

    <ul class="drawer-menu">
      <?php foreach ($navItems as $key => $item): ?>
        <li><a href="<?php echo htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8'); ?>" class="<?php echo $page === $key ? 'active' : ''; ?>"><?php echo $item['label']; ?></a></li>
      <?php endforeach; ?>
    </ul>

    <a href="get-qualified.php" class="drawer-btn">Get Qualified</a>
  </div>
</div>
