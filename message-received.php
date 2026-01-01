<?php

ob_start();

function getFormValue(array $post, array $possibleNames): string {
    foreach ($possibleNames as $name) {
        if (isset($post[$name])) {
            return trim($post[$name]);
        }
    }
    return '';
}

$serviceNames = ['service-name', 'service', 'nameService', 'title_service', 'service_name', 'selected-service'];
$tariffNames = ['selected-tariff', 'tariff', 'selected_tariff', 'my-tariff', 'tariff-name'];
$hotelNames = ['name_hotel', 'hotel-title', 'title_hotel', 'selected-hotel'];

$selectedService = getFormValue($_POST, $serviceNames);
$selectedTariff = getFormValue($_POST, $tariffNames);
$selectedHotel = getFormValue($_POST, $hotelNames);

$data = implode("\n", $_POST);
$domain = $_SERVER["HTTP_HOST"];
$to = "lead@" . $domain;
$subject = "Lead";
$message = $data;
$headers = "From: sender@" . $domain;

if (mail($to, $subject, $message, $headers)) {
    // echo "The message has been sent successfully!";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>We Will Be In Touch</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Orbitron:wght@700;900&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
<link rel="stylesheet" href="static/layout.css">
<link rel="icon" type="image/png" href="static/static/favicon.png">
</head>
<body>
    <header class="navbar navbar-expand-lg fixed-top py-3" id="main-navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="./">
                <img src="static/static/logo.png" alt="DragonSkillArena Logo" class="me-2" style="height: 40px;">
                <span class="site-title">DragonSkillArena</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Menu</h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="index.html#hero-section">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.html#games-section">Games</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.html#faq-section">FAQ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.html#contact-section">Contact</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </header>

    <main>
        <div class="container py-5" style="padding-top: 100px; padding-bottom: 100px;">
            <section style="min-height: 58vh; display: flex; align-items: center; justify-content: center;">
<div id="thankYouMessage" class="contactResponse">
  <p>Thank you for reaching out! We have received your message and appreciate your interest.</p>
  <p>You can expect a response from our team within 24 hours. We look forward to assisting you further.</p>
</div>
</section>
        </div>
    </main>

    <footer class="dark-footer py-4 text-white-50">
        <div class="container text-center">
            <div class="row align-items-center">
                <div class="text-center text-md-start mb-3 mb-md-0">
                    <a class="footer-brand d-flex align-items-center justify-content-center" href="./">
                        <img src="static/static/logo.png" alt="DragonSkillArena Logo" class="me-2" style="height: 30px;">
                        <span class="site-title-footer">DragonSkillArena</span>
                    </a>
                </div>
                <div class=" text-center mb-3 mb-md-0">
                    <ul class="list-unstyled mb-0 footer-links  d-flex justify-content-center">
                        <li><a href="privacy-statement.html" class="text-white-50 text-decoration-none">Privacy Policy</a></li>
                        <li><a href="terms-use.html" class="text-white-50 text-decoration-none">Terms of Service</a></li>
                        <li><a href="legal-disclaimer.html" class="text-white-50 text-decoration-none">Disclaimer</a></li>
                    </ul>
                </div>
                <div class="col-md-4 text-center text-md-end">
                    <button class="btn btn-primary back-to-top" aria-label="Back to top">
                        <i class="fas fa-arrow-up"></i>
                    </button>
                </div>
            </div>
                                <p class="mt-2 mb-0">&copy; 2025 DragonSkillArena. All rights reserved.</p>

        </div>
    </footer>

    <div class="cookie-banner fixed-bottom bg-dark p-3 text-white shadow-lg" id="cookieConsentBanner">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center">
            <p class="mb-3 mb-md-0 me-md-3 text-center text-md-start">
                We use cookies to ensure you get the best experience on our website. By continuing to use this site, you agree to our <a href="cookies.html" class="text-decoration-none text-primary">Cookie Policy</a>.
            </p>
            <div class="d-flex flex-column flex-sm-row gap-2">
                <button id="acceptCookies" class="btn btn-primary flex-grow-1">Accept All</button>
                <button id="rejectCookies" class="btn btn-secondary flex-grow-1">Reject</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </script>
<script src="static/index.js"></script>
</body>
</html>
<?php
$page = ob_get_clean();

$page = str_replace('{{service-name-policy}}', htmlspecialchars($selectedService), $page);
$page = str_replace('{{tariff-name-policy}}', htmlspecialchars($selectedTariff), $page);
$page = str_replace('{{hotel-name-policy}}', htmlspecialchars($selectedHotel), $page);

echo $page;
?>