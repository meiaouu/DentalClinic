<?php

use App\Core\Csrf;

$clinic = $clinic ?? null;
$services = $services ?? [];

$heroMainImage = '/DentalClinic/public/images/dentalimg.jpg';

$galleryImages = [
    '/DentalClinic/public/images/gallery1.jpg',
    '/DentalClinic/public/images/dentalimg2.jpg',
    '/DentalClinic/public/images/dentalimg3.jpg',
    '/DentalClinic/public/images/gallery.jpg',
    '/DentalClinic/public/images/gallery3.jpg',
    '/DentalClinic/public/images/gallery4.jpg',
    '/DentalClinic/public/images/gallery5.jpg',
    '/DentalClinic/public/images/gallery6.jpg',
];

ob_start();
?>

<?php require __DIR__ . '/../layouts/partials/public-navbar.php'; ?>

<style>
    html {
        scroll-behavior: smooth;
    }

    :root {
        --brand: #0f9d8a;
        --brand-dark: #0b7f70;
        --text: #0f172a;
        --muted: #64748b;
        --line: #e2e8f0;
        --soft: #f8fafc;
        --white: #ffffff;
        --danger: #dc2626;
    }

    body {
        color: var(--text);
        background: #ffffff;
    }

    .public-page {
        background: #ffffff;
    }

    .section-shell {
        max-width: 1160px;
        margin: 0 auto;
    }

    .section-label {
        color: var(--brand);
        font-weight: 700;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-size: 12px;
    }

    .section-title {
        font-size: clamp(28px, 4vw, 38px);
        font-weight: 800;
        color: var(--text);
        margin: 0;
        line-height: 1.2;
    }

    .section-subtitle {
        margin: 12px auto 0;
        max-width: 720px;
        color: var(--muted);
        line-height: 1.7;
        font-size: 15px;
    }

    .section-head {
        text-align: center;
        margin-bottom: 34px;
    }

    .hero-btn-primary,
    .hero-btn-secondary,
    .service-btn,
    .quick-book-btn,
    .process-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 46px;
        padding: 0 22px;
        border-radius: 10px;
        font-weight: 700;
        text-decoration: none;
        transition: 0.2s ease;
        border: 1px solid transparent;
        cursor: pointer;
    }

    .hero-btn-primary,
    .service-btn,
    .quick-book-btn,
    .process-btn {
        background: var(--brand);
        color: #ffffff;
        border-color: var(--brand);
    }

    .hero-btn-primary:hover,
    .service-btn:hover,
    .quick-book-btn:hover,
    .process-btn:hover {
        background: var(--brand-dark);
        border-color: var(--brand-dark);
    }

    .hero-btn-secondary {
        color: #ffffff;
        border-color: rgba(255, 255, 255, 0.75);
        background: rgba(255, 255, 255, 0.08);
    }

    .hero-btn-secondary:hover {
        background: rgba(255, 255, 255, 0.16);
    }

    .home-hero {
        position: relative;
        min-height: 100vh;
        overflow: hidden;
        color: #ffffff;
        padding: 138px 20px 72px;
        background: #0f172a;
    }

    .hero-bg {
        position: absolute;
        inset: 0;
        overflow: hidden;
    }

    .hero-bg img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center center;
        display: block;
        filter: brightness(0.38);
    }

    .hero-overlay {
        position: absolute;
        inset: 0;
        background:
            linear-gradient(90deg,
                rgba(15, 23, 42, 0.92) 0%,
                rgba(15, 23, 42, 0.82) 34%,
                rgba(15, 23, 42, 0.60) 64%,
                rgba(15, 23, 42, 0.35) 100%);
        z-index: 1;
    }

    .hero-shell {
        position: relative;
        z-index: 2;
        max-width: 1160px;
        margin: 0 auto;
        min-height: calc(100vh - 220px);
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(340px, 420px);
        gap: 34px;
        align-items: center;
    }

    .hero-content {
        max-width: 700px;
    }

    .hero-eyebrow {
        font-size: 13px;
        margin-bottom: 14px;
        color: #ccfbf1;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .hero-title {
        font-size: clamp(45px, 5.5vw, 70px);
        line-height: 1.05;
        font-weight: 800;
        margin: 0 0 18px;
        max-width: 720px;
        letter-spacing: -0.02em;
    }
    .hero-title strong{
        font-size: clamp(20px, 4.8vw, 30px);
        line-height: 1.05;
        font-weight: 700;
        margin: 0 0 18px;
        max-width: 720px;
        letter-spacing: -0.02em;
    }


    .hero-text {
        max-width: 620px;
        font-size: 16px;
        line-height: 1.75;
        color: rgba(248, 250, 252, 0.92);
        margin-bottom: 24px;
    }

    .hero-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 28px;
    }

    .hero-points {
        display: grid;
        gap: 10px;
        max-width: 560px;
    }

    .hero-point {
        display: flex;
        align-items: center;
        gap: 10px;
        color: rgba(248, 250, 252, 0.92);
        font-size: 14px;
        line-height: 1.5;
    }

    .hero-point-dot {
        width: 8px;
        height: 8px;
        border-radius: 999px;
        background: #2dd4bf;
        flex-shrink: 0;
    }

    .quick-book-card {
        background: rgba(255, 255, 255, 0.97);
        border: 1px solid rgba(226, 232, 240, 0.95);
        border-radius: 18px;
        padding: 22px;
        color: var(--text);
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.18);
        backdrop-filter: blur(3px);
    }

    .quick-book-top {
        margin-bottom: 18px;
    }

    .quick-book-label {
        display: inline-flex;
        align-items: center;
        min-height: 28px;
        padding: 0 12px;
        border-radius: 999px;
        background: #ecfeff;
        color: #0f766e;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 12px;
        border: 1px solid #bae6fd;
    }

    .quick-book-title {
        margin: 0 0 8px;
        font-size: 24px;
        font-weight: 800;
        color: var(--text);
        line-height: 1.2;
    }

    .quick-book-text {
        margin: 0;
        color: var(--muted);
        font-size: 14px;
        line-height: 1.7;
    }

    .quick-book-form {
        display: grid;
        gap: 14px;
    }

    .quick-book-group {
        display: grid;
        gap: 6px;
    }

    .quick-book-group label {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }

    .quick-book-input,
    .quick-book-select {
        width: 100%;
        min-height: 46px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 0 14px;
        font-size: 14px;
        color: var(--text);
        background: #ffffff;
        box-sizing: border-box;
        outline: none;
    }

    .quick-book-input:focus,
    .quick-book-select:focus {
        border-color: var(--brand);
        box-shadow: 0 0 0 3px rgba(15, 157, 138, 0.10);
    }

    .quick-book-note {
        padding: 12px 14px;
        border-radius: 12px;
        background: var(--soft);
        border: 1px solid var(--line);
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }

    .hero-bottom-strip {
        margin-top: 28px;
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .hero-strip-card {
        background: rgba(255, 255, 255, 0.10);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 14px;
        padding: 14px 16px;
    }

    .hero-strip-label {
        font-size: 12px;
        color: #cbd5e1;
        margin-bottom: 6px;
    }

    .hero-strip-value {
        font-size: 15px;
        font-weight: 700;
        color: #ffffff;
        line-height: 1.5;
    }

    .process-section {
        padding: 70px 20px;
        background: #ffffff;
    }

    .process-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
    }

    .process-card {
        background: #ffffff;
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 22px 18px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.04);
    }

    .process-number {
        width: 38px;
        height: 38px;
        border-radius: 999px;
        background: #ecfeff;
        color: #0f766e;
        border: 1px solid #a5f3fc;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 14px;
    }

    .process-card h3 {
        margin: 0 0 8px;
        font-size: 18px;
        font-weight: 800;
        color: var(--text);
    }

    .process-card p {
        margin: 0;
        color: var(--muted);
        font-size: 14px;
        line-height: 1.7;
    }

    .process-actions {
        margin-top: 26px;
        text-align: center;
    }

    .services-section {
        padding: 82px 20px;
        background: #f8fafc;
    }

    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 20px;
    }

    .service-card {
        background: #ffffff;
        border: 1px solid var(--line);
        border-radius: 16px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        min-height: 100%;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.04);
        transition: 0.2s ease;
    }

    .service-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.07);
        transform: translateY(-3px);
    }

    .service-card-top {
        padding: 18px 18px 0;
    }

    .service-card-icon {
        width: 54px;
        height: 54px;
        border-radius: 14px;
        background: #ecfeff;
        border: 1px solid #bae6fd;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0f766e;
        font-size: 22px;
        font-weight: 800;
    }

    .service-card-body {
        padding: 16px 18px 18px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        flex: 1;
    }

    .service-card-title {
        font-size: 20px;
        font-weight: 800;
        color: var(--text);
        margin: 0;
        line-height: 1.3;
    }

    .service-card-description {
        font-size: 14px;
        color: #475569;
        line-height: 1.7;
        margin: 0;
        flex: 1;
    }

    .service-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .service-meta-item {
        display: inline-flex;
        align-items: center;
        min-height: 30px;
        padding: 0 11px;
        border-radius: 999px;
        background: #f8fafc;
        border: 1px solid var(--line);
        color: #334155;
        font-size: 12px;
        font-weight: 700;
    }

    .service-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-top: 2px;
        flex-wrap: wrap;
    }

    .service-btn {
        background: var(--brand);
        color: #ffffff;
        border: 1px solid var(--brand);
    }

    .service-availability {
        font-size: 13px;
        font-weight: 700;
        color: #0f766e;
    }

    .why-section {
        padding: 80px 20px;
        background: #ffffff;
    }

    .why-grid {
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 24px;
        align-items: start;
    }

    .why-card,
    .contact-card,
    .cta-card {
        border-radius: 18px;
        padding: 26px;
        border: 1px solid var(--line);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.04);
        background: #ffffff;
    }

    .why-card h3,
    .contact-card h3,
    .cta-card h3 {
        margin: 0 0 14px;
        font-size: 24px;
        font-weight: 800;
        color: var(--text);
    }

    .why-card p,
    .contact-card p,
    .cta-card p {
        color: #475569;
        line-height: 1.8;
        margin: 0 0 12px;
    }

    .why-list {
        display: grid;
        gap: 10px;
        margin-top: 16px;
    }

    .why-list-item {
        display: flex;
        gap: 10px;
        align-items: flex-start;
        padding: 12px 14px;
        border-radius: 12px;
        background: #f8fafc;
        border: 1px solid var(--line);
        color: #334155;
        font-size: 14px;
        line-height: 1.6;
    }

    .why-list-icon {
        width: 8px;
        height: 8px;
        border-radius: 999px;
        background: var(--brand);
        margin-top: 8px;
        flex-shrink: 0;
    }

    .schedule-summary {
        display: grid;
        gap: 12px;
    }

    .schedule-summary-item {
        padding: 14px 16px;
        border-radius: 14px;
        background: #f8fafc;
        border: 1px solid var(--line);
    }

    .schedule-summary-label {
        font-size: 12px;
        font-weight: 700;
        color: var(--muted);
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .schedule-summary-value {
        font-size: 15px;
        font-weight: 700;
        color: var(--text);
        line-height: 1.6;
    }

    .gallery-section,
    .contact-section {
        padding: 82px 20px;
        background: #f8fafc;
    }

    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 18px;
    }

    .gallery-card {
        height: 220px;
        border-radius: 16px;
        overflow: hidden;
        background: #eef2f7;
        border: 1px solid var(--line);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 10px;
    }

    .gallery-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center center;
        display: block;
    
    }

    .contact-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 20px;
    }

    .cta-card {
        background: #0f172a;
        border-color: #1e293b;
    }

    .cta-card h3 {
        color: #ffffff;
    }

    .cta-card p {
        color: #cbd5e1;
    }

    .contact-info {
        display: grid;
        gap: 12px;
    }

    .contact-info-item {
        padding: 12px 14px;
        border-radius: 12px;
        background: #f8fafc;
        border: 1px solid var(--line);
        color: #334155;
        line-height: 1.7;
    }

    .contact-info-item strong {
        color: var(--text);
    }

    .clinic-chat-toggle {
        position: fixed;
        right: 22px;
        bottom: 22px;
        width: 70px;
        height: 70px;
        border-radius: 999px;
        border: none;
        background: var(--brand);
        color: #ffffff;
        font-size: 15px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.18);
        z-index: 9999;
    }

    .clinic-chat-widget {
        position: fixed;
        right: 22px;
        bottom: 104px;
        width: 400px;
        max-width: calc(100vw - 24px);
        height: 560px;
        background: #ffffff;
        border: 1px solid #dbe2ea;
        border-radius: 18px;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.18);
        overflow: hidden;
        display: none;
        flex-direction: column;
        z-index: 9998;
    }

    .clinic-chat-header {
        background: var(--brand);
        color: #ffffff;
        padding: 16px 18px;
        font-size: 16px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .clinic-chat-close {
        border: none;
        background: transparent;
        color: #ffffff;
        font-size: 24px;
        cursor: pointer;
        line-height: 1;
    }

    .clinic-chat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 14px;
        background: #f8fafc;
    }

    .clinic-chat-row {
        display: flex;
        margin-bottom: 10px;
    }

    .clinic-chat-row.guest {
        justify-content: flex-end;
    }

    .clinic-chat-row.bot {
        justify-content: flex-start;
    }

    .clinic-chat-bubble {
        max-width: 78%;
        padding: 10px 12px;
        border-radius: 14px;
        font-size: 14px;
        line-height: 1.5;
    }

    .clinic-chat-bubble.guest {
        background: var(--brand);
        color: #ffffff;
        border: 1px solid var(--brand);
    }

    .clinic-chat-bubble.bot {
        background: #ffffff;
        color: var(--text);
        border: 1px solid #dbe2ea;
    }

    .clinic-chat-label {
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 4px;
        opacity: 0.85;
    }

    .clinic-chat-time {
        font-size: 11px;
        margin-top: 6px;
        opacity: 0.75;
    }

    .clinic-chat-form {
        border-top: 1px solid #e5e7eb;
        padding: 12px;
        display: flex;
        gap: 10px;
        background: #ffffff;
    }

    .clinic-chat-input {
        flex: 1;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 10px 12px;
        font-size: 14px;
        outline: none;
    }

    .clinic-chat-send {
        border: none;
        background: var(--brand);
        color: #ffffff;
        border-radius: 10px;
        padding: 10px 18px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
    }

    .clinic-chat-empty {
        color: #64748b;
        font-size: 13px;
        padding: 10px 4px;
    }

    @media (max-width: 980px) {
        .hero-shell {
            grid-template-columns: 1fr;
            gap: 24px;
        }

        .hero-bottom-strip,
        .process-grid,
        .why-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 640px) {
        .home-hero {
            padding-top: 126px;
            padding-bottom: 64px;
        }

        .hero-title {
            font-size: clamp(32px, 9vw, 48px);
        }

        .hero-text {
            font-size: 15px;
        }

        .services-grid,
        .gallery-grid,
        .contact-grid {
            grid-template-columns: 1fr;
        }

        .clinic-chat-widget {
            right: 12px;
            left: 12px;
            width: auto;
            height: 70vh;
            bottom: 96px;
        }

        .clinic-chat-toggle {
            right: 16px;
            bottom: 16px;
            width: 66px;
            height: 66px;
        }
    }


    .service-card-top {
    height: 190px;
    background: #f8fafc;
    overflow: hidden;
    display: block;
    padding: 0;
}

.service-card-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
</style>

<div class="public-page">
    <section id="home" class="home-hero">
        <div class="hero-bg">
            <img src="<?= htmlspecialchars($heroMainImage, ENT_QUOTES, 'UTF-8') ?>" alt="Dental clinic background">
        </div>

        <div class="hero-overlay"></div>

        <div class="hero-shell">
            <div class="hero-content">
                <p class="hero-eyebrow">Dr. Brendalyn Wansi Calacat Dental Clinic</p>

                <h1 class="hero-title">
                    <strong>Dr. Brendalyn Wansi Calacat</strong><br>
                    Dental Clinic
                </h1>

                <p class="hero-text">
                    Specialized Dentistry With Personalized Care

                </p>
                <br>

                <div class="hero-actions">
                    <a href="/DentalClinic/public/book" class="hero-btn-primary">Book Appointment</a>
                    <a href="#services" class="hero-btn-secondary">Browse Services</a>
                </div>

                <div class="hero-points">
                    <div class="hero-point">
                        <span class="hero-point-dot"></span>
                        <span>Easy appointment request for available clinic services</span>
                    </div>
                    <div class="hero-point">
                        <span class="hero-point-dot"></span>
                        <span>Clear service details, duration, and estimated cost</span>
                    </div>
                    <div class="hero-point">
                        <span class="hero-point-dot"></span>
                        <span>Direct clinic chat for questions before booking</span>
                    </div>
</div>
            </div>

            </div>
        </div>
    </section>

    <section class="process-section">
        <div class="section-shell">
            <div class="section-head">
                <p class="section-label">Booking Process</p>
                <h2 class="section-title">How appointment scheduling works</h2>
                <p class="section-subtitle">
                    The process is simple, guided, and easy to follow for first-time and returning patients.
                </p>
            </div>

            <div class="process-grid">
                <div class="process-card">
                    <div class="process-number">1</div>
                    <h3>Choose a service</h3>
                    <p>Select the dental service you need before proceeding to the booking form.</p>
                </div>

                <div class="process-card">
                    <div class="process-number">2</div>
                    <h3>Fill in details</h3>
                    <p>Enter your patient information and preferred appointment details.</p>
                </div>

                <div class="process-card">
                    <div class="process-number">3</div>
                    <h3>Select schedule</h3>
                    <p>Choose your preferred date and available time based on clinic schedule.</p>
                </div>

                <div class="process-card">
                    <div class="process-number">4</div>
                    <h3>Wait for confirmation</h3>
                    <p>The clinic reviews your request and confirms the final appointment schedule.</p>
                </div>
            </div>

            <div class="process-actions">
                <a href="/DentalClinic/public/book" class="process-btn">Start Booking Now</a>
            </div>
        </div>
    </section>

    <?php
$serviceImages = [
    // Use service_id => image path if available
    1 => '/DentalClinic/public/images/services/service1.jpg',
    2 => '/DentalClinic/public/images/services/service2.jpg',
    3 => '/DentalClinic/public/images/services/service3.jpg',
    4 => '/DentalClinic/public/images/services/service4.jpg',

    // add more here
];
?>

<section id="services" class="services-section">
    <div class="section-shell">
        <div class="section-head">
            <p class="section-label">Our Services</p>
            <h2 class="section-title">Available dental services</h2>
            <p class="section-subtitle">
                View available clinic services before booking your appointment.
            </p>
        </div>

        <div class="services-grid">
            <?php foreach ($services as $service): ?>
                <?php
                    $serviceName = is_array($service) ? ($service['service_name'] ?? '') : ($service->service_name ?? '');
                    $serviceDescription = is_array($service) ? ($service['description'] ?? '') : ($service->description ?? '');
                    $serviceId = is_array($service) ? ($service['service_id'] ?? '') : ($service->service_id ?? '');

                    $serviceImage = $serviceImages[(int) $serviceId] ?? '/DentalClinic/public/images/services/default-service.jpg';
                ?>
                <div class="service-card">
                    <div class="service-card-top">
                        <img
                            src="<?= htmlspecialchars($serviceImage, ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars((string) $serviceName, ENT_QUOTES, 'UTF-8') ?>"
                            class="service-card-image"
                        >
                    </div>

                    <div class="service-card-body">
                        <h3 class="service-card-title">
                            <?= htmlspecialchars((string) $serviceName, ENT_QUOTES, 'UTF-8') ?>
                        </h3>

                        <p class="service-card-description">
                            <?= htmlspecialchars((string) ($serviceDescription !== '' ? $serviceDescription : 'Professional dental care tailored to your needs.'), ENT_QUOTES, 'UTF-8') ?>
                        </p>


                        <div class="service-card-footer">
                            <a href="/DentalClinic/public/book?service_id=<?= htmlspecialchars((string) $serviceId, ENT_QUOTES, 'UTF-8') ?>" class="service-btn">
                                Book Service
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (empty($services)): ?>
                <div class="service-card">
                    <div class="service-card-top">
                        <img
                            src="/DentalClinic/public/images/services/default-service.jpg"
                            alt="Dental Services"
                            class="service-card-image"
                        >
                    </div>

                    <div class="service-card-body">
                        <h3 class="service-card-title">Dental Services</h3>
                        <p class="service-card-description">
                            Services will appear here once they are available in the clinic system.
                        </p>
                        <div class="service-meta">
                            <span class="service-meta-item">Clinic Service</span>
                        </div>
                        <div class="service-card-footer">
                            <span class="service-availability">Check back soon</span>
                            <a href="/DentalClinic/public/book" class="service-btn">Book Now</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

    <section class="why-section">
        <div class="section-shell">
            <div class="why-grid">
                <div class="why-card">
                    <p class="section-label">Why Choose Us</p>
                    <h3>Made for a smoother patient experience</h3>
                    <p>
                        Our clinic focuses on making appointment scheduling easier while keeping patient care organized and clear.
                    </p>
                    <p>
                        From service selection to schedule confirmation, the process is designed to reduce confusion and help patients prepare before visiting the clinic.
                    </p>

                    <div class="why-list">
                        <div class="why-list-item">
                            <span class="why-list-icon"></span>
                            <span>Simple online appointment request process</span>
                        </div>
                        <div class="why-list-item">
                            <span class="why-list-icon"></span>
                            <span>Clear service information before booking</span>
                        </div>
                        <div class="why-list-item">
                            <span class="why-list-icon"></span>
                            <span>Better communication between patients and clinic</span>
                        </div>
                        <div class="why-list-item">
                            <span class="why-list-icon"></span>
                            <span>Organized clinic workflow for confirmed schedules</span>
                        </div>
                    </div>
                </div>

                <div class="why-card">
                    <p class="section-label">Clinic Summary</p>
                    <h3>What to expect before your visit</h3>

                    <div class="schedule-summary">
                        <div class="schedule-summary-item">
                            <div class="schedule-summary-label">Appointment Review</div>
                            <div class="schedule-summary-value">All submitted requests are reviewed by the clinic before final confirmation.</div>
                        </div>

                        <div class="schedule-summary-item">
                            <div class="schedule-summary-label">Service Guidance</div>
                            <div class="schedule-summary-value">Patients can review available services, duration, and price before choosing.</div>
                        </div>

                        <div class="schedule-summary-item">
                            <div class="schedule-summary-label">Clinic Support</div>
                            <div class="schedule-summary-value">Use the clinic chat if you need help before booking your visit.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="gallery" class="gallery-section">
        <div class="section-shell">
            <div class="section-head">
                <p class="section-label">Clinic Gallery</p>
                <h2 class="section-title">See the clinic environment</h2>
                <p class="section-subtitle">
                    A look at the clinic space where patients receive consultation and treatment.
                </p>
            </div>

            <div class="gallery-grid">
                <?php foreach ($galleryImages as $galleryImage): ?>
                    <div class="gallery-card">
                        <img src="<?= htmlspecialchars($galleryImage, ENT_QUOTES, 'UTF-8') ?>" alt="Clinic gallery">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="contact" class="contact-section">
        <div class="section-shell">
            <div class="section-head">
                <p class="section-label">Contact</p>
                <h2 class="section-title">Reach the clinic directly</h2>
                <p class="section-subtitle">
                    If you have questions before booking, you can contact the clinic using the details below.
                </p>
            </div>

            <div class="contact-grid">
                <div class="contact-card">
                    <h3>Clinic Information</h3>

                    <div class="contact-info">
                        <div class="contact-info-item">
                            <strong>Phone:</strong>
                            <?= htmlspecialchars((string) (($clinic->contact_number ?? null) ?? ($clinic['contact_number'] ?? '+63 900 123 4567')), ENT_QUOTES, 'UTF-8') ?>
                        </div>

                        <div class="contact-info-item">
                            <strong>Email:</strong>
                            <?= htmlspecialchars((string) (($clinic->clinic_email ?? null) ?? ($clinic['clinic_email'] ?? 'clinic@email.com')), ENT_QUOTES, 'UTF-8') ?>
                        </div>

                        <div class="contact-info-item">
                            <strong>Location:</strong>
                            <?= htmlspecialchars((string) (($clinic->clinic_location ?? null) ?? ($clinic['clinic_location'] ?? 'Purok 5, Barangay Mapalad, Sta. Rosa, Nueva Ecija')), ENT_QUOTES, 'UTF-8') ?>
                        </div>

                        <div class="contact-info-item">
                            <strong>Clinic Hours:</strong>
                            <?= htmlspecialchars((string) (($clinic->open_time ?? null) ?? ($clinic['open_time'] ?? '08:00 PM')), ENT_QUOTES, 'UTF-8') ?>
                            -
                            <?= htmlspecialchars((string) (($clinic->close_time ?? null) ?? ($clinic['close_time'] ?? '06:00 PM')), ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    </div>
                </div>

                <div class="cta-card">
                    <h3>Need an appointment?</h3>

                    <p>
                        Book your visit in a few guided steps and let the clinic review your request for confirmation.
                    </p>

                    <a href="/DentalClinic/public/book" class="hero-btn-primary">
                        Book an Appointment
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>

<button
    type="button"
    id="clinicChatToggle"
    class="clinic-chat-toggle"
    data-start-url="/DentalClinic/public/chat/widget/start"
    data-send-url="/DentalClinic/public/chat/widget/send"
    data-fetch-url="/DentalClinic/public/chat/widget/fetch"
>
    Chat
</button>

<div id="clinicChatWidget" class="clinic-chat-widget">
    <div class="clinic-chat-header">
        <span>Clinic Chat</span>
        <button type="button" id="clinicChatClose" class="clinic-chat-close">×</button>
    </div>

    <div id="clinicChatMessages" class="clinic-chat-messages">
        <div class="clinic-chat-empty">Start chatting with the clinic bot.</div>
    </div>

    <form id="clinicChatForm" class="clinic-chat-form">
        <?= Csrf::inputField(); ?>
        <input
            type="text"
            id="clinicChatInput"
            class="clinic-chat-input"
            name="message_text"
            placeholder="Type message..."
            autocomplete="off"
            required
        >
        <button type="submit" class="clinic-chat-send">Send</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('clinicChatToggle');
    const widget = document.getElementById('clinicChatWidget');
    const closeBtn = document.getElementById('clinicChatClose');
    const form = document.getElementById('clinicChatForm');
    const input = document.getElementById('clinicChatInput');
    const messagesBox = document.getElementById('clinicChatMessages');

    const startUrl = toggleBtn.dataset.startUrl;
    const sendUrl = toggleBtn.dataset.sendUrl;
    const fetchUrl = toggleBtn.dataset.fetchUrl;
    const csrfToken = document.querySelector('#clinicChatForm input[name="_csrf_token"]').value;

    let isStarted = false;
    let isLoading = false;

    toggleBtn.addEventListener('click', async function () {
        widget.style.display = widget.style.display === 'flex' ? 'none' : 'flex';

        if (widget.style.display === 'flex' && !isStarted) {
            await startChat();
            await loadMessages();
        }
    });

    closeBtn.addEventListener('click', function () {
        widget.style.display = 'none';
    });

    async function startChat() {
        if (isStarted) {
            return;
        }

        try {
            const response = await fetch(startUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                messagesBox.innerHTML = '<div class="clinic-chat-empty">Chat is ready. You can start messaging.</div>';
                isStarted = true;
                return;
            }

            isStarted = true;
        } catch (error) {
            console.error('Failed to start chat:', error);
            messagesBox.innerHTML = '<div class="clinic-chat-empty">Chat is ready. You can start messaging.</div>';
            isStarted = true;
        }
    }

    async function loadMessages() {
        if (isLoading) {
            return;
        }

        isLoading = true;

        try {
            const response = await fetch(fetchUrl, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                return;
            }

            const data = await response.json();
            renderMessages(data.messages || []);
        } catch (error) {
            console.error('Failed to load messages:', error);
        } finally {
            isLoading = false;
        }
    }

    function renderMessages(messages) {
        messagesBox.innerHTML = '';

        if (!messages.length) {
            messagesBox.innerHTML = '<div class="clinic-chat-empty">Start chatting with the clinic bot.</div>';
            return;
        }

        messages.forEach(function (message) {
            appendMessage(
                message.sender_type,
                message.message_text || message.message_body || '',
                message.sent_at
            );
        });

        scrollMessagesToBottom();
    }

    function appendMessage(senderType, text, sentAt) {
        const row = document.createElement('div');
        const bubble = document.createElement('div');
        const label = document.createElement('div');
        const body = document.createElement('div');
        const time = document.createElement('div');

        const isGuest = senderType === 'guest';

        row.className = 'clinic-chat-row ' + (isGuest ? 'guest' : 'bot');
        bubble.className = 'clinic-chat-bubble ' + (isGuest ? 'guest' : 'bot');
        label.className = 'clinic-chat-label';
        body.className = 'clinic-chat-body';
        time.className = 'clinic-chat-time';

        label.textContent = isGuest ? 'You' : 'Clinic Bot';
        body.textContent = text;
        time.textContent = formatDate(sentAt);

        bubble.appendChild(label);
        bubble.appendChild(body);
        bubble.appendChild(time);
        row.appendChild(bubble);
        messagesBox.appendChild(row);
    }

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        const text = input.value.trim();

        if (!text) {
            return;
        }

        if (!isStarted) {
            await startChat();
        }

        appendMessage('guest', text, new Date().toISOString());
        scrollMessagesToBottom();

        input.value = '';
        input.disabled = true;

        try {
            const response = await fetch(sendUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    message_text: text
                })
            });

            if (!response.ok) {
                appendMessage('bot', 'Thank you for your message. Our clinic chatbot is temporarily limited, but your message has been received.', new Date().toISOString());
                scrollMessagesToBottom();
                return;
            }

            const data = await response.json();

            if (data.bot_message) {
                appendMessage(
                    'bot',
                    data.bot_message.message_text || data.bot_message.message_body || '',
                    data.bot_message.sent_at
                );
            } else {
                await loadMessages();
            }

            scrollMessagesToBottom();
        } catch (error) {
            console.error('Failed to send message:', error);
            appendMessage('bot', 'Thank you for your message. Our clinic chatbot is temporarily limited, but your message has been received.', new Date().toISOString());
            scrollMessagesToBottom();
        } finally {
            input.disabled = false;
            input.focus();
        }
    });

    function formatDate(value) {
        if (!value) {
            return '';
        }

        const date = new Date(value);

        if (isNaN(date.getTime())) {
            return '';
        }

        return date.toLocaleString();
    }

    function scrollMessagesToBottom() {
        messagesBox.scrollTop = messagesBox.scrollHeight;
    }

    setInterval(function () {
        if (widget.style.display === 'flex' && isStarted) {
            loadMessages();
        }
    }, 2000);
});
</script>

<?php
$content = ob_get_clean();
$title = 'Home';
require __DIR__ . '/../layouts/main.php';