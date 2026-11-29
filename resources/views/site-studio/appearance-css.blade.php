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
        /* Compact navigation: primary links, secondary services and account actions. */
        .top .top-inner{width:min(1440px,94%);min-height:74px;grid-template-columns:minmax(0,1fr) auto minmax(0,1fr);gap:14px 20px;padding-block:12px}
        .top .brand{grid-column:1;width:max-content;max-width:100%;min-width:0;gap:10px;font-size:clamp(16px,1.55vw,21px);line-height:1.3}
        .top .brand span:not(.brand-symbol){min-width:0;overflow-wrap:break-word;word-break:normal;line-height:1.3}
        .top .brand :is(.logo,.brand-symbol){width:40px;height:40px;border-radius:10px}
        .top .nav{grid-column:2;width:auto;min-width:0;gap:8px 18px;flex-wrap:wrap;justify-content:center;font-size:14px;font-weight:600}
        .top .nav>a{white-space:nowrap}
        .site-header-actions{grid-column:3;justify-self:end;display:flex;align-items:center;justify-content:flex-end;gap:10px;min-width:0;flex-wrap:wrap}
        .site-header-actions .gang-language-toggle{display:grid;place-items:center;min-width:38px;height:38px;padding:8px;border:1px solid var(--line);border-radius:10px;color:var(--ink);background:var(--bg)}
        .site-header-actions .site-header-book{padding:10px 15px;white-space:nowrap;line-height:1.35}
        .site-menu{position:relative;min-width:0;color:var(--ink);font-size:14px}
        .site-menu>summary{list-style:none;display:flex;align-items:center;gap:8px;cursor:pointer;white-space:nowrap;font-weight:600;padding:8px 2px;border-radius:8px;line-height:1.4}
        .site-menu>summary::-webkit-details-marker{display:none}
        .site-menu>summary::after{content:'';width:7px;height:7px;border-right:1.5px solid currentColor;border-bottom:1.5px solid currentColor;transform:rotate(45deg);margin-top:-3px}
        .site-menu[open]>summary::after{transform:rotate(225deg);margin-top:3px}
        .site-menu-panel{position:absolute;z-index:20;inset-inline-start:0;top:calc(100% + 9px);width:max-content;min-width:185px;max-width:min(280px,85vw);max-height:65vh;overflow:auto;border:1px solid var(--line);border-radius:12px;background:var(--bg);padding:6px;box-shadow:0 12px 32px rgba(0,0,0,.16);display:grid;gap:2px}
        .top .nav .site-menu-panel{inset-inline:auto;left:50%;transform:translateX(-50%)}
        .site-account-menu .site-menu-panel{inset-inline-start:auto;inset-inline-end:0}
        .site-menu-panel a,.site-menu-panel button{display:block;width:100%;padding:10px 12px;border:0;border-radius:7px;background:transparent;color:var(--ink);text-align:start;font:inherit;white-space:normal;overflow-wrap:anywhere;cursor:pointer;line-height:1.5}
        .site-menu-panel a:hover,.site-menu-panel button:hover{background:var(--layer);color:var(--ink)}
        .site-menu-panel form{margin:0}
        .top :is(a,summary,button):focus-visible{outline:2px solid var(--accent);outline-offset:3px}
        .site-navigation-stacked .top .top-inner{grid-template-columns:minmax(0,1fr);gap:8px}
        .site-navigation-stacked .top .brand,.site-navigation-stacked .top .nav,.site-navigation-stacked .site-header-actions{grid-column:1;justify-self:center;justify-content:center}
        .site-navigation-split .top .nav{justify-content:center}
        @media(max-width:1200px){
            .top .top-inner{grid-template-columns:minmax(0,1fr) auto;gap:8px 16px}
            .top .brand{grid-column:1;grid-row:1;justify-self:start}
            .site-header-actions{grid-column:2;grid-row:1;justify-self:end}
            .top .nav{grid-column:1/-1;grid-row:2;justify-self:center;justify-content:center;padding-top:7px;border-top:1px solid var(--line);width:100%}
            .site-navigation-split .top .nav{justify-content:center}
            .site-navigation-stacked .top .brand,.site-navigation-stacked .top .nav,.site-navigation-stacked .site-header-actions{grid-row:auto}
        }
        @media(max-width:600px){
            .top{position:static}
            .top .top-inner{grid-template-columns:minmax(0,1fr);gap:8px;justify-items:center}
            .top .brand,.top .nav,.site-header-actions{grid-row:auto;grid-column:1;justify-self:center;justify-content:center}
            .top .nav{gap:4px 13px;font-size:13px}
            .site-header-actions{gap:10px}
            .site-menu-panel,.top .nav .site-menu-panel,.site-account-menu .site-menu-panel{position:static;transform:none;max-width:88vw;width:100%;min-width:130px;margin-top:5px;box-shadow:none}
        }
        /* Balanced hero without changing the owner's selected palette or layout. */
        .hero{padding:clamp(42px,5vw,76px) 0}
        .hero .hero-layout{gap:clamp(24px,4vw,54px)}
        .hero h1{font-size:clamp(34px,4.5vw,64px);line-height:1.14;letter-spacing:-.035em;margin:20px 0 16px;overflow-wrap:break-word}
        .hero p{font-size:clamp(16px,1.55vw,19px);line-height:1.7;margin:12px 0}
        .hero .hero-photo{aspect-ratio:16/11;min-height:0;max-height:440px;border-radius:20px;align-self:center}
        .hero .hero-photo img{width:100%;height:100%;min-height:0;max-height:none;object-fit:cover}
        .site-hero-center .hero .hero-photo{width:100%;max-width:700px;margin-inline:auto;aspect-ratio:16/9;min-height:0}
        .hero .stats{margin-top:24px;gap:8px}
        .hero .stat{padding:8px 12px;font-size:13px}
        .hero .hero-cta{margin-top:22px}
        @media(max-width:600px){.hero{padding:36px 0}.hero .hero-photo{aspect-ratio:16/10}.hero h1{font-size:clamp(32px,8vw,44px)}}
        .site-footer-compact .foot-grid{grid-template-columns:1fr;gap:16px;text-align:center}
        .site-footer-compact .foot-grid>div{grid-column:auto}
        .site-footer-compact .footer-links{align-items:center;flex-direction:row;justify-content:center;flex-wrap:wrap}
        .site-footer-compact .site-footer{padding:24px 0}
        .site-home_order-courts_first .home-flow{display:flex;flex-direction:column}
        .site-home_order-courts_first .home-flow>#sports{order:-1}
        @media(max-width:600px){
            .site-cards-list .court{display:flex;flex-direction:column;align-items:stretch}
            .site-custom:is(.site-spacing-compact,.site-spacing-normal,.site-spacing-spacious) :is(.hero,.sport-section,.location-section){padding-block:min(var(--site-space),56px)}
        }
