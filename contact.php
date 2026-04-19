<?php
require_once __DIR__ . '/includes/init.php';
$page_title = 'Contact · Urban Drip';
require_once __DIR__ . '/includes/header.php';
?>

<section class="ud-section">
    <h1 class="ud-page-title">Contact</h1>
    <p class="ud-muted">Questions about sizing, delivery, or returns — reach us below.</p>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1.5rem;margin-top:1.25rem;align-items:start;">
        <div class="ud-panel ud-form">
            <form action="#" method="post" onsubmit="return false;">
                <input type="text" placeholder="Your name" autocomplete="name">
                <input type="email" placeholder="Email" autocomplete="email">
                <textarea rows="4" placeholder="Message"></textarea>
                <button type="button">Send (demo)</button>
            </form>
        </div>
        <div class="ud-panel">
            <h3 style="margin-top:0;">Urban Drip</h3>
            <p class="ud-muted" style="margin:0.35rem 0;">Email: hello@urbandrip.store</p>
            <p class="ud-muted" style="margin:0.35rem 0;">Instagram: @urbandrip</p>
            <p class="ud-muted" style="margin:0.35rem 0;">WhatsApp: +91 — demo</p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
