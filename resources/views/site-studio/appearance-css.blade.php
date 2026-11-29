        /* Trusted CSS; the only generated values are validated design tokens. */
        body.site-custom{font-family:var(--site-font,Tahoma,Arial,sans-serif)}
        .site-custom:is(.site-corners-square,.site-corners-soft,.site-corners-round) :is(.btn,.stat,.court,.hero-photo,.gallery img,.location-card){border-radius:var(--site-radius)}
        .site-custom:is(.site-spacing-compact,.site-spacing-normal,.site-spacing-spacious) :is(.hero,.sport-section,.location-section){padding-block:var(--site-space)}
        .site-custom-palette{color-scheme:normal}
        .site-custom-palette .location-card,.site-custom-palette .gallery img{background:var(--layer)}
        .site-custom-palette .kicker,.site-custom-palette .eyebrow,.site-custom-palette .nav a:hover,.site-custom-palette .hero-placeholder b{color:var(--accent-text,var(--ink))}
        .site-custom-palette .site-footer{background:var(--layer);color:var(--ink);border-top:1px solid var(--line)}
        .site-custom-palette .site-footer h3,.site-custom-palette .site-footer h4,.site-custom-palette .site-footer p,.site-custom-palette .site-footer a,.site-custom-palette .footer-bottom{color:var(--ink)}
        .site-custom-palette .footer-bottom{border-color:var(--line)}
        .site-hero-center .hero .hero-layout{grid-template-columns:1fr;text-align:center;max-width:900px}
        .site-hero-center .hero h1,.site-hero-center .hero p{margin-inline:auto}
        .site-hero-center .hero .hero-cta,.site-hero-center .hero .stats{justify-content:center}
        .site-hero-center .hero .hero-photo{min-height:240px}
        .site-hero-image_first .hero .hero-photo{order:-1}
        .site-cards-list .court-grid{grid-template-columns:1fr}
        .site-cards-list .court{display:grid;grid-template-columns:minmax(120px,220px) minmax(0,1fr);align-items:center;gap:8px 20px}
        .site-cards-list .court>img{grid-row:span 5}
        .site-cards-list .court>.btn{justify-self:start}
        .site-cards-compact .court-grid{grid-template-columns:repeat(auto-fit,minmax(min(100%,185px),1fr));gap:10px}
        .site-cards-compact .court{padding:12px}
        .site-cards-compact .court>img{height:120px!important}
        .site-navigation-stacked .top-inner{grid-template-columns:1fr;padding:12px 0;gap:10px}
        .site-navigation-stacked .brand,.site-navigation-stacked .nav{grid-column:1;justify-self:center}
        .site-navigation-split .top-inner{grid-template-columns:minmax(0,1fr) minmax(0,2fr)}
        .site-navigation-split .nav{justify-self:end;justify-content:end}
        .site-footer-compact .foot-grid{grid-template-columns:1fr;gap:16px;text-align:center}
        .site-footer-compact .foot-grid>div{grid-column:auto}
        .site-footer-compact .footer-links{align-items:center;flex-direction:row;justify-content:center;flex-wrap:wrap}
        .site-footer-compact .site-footer{padding:24px 0}
        .site-home_order-courts_first .home-flow{display:flex;flex-direction:column}
        .site-home_order-courts_first .home-flow>#sports{order:-1}
        @media(max-width:600px){
            .site-cards-list .court{display:flex;flex-direction:column;align-items:stretch}
            .site-navigation-split .top-inner{grid-template-columns:1fr}
            .site-navigation-split .nav{grid-column:1;justify-self:center;justify-content:center}
            .site-custom:is(.site-spacing-compact,.site-spacing-normal,.site-spacing-spacious) :is(.hero,.sport-section,.location-section){padding-block:min(var(--site-space),56px)}
        }
