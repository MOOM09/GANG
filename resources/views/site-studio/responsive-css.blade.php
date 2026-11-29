/* Shared public and transaction header: desktop layouts remain unchanged. */
.site-mobile-menu{display:none}
body.site-navbar_style-solid .top{background:var(--bg);backdrop-filter:none}
body.site-navbar_style-transparent .top{background:transparent;backdrop-filter:none;border-color:transparent}
body.site-navbar_style-glass .top{background:color-mix(in srgb,var(--bg) 82%,transparent);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px)}
body.site-navbar_position-static .top{position:relative;top:auto}
body.site-navbar_position-sticky .top{position:sticky;top:0;z-index:50}
body.site-navbar_style-transparent:not(.site-navbar_position-sticky) .top{position:relative;top:auto}
/* Keep anchor destinations visible beneath the sticky header. */
html{scroll-padding-top:100px}
@media(max-width:760px){
    html{scroll-padding-top:76px}
    body .top,body.tenant-transaction .top{position:relative;z-index:50}
    body.site-navbar_position-sticky .top{position:sticky;top:0}
    body .top .top-inner,body.site-navigation-stacked .top .top-inner{position:relative;display:grid;grid-template-columns:minmax(0,1fr) auto auto;align-items:center;justify-items:stretch;gap:8px;width:calc(100% - 24px);min-height:64px;padding-block:8px}
    body .top .brand,body.site-navigation-stacked .top .brand,body.tenant-transaction.site-navigation-stacked .top .brand{grid-row:1;grid-column:1;justify-self:start;justify-content:flex-start;min-width:0;width:auto;max-width:100%;font-size:clamp(13px,4vw,17px);line-height:1.25;gap:8px}
    body .top .brand span:not(.brand-symbol){overflow-wrap:anywhere;word-break:normal}
    body .top .brand :is(.logo,.brand-symbol){width:36px;height:36px;flex:none}
    body .top .nav,body.tenant-transaction .top .nav,body .top .site-account-menu{display:none}
    body .top .site-header-actions{grid-row:1;grid-column:2;justify-self:end;justify-content:center;flex-wrap:nowrap;gap:0}
    body .top .site-header-actions .gang-language-toggle{min-width:44px;width:44px;height:44px;padding:8px}
    body .top .site-mobile-menu{display:block;grid-column:3;grid-row:1;justify-self:end;min-width:0}
    .site-mobile-menu>summary{list-style:none;display:grid;place-items:center;width:44px;height:44px;cursor:pointer;color:var(--ink);background:var(--bg);border:1px solid var(--line);border-radius:10px}
    .site-mobile-menu>summary::-webkit-details-marker{display:none}
    .site-mobile-menu>summary::marker{content:''}
    .site-mobile-panel{position:absolute;z-index:55;top:100%;inset-inline:0;max-height:65dvh;overflow:auto;overscroll-behavior:contain;background:var(--bg);color:var(--ink);border:1px solid var(--line);border-radius:12px;padding:8px;box-shadow:0 12px 30px #0003}
    .site-mobile-panel nav,.site-mobile-account{display:grid;gap:2px;min-width:0}
    .site-mobile-account{border-top:1px solid var(--line);margin-top:6px;padding-top:6px}
    .top .site-mobile-panel a,.top .site-mobile-panel button{display:flex;align-items:center;justify-content:flex-start;text-align:start;width:100%;min-height:44px;padding:10px 12px;border:0;background:transparent;color:var(--ink);border-radius:8px;font:inherit;font-size:14px;white-space:normal;overflow-wrap:anywhere;text-decoration:none;cursor:pointer}
    .top .site-mobile-panel a:hover,.top .site-mobile-panel button:hover{background:var(--layer)}
    .site-mobile-panel form{margin:0}
    body .hero .hero-layout{grid-template-columns:minmax(0,1fr);gap:20px}
    body .hero .hero-photo{width:100%;max-width:100%;min-width:0;min-height:0;max-height:none;aspect-ratio:16/10}
    body .hero .hero-photo img{width:100%;height:100%;min-height:0;max-height:none;object-fit:cover}
    body .hero h1{font-size:clamp(30px,8vw,42px);line-height:1.2;overflow-wrap:anywhere}
    body .hero .hero-cta{display:flex;flex-wrap:wrap;gap:10px}
    body .hero .hero-cta .btn{flex:1 1 130px;text-align:center;justify-content:center;min-height:44px;white-space:normal}
    body .court-grid{grid-template-columns:minmax(0,1fr)}
    body .court-grid .court{min-width:0;overflow-wrap:anywhere}
    body .site-footer .foot-grid{grid-template-columns:minmax(0,1fr)}
    body .site-footer .foot-grid>div{grid-column:auto;min-width:0}
    body.tenant-transaction #main :is(.page,.wrap.page){width:calc(100% - 24px);max-width:100%;min-width:0;margin-inline:auto}
    body.tenant-transaction #main :is(.game-detail-layout,.rec-shell,.rec-plans,.booking-create-layout,.visa-checkout-layout,.bookings-grid){grid-template-columns:minmax(0,1fr);min-width:0}
    body.tenant-transaction #main :is(.panel,.game-detail-card,.rec-plan,.rec-shell,.invoice-card,.visa-payment-panel,.visa-order-panel,.booking-form-card,.booking-live-summary){min-width:0;max-width:100%;overflow-wrap:anywhere}
    body.tenant-transaction #main :is(input:not([type=checkbox]):not([type=radio]),select,textarea){min-width:0;max-width:100%;font-size:16px}
    body.tenant-transaction #main .invoice-table{display:block;max-width:100%;overflow-x:auto}
}
