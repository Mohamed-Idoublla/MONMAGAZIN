<?php
header('Content-Type: text/css; charset=UTF-8');
?>

/* ========== BASE ========== */
body {
  min-height: 100vh;
  background: #f5f6f8;
}

main {
  min-height: 55vh;
}

/* ========== NAVBAR ========== */
.navbar .nav-link.active {
  color: #ffffff;
  font-weight: 600;
}

/* ========== FOOTER ========== */
.site-footer {
  border-top: 1px solid rgba(255, 255, 255, 0.08);
}

.footer-link {
  color: #adb5bd;
  text-decoration: none;
}

.footer-link:hover {
  color: #ffffff;
}

/* ========== SECTIONS ========== */
.welcome-panel {
  background: #ffffff;
  border: 1px solid #e5e7eb;
  padding: 3rem 2rem;
  border-radius: 0.5rem;
}

.page-section {
  background: #ffffff;
  border: 1px solid #e5e7eb;
  padding: 2rem;
  border-radius: 0.5rem;
}

/* ========== PRODUITS (menu.php) ========== */
.product-card {
  background: #ffffff;
  border: 1px solid #e5e7eb;
  border-radius: 0.5rem;
  padding: 1.5rem 1rem;
  transition: box-shadow 0.2s, transform 0.2s;
}

.product-card:hover {
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.10);
  transform: translateY(-3px);
}

.product-icon {
  width: 64px;
  height: 64px;
  background: #dbeafe;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 1rem;
  color: #1d4ed8;
  letter-spacing: 0.03em;
}

/* ========== PRODUIT DETAIL (produit.php) ========== */
.product-detail-icon {
  width: 100px;
  height: 100px;
  background: #dbeafe;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 1.4rem;
  color: #1d4ed8;
}

.info-box {
  background: #f8fafc;
  border: 1px solid #e5e7eb;
  border-radius: 0.5rem;
  padding: 1.25rem 1rem;
}

.order-box {
  background: #f0fdf4;
  border: 1px solid #bbf7d0;
  border-radius: 0.5rem;
  padding: 1.5rem;
  margin-top: 1.5rem;
}

/* ========== PANIER ========== */
.product-row {
  background: #dbeafe;
  border-bottom: 1px solid #bfdbfe;
  padding: 0.85rem 1rem;
  border-radius: 0.25rem;
}

.cart-summary {
  background: #ffffff;
  border: 1px solid #e5e7eb;
  border-radius: 0.5rem;
  padding: 1.5rem;
}

.cart-total {
  background: #f0fdf4;
  border: 1px solid #bbf7d0;
  border-radius: 0.5rem;
  padding: 1rem 1.5rem;
}

/* ========== COUPON / GAGNER ========== */
.coupon-form {
  max-width: 320px;
}

.coupon-result {
  border: 1px solid #bbf7d0;
  background: #f0fdf4;
  padding: 1rem;
  border-radius: 0.5rem;
}

/* ========== THEME SOMBRE (profil.php) ========== */
body.theme-dark {
  background: #1a1b1e;
  color: #e5e7eb;
}

body.theme-dark .page-section,
body.theme-dark .welcome-panel,
body.theme-dark .cart-summary,
body.theme-dark .cart-total {
  background: #25262b;
  border-color: #373a40;
  color: #e5e7eb;
}

body.theme-dark .text-secondary {
  color: #909296 !important;
}

body.theme-dark .form-control,
body.theme-dark .form-select {
  background: #2c2e33;
  border-color: #373a40;
  color: #e5e7eb;
}

body.theme-dark .form-control:focus,
body.theme-dark .form-select:focus {
  background: #2c2e33;
  color: #e5e7eb;
  border-color: #4dabf7;
  box-shadow: 0 0 0 0.2rem rgba(77, 171, 247, 0.2);
}

body.theme-dark .table {
  color: #e5e7eb;
}

body.theme-dark .table > :not(caption) > * > * {
  background-color: transparent;
  border-color: #373a40;
}

body.theme-dark .alert-success {
  background: #1b4332;
  border-color: #2d6a4f;
  color: #d8f3dc;
}

body.theme-dark .info-box {
  background: #2c2e33;
  border-color: #373a40;
}

body.theme-dark .order-box {
  background: #1b4332;
  border-color: #2d6a4f;
}

body.theme-dark .site-footer {
  background: #141517 !important;
}

/* ========== MENU - product card redesign ========== */
.product-icon {
  width: 72px;
  height: 72px;
  background: #eff6ff;
  border: 1px solid #dbeafe;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.8rem;
  line-height: 1;
}

.product-link {
  color: #2563eb;
  text-decoration: none;
  font-size: 0.875rem;
}

.product-link:hover {
  text-decoration: underline;
}

.badge-limited {
  background-color: #f59e0b;
  color: #fff;
  padding: 0.35em 0.65em;
  border-radius: 0.375rem;
  font-size: 0.75em;
  font-weight: 600;
}

/* ========== PROFIL - cookie keys ========== */
.cookie-key {
  color: #7c3aed;
  font-size: 0.85rem;
}

/* ========== INDEX - welcome cookie banner ========== */
.welcome-cookie-banner {
  display: flex;
  align-items: flex-start;
  gap: 0.75rem;
  background: #f0fdf4;
  border: 1px solid #bbf7d0;
  border-radius: 0.5rem;
  padding: 1rem 1.25rem;
}

.welcome-cookie-icon {
  font-size: 1.5rem;
  line-height: 1;
  flex-shrink: 0;
}

body.theme-dark .welcome-cookie-banner {
  background: #1b4332;
  border-color: #2d6a4f;
  color: #d8f3dc;
}

/* ========== CONTACT ========== */
.contact-today-banner {
  background: #f0fdf4;
  border: 1px solid #bbf7d0;
  border-radius: 0.5rem;
  padding: 1rem 1.25rem;
}

.contact-today-dot {
  width: 14px;
  height: 14px;
  border-radius: 50%;
  flex-shrink: 0;
  display: inline-block;
}

.dot-open   { background: #22c55e; box-shadow: 0 0 0 3px #bbf7d0; }
.dot-closed { background: #ef4444; box-shadow: 0 0 0 3px #fecaca; }

/* Lignes du tableau 14 jours */
.contact-hours-table .row-today    { background: #eff6ff; font-weight: 600; }
.contact-hours-table .row-saturday { background: #fefce8; }
.contact-hours-table .row-closed   { background: #fff1f2; color: #9ca3af; }

.hours-badge {
  font-size: 0.8rem;
  padding: 0.2rem 0.5rem;
  border-radius: 0.3rem;
  white-space: nowrap;
}

.hours-open    { background: #dcfce7; color: #166534; }
.hours-morning { background: #fef9c3; color: #854d0e; }

/* Coordonnees */
.contact-info-list li {
  padding: 0.4rem 0;
  border-bottom: 1px solid #f3f4f6;
}
.contact-info-list li:last-child { border: none; }

/* Horloge */
.contact-clock {
  font-size: 2.5rem;
  font-weight: 700;
  color: #2563eb;
  font-variant-numeric: tabular-nums;
  letter-spacing: 0.05em;
}

/* Dark mode adaptations */
body.theme-dark .contact-today-banner {
  background: #1b4332;
  border-color: #2d6a4f;
}
body.theme-dark .contact-hours-table .row-today    { background: #1e3a5f; }
body.theme-dark .contact-hours-table .row-saturday { background: #3b3000; }
body.theme-dark .contact-hours-table .row-closed   { background: #2a1a1a; }

/* ========== PANIER ========== */
.panier-section-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-weight: 600;
  font-size: 0.95rem;
  padding-bottom: 0.6rem;
  border-bottom: 2px solid #e5e7eb;
  margin-bottom: 0.75rem;
}

.panier-option-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.5rem 0.25rem;
  border-bottom: 1px solid #f3f4f6;
}
.panier-option-row:last-child { border: none; }

.panier-recap-sticky {
  position: sticky;
  top: 1rem;
}

.panier-recap-box {
  background: #fff;
  border: 1px solid #e5e7eb;
  border-radius: 0.5rem;
  overflow: hidden;
}

.panier-recap-header {
  background: #16a34a;
  color: #fff;
  font-weight: 600;
  font-size: 0.9rem;
  padding: 0.75rem 1rem;
}

.panier-recap-box .table {
  margin-bottom: 0;
  font-size: 0.82rem;
}

.panier-recap-total {
  padding: 0.75rem 1rem;
  background: #f0fdf4;
  border-top: 1px solid #bbf7d0;
}

.panier-validate-btn {
  font-size: 1rem;
  font-weight: 600;
  padding: 0.75rem;
  background: #2563eb;
  border-color: #2563eb;
}
.panier-validate-btn:hover {
  background: #1d4ed8;
  border-color: #1d4ed8;
}

/* Dark mode panier */
body.theme-dark .panier-recap-box {
  background: #25262b;
  border-color: #373a40;
}
body.theme-dark .panier-option-row {
  border-color: #373a40;
}
body.theme-dark .panier-recap-total {
  background: #1b4332;
  border-color: #2d6a4f;
}

/* ========== PRODUIT DETAIL ========== */
.produit-breadcrumb {
  font-size: 0.9rem;
}
.produit-breadcrumb a {
  color: #2563eb;
  text-decoration: none;
}
.produit-breadcrumb a:hover {
  text-decoration: underline;
}
.breadcrumb-sep {
  color: #9ca3af;
  margin: 0 0.4rem;
}

.produit-image-box {
  width: 180px;
  height: 150px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.produit-image-box svg {
  width: 100%;
  height: 100%;
}

.produit-ref-badge {
  background: #eff6ff;
  border: 1px solid #bfdbfe;
  color: #1e40af;
  font-size: 0.8rem;
  padding: 0.25rem 0.6rem;
  border-radius: 0.375rem;
  white-space: nowrap;
  align-self: center;
}

.produit-price {
  font-size: 2rem;
  font-weight: 700;
  color: #2563eb;
}

/* Dark mode produit */
body.theme-dark .produit-ref-badge {
  background: #1e3a5f;
  border-color: #2563eb;
  color: #93c5fd;
}
body.theme-dark .produit-breadcrumb a {
  color: #60a5fa;
}