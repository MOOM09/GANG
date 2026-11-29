/* Tenant-only skin. The existing transaction forms, scripts and status semantics stay intact. */
body.tenant-transaction {
    min-height:100vh;margin:0;background:var(--bg);color:var(--ink);font-family:var(--site-font,Tahoma,Arial,sans-serif);line-height:1.75;
    --surface:var(--layer);--green:var(--accent);--dark:var(--ink);--soft:var(--tint);--radius:var(--site-radius,18px);
    --player-primary:var(--accent);--player-primary-hover:color-mix(in srgb,var(--accent) 88%,var(--ink));--player-on-primary:var(--accent-ink);
    --player-secondary:var(--bg);--player-secondary-hover:var(--layer);--player-on-secondary:var(--ink);--player-secondary-border:var(--line);
}
.tenant-transaction .top {position:sticky;top:0;z-index:50;background:var(--bg);border-bottom:1px solid var(--line)}
.tenant-transaction .top-inner {display:grid;align-items:center;margin-inline:auto}
.tenant-transaction .top .brand {display:flex;align-items:center;justify-self:start;font-weight:900;text-decoration:none;color:var(--ink);flex-shrink:1}
.tenant-transaction .top .logo {object-fit:cover;flex-shrink:0;background:var(--layer)}
.tenant-transaction .top .brand-symbol {display:grid;place-items:center;flex-shrink:0;background:var(--accent);color:var(--accent-ink)}
.tenant-transaction .top .nav {display:flex;align-items:center;justify-self:center;color:var(--muted)}
.tenant-transaction .top .nav>a {padding:0;border-radius:0;font-size:inherit;font-weight:600}
.tenant-transaction .top a {text-decoration:none}
.tenant-transaction .top .btn {display:inline-flex;align-items:center;justify-content:center;background:var(--accent);color:var(--accent-ink);border-radius:var(--site-radius,13px);font-size:14px;font-weight:800}
.tenant-transaction .top .site-menu-panel a,.tenant-transaction .top .site-menu-panel button {font-size:14px;padding:10px 12px;min-height:0;border-radius:7px;font-weight:600;background:transparent!important;color:var(--ink)!important;border:0!important;justify-content:flex-start}
.tenant-transaction .top .site-menu-panel a:hover,.tenant-transaction .top .site-menu-panel button:hover {background:var(--layer)!important}
.tenant-transaction #main {min-height:65vh}
.tenant-transaction .tenant-footer {background:var(--layer);color:var(--muted);border-top:1px solid var(--line);padding:24px;text-align:center;font-size:13px}
.tenant-transaction #main :is(.page,.wrap.page) {font-family:inherit;color:var(--ink)}
.tenant-transaction #main :is(h1,h2,h3,h4,label,button,input,select,textarea) {font-family:inherit}
/* Explicitly replace the old green banners and white panels, not the status/alert colors. */
.tenant-transaction #main :is(.game-detail-hero,.bookings-hero,.booking-create-heading,.visa-checkout-heading,.rec-intro,.invoice-hero) {
    background:linear-gradient(125deg,var(--layer),var(--bg));color:var(--ink);border:1px solid var(--line);border-radius:var(--site-radius,20px);box-shadow:none;
}
.tenant-transaction #main :is(.game-detail-hero,.bookings-hero,.booking-create-heading,.visa-checkout-heading,.rec-intro,.invoice-hero)::after {display:none}
.tenant-transaction #main :is(.panel,.game-detail-card,.bookings-stat,.bookings-empty,.bookings-guest-card,.booking-pass,.booking-form-card,.booking-live-summary,.booking-summary-modal,.visa-payment-panel,.visa-order-panel,.visa-trust-panel,.rec-plan,.rec-shell,.invoice-card) {
    background:var(--layer);color:var(--ink);border-color:var(--line);border-radius:var(--site-radius,18px);box-shadow:none;
}
.tenant-transaction #main :is(.game-detail-court,.game-detail-schedule,.game-detail-player,.booking-pass-footer,.rec-day,.rec-result,.invoice-field,.invoice-breakdown,.invoice-table th,.visa-order-court,.visa-test-details) {
    background:var(--bg);color:var(--ink);border-color:var(--line);
}
.tenant-transaction #main :is(.game-detail-hero,.game-detail-card,.bookings-hero,.bookings-stat,.bookings-empty,.booking-pass,.booking-create-heading,.booking-form-card,.booking-live-summary,.booking-summary-modal,.visa-checkout-heading,.visa-payment-panel,.visa-order-panel,.visa-trust-panel,.rec-intro,.rec-plan,.rec-shell,.invoice-hero,.invoice-card) :is(h1,h2,h3,h4,p,dt,dd,strong,small,label) {color:inherit}
.tenant-transaction #main :is(.game-detail-back,.booking-back-link,.visa-back-link,.visa-back-bookings,.recurring-back,.invoice-back,.invoice-footer-link,.game-detail-sport,.game-detail-eyebrow,.bookings-eyebrow,.booking-create-kicker,.visa-checkout-kicker,.eyebrow,.game-detail-description,.game-detail-inline-note,.game-detail-empty-players,.game-detail-price-row,.game-detail-schedule dt,.game-detail-schedule dd,.game-detail-court>div>span,.game-detail-court>div>strong,.bookings-stat small,.booking-pass-details,.booking-pass-details span,.rec-help,.rec-caption,.invoice-field small,.invoice-field strong,.invoice-table td,.invoice-line,.invoice-line strong,.invoice-note,.visa-order-detail,.visa-order-detail>span,.visa-order-detail>strong,.visa-order-amount,.visa-order-amount>strong,.visa-order-amount>span,.visa-refund-note) {color:var(--ink)}
.tenant-transaction #main :is(.game-detail-icon,.bookings-empty-mark,.booking-summary-icon,.invoice-section-icon,.visa-lock-icon,.rec-plan span,.game-detail-level,.game-detail-player-count) {background:var(--tint);color:var(--ink);border-color:var(--line)}
.tenant-transaction #main :is(.game-detail-capacity-track,.game-detail-schedule>div,.game-detail-price-row,.visa-order-detail,.invoice-table td,.invoice-line.total) {border-color:var(--line)}
.tenant-transaction #main .game-detail-capacity-track {background:var(--bg)}
.tenant-transaction #main .game-detail-capacity-track i {background:var(--accent)}
.tenant-transaction #main :is(input:not([type=checkbox]):not([type=radio]),select,textarea) {background:var(--bg);color:var(--ink);border-color:var(--line);accent-color:var(--accent)}
.tenant-transaction #main :is(input[type=checkbox],input[type=radio]) {accent-color:var(--accent)}
.tenant-transaction #main :is(.rec-check,.game-detail-secondary) {background:var(--bg);color:var(--ink);border-color:var(--line)}
.tenant-transaction #main :is(.rec-submit,.invoice-pay-button,.visa-pay-button,.booking-review-button) {background:var(--accent);color:var(--accent-ink);border-color:var(--accent)}
.tenant-transaction #main :is(.rec-submit,.invoice-pay-button,.visa-pay-button,.booking-review-button):hover:not(:disabled) {filter:brightness(.93);background:var(--accent)}
.tenant-transaction #main :is(.rec-days,.rec-shell,.rec-plans,.invoice-table) {direction:inherit;text-align:start}
.tenant-transaction #main :is(.booking-errors,.rec-error,.game-detail-alert-error,.tenant-auth-error,.visa-payment-error) {color:#9b2431;background:#fff1f2;border-color:#efb6bf}
.tenant-transaction #main :is(.booking-cancel-success,.game-detail-alert-success) {color:#166534;background:#ecfdf3;border-color:#b5e3c6}
.tenant-transaction #main :is(.booking-errors,.rec-error,.game-detail-alert-error,.tenant-auth-error,.visa-payment-error,.booking-cancel-success,.game-detail-alert-success) * {color:inherit}
.tenant-transaction #main :is(.visa-card-preview,.booking-court-preview) :is(p,strong,small,h2,h3) {color:inherit}
.tenant-transaction :focus-visible {outline-color:var(--accent)}
@media(max-width:600px) {.tenant-transaction .top{position:static}.tenant-transaction .top .top-inner{width:94%}}

.tenant-transaction.site-navigation-stacked .top .brand {justify-self:center}
@media(max-width:600px) {.tenant-transaction .top .brand{justify-self:center}}
