<!doctype html>
<html lang="en" data-theme="{{ $settings['theme_mode'] ?? 'light' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? ($settings['site_name'] ?? 'NX Organics') }}</title>
    <meta name="description" content="{{ $metaDescription ?? ($settings['meta_description'] ?? 'Pure herbal products for natural everyday care.') }}">
    <link rel="icon" href="{{ \App\Support\Media::url($settings['site_favicon'] ?? '', asset('images/admin-logo.svg')) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root{
            /* NX Organics site-inspired palette */
            --nx-green:#002A1C; --nx-green-2:#0B8A44; --nx-sage:#CFE6D8; --nx-cream:#FFF4E6;
            --nx-white:#FFFFFF; --nx-text:#22302A; --nx-gold:#FF5000; --nx-border:#EADFD2;
            --nx-orange:#FF5000; --nx-orange-dark:#C93F00;
        }

        [data-theme="dark"]{
            --nx-text:#f0f0f0;
            --nx-border:#2a2a2a;
        }
        *{box-sizing:border-box}
        html,body{overflow-x:hidden;}
        body{font-family:'Manrope',sans-serif;color:var(--nx-text);background:#fff;line-height:1.7;}
        h1,h2,h3,h4,h5,.serif,.navbar-brand,.section-title,.hero-title,.promo-title,.newsletter-title,.cat-card-title,.collection-card h3,.blog-title{font-family:'DM Serif Display',serif;}
        a{text-decoration:none}
        .tiny{font-size:12px}
        .container{max-width:1320px;padding-left:56px;padding-right:56px;}
        @media (max-width:991px){.container{padding-left:36px;padding-right:36px;}}
        @media (max-width:767px){.container{padding-left:24px;padding-right:24px;}}

        /* Announcement */
        .announcement{background:#002A1C;color:#fff;font-size:13px;padding:10px 0;}
        .announcement a{color:#fff;opacity:.9}
        .announcement .sep{opacity:.45;margin:0 10px}

        /* Header */
        .site-header{background:#fff;border-bottom:1px solid var(--nx-border);position:sticky;top:0;z-index:1000;}
        .navbar-brand{padding:0;}
        .brand-logo{height:64px;width:auto;display:block;transition:transform .35s ease, filter .35s ease;}
        .navbar-brand:hover .brand-logo{transform:scale(1.02);filter:drop-shadow(0 6px 14px rgba(0,42,28,.12));}
        .footer-logo-raw{filter:none!important}
        .footer-logo{height:72px;width:auto;display:block;margin-bottom:14px;filter:brightness(0) invert(1) opacity(.95);}
        .nav-link{font-weight:500;color:#2d3a2e!important;padding:0.9rem 1rem!important;font-size:15px;}
        .nav-link:hover,.nav-link.active{color:#0B8A44!important;}
        .nav-icon{width:42px;height:42px;border:1px solid var(--nx-border);border-radius:50%;display:inline-flex;align-items:center;justify-content:center;color:var(--nx-text);background:#fff;transition:.2s;position:relative;}
        .nav-icon:hover{border-color:var(--nx-green);color:var(--nx-green);background:var(--nx-cream)}
        .cart-badge{position:absolute;top:-4px;right:-4px;background:#FF5000;color:#fff;font-size:10px;min-width:18px;height:18px;border-radius:20px;display:flex;align-items:center;justify-content:center;font-weight:600}
        .search-form .form-control{border:1px solid var(--nx-border);border-radius:30px 0 0 30px;font-size:14px;min-width:180px;background:var(--nx-cream)}
        .search-form .btn{border:1px solid var(--nx-border);border-left:0;border-radius:0 30px 30px 0;background:var(--nx-cream)}

        /* Buttons */
        .btn-nx{background:#FF5000;color:#fff;border:1px solid #FF5000;border-radius:6px;font-weight:500;padding:12px 28px;}
        .btn-nx:hover{background:#C93F00;border-color:#C93F00;color:#fff;}
        .btn-outline-nx{background:transparent;color:#002A1C;border:1px solid #002A1C;border-radius:6px;font-weight:500;padding:12px 28px;}
        .btn-outline-nx:hover{background:#002A1C;color:#fff;}
        .btn-sm.btn-nx,.btn-sm.btn-outline-nx{padding:9px 16px;font-size:13px}

        /* Hero */
        .hero{background:linear-gradient(135deg,#FFF9F1 0%, #FFF4E6 55%, #F6EFE4 100%);padding:72px 0 56px;}
        .eyebrow{display:inline-block;font-size:12px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:#0B8A44;margin-bottom:16px;}
        .eyebrow.text-sage{color:#CFE7D1}
        .hero-title{font-size:56px;line-height:1.12;color:#002A1C;margin-bottom:20px;max-width:620px;}
        .text-accent-serif{color:#0B8A44;font-style:italic}
        .hero-text{font-size:17px;color:#526057;max-width:540px;margin-bottom:0}
        .hero-trust{display:flex;gap:24px;flex-wrap:wrap}
        .hero-trust-item{display:flex;align-items:center;gap:8px;font-size:13px;font-weight:500;color:#425245}
        .trust-dot{width:7px;height:7px;background:#FF5000;border-radius:50%;display:inline-block}
        .hero-visual{position:relative;padding:20px}
        .hero-circle{position:absolute;top:20px;right:20px;width:78%;aspect-ratio:1;background:radial-gradient(circle at 30% 30%, #FFF4E6 0%, #EADFD2 100%);border-radius:58% 42% 50% 50% / 50% 50% 50% 50%;z-index:0}
        .hero-main-img{position:relative;z-index:2;width:100%;height:560px;object-fit:cover;border-radius:180px 180px 20px 20px;box-shadow:0 20px 50px rgba(27,94,32,.10)}
        .hero-float-card{position:absolute;background:#fff;border:1px solid var(--nx-border);border-radius:14px;padding:14px 18px;box-shadow:0 10px 30px rgba(0,0,0,.06);z-index:3;display:flex;align-items:center;gap:12px}
        .hero-float-card-1{left:-10px;bottom:80px}
        .hero-float-card-2{right:0;top:70px;display:block}
        .float-icon{width:40px;height:40px;background:#FFF4E6;color:#0B8A44;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:20px}
        .stars{color:var(--nx-gold);letter-spacing:2px}
        .hero-leaf{position:absolute;border-radius:60% 0 60% 0;background:rgba(11,138,68,.10);filter:blur(1px)}
        .hero-leaf-1{width:180px;height:180px;top:-40px;left:-40px;transform:rotate(25deg)}
        .hero-leaf-2{width:120px;height:120px;bottom:40px;left:45%;transform:rotate(-20deg)}
        .hero-stats{display:flex;gap:28px;flex-wrap:wrap;padding-top:18px;border-top:1px solid #eadfd2;margin-top:22px}
        .hero-stat strong{display:block;font-family:'DM Serif Display',serif;font-size:24px;color:#002A1C;line-height:1.1}
        .hero-stat span{font-size:12px;letter-spacing:.8px;text-transform:uppercase;color:#6b7a6d;font-weight:600}

        .hero-indicators{bottom:-6px;margin:0}.hero-indicators [data-bs-target]{background-color:#0B8A44;width:10px;height:10px;border-radius:50%;border:0;margin:0 5px}
        .carousel-item{transition:opacity .8s ease}
        /* Trust strip */
        .trust-strip{background:#fff;border-top:1px solid var(--nx-border);border-bottom:1px solid var(--nx-border);padding:18px 0}
        .trust-strip-inner{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
        .trust-strip-item{display:flex;align-items:center;gap:10px;font-size:14px;font-weight:500;color:#314238;justify-content:center;text-align:left}
        .ts-icon{width:28px;height:28px;border-radius:50%;background:#FFF4E6;color:#0B8A44;display:inline-flex;align-items:center;justify-content:center;font-size:13px;flex:0 0 28px;border:1px solid #eadfd2}

        /* Sections */
        .section-pad{padding:88px 0}
        .bg-cream{background:var(--nx-cream)}
        .section-head{margin-bottom:40px}
        .section-title{font-size:42px;color:#002A1C;margin-bottom:10px}
        .section-sub{color:#526057;font-size:16px;max-width:620px;margin-left:auto;margin-right:auto}

        /* Category cards */
        .cat-card{display:block;position:relative;border-radius:10px;overflow:hidden;height:420px;background:#ddd}
        .cat-card-img{position:absolute;inset:0}
        .cat-card-img img{width:100%;height:100%;object-fit:cover;transition:transform .6s ease}
        .cat-card:hover .cat-card-img img{transform:scale(1.04)}
        .cat-card-overlay{position:absolute;inset:0;background:linear-gradient(to top, rgba(20,35,20,.62) 0%, rgba(20,35,20,.10) 55%);display:flex;flex-direction:column;justify-content:flex-end;padding:30px;color:#fff}
        .cat-card-label{font-size:11px;letter-spacing:1.8px;text-transform:uppercase;color:#dcebdc;margin-bottom:8px}
        .cat-card-title{font-size:30px;color:#fff;margin-bottom:10px}
        .cat-card-link{font-size:14px;font-weight:500;color:#fff}
        .cat-card-link .arrow{display:inline-block;transition:transform .2s}
        .cat-card:hover .cat-card-link .arrow{transform:translateX(6px)}

        /* Benefits */
        .benefit-card{text-align:center;padding:28px 18px;height:100%}
        .benefit-icon{width:68px;height:68px;border:1px solid #EADFD2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 18px;color:#0B8A44;background:#fff}
        .benefit-card h5{font-family:'Manrope',sans-serif;font-size:16px;font-weight:600;margin-bottom:10px;color:#002A1C}
        .benefit-card p{font-size:14px;color:#526057;margin:0;line-height:1.7}

        /* Product card */
        .product-card{background:#fff;border:1px solid var(--nx-border);border-radius:10px;overflow:hidden;height:100%;transition:.25s}
        .product-card:hover{box-shadow:0 14px 36px rgba(20,40,20,.07);transform:translateY(-3px)}
        .product-media{position:relative;background:#F6F8F4;aspect-ratio:4/4.8;overflow:hidden;display:block}
        .product-media img{width:100%;height:100%;object-fit:cover;transition:transform .5s ease}
        .product-card:hover .product-media img{transform:scale(1.03)}
        .p-badge{position:absolute;top:14px;left:14px;padding:6px 12px;border-radius:4px;font-size:11px;font-weight:600;letter-spacing:.4px;z-index:2}
        .p-badge-sale{background:#C62828;color:#fff}
        .p-badge-best{background:#0B8A44;color:#fff}
        .p-wish{position:absolute;top:14px;right:14px;width:38px;height:38px;border-radius:50%;background:#fff;border:1px solid var(--nx-border);display:flex;align-items:center;justify-content:center;color:#555;z-index:2}
        .p-wish:hover{color:#c62828;border-color:#f0d4d4}
        .product-body{padding:18px}
        .p-cat{font-size:11px;letter-spacing:1px;text-transform:uppercase;color:#7a8a7c;margin-bottom:6px}
        .p-name{font-family:'Manrope',sans-serif;font-size:16px;font-weight:600;color:#1f2f20;margin-bottom:8px;display:block;line-height:1.4}
        .p-name:hover{color:#FF5000}
        .p-rating{font-size:13px;color:#7a857b;margin-bottom:10px}
        .p-rating .stars{color:#FF5000;letter-spacing:1px;margin-right:6px}
        .p-price{font-size:18px;font-weight:600;color:#0B8A44}
        .p-old{font-size:14px;color:#9aa59b;text-decoration:line-through;margin-left:8px;font-weight:400}

        /* Promo banner */
        .promo-banner{position:relative;background:#002A1C;color:#fff;padding:90px 0;overflow:hidden}
        .promo-banner-bg{position:absolute;inset:0;background:linear-gradient(120deg, #001f14 0%, #002A1C 45%, #0a3a22 100%);opacity:1}
        .promo-banner-bg:after{content:'';position:absolute;right:-100px;top:-100px;width:420px;height:420px;border:1px solid rgba(255,255,255,.08);border-radius:50%}
        .promo-title{font-size:48px;line-height:1.15;color:#fff;margin-bottom:18px;max-width:560px}
        .promo-text{font-size:17px;color:rgba(255,255,255,.85);max-width:500px;line-height:1.8}
        .promo-image-grid{position:relative;height:420px}
        .promo-img{position:absolute;object-fit:cover;border-radius:10px;box-shadow:0 20px 40px rgba(0,0,0,.18)}
        .promo-img-1{width:72%;height:100%;right:0;top:0}
        .promo-img-2{width:42%;height:52%;left:0;bottom:-10px;border:6px solid rgba(255,255,255,.15)}

        /* Collection cards */

        /* ---------- Shop by concern: tall strips, the hovered one opens up ---------- */
        .cz-section{background:#E3EFE7;--cz-tint:0,42,28}
        .cz-head{text-align:center;margin-bottom:34px}
        .cz-title{margin:6px 0 0;font-size:clamp(32px,4vw,50px);line-height:1.05;color:var(--nx-green)}
        .cz-title em{position:relative;display:inline-block;font-style:italic;color:var(--nx-green)}
        .cz-squiggle{position:absolute;left:0;right:0;bottom:-14px;width:100%;height:16px;fill:none;stroke:var(--nx-orange);stroke-width:5;stroke-linecap:round;stroke-dasharray:1;stroke-dashoffset:1}
        .cz-sub{margin:20px auto 0;max-width:520px;color:#3d5247;font-size:16px}
        .cz-strips{list-style:none;margin:0;padding:0;display:flex;gap:12px}
        .cz-strip{position:relative;flex:1 1 0;min-width:0;height:520px;border-radius:18px;overflow:hidden;isolation:isolate;background:var(--nx-green);
            opacity:0;transform:translateY(20px);transition:opacity .5s cubic-bezier(.2,.8,.2,1) calc(var(--i)*60ms),transform .6s cubic-bezier(.2,.8,.2,1) calc(var(--i)*60ms),flex-grow .95s cubic-bezier(.45,0,.15,1)}
        .cz-in .cz-strip{opacity:1;transform:none}
        .cz-in .cz-squiggle{stroke-dashoffset:0;transition:stroke-dashoffset 1.1s ease .5s}
        .cz-link{position:absolute;inset:0;display:block;color:#fff;text-decoration:none;border-radius:inherit}
        .cz-link:focus-visible{outline:3px solid var(--nx-orange);outline-offset:-3px}
        .cz-pic{position:absolute;inset:0;z-index:-1;left:50%;width:max(460px,100%);transform:translateX(-50%)}
        .cz-pic img{width:100%;height:100%;object-fit:cover;transition:transform 1.6s cubic-bezier(.2,.8,.2,1)}
        .cz-pic::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(var(--cz-tint),.4) 0%,rgba(var(--cz-tint),.05) 34%,rgba(var(--cz-tint),.12) 52%,rgba(var(--cz-tint),.92) 100%)}
        .cz-label{position:absolute;z-index:1;top:20px;left:50%;transform:translateX(-50%);writing-mode:vertical-rl;font-weight:800;text-transform:uppercase;letter-spacing:.14em;line-height:1;white-space:nowrap;font-size:clamp(22px,calc((520px - 190px) / (var(--n) * 1.02)),38px);text-shadow:0 2px 22px rgba(0,0,0,.3)}
        .cz-foot{position:absolute;z-index:1;left:0;right:0;bottom:0;padding:16px 16px 18px;display:grid;grid-template-rows:auto 0fr;transition:grid-template-rows .22s ease}
        .cz-meta{text-align:center;font-size:11.5px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#FFC38F;line-height:1.35}
        .cz-more{display:flex;flex-direction:column;gap:10px;width:max(300px,100% - 32px);max-width:400px;overflow:hidden;min-height:0;opacity:0;transform:translateY(10px);visibility:hidden;transition:opacity .2s ease,transform .2s ease,visibility 0s linear .2s}
        .cz-name{font-family:'DM Serif Display',serif;font-size:26px;line-height:1.15}
        .cz-text{font-size:13.5px;line-height:1.45;opacity:.9;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
        .cz-row{display:flex;align-items:center;justify-content:space-between;gap:10px}
        .cz-thumbs{display:flex}
        .cz-thumbs img{width:34px;height:34px;border-radius:50%;object-fit:cover;background:#fff;border:2px solid #FFC38F;margin-left:-10px}
        .cz-thumbs img:first-child{margin-left:0}
        .cz-cta{display:inline-flex;align-items:center;gap:6px;height:36px;padding:0 14px;border-radius:999px;background:var(--nx-orange);color:#fff;font-size:13px;font-weight:700;white-space:nowrap;margin-left:auto}
        .cz-cta svg{transition:transform .26s cubic-bezier(.22,1.2,.36,1)}
        .cz-link:hover .cz-cta svg{transform:translateX(3px)}
        .cz-all{display:inline-flex;align-items:center;gap:10px;height:46px;padding:0 6px 0 20px;border-radius:999px;background:var(--nx-orange);color:#fff;font-weight:700;font-size:14px;text-decoration:none;transition:transform .12s ease,background .18s ease}
        .cz-all span{display:grid;place-items:center;width:34px;height:34px;border-radius:50%;background:var(--nx-green);color:#fff}
        .cz-all:hover{background:var(--nx-orange-dark);color:#fff}.cz-all:active{transform:scale(.97)}
        @media (min-width:992px) and (hover:hover){
            .cz-strips:has(.cz-strip:hover,.cz-strip:focus-within) .cz-strip{flex-grow:.8}
            .cz-strips:has(.cz-strip:hover,.cz-strip:focus-within) .cz-strip:is(:hover,:focus-within){flex-grow:3.4}
            .cz-strip:is(:hover,:focus-within) .cz-foot{grid-template-rows:auto 1fr;gap:8px;transition:grid-template-rows .6s ease .2s}
            .cz-strip:is(:hover,:focus-within) .cz-meta{text-align:left}
            .cz-strip:is(:hover,:focus-within) .cz-more{opacity:1;transform:none;visibility:visible;transition:opacity .5s ease .28s,transform .7s ease .28s,visibility 0s}
            .cz-strip:is(:hover,:focus-within) .cz-pic img{transform:scale(1.06)}
        }
        @media (max-width:991.98px),(hover:none){
            .cz-strips{margin:0 -12px;padding:0 12px;overflow-x:auto;scroll-snap-type:x mandatory;scroll-padding-inline:12px;scrollbar-width:none;overscroll-behavior-x:contain}
            .cz-strips::-webkit-scrollbar{display:none}
            .cz-strip{flex:0 0 auto;width:min(42vw,230px);height:min(116vw,460px);scroll-snap-align:start}
            .cz-pic{left:0;width:100%;transform:none}
            .cz-label{font-size:clamp(20px,7vw,32px)}
            .cz-foot{grid-template-rows:auto auto;gap:6px;padding:14px 12px}
            .cz-more{width:100%;opacity:1;visibility:visible;transform:none;gap:0}
            .cz-name,.cz-text,.cz-thumbs,.cz-cta{display:none}
            .cz-row{display:none}
            .cz-meta{font-size:10.5px}
        }
        @media (prefers-reduced-motion:reduce){.cz-strip,.cz-pic img,.cz-more,.cz-squiggle{transition:none!important}.cz-strip{opacity:1;transform:none}.cz-squiggle{stroke-dashoffset:0}}
        .collection-card{display:block;position:relative;height:480px;border-radius:10px;overflow:hidden}
        .collection-card img{width:100%;height:100%;object-fit:cover;transition:transform .6s ease}
        .collection-card:hover img{transform:scale(1.04)}
        .collection-card-content{position:absolute;inset:0;background:linear-gradient(to top, rgba(20,35,20,.68) 0%, rgba(20,35,20,.08) 60%);padding:32px;display:flex;flex-direction:column;justify-content:flex-end;color:#fff}
        .collection-card h3{font-size:32px;color:#fff;margin-bottom:8px}
        .collection-card p{color:rgba(255,255,255,.88);margin-bottom:16px;font-size:15px}
        .collection-btn{font-weight:600;font-size:14px;color:#fff}

        /* Testimonials */
        .testimonial-card{background:#fff;border:1px solid var(--nx-border);border-radius:10px;padding:32px;height:100%}
        .testimonial-stars{color:#FF5000;font-size:18px;letter-spacing:2px;margin-bottom:16px}
        .testimonial-text{color:#556358;font-size:15px;line-height:1.9;margin-bottom:24px;min-height:96px}
        .testimonial-author{display:flex;align-items:center;gap:14px}
        .testimonial-avatar{width:48px;height:48px;border-radius:50%;background:#FFF4E6;color:#0B8A44;display:flex;align-items:center;justify-content:center;font-weight:600}

        /* Blog */
        .blog-card{height:100%}
        .blog-card-img{border-radius:10px;overflow:hidden;aspect-ratio:4/3;background:#eee}
        .blog-card-img img{width:100%;height:100%;object-fit:cover;transition:transform .5s}
        .blog-card:hover .blog-card-img img{transform:scale(1.03)}
        .blog-card-body{padding-top:20px}
        .blog-meta{font-size:12px;color:#7a877c;letter-spacing:.5px;text-transform:uppercase;margin-bottom:10px}
        .blog-title{font-size:24px;line-height:1.35;color:#1d351f;margin-bottom:10px}
        .blog-excerpt{color:#66766a;font-size:15px;margin-bottom:14px}
        .blog-link{color:#FF5000;font-weight:600;font-size:14px}

        /* Newsletter */
        .newsletter-section{background:#002A1C;padding:72px 0;color:#fff}
        .newsletter-title{font-size:44px;color:#fff;margin-bottom:12px}
        .newsletter-text{color:rgba(255,255,255,.84);font-size:16px;max-width:480px}
        .newsletter-input-wrap{display:flex;gap:0;background:#fff;border-radius:6px;padding:5px}
        .newsletter-input{border:0;box-shadow:none!important;padding:14px 18px;font-size:15px}
        .btn-newsletter{background:#FF5000;color:#fff;font-weight:600;border-radius:4px;padding:12px 28px;border:0;white-space:nowrap}
        .btn-newsletter:hover{background:#C93F00;color:#fff}

        /* Instagram */
        .insta-card{display:block;position:relative;aspect-ratio:1;overflow:hidden;border-radius:6px;background:#eee}
        .insta-card img{width:100%;height:100%;object-fit:cover;transition:transform .4s}
        .insta-overlay{position:absolute;inset:0;background:rgba(27,94,32,.35);display:flex;align-items:center;justify-content:center;color:#fff;font-size:28px;opacity:0;transition:.25s}
        .insta-card:hover img{transform:scale(1.04)}
        .insta-card:hover .insta-overlay{opacity:1}

        /* Promise / CTA */
        .promise-banner{padding:72px 0;background:linear-gradient(180deg,#fff 0%,#FFF9F2 100%);border-top:1px solid #f0e8dc;border-bottom:1px solid #f0e8dc}
        .promise-points{display:grid;gap:14px}
        .promise-point{display:flex;align-items:flex-start;gap:12px;background:#fff;border:1px solid #eadfd2;border-radius:10px;padding:14px 16px;font-size:15px;color:#324238}
        .promise-check{width:28px;height:28px;border-radius:50%;background:#FFF4E6;color:#FF5000;display:flex;align-items:center;justify-content:center;font-weight:700;flex:0 0 28px}
        .final-cta{padding:0 0 88px}
        .final-cta-inner{background:linear-gradient(135deg,#FFF4E6 0%,#F8EFE2 100%);border:1px solid #eadfd2;border-radius:18px;padding:42px 40px;display:flex;align-items:center;justify-content:space-between;gap:28px;flex-wrap:wrap;box-shadow:0 14px 40px rgba(0,42,28,.04)}
        .footer{background:#002A1C;color:#d7e3d7;padding:72px 0 0}
        .footer h6{font-family:'Manrope',sans-serif;color:#fff;font-size:14px;font-weight:600;margin-bottom:18px;letter-spacing:.3px}
        .footer a{color:#c9d8c9;font-size:14px}
        .footer a:hover{color:#fff}
        .footer .footer-brand{font-family:'DM Serif Display',serif;font-size:34px;color:#fff;font-weight:700;display:block;margin-bottom:6px}
        .footer .footer-about{color:#bfd0bf;font-size:14px;line-height:1.9;margin-top:16px;max-width:320px}
        .footer-links li{margin-bottom:10px}
        .footer-contact li{margin-bottom:10px;font-size:14px;color:#c9d8c9;line-height:1.7}
        .socials{display:flex;gap:10px;margin-top:18px}
        .social{width:38px;height:38px;border:1px solid rgba(255,255,255,.2);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:14px}
        .social:hover{background:#FF5000;border-color:#FF5000;color:#fff}
        .footer-bottom{border-top:1px solid rgba(255,255,255,.12);margin-top:44px;padding:20px 0;font-size:13px;color:#b8c9b8}
        .pay-pill{border:1px solid rgba(255,255,255,.2);border-radius:4px;padding:4px 10px;font-size:11px;color:#dce8dc}

        /* Utilities */
        .page-hero{background:linear-gradient(135deg,#FFF9F1 0%, #FFF4E6 60%, #F6EFE4 100%);padding:52px 0;border-bottom:1px solid #EADFD2;position:relative;overflow:hidden}
        .page-hero:after{content:'';position:absolute;right:-60px;top:-60px;width:220px;height:220px;border-radius:50%;background:rgba(11,138,68,.05)}
        .page-hero .eyebrow{margin-bottom:8px}
        .breadcrumb-lite{font-size:13px;color:#7a877c}
        .breadcrumb-lite a{color:#7a877c}
        .breadcrumb-lite a:hover{color:#FF5000}
        .alert{border-radius:10px;border:0}
        .form-control,.form-select{border-radius:8px;border-color:#ddd5c9;padding:12px 14px;font-size:15px;background:#fff}
        .form-control:focus,.form-select:focus{border-color:#9fc3a2;box-shadow:0 0 0 .2rem rgba(11,138,68,.08)}
        .form-label{font-size:14px;font-weight:500;color:#2f3f33;margin-bottom:6px}

        /* Shop / catalog */
        .filter-card{background:#fff;border:1px solid var(--nx-border);border-radius:14px;padding:24px;position:sticky;top:100px}
        .filter-title{font-family:'Manrope',sans-serif;font-size:13px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:#002A1C;margin-bottom:14px}
        .filter-list{list-style:none;padding:0;margin:0}
        .filter-list li{margin-bottom:4px}
        .filter-link{display:flex;justify-content:space-between;align-items:center;padding:10px 12px;border-radius:8px;color:#3f4f43;font-size:14px;transition:.2s}
        .filter-link:hover{background:#FFF9F2;color:#0B8A44}
        .filter-link.active{background:#FFF4E6;color:#002A1C;font-weight:600}
        .shop-toolbar{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:24px;padding-bottom:18px;border-bottom:1px solid var(--nx-border)}

        /* Product detail */
        .product-gallery{background:#F8F6F2;border:1px solid var(--nx-border);border-radius:18px;overflow:hidden;padding:18px}
        .product-gallery img{width:100%;height:auto;border-radius:10px;display:block}
        .product-detail-title{font-size:42px;color:#002A1C;line-height:1.2;margin-bottom:10px}
        .price-main{font-size:32px;font-weight:700;color:#0B8A44}
        .price-old{font-size:18px;color:#9aa59b;text-decoration:line-through;margin-left:10px}
        .stock-pill{display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border-radius:30px;font-size:13px;font-weight:600}
        .stock-in{background:#edf7ef;color:#1f7a3a}
        .stock-out{background:#f5f5f5;color:#777}
        .trust-badges{display:grid;grid-template-columns:1fr;gap:10px;margin-top:24px}
        .trust-badge{display:flex;align-items:center;gap:12px;padding:12px 14px;background:#FFF9F2;border:1px solid #efe6d8;border-radius:10px;font-size:14px;color:#3f4f43}
        .trust-badge .tb-icon{width:34px;height:34px;border-radius:50%;background:#fff;border:1px solid #eadfd2;color:#0B8A44;display:flex;align-items:center;justify-content:center;flex:0 0 34px}
        .detail-tabs .nav-tabs{border-bottom:1px solid #eadfd2;gap:6px}
        .detail-tabs .nav-link{border:0;color:#5d6d60;font-weight:600;padding:14px 20px;border-bottom:2px solid transparent;border-radius:0}
        .detail-tabs .nav-link:hover{color:#002A1C}
        .detail-tabs .nav-link.active{color:#002A1C;background:transparent;border-bottom-color:#FF5000}
        .detail-tabs .tab-content{background:#fff;border:1px solid #eadfd2;border-top:0;border-radius:0 0 14px 14px;padding:28px}

        /* Cart / checkout */
        .summary-card{background:#fff;border:1px solid var(--nx-border);border-radius:16px;padding:28px;position:sticky;top:100px}
        .summary-card h5{font-family:'DM Serif Display',serif;font-size:28px;color:#002A1C;margin-bottom:20px}
        .summary-row{display:flex;justify-content:space-between;gap:16px;margin-bottom:12px;font-size:15px}
        .summary-row.total{font-size:20px;font-weight:700;color:#002A1C;padding-top:14px;border-top:1px solid #eadfd2;margin-top:8px}
        .cart-table{background:#fff;border:1px solid var(--nx-border);border-radius:16px;overflow:hidden}
        .cart-table .table{margin:0}
        .cart-table thead th{background:#FFF9F2;border-bottom:1px solid #eadfd2;font-size:12px;letter-spacing:.8px;text-transform:uppercase;color:#5f6f63;padding:16px 18px;font-weight:700}
        .cart-table td{padding:18px;vertical-align:middle;border-color:#f0e8dc}
        .qty-input{width:90px;border-radius:8px}
        .empty-state{background:#FFF9F2;border:1px solid #eadfd2;border-radius:18px;padding:60px 24px;text-align:center}
        .empty-state .empty-icon{width:74px;height:74px;border-radius:50%;background:#fff;border:1px solid #eadfd2;color:#0B8A44;display:flex;align-items:center;justify-content:center;margin:0 auto 18px;font-size:30px}
        .contact-card{background:#fff;border:1px solid var(--nx-border);border-radius:16px;padding:32px;height:100%}
        .contact-info-item{display:flex;gap:14px;margin-bottom:18px}
        .contact-info-icon{width:44px;height:44px;border-radius:50%;background:#FFF4E6;color:#0B8A44;display:flex;align-items:center;justify-content:center;flex:0 0 44px}

        /* WhatsApp */
        .wa-float{position:fixed;right:22px;bottom:22px;width:56px;height:56px;background:#25D366;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 10px 24px rgba(0,0,0,.18);z-index:999;animation:waPulse 2.4s infinite}
        .wa-float:hover{color:#fff;transform:scale(1.06)}
        @keyframes waPulse{0%{box-shadow:0 0 0 0 rgba(37,211,102,.45)}70%{box-shadow:0 0 0 16px rgba(37,211,102,0)}100%{box-shadow:0 0 0 0 rgba(37,211,102,0)}}

        /* Animations */
        html{scroll-behavior:smooth}
        @keyframes fadeUp{from{opacity:0;transform:translateY(28px)}to{opacity:1;transform:translateY(0)}}
        @keyframes fadeIn{from{opacity:0}to{opacity:1}}
        @keyframes floatY{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
        @keyframes leafDrift{0%,100%{transform:translate(0,0) rotate(25deg)}50%{transform:translate(10px,-8px) rotate(30deg)}}
        @keyframes leafDrift2{0%,100%{transform:translate(0,0) rotate(-20deg)}50%{transform:translate(-8px,10px) rotate(-14deg)}}
        .reveal{opacity:0;transform:translateY(28px);transition:opacity .7s ease, transform .7s ease;will-change:opacity,transform}
        .reveal.visible{opacity:1;transform:none}
        .reveal-delay-1{transition-delay:.1s}.reveal-delay-2{transition-delay:.2s}.reveal-delay-3{transition-delay:.3s}.reveal-delay-4{transition-delay:.4s}
        .hero .eyebrow{animation:fadeUp .7s ease both}
        .hero .hero-title{animation:fadeUp .8s ease .1s both}
        .hero .hero-text{animation:fadeUp .8s ease .2s both}
        .hero .btn-nx,.hero .btn-outline-nx{animation:fadeUp .8s ease .3s both}
        .hero .hero-trust{animation:fadeUp .8s ease .4s both}
        .hero-main-img{animation:fadeIn 1s ease .2s both}
        .hero-float-card-1{animation:floatY 5s ease-in-out infinite}
        .hero-float-card-2{animation:floatY 5.5s ease-in-out 1s infinite}
        .hero-leaf-1{animation:leafDrift 8s ease-in-out infinite}
        .hero-leaf-2{animation:leafDrift2 9s ease-in-out infinite}
        .product-card,.cat-card,.collection-card,.blog-card,.testimonial-card,.benefit-card{transition:transform .35s ease, box-shadow .35s ease}
        .testimonial-card:hover{transform:translateY(-6px);box-shadow:0 16px 36px rgba(20,40,20,.08)}
        .benefit-card:hover .benefit-icon{transform:translateY(-4px) scale(1.04);box-shadow:0 10px 24px rgba(11,138,68,.10)}
        .benefit-icon{transition:transform .35s ease, box-shadow .35s ease}
        .nav-icon,.btn-nx,.btn-outline-nx,.btn-newsletter,.social,.collection-btn,.blog-link{transition:all .25s ease}
        .cat-card-overlay{transition:background .4s ease}
        .cat-card:hover .cat-card-overlay{background:linear-gradient(to top, rgba(0,42,28,.72) 0%, rgba(0,42,28,.10) 55%)}
        @media (prefers-reduced-motion: reduce){
            *,*::before,*::after{animation:none!important;transition:none!important;scroll-behavior:auto!important}
            .reveal{opacity:1;transform:none}
        }

        @media (max-width:991px){
            .hero-title{font-size:42px}
            .hero-main-img{height:420px}
            .hero-float-card-1{left:0}
            .section-title,.promo-title,.newsletter-title{font-size:36px}
            .cat-card{height:320px}
            .collection-card{height:380px}
            .promo-image-grid{height:340px;margin-top:10px}
            .trust-strip-inner{grid-template-columns:repeat(2,1fr)}
            .final-cta-inner{padding:32px 24px}
        }
        @media (max-width:767px){
            .announcement .ann-right{display:none}
            .hero{padding:44px 0 34px}
            .hero-title{font-size:36px}
            .hero-text{font-size:15px}
            .hero-main-img{height:360px;border-radius:120px 120px 16px 16px}
            .hero-float-card{display:none}
            .hero-stats{gap:18px}
            .hero-stat strong{font-size:20px}
            .trust-strip-inner{grid-template-columns:1fr;gap:10px}
            .trust-strip-item{justify-content:flex-start}
            .section-pad{padding:56px 0}
            .section-title{font-size:32px}
            .cat-card{height:240px}
            .cat-card-title{font-size:22px}
            .cat-card-overlay{padding:18px}
            .promo-title,.newsletter-title{font-size:32px}
            .promo-image-grid{height:280px}
            .promo-img-2{display:none}
            .promo-img-1{width:100%}
            .collection-card{height:320px}
            .newsletter-input-wrap{flex-direction:column;background:transparent;padding:0;gap:10px}
            .newsletter-input{border-radius:6px}
            .btn-newsletter{width:100%;border-radius:6px}
            .testimonial-text{min-height:auto}
            .promise-banner{padding:52px 0}
            .final-cta{padding:0 0 56px}
        }

        /* ===== Shop & product refresh ===== */
        .page-hero-sm{padding:34px 0}
        .page-hero-sm .section-title{font-size:38px}
        .filter-card{padding:22px}
        .filter-card .form-control,.filter-card .form-select{border-radius:8px;font-size:14px}
        .toolbar-sort{width:auto;min-width:190px;border-radius:8px;border-color:var(--nx-border)}
        .filter-chips{display:flex;flex-wrap:wrap;gap:8px;margin:-6px 0 22px}
        .chip{display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border-radius:30px;background:#FFF4E6;border:1px solid #EADFD2;color:#002A1C;font-size:12.5px;font-weight:600}
        .chip:hover{border-color:#FF5000;color:#C93F00}
        .chip-clear{background:transparent;color:#7a877c}

        /* Product card: equal heights, pinned price/button */
        .product-card{display:flex;flex-direction:column;border-radius:14px}
        .product-media{aspect-ratio:1/1.1}
        .product-body{display:flex;flex-direction:column;flex:1;padding:16px 16px 18px}
        .p-name{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;font-size:15.5px}
        .p-rating{margin-bottom:6px}.p-rating:empty{display:none}
        .p-low{color:#C93F00;font-weight:600;font-size:12.5px}
        .p-bottom{margin-top:auto}
        .p-badges{position:absolute;top:12px;left:12px;z-index:2;display:flex;gap:6px}
        .p-badges .p-badge{position:static}
        .p-soldout{position:absolute;inset:auto 0 0 0;z-index:2;background:rgba(0,42,28,.82);color:#fff;text-align:center;font-size:12px;font-weight:600;letter-spacing:.8px;text-transform:uppercase;padding:8px}
        .product-card .btn-nx[disabled]{background:#c9cfca;border-color:#c9cfca;cursor:not-allowed}

        /* Product detail */
        .pd-gallery{position:sticky;top:100px}
        .pd-main{position:relative;background:#F8F6F2;border:1px solid var(--nx-border);border-radius:18px;overflow:hidden;aspect-ratio:1/1}
        .pd-main img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s ease}
        .pd-main:hover img{transform:scale(1.04)}
        .pd-badge{position:absolute;top:16px;left:16px;z-index:2;font-size:13px;padding:7px 12px}
        .pd-thumbs{display:flex;gap:10px;margin-top:12px;flex-wrap:wrap}
        .pd-thumb{width:76px;height:76px;border-radius:10px;overflow:hidden;padding:0;border:2px solid transparent;background:#F8F6F2;opacity:.7;transition:.2s}
        .pd-thumb img{width:100%;height:100%;object-fit:cover;display:block}
        .pd-thumb:hover,.pd-thumb.active{opacity:1;border-color:#0B8A44}
        .pd-info{position:sticky;top:100px}
        .pd-info .eyebrow{margin-bottom:10px}
        .product-detail-title{font-size:40px}
        .pd-rating{color:#2d3a2e;font-size:14px}
        .stars{color:#FF5000;letter-spacing:1px}
        .save-pill{background:#FFF0E6;color:#C93F00;font-weight:700;font-size:13px;padding:5px 12px;border-radius:30px}
        .pd-short{color:#526057;font-size:16px;line-height:1.85;margin-bottom:20px}
        .stock-pill .dot{width:8px;height:8px;background:#1f7a3a;border-radius:50%;display:inline-block}
        .stock-low{background:#FFF0E6;color:#C93F00}
        .pd-buy{display:flex;gap:12px;align-items:stretch}
        .qty-stepper{display:inline-flex;align-items:center;border:1px solid var(--nx-border);border-radius:8px;background:#fff;overflow:hidden}
        .qty-stepper button{width:42px;border:0;background:transparent;font-size:20px;color:#002A1C;line-height:1}
        .qty-stepper button:hover{background:#FFF4E6}
        .qty-stepper input{width:52px;border:0;text-align:center;font-weight:600;-moz-appearance:textfield;background:transparent}
        .qty-stepper input::-webkit-outer-spin-button,.qty-stepper input::-webkit-inner-spin-button{-webkit-appearance:none;margin:0}
        .qty-stepper input:focus{outline:none}
        .pd-wa{border-color:#25D366;color:#128C4A}
        .pd-wa:hover{background:#25D366;border-color:#25D366;color:#fff}
        .pd-benefits{list-style:none;padding:18px 0 0;margin:22px 0 0;border-top:1px solid var(--nx-border);display:grid;gap:10px}
        .pd-benefits li{display:flex;align-items:center;gap:10px;font-size:14px;color:#314238}
        .tb-icon{width:24px;height:24px;border-radius:50%;background:#FFF4E6;color:#0B8A44;display:inline-flex;align-items:center;justify-content:center;font-size:12px;flex:0 0 24px;border:1px solid #EADFD2}

        /* Reviews */
        .review-item{padding:16px 0;border-bottom:1px solid #f0e8dc}
        .review-item:last-child{border-bottom:0}
        .review-form{background:#FFF9F2;border:1px solid #eadfd2;border-radius:14px;padding:22px}
        .star-input{display:inline-flex;flex-direction:row-reverse;gap:2px}
        .star-input input{position:absolute;opacity:0;pointer-events:none}
        .star-input label{font-size:28px;color:#d9d2c6;cursor:pointer;line-height:1;transition:color .15s}
        .star-input label:hover,.star-input label:hover~label,.star-input input:checked~label{color:#FF5000}

        /* Mobile sticky buy bar */
        .pd-sticky{position:fixed;left:0;right:0;bottom:0;z-index:1030;background:#fff;border-top:1px solid var(--nx-border);padding:10px 16px;display:flex;justify-content:space-between;align-items:center;gap:12px;box-shadow:0 -8px 24px rgba(0,0,0,.06)}
        @media (max-width:991px){
            .pd-gallery,.pd-info,.filter-card{position:static}
            .product-detail-title{font-size:32px}
            body:has(.pd-sticky){padding-bottom:70px}
            .wa-float{bottom:84px}
        }
        @media (max-width:575px){.pd-thumb{width:62px;height:62px}.toolbar-sort{min-width:150px}}
    
        /* Cart & checkout refresh */
        .cx-hero{background:linear-gradient(135deg,#FFF9F1 0%,#FFF4E6 60%,#F6EFE4 100%);border-bottom:1px solid #EADFD2;padding:30px 0 26px}
        .cx-title{font-family:'DM Serif Display',serif;color:#002A1C;font-size:clamp(30px,4vw,42px);margin:14px 0 0;display:flex;align-items:baseline;gap:12px;flex-wrap:wrap}
        .cx-title small{font-family:inherit;font-size:15px;color:#6b7a70;font-weight:500}
        .cx-steps{display:flex;align-items:center;gap:10px;font-size:13px;font-weight:600;color:#8a948d;flex-wrap:wrap}
        .cx-steps span,.cx-steps a{display:inline-flex;align-items:center;gap:8px;text-decoration:none;color:inherit}
        .cx-steps b{width:24px;height:24px;border-radius:50%;background:#e8e2d6;color:#6b7a70;display:inline-flex;align-items:center;justify-content:center;font-size:12px}
        .cx-steps .is-active{color:#002A1C}.cx-steps .is-active b{background:#FF5000;color:#fff}
        .cx-steps .is-done{color:#0B8A44}.cx-steps .is-done b{background:#0B8A44;color:#fff}
        .cx-steps i{width:34px;height:2px;background:#e1d9ca;border-radius:2px}.cx-steps i.is-done{background:#0B8A44}
        .cx-ship{background:#fff;border:1px solid #eadfd2;border-radius:14px;padding:14px 18px;margin-bottom:16px}
        .cx-ship__text{font-size:14px;color:#3d4d43;margin-bottom:9px}
        .cx-ship__bar{height:8px;background:#f1ebe0;border-radius:99px;overflow:hidden}
        .cx-ship__bar span{display:block;height:100%;background:linear-gradient(90deg,#FF7A33,#FF5000);border-radius:99px;transition:width .5s}
        .cx-ship.is-done{background:#edf7ef;border-color:#cfe6d8}.cx-ship.is-done .cx-ship__bar span{background:#0B8A44}
        .cx-lines{display:flex;flex-direction:column;gap:12px}
        .cx-line{display:grid;grid-template-columns:92px 1fr auto 110px 36px;gap:16px;align-items:center;background:#fff;border:1px solid var(--nx-border);border-radius:16px;padding:14px 16px;transition:box-shadow .2s}
        .cx-line:hover{box-shadow:0 10px 26px -18px rgba(0,42,28,.35)}
        .cx-line__img img{width:92px;height:92px;object-fit:cover;border-radius:12px;border:1px solid #f0e8dc;display:block}
        .cx-line__cat{font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:#8a948d;font-weight:700}
        .cx-line__name{font-weight:600;color:#1f2f20;text-decoration:none;font-size:16px;line-height:1.3;display:block;margin:2px 0}
        .cx-line__name:hover{color:#0B8A44}
        .cx-line__unit{font-size:13px;color:#6b7a70}
        .cx-line__warn{font-size:12px;color:#c2410c;font-weight:600;margin-top:3px}
        .cx-line__total{white-space:nowrap;font-weight:700;color:#002A1C;text-align:right;font-size:16px}
        .cx-line__remove{border:0;background:transparent;color:#a3a9a5;width:36px;height:36px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;transition:.2s}
        .cx-line__remove:hover{background:#fdecec;color:#d12c2c}
        .cx-qty{display:inline-flex;align-items:center;border:1px solid #e2dacb;border-radius:12px;overflow:hidden;background:#fff}
        .cx-qty button{width:38px;height:40px;border:0;background:#faf6ee;color:#002A1C;font-size:18px;cursor:pointer}
        .cx-qty button:hover{background:#f1e9d9}
        .cx-qty input{width:46px;height:40px;border:0;text-align:center;font-weight:600;-moz-appearance:textfield;outline:0}
        .cx-qty input::-webkit-outer-spin-button,.cx-qty input::-webkit-inner-spin-button{-webkit-appearance:none}
        .cx-link{color:#0B8A44;font-weight:600;text-decoration:none;font-size:14px}.cx-link:hover{text-decoration:underline}
        .cx-summary{background:#fff;border:1px solid var(--nx-border);border-radius:18px;padding:26px;position:sticky;top:100px;box-shadow:0 18px 40px -30px rgba(0,42,28,.35)}
        .cx-summary h5{font-family:'DM Serif Display',serif;font-size:26px;color:#002A1C;margin:0 0 16px}
        .cx-row{display:flex;justify-content:space-between;gap:12px;padding:8px 0;font-size:15px;color:#4a5a50}
        .cx-row.is-green{color:#0B8A44;font-weight:600}
        .cx-row--total{border-top:1px dashed #e0d6c4;margin-top:6px;padding-top:14px;font-size:20px;font-weight:800;color:#002A1C}
        .cx-coupon{margin:14px 0 6px}.cx-coupon .input-group{margin-bottom:0!important}
        .cx-assure{list-style:none;padding:14px 0 0;margin:16px 0 0;border-top:1px solid #f0e8dc;display:grid;gap:7px;font-size:13px;color:#526057}
        .cx-assure li:before{content:"\2713";color:#0B8A44;font-weight:800;margin-right:8px}
        .cx-fine{font-size:12px;color:#8a948d;text-align:center;margin:10px 0 0}
        .cx-card{background:#fff;border:1px solid var(--nx-border);border-radius:18px;padding:24px;margin-bottom:18px}
        .cx-card__head{display:flex;gap:14px;align-items:flex-start;margin-bottom:18px}
        .cx-card__head h4{font-family:'DM Serif Display',serif;color:#002A1C;font-size:24px;margin:0}
        .cx-card__head p{margin:2px 0 0;font-size:13px;color:#7a8780}
        .cx-card__num{flex:0 0 34px;height:34px;border-radius:50%;background:#002A1C;color:#fff;display:inline-flex;align-items:center;justify-content:center;font-weight:700;font-size:14px}
        .cx-card .form-control{border-radius:10px;padding:12px 14px;border-color:#e2dacb}
        .cx-card .form-control:focus{border-color:#0B8A44;box-shadow:0 0 0 3px rgba(11,138,68,.14)}
        .cx-card .form-label{font-weight:600;font-size:13px;color:#2e3f34}
        .cx-pay{display:flex;gap:14px;align-items:center;border:2px solid #0B8A44;background:#f4fbf6;border-radius:14px;padding:16px;cursor:pointer;margin:0}
        .cx-pay input{accent-color:#0B8A44;width:18px;height:18px}
        .cx-pay__icon{width:44px;height:44px;border-radius:12px;background:#fff;color:#0B8A44;display:inline-flex;align-items:center;justify-content:center;border:1px solid #cfe6d8;flex:0 0 44px}
        .cx-paylist{display:grid;gap:10px}
        .cx-pay{border-color:#dfe8e2;background:#fff;transition:border-color .15s,background .15s}.cx-pay.is-selected{border-color:#0B8A44;background:#f4fbf6}
        .cx-pay__icon{width:76px;height:48px;flex:0 0 76px}.cx-pay__icon .pay-badge{box-shadow:none;min-width:0;height:44px;padding:0 4px}.cx-pay__icon .pay-badge:hover{transform:none}
        .cx-payextra{margin:-2px 0 4px;padding:14px 16px;border:1px dashed #b9d8c4;border-radius:12px;background:#fafdfb}
        .cx-acct{white-space:pre-wrap;font:inherit;background:#fff;border:1px solid #dfe8e2;border-radius:10px;padding:10px 12px;margin:0 0 10px;color:#002A1C}
        .cx-pay strong{display:block;color:#002A1C}.cx-pay small{display:block;color:#5f6f63;margin-top:2px;line-height:1.4}
        .cx-mini{display:flex;flex-direction:column;gap:14px;max-height:340px;overflow:auto;padding:10px 8px 4px 0}
        .cx-mini__row{display:flex;gap:12px;align-items:center}
        .cx-mini__img{position:relative;flex:0 0 56px}
        .cx-mini__img img{width:56px;height:56px;object-fit:cover;border-radius:10px;border:1px solid #f0e8dc}
        .cx-mini__img em{position:absolute;top:-7px;right:-7px;background:#002A1C;color:#fff;font-style:normal;font-size:11px;font-weight:700;min-width:20px;height:20px;border-radius:10px;display:flex;align-items:center;justify-content:center;padding:0 5px}
        .cx-mini__name{flex:1;font-size:14px;font-weight:600;color:#1f2f20;line-height:1.3}.cx-mini__name small{display:block;font-weight:400;color:#8a948d;font-size:12px}
        .cx-mini__total{font-weight:700;font-size:14px;color:#002A1C;white-space:nowrap}
        @media(max-width:767px){
            .cx-line{grid-template-columns:76px 1fr 36px;grid-template-areas:"img main rm" "img qty total";gap:8px 12px;padding:12px}
            .cx-line__img{grid-area:img}.cx-line__img img{width:76px;height:76px}
            .cx-line__main{grid-area:main}.cx-qty{grid-area:qty;justify-self:start}.cx-line__total{grid-area:total}.cx-line__remove{grid-area:rm}
            .cx-summary{position:static}.cx-card{padding:18px}
        }
    
        /* Order confirmation */
        .cx-done{text-align:center;max-width:680px;margin:6px auto 0}
        .cx-done__badge{width:84px;height:84px;border-radius:50%;background:#0B8A44;color:#fff;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 0 0 10px rgba(11,138,68,.12),0 0 0 22px rgba(11,138,68,.06);animation:cxPop .6s cubic-bezier(.2,1.4,.4,1) both}
        @keyframes cxPop{from{transform:scale(.4);opacity:0}to{transform:scale(1);opacity:1}}
        .cx-done__title{font-family:'DM Serif Display',serif;color:#002A1C;font-size:clamp(32px,5vw,46px);margin:6px 0 8px}
        .cx-done__sub{color:#526057;margin:0 auto 18px;max-width:560px}
        .cx-done__num{display:inline-flex;align-items:center;gap:14px;border:1.5px dashed #0B8A44;background:#f4fbf6;border-radius:14px;padding:12px 18px;cursor:pointer;color:#002A1C;font:inherit}
        .cx-done__num span{font-size:12px;color:#5f6f63;text-transform:uppercase;letter-spacing:.08em}
        .cx-done__num strong{font-size:20px;letter-spacing:.04em}
        .cx-done__num em{font-style:normal;font-size:12px;font-weight:700;color:#0B8A44;background:#fff;border:1px solid #cfe6d8;border-radius:8px;padding:3px 9px}
        .cx-mini--flat{max-height:none;overflow:visible;padding:8px 0 0}
        .cx-next{list-style:none;margin:0;padding:0;display:grid;gap:0}
        .cx-next li{display:flex;gap:14px;align-items:flex-start;position:relative;padding-bottom:18px}
        .cx-next li:last-child{padding-bottom:0}
        .cx-next li:not(:last-child):before{content:"";position:absolute;left:15px;top:32px;bottom:2px;width:2px;background:#e8e0d0}
        .cx-next b{flex:0 0 32px;height:32px;border-radius:50%;background:#efe9db;color:#6b7a70;display:flex;align-items:center;justify-content:center;font-size:13px}
        .cx-next .is-now b{background:#0B8A44;color:#fff}
        .cx-next strong{display:block;color:#002A1C;font-size:15px}
        .cx-next small{color:#7a8780;font-size:13px}
        .cx-facts{display:grid;grid-template-columns:1fr 1fr;gap:14px 12px;margin-top:16px;padding-top:16px;border-top:1px solid #f0e8dc}
        .cx-facts small{display:block;font-size:12px;color:#8a948d;text-transform:uppercase;letter-spacing:.06em;margin-bottom:2px}
        .cx-facts strong{color:#002A1C;font-size:15px}
        .cx-facts span{display:block;font-size:14px;color:#4a5a50;line-height:1.45}
        .cx-facts__wide{grid-column:1/-1}
        .cx-done__num strong{white-space:nowrap}
        @media(max-width:520px){.cx-done__num{flex-direction:column;gap:4px;padding:12px 22px}.cx-done__num strong{font-size:19px}}
        .cx-pill{display:inline-block;background:#fff3e6;color:#c2410c;border:1px solid #fde0c2;border-radius:99px;padding:2px 11px;font-size:13px}
    
        /* Order tracking */
        .tk-form{padding:22px 24px;margin-bottom:20px}
        .tk-hint{margin:12px 0 0;font-size:12.5px;color:#8a948d}
        .tk-empty{background:#fff;border:1px dashed #e0d6c4;border-radius:18px;text-align:center;padding:36px 22px;margin-bottom:20px}
        .tk-empty__icon{width:56px;height:56px;border-radius:50%;background:#fff3e6;color:#c2410c;display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:700;margin:0 auto 12px}
        .tk-empty h4{font-family:'DM Serif Display',serif;color:#002A1C;margin-bottom:6px}
        .tk-empty p{color:#6b7a70;margin:0;font-size:14px}.tk-empty a{color:#0B8A44;font-weight:600}
        .tk-status{padding:26px}
        .tk-status__top{display:flex;justify-content:space-between;align-items:flex-start;gap:14px;flex-wrap:wrap}
        .tk-label{font-size:12px;text-transform:uppercase;letter-spacing:.08em;color:#8a948d}
        .tk-num{font-size:22px;font-weight:700;color:#002A1C;letter-spacing:.04em}
        .tk-pill{display:inline-block;background:#fff3e6;color:#c2410c;border:1px solid #fde0c2;border-radius:99px;padding:5px 14px;font-size:13px;font-weight:700}
        .tk-pill.is-green{background:#edf7ef;color:#0B8A44;border-color:#cfe6d8}.tk-pill.is-red{background:#fdecec;color:#c53030;border-color:#f6caca}
        .tk-headline{font-family:'DM Serif Display',serif;color:#002A1C;font-size:clamp(24px,3.4vw,32px);margin:18px 0 4px}
        .tk-sub{color:#5f6f63;margin:0 0 6px}
        .tk-status.is-cancelled{border-color:#f6caca;background:#fffafa}
        .tk-steps{list-style:none;margin:26px 0 0;padding:0;display:grid;grid-template-columns:repeat(5,1fr);gap:0;position:relative}
        .tk-steps li{position:relative;text-align:center;padding:0 6px}
        .tk-steps li:not(:last-child):after{content:"";position:absolute;top:17px;left:calc(50% + 20px);right:calc(-50% + 20px);height:3px;background:#e8e0d0;border-radius:3px}
        .tk-steps li.is-done:not(:last-child):after{background:#0B8A44}
        .tk-dot{width:36px;height:36px;border-radius:50%;background:#efe9db;color:#8a948d;display:inline-flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;position:relative;z-index:1}
        .tk-steps .is-done .tk-dot{background:#0B8A44;color:#fff}
        .tk-steps .is-now .tk-dot{background:#FF5000;color:#fff;box-shadow:0 0 0 6px rgba(255,80,0,.16);animation:tkPulse 1.8s ease-in-out infinite}
        @keyframes tkPulse{50%{box-shadow:0 0 0 10px rgba(255,80,0,.06)}}
        .tk-steps strong{display:block;font-size:13.5px;color:#002A1C;margin-top:9px;line-height:1.25}
        .tk-steps small{display:block;font-size:12px;color:#8a948d;margin-top:3px;line-height:1.35}
        .tk-steps li:not(.is-done):not(.is-now) strong{color:#8a948d}
        @media(max-width:640px){
            .tk-steps{grid-template-columns:1fr;gap:0}
            .tk-steps li{display:grid;grid-template-columns:36px 1fr;column-gap:14px;text-align:left;padding:0 0 18px}
            .tk-steps li:last-child{padding-bottom:0}
            .tk-steps .tk-dot{grid-row:1/3}
            .tk-steps strong{margin-top:6px}
            .tk-steps li:not(:last-child):after{top:38px;bottom:2px;left:17px;right:auto;width:3px;height:auto}
        }

        /* ---- Header & footer polish ---- */
        .announcement{background:linear-gradient(90deg,#001d13,#002A1C 50%,#003d28);font-size:12.5px;letter-spacing:.2px;padding:9px 0}
        .announcement .ann-right a{opacity:.85;transition:.2s}.announcement .ann-right a:hover{opacity:1;color:#ffb48a}
        .site-header{background:rgba(255,255,255,.94);backdrop-filter:saturate(1.4) blur(10px);transition:box-shadow .25s}
        .site-header.scrolled{box-shadow:0 10px 30px -18px rgba(0,42,28,.35)}
        .site-header .brand-logo{height:56px}
        .site-header .navbar-nav .nav-link{position:relative;font-weight:600;font-size:14.5px;padding:.9rem 1.05rem!important;letter-spacing:.1px}
        .site-header .navbar-nav .nav-link::before{content:"";position:absolute;left:1.05rem;right:1.05rem;bottom:.45rem;height:2px;border-radius:2px;background:#FF5000;transform:scaleX(0);transform-origin:left;transition:transform .25s}
        .site-header .navbar-nav .nav-link:hover::before,.site-header .navbar-nav .nav-link.active::before{transform:scaleX(1)}
        .site-header .dropdown-toggle::after{margin-left:.4em;vertical-align:.15em}
        .site-header .dropdown-menu{margin-top:.4rem;min-width:220px;border:1px solid var(--nx-border)!important;box-shadow:0 22px 40px -20px rgba(0,42,28,.35)!important}
        .site-header .dropdown-item{font-size:14px;font-weight:500;padding:.5rem .8rem}
        .site-header .dropdown-item:hover{background:#eef7f1;color:#0B8A44}
        .nav-icon{border-color:#e6ece8;box-shadow:0 1px 2px rgba(0,0,0,.04)}
        .nav-icon:hover{transform:translateY(-1px);background:#eef7f1;border-color:#0B8A44;color:#0B8A44}
        .search-form .form-control{background:#f5f8f6;border-color:#e6ece8}
        .search-form .btn{background:#0B8A44;border-color:#0B8A44;color:#fff}
        .search-form .btn:hover{background:#087a3b}
        @media (max-width:991px){.site-header .navbar-collapse{padding:12px 0 16px;border-top:1px solid var(--nx-border);margin-top:8px}.site-header .navbar-nav .nav-link::before{display:none}}

        .trust-strip{padding-bottom:30px;background:#f3f8f4;border-top:1px solid #e3eee6}
        .trust-strip .ti{display:flex;align-items:center;gap:14px;padding:22px 0}
        .trust-strip .ti-ic{flex:0 0 46px;height:46px;border-radius:14px;background:#fff;color:#0B8A44;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 16px -8px rgba(0,42,28,.3)}
        .trust-strip .ti b{display:block;font-size:14px;color:#002A1C;line-height:1.3}
        .trust-strip .ti span{font-size:12.5px;color:#5d7066;line-height:1.4}
        .footer{background:radial-gradient(900px 400px at 100% 0,rgba(11,138,68,.25),transparent 60%),#002A1C;padding-top:64px;position:relative}
        .footer h6{text-transform:uppercase;font-size:12px;letter-spacing:1.6px;color:#fff;position:relative;padding-bottom:12px;margin-bottom:20px}
        .footer h6::after{content:"";position:absolute;left:0;bottom:0;width:26px;height:2px;background:#FF5000;border-radius:2px}
        .footer-links a{display:inline-block;transition:.2s}.footer-links a:hover{transform:translateX(4px);color:#fff}
        .footer-contact li{display:flex;gap:10px;align-items:flex-start}
        .footer-contact svg{flex:0 0 16px;margin-top:5px;color:#FF8A4C}
        .social{background:rgba(255,255,255,.06)}
        .social:hover{transform:translateY(-3px)}
        .pay-pill{background:rgba(255,255,255,.06);border-radius:6px;padding:5px 12px}
        .footer-cta{display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap;background:linear-gradient(100deg,rgba(255,80,0,.95),#e84800);border-radius:18px;padding:22px 28px;margin-bottom:48px;color:#fff;box-shadow:0 24px 40px -24px rgba(255,80,0,.7)}
        .footer-cta h5{margin:0;font-size:22px;color:#fff}.footer-cta p{margin:2px 0 0;font-size:13.5px;opacity:.92}
        .footer-cta .btn-light{border-radius:30px;font-weight:700;padding:.6rem 1.4rem;color:#c93f00}
        .to-top{position:fixed;right:28px;bottom:90px;width:40px;height:40px;border-radius:50%;border:0;background:#002A1C;color:#fff;display:flex;align-items:center;justify-content:center;opacity:0;pointer-events:none;transition:.3s;z-index:998;box-shadow:0 8px 20px rgba(0,0,0,.2)}
        .to-top.show{opacity:1;pointer-events:auto}

        /* ---- Home sections polish ---- */
        .section-pad{padding:96px 0}
        .section-head.text-center .section-title::after{content:"";display:block;width:54px;height:3px;border-radius:3px;margin:16px auto 0;background:linear-gradient(90deg,#0B8A44,#FF5000)}
        .section-title{letter-spacing:-.01em}
        .eyebrow{background:#e8f4ec;color:#087A3C;padding:6px 14px;border-radius:30px;font-size:11.5px;margin-bottom:18px}
        /* labels that sit on dark green sections */
        .eyebrow.text-sage{background:rgba(255,255,255,.14);color:#fff;border:1px solid rgba(255,255,255,.3)}
        .bg-cream{background:linear-gradient(180deg,#FFF6EA,#FFF1E0)}
        /* categories */
        .cat-card{border-radius:20px;box-shadow:0 18px 40px -26px rgba(0,42,28,.5)}
        .cat-card:hover{transform:translateY(-6px);box-shadow:0 28px 50px -26px rgba(0,42,28,.6)}
        .cat-card-overlay{background:linear-gradient(to top,rgba(0,28,18,.85) 0%,rgba(0,28,18,.25) 55%,rgba(0,28,18,0) 100%)!important;padding:28px}
        .cat-card-label{display:inline-block;align-self:flex-start;background:rgba(255,255,255,.16);backdrop-filter:blur(6px);padding:4px 11px;border-radius:20px;letter-spacing:1.2px;font-size:10.5px;max-width:100%;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .cat-card-link{display:inline-flex;align-self:flex-start;align-items:center;gap:6px;background:#FF5000;padding:7px 16px;border-radius:30px;font-size:13px;font-weight:600}
        /* benefits */
        .benefit-card{background:#fff;border:1px solid #f0e4d4;border-radius:20px;padding:32px 20px;box-shadow:0 12px 30px -22px rgba(0,42,28,.35)}
        .benefit-card:hover{transform:translateY(-6px);box-shadow:0 22px 40px -22px rgba(0,42,28,.4)}
        .benefit-icon{border:0;background:linear-gradient(135deg,#e8f4ec,#d3ebdc);width:72px;height:72px;border-radius:22px}
        .benefit-card h5{font-weight:700}
        /* best sellers: centre incomplete rows */
        #best-sellers .row,#new-arrivals .row{justify-content:center}
        /* testimonials */
        .testimonial-card{position:relative;border-radius:20px;border:1px solid #f0e4d4;box-shadow:0 14px 34px -24px rgba(0,42,28,.35);overflow:hidden}
        .testimonial-card::before{content:"\201C";position:absolute;right:22px;top:-6px;font-family:'DM Serif Display',serif;font-size:110px;line-height:1;color:#e8f4ec}
        .testimonial-text{position:relative;color:#3d4d43;font-size:15.5px}
        .testimonial-avatar{background:linear-gradient(135deg,#0B8A44,#2fbf71);color:#fff}
        /* blog */
        .blog-card{background:#fff;border:1px solid #eef1ee;border-radius:20px;overflow:hidden;box-shadow:0 14px 34px -26px rgba(0,42,28,.4)}
        .blog-card:hover{transform:translateY(-6px);box-shadow:0 26px 44px -26px rgba(0,42,28,.45)}
        .blog-card-img{border-radius:0}
        .blog-card-body{padding:20px 22px 24px}
        /* instagram & misc */
        .insta-card{border-radius:14px}
        .insta-overlay{background:linear-gradient(135deg,rgba(11,138,68,.55),rgba(255,80,0,.45))}
        .newsletter-section{background:radial-gradient(700px 300px at 90% 0,rgba(255,80,0,.22),transparent 60%),radial-gradient(600px 300px at 0 100%,rgba(46,204,113,.2),transparent 60%),#002A1C}
        .final-cta-inner{border-radius:24px}
        @media (max-width:767px){.section-pad{padding:64px 0}.benefit-card{padding:24px 14px}}

        /* ---- About / Contact / content pages ---- */
        .pg-hero{background:radial-gradient(600px 260px at 90% 0,rgba(255,80,0,.12),transparent 60%),radial-gradient(600px 300px at 0 100%,rgba(11,138,68,.14),transparent 60%),linear-gradient(135deg,#FFF9F1,#FFF1E0);padding:64px 0 72px;border-bottom:1px solid #EADFD2}
        .pg-hero .section-title{font-size:48px}
        .pg-crumb{font-size:13px;color:#7a8a80;margin-bottom:18px;display:flex;gap:8px}
        .pg-crumb a{color:#0B8A44;font-weight:600}
        .pg-content{background:#fff;border:1px solid #eef1ee;border-radius:24px;padding:48px;box-shadow:0 20px 50px -34px rgba(0,42,28,.4);color:#46564c;font-size:16.5px;line-height:1.95}
        .pg-content h2{font-size:32px;color:#002A1C;margin-bottom:18px}
        .pg-content h3{font-size:24px;color:#002A1C;margin:28px 0 12px}
        .pg-content p{margin-bottom:18px}
        .pg-content ul{padding-left:0;list-style:none}.pg-content li{position:relative;padding-left:28px;margin-bottom:10px}
        .pg-content li::before{content:"\2713";position:absolute;left:0;color:#0B8A44;font-weight:700}
        .pg-content a{color:#0B8A44;text-decoration:underline}
        .pg-stats{background:linear-gradient(135deg,#002A1C,#0b4a2a);color:#fff;padding:54px 0}
        .pg-stat b{display:block;font-family:'DM Serif Display',serif;font-size:44px;line-height:1.1;color:#fff}
        .pg-stat span{font-size:13.5px;color:#bfe3cc}
        .ct-cards{margin-top:-34px;position:relative;z-index:2}
        .ct-tile{display:flex;align-items:center;gap:16px;background:#fff;border:1px solid #eef1ee;border-radius:18px;padding:20px 22px;box-shadow:0 18px 40px -26px rgba(0,42,28,.5);transition:.3s;color:inherit;height:100%}
        .ct-tile:hover{transform:translateY(-4px);box-shadow:0 26px 44px -24px rgba(0,42,28,.55)}
        .ct-ic{flex:0 0 52px;height:52px;border-radius:16px;background:linear-gradient(135deg,#e8f4ec,#d3ebdc);color:#0B8A44;display:flex;align-items:center;justify-content:center}
        .ct-tile small{display:block;font-size:12px;color:#7a8a80;text-transform:uppercase;letter-spacing:1px}
        .ct-tile b{display:block;color:#002A1C;font-size:15px;word-break:break-all}
        .contact-card{border-radius:24px;padding:40px;box-shadow:0 20px 50px -34px rgba(0,42,28,.4);border-color:#eef1ee}
        .contact-card .form-control{border-radius:12px;padding:.75rem 1rem;border-color:#e3e9e5;background:#fafcfb}
        .contact-card .form-control:focus{border-color:#0B8A44;box-shadow:0 0 0 .2rem rgba(11,138,68,.12);background:#fff}
        .contact-card .form-label{font-weight:600;font-size:13.5px;color:#2d3a2e}
        .ct-side{background:linear-gradient(160deg,#FFF9F2,#FFF1E0)}
        .accordion-item{border:1px solid #eef1ee!important;border-radius:14px!important;margin-bottom:12px;overflow:hidden;box-shadow:0 8px 20px -16px rgba(0,42,28,.3)}
        .accordion-button{font-weight:600;color:#002A1C}.accordion-button:not(.collapsed){background:#eef7f1;color:#0B8A44;box-shadow:none}
        .accordion-button:focus{box-shadow:none}
        @media (max-width:767px){.pg-hero{padding:44px 0 56px}.pg-hero .section-title{font-size:36px}.pg-content,.contact-card{padding:26px 20px}}

        /* ---- Bundles ---- */
        .bundle-card{background:#fff;border:1px solid #e3eee6;border-radius:22px;overflow:hidden;height:100%;display:flex;flex-direction:column;box-shadow:0 18px 40px -28px rgba(0,42,28,.5);transition:transform .3s,box-shadow .3s}
        .bundle-card:hover{transform:translateY(-6px);box-shadow:0 28px 50px -26px rgba(0,42,28,.55)}
        .bundle-media{position:relative;aspect-ratio:16/10;background:#f1ece6;overflow:hidden}
        .bundle-media>img{width:100%;height:100%;object-fit:cover}
        .bundle-collage{display:grid;width:100%;height:100%;gap:2px}
        .bundle-collage img{width:100%;height:100%;object-fit:cover}
        .bundle-collage.n1{grid-template-columns:1fr}.bundle-collage.n2{grid-template-columns:1fr 1fr}
        .bundle-collage.n3{grid-template-columns:1fr 1fr 1fr}.bundle-collage.n4{grid-template-columns:1fr 1fr;grid-template-rows:1fr 1fr}
        .bundle-save{position:absolute;left:14px;top:14px;z-index:2;background:#FF5000;color:#fff;font-weight:700;font-size:12px;padding:6px 12px;border-radius:30px;box-shadow:0 8px 18px -8px rgba(255,80,0,.8)}
        .bundle-count{position:absolute;right:14px;bottom:14px;background:rgba(0,42,28,.85);color:#fff;font-size:12px;font-weight:600;padding:5px 12px;border-radius:30px}
        .bundle-body{padding:22px 24px 24px;display:flex;flex-direction:column;flex:1}
        .bundle-name{font-size:24px;color:#002A1C;margin-bottom:4px}
        .bundle-tag{color:#5d7066;font-size:14px;margin-bottom:12px}
        .bundle-list{list-style:none;padding:0;margin:0 0 18px;font-size:14px;color:#3d4d43}
        .bundle-list li{padding:6px 0;border-bottom:1px dashed #e3eee6}.bundle-list li:last-child{border-bottom:0}
        .bundle-list span{display:inline-block;min-width:28px;font-weight:700;color:#0B8A44}
        .bundle-bottom{margin-top:auto}
        .bundle-bottom .p-price{font-size:26px}
        .bundle-youSave{display:inline-block;margin-top:4px;background:#e8f4ec;color:#0B8A44;font-size:12.5px;font-weight:700;padding:3px 10px;border-radius:20px}
        .shop-bundles__head{display:flex;align-items:baseline;gap:14px;margin-bottom:18px}
        .shop-bundles__head h3{font-size:26px;color:#002A1C;margin:0}.shop-bundles__head span{color:#5d7066;font-size:14px}

        /* ---- Header fixes ---- */
        @media (max-width:767px){
            .announcement .ann-right{display:none!important}
            .announcement .container>div:first-child{white-space:nowrap;overflow:hidden;text-overflow:ellipsis;width:100%;text-align:center}
            .announcement .d-md-inline{display:none!important}
        }
        @media (max-width:991px){
            .site-header .navbar-collapse .d-flex{padding-top:10px}
            .site-header .navbar-nav .nav-link{padding:.7rem .25rem!important;font-size:16px}
            .site-header .navbar-nav .dropdown-menu{box-shadow:none!important;border:0!important;background:#f5f8f6;margin:0 0 6px}
        }

        .search-panel{border-top:1px solid var(--nx-border);background:#fff;padding:12px 0}
        .search-panel[hidden]{display:none}
        .search-panel__form{display:flex;gap:10px;align-items:center}
        .search-panel__form input{flex:1;border:1px solid #e3e9e5;background:#f5f8f6;border-radius:30px;padding:.65rem 1.1rem;font-size:15px;outline:0}
        .search-panel__form input:focus{border-color:#0B8A44;box-shadow:0 0 0 .2rem rgba(11,138,68,.12);background:#fff}
        .search-panel__close{border:0;background:none;font-size:28px;line-height:1;color:#5d7066;padding:0 6px}
        button.nav-icon{padding:0;cursor:pointer}

        /* ---- Policy pages & footer links ---- */
        .pg-side{position:sticky;top:100px;background:#fff;border:1px solid #eef1ee;border-radius:20px;padding:22px;box-shadow:0 14px 34px -26px rgba(0,42,28,.4)}
        .pg-side__title{font-size:12px;letter-spacing:1.6px;text-transform:uppercase;font-weight:700;color:#002A1C;margin-bottom:12px}
        .pg-side ul{list-style:none;padding:0;margin:0 0 18px}
        .pg-side li a{display:flex;justify-content:space-between;align-items:center;padding:10px 12px;border-radius:10px;color:#3d4d43;font-size:14.5px;font-weight:500;transition:.2s}
        .pg-side li a i{font-style:normal;color:#9bb0a3;transition:.2s}
        .pg-side li a:hover{background:#f1f7f3;color:#0B8A44}.pg-side li a:hover i{transform:translateX(3px);color:#0B8A44}
        .pg-side li a.active{background:#FFF1E6;color:#002A1C;font-weight:700}.pg-side li a.active i{color:#FF5000}
        .pg-side__help{background:linear-gradient(160deg,#FFF9F2,#FFF1E0);border:1px solid #f0e4d4;border-radius:14px;padding:16px;font-size:13px;color:#5d7066}
        .pg-side__help b{display:block;color:#002A1C;font-size:14px;margin-bottom:2px}
        .pg-meta{font-size:12.5px;color:#7a8a80;margin-bottom:22px;padding-bottom:14px;border-bottom:1px solid #eef1ee}
        .pg-content h2:first-of-type{margin-top:0}
        .pg-content h2{padding-top:6px}
        .footer-links a,.footer-contact a{position:relative}
        .footer-links a::before{content:"\203A";position:absolute;left:-14px;opacity:0;color:#FF8A4C;transition:.2s}
        .footer-links a:hover{padding-left:6px}.footer-links a:hover::before{opacity:1;left:-4px}
        .footer-links a:hover{transform:none}
        .pay-strip{display:flex;align-items:center;justify-content:center;flex-wrap:wrap;gap:12px 22px;margin-top:40px;padding:18px 0;border-top:1px solid rgba(255,255,255,.12)}
        .pay-strip__label{display:inline-flex;align-items:center;gap:8px;font-size:12px;font-weight:700;letter-spacing:1.6px;text-transform:uppercase;color:#fff}
        .pay-strip__label svg{color:#FF8A4C}
        .pay-strip__list{display:flex;flex-wrap:wrap;justify-content:center;gap:10px}
        .pay-badge{display:inline-flex;align-items:center;justify-content:center;gap:4px;min-width:64px;height:40px;padding:0 10px;border-radius:9px;background:#fff;box-shadow:0 1px 0 rgba(0,0,0,.08),0 6px 14px -8px rgba(0,0,0,.5);transition:transform .2s ease,box-shadow .2s ease}
        .pay-badge:hover{transform:translateY(-3px);box-shadow:0 10px 20px -8px rgba(0,0,0,.6)}
        .pay-badge svg{height:26px;width:auto;max-width:62px}
        .pay-badge img{height:26px;width:auto;max-width:64px;object-fit:contain}
        .pay-badge em{font-style:normal;font-weight:800;font-size:12px;color:#0B5D3B;letter-spacing:.04em}
        .pay-strip__note{font-size:12.5px;color:#b8c9b8}
        .pay-strip + .footer-bottom{margin-top:0;border-top:1px solid rgba(255,255,255,.12)}
        @media (max-width:575.98px){.pay-strip{margin-top:28px;gap:10px}.pay-badge{min-width:56px;height:36px}}
        .footer-legal{display:flex;gap:18px;flex-wrap:wrap;font-size:13px}
        .footer-legal a{color:#b8c9b8;font-size:13px}.footer-legal a:hover{color:#fff}
        @media (max-width:991px){.pg-side{position:static}}

        /* ---- Responsive pass ---- */
        .newsletter-section+.final-cta,.promise-banner+.final-cta{padding-top:72px}
        @media (max-width:575px){.newsletter-section+.final-cta,.promise-banner+.final-cta{padding-top:44px}.final-cta{padding-bottom:56px}}
        .p-pricing{display:flex;flex-wrap:wrap;align-items:baseline;column-gap:8px}
        .p-pricing .p-price,.p-pricing .p-old{white-space:nowrap}.p-pricing .p-old{margin-left:0}
        .detail-tabs .nav-tabs{flex-wrap:nowrap;overflow-x:auto;overflow-y:hidden;-webkit-overflow-scrolling:touch;scrollbar-width:none}
        .detail-tabs .nav-tabs::-webkit-scrollbar{display:none}
        .detail-tabs .nav-link{white-space:nowrap}
        img,video,svg{max-width:100%}
        table{max-width:100%}
        .pg-content table,.page-content table{display:block;overflow-x:auto}
        .pg-content img{height:auto;border-radius:12px}
        @media (max-width:991px){
            .section-head{margin-bottom:28px}
            .promo-title,.newsletter-title{font-size:32px}
        }
        @media (max-width:575px){
            html{-webkit-text-size-adjust:100%}
            .section-title{font-size:30px}
            .section-pad{padding:52px 0}
            .container{padding-left:18px;padding-right:18px}
            .btn-lg{padding:.7rem 1.2rem;font-size:16px}
            /* last card of an odd grid spans the full row instead of sitting alone */
            .row>.col-6:last-child:nth-child(odd){flex:0 0 100%;max-width:100%;width:100%}
            .cat-card{height:230px}
            .row>.col-6:last-child:nth-child(odd) .cat-card{height:200px}
            .cat-card-overlay{padding:16px}
            .cat-card-label{display:none}
            .cat-card-title{font-size:22px;margin-bottom:8px}
            .cat-card-link{padding:5px 12px;font-size:12px}
            .benefit-card{padding:22px 12px}
            .benefit-icon{width:60px;height:60px;border-radius:18px}
            .trust-strip .ti{padding:14px 0;gap:10px;align-items:flex-start}
            .trust-strip .ti-ic{flex:0 0 38px;height:38px;border-radius:12px}
            .trust-strip .ti b{font-size:13px}.trust-strip .ti span{font-size:11.5px;display:block;line-height:1.35}
            .footer-cta{padding:20px;border-radius:16px}.footer-cta h5{font-size:19px}
            .footer-bottom{justify-content:center!important;text-align:center}
            .footer-bottom>div{justify-content:center}
            .cx-steps{gap:6px;flex-wrap:nowrap;font-size:12px}.cx-steps i{width:14px;flex:0 0 14px}
            .cx-steps span{gap:5px;white-space:nowrap}.cx-steps b{width:22px;height:22px}
            .cx-title{font-size:30px}
            .cx-line{grid-template-columns:72px 1fr auto}
            .cx-line__img img{width:72px;height:72px}
            .cx-line__total{font-size:15px;align-self:center}
            #place-order{font-size:16px;padding-left:12px;padding-right:12px}
            .pg-hero{padding:40px 0 52px}
            .ct-tile{padding:16px}
            .bundle-body{padding:18px}
            .bundle-name{font-size:21px}
            .wa-float{width:50px;height:50px;right:14px}
            .to-top{right:18px;bottom:150px}
            .search-panel__form .btn{padding-left:14px;padding-right:14px}
        }
        @media (max-width:359px){
            .container{padding-left:14px;padding-right:14px}
            .section-title{font-size:27px}
            .row>.col-6.reveal{max-width:100%;flex:0 0 100%}
            .cx-line{grid-template-columns:64px 1fr auto}.cx-line__img img{width:64px;height:64px}
        }
        @media (hover:none){.product-card:hover,.bundle-card:hover,.cat-card:hover,.benefit-card:hover,.testimonial-card:hover,.blog-card:hover{transform:none}}

        /* ---- Blog ---- */
        .blog-meta{display:flex;align-items:center;gap:10px;font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:#7a8a80;font-weight:600}
        .blog-meta i{width:4px;height:4px;border-radius:50%;background:#FF5000;display:inline-block}
        .blog-card{background:#fff;border:1px solid #eef1ee;border-radius:20px;overflow:hidden;height:100%;box-shadow:0 14px 34px -26px rgba(0,42,28,.4);transition:transform .3s,box-shadow .3s}
        .blog-card-body{padding:20px 22px 24px}
        .blog-excerpt{color:#5d7066;font-size:14.5px;line-height:1.75}
        .blog-title{font-size:22px;color:#002A1C;margin:10px 0}
        .blog-link{color:#FF5000;font-weight:700;font-size:14px}.blog-link .arrow{display:inline-block;transition:transform .2s}.blog-card:hover .blog-link .arrow{transform:translateX(5px)}
        .blog-search{display:flex;align-items:center;gap:10px;max-width:480px;background:#fff;border:1px solid #e3e9e5;border-radius:40px;padding:6px 6px 6px 18px;box-shadow:0 12px 28px -20px rgba(0,42,28,.4)}
        .blog-search svg{color:#7a8a80;flex:0 0 18px}
        .blog-search input{flex:1;min-width:0;border:0;outline:0;background:none;font-size:15px}
        .blog-search .btn{border-radius:30px;padding:.5rem 1.2rem}
        .blog-feature{display:grid;grid-template-columns:1.15fr 1fr;background:#fff;border:1px solid #eef1ee;border-radius:26px;overflow:hidden;margin-bottom:32px;box-shadow:0 24px 50px -32px rgba(0,42,28,.5);transition:transform .3s,box-shadow .3s;color:inherit}
        .blog-feature:hover{transform:translateY(-4px);box-shadow:0 30px 56px -30px rgba(0,42,28,.55)}
        .blog-feature__img{position:relative;min-height:340px}
        .blog-feature__img img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
        .blog-feature__tag{position:absolute;left:18px;top:18px;background:#FF5000;color:#fff;font-size:12px;font-weight:700;padding:5px 14px;border-radius:30px}
        .blog-feature__body{padding:40px;display:flex;flex-direction:column;justify-content:center;gap:14px}
        .blog-feature__title{font-size:34px;color:#002A1C;line-height:1.2;margin:0}
        .post-cover{width:100%;max-height:480px;object-fit:cover;border-radius:22px;margin-bottom:36px;box-shadow:0 24px 50px -32px rgba(0,42,28,.5)}
        .post-body{color:#46564c;font-size:17.5px;line-height:2}
        .post-body h2{font-size:30px;color:#002A1C;margin:38px 0 14px}.post-body h3{font-size:23px;color:#002A1C;margin:30px 0 10px}
        .post-body p{margin-bottom:22px}
        .post-body p:first-of-type::first-letter{font-family:'DM Serif Display',serif;font-size:3.4em;float:left;line-height:.9;padding:6px 10px 0 0;color:#0B8A44}
        .post-body img{max-width:100%;height:auto;border-radius:16px;margin:18px 0}
        .post-body a{color:#0B8A44;text-decoration:underline}
        .post-body blockquote{border-left:4px solid #FF5000;background:#FFF7EE;padding:16px 22px;border-radius:0 14px 14px 0;margin:26px 0;color:#3d4d43;font-style:italic}
        .post-body ul,.post-body ol{padding-left:22px;margin-bottom:22px}.post-body li{margin-bottom:8px}
        .post-share{display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-top:40px;padding:18px 0;border-top:1px solid #e9eeea;border-bottom:1px solid #e9eeea}
        .post-share span{font-weight:700;color:#002A1C;font-size:14px;margin-right:6px}
        .post-share a,.post-share button{border:1px solid #dfe7e2;background:#fff;color:#2d3a2e;border-radius:30px;padding:7px 16px;font-size:13.5px;font-weight:600;transition:.2s;cursor:pointer}
        .post-share a:hover,.post-share button:hover{background:#0B8A44;border-color:#0B8A44;color:#fff}
        .post-cta{display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap;margin-top:34px;background:linear-gradient(135deg,#002A1C,#0b4a2a);color:#fff;border-radius:22px;padding:28px 32px}
        .post-cta h4{color:#fff;font-size:26px}.post-cta p{color:#bfe3cc}
        .blog-news{display:flex;gap:8px;flex:1;max-width:420px;min-width:260px}
        .blog-news input{flex:1;min-width:0;border:1px solid #e3d9c8;border-radius:30px;padding:.65rem 1.1rem;background:#fff;outline:0}
        .pagination{gap:6px}.page-link{border-radius:10px!important;border:1px solid #e3e9e5;color:#2d3a2e}.page-item.active .page-link{background:#0B8A44;border-color:#0B8A44}
        @media (max-width:991px){.blog-feature{grid-template-columns:1fr}.blog-feature__img{min-height:240px}.blog-feature__body{padding:26px}.blog-feature__title{font-size:27px}}
        @media (max-width:575px){.post-body{font-size:16.5px}.post-body h2{font-size:25px}.post-cta{padding:22px}.blog-news{max-width:none;flex-direction:column}.blog-search{max-width:none}}

        /* ---- Cart drawer ---- */
        body.nx-drawer-open{overflow:hidden}
        .nx-drawer{position:fixed;inset:0;z-index:1060;visibility:hidden;pointer-events:none}
        .nx-drawer.is-open{visibility:visible;pointer-events:auto}
        .nx-drawer__overlay{position:absolute;inset:0;background:rgba(0,26,17,.45);opacity:0;transition:opacity .3s ease}
        .nx-drawer.is-open .nx-drawer__overlay{opacity:1}
        .nx-drawer__panel{position:absolute;top:0;right:0;bottom:0;width:min(430px,100%);background:#fff;display:flex;flex-direction:column;transform:translateX(102%);transition:transform .38s cubic-bezier(.22,.8,.3,1);box-shadow:-24px 0 60px -20px rgba(0,26,17,.45)}
        .nx-drawer.is-open .nx-drawer__panel{transform:none}
        .nx-drawer__head{display:flex;align-items:center;justify-content:space-between;padding:20px 22px;border-bottom:1px solid var(--nx-border);flex:0 0 auto}
        .nx-drawer__head h2{font-family:'DM Serif Display',serif;font-size:25px;letter-spacing:.12em;text-transform:uppercase;margin:0;color:#002A1C;display:flex;align-items:center;gap:10px}
        .nx-drawer__count{font-family:'Manrope',sans-serif;font-size:12px;font-weight:700;letter-spacing:0;background:#FFF1E6;color:#C93F00;border-radius:20px;min-width:24px;height:24px;display:inline-flex;align-items:center;justify-content:center;padding:0 8px}
        .nx-drawer__count:empty{display:none}
        .nx-drawer__close{width:38px;height:38px;border-radius:50%;border:1px solid var(--nx-border);background:#fff;color:#002A1C;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;transition:.2s}
        .nx-drawer__close:hover{background:#002A1C;border-color:#002A1C;color:#fff}
        .nx-drawer__msg{margin:12px 22px 0;padding:10px 14px;border-radius:10px;font-size:13.5px;font-weight:600;flex:0 0 auto}
        .nx-drawer__msg.is-ok{background:#edf7ef;color:#1f7a3a}
        .nx-drawer__msg.is-err{background:#fdecec;color:#c53030}
        .nx-drawer__content{flex:1;display:flex;flex-direction:column;min-height:0}
        .nx-drawer__scroll{flex:1;overflow-y:auto;padding:0 22px;overscroll-behavior:contain}
        .nx-drawer__loading{display:flex;justify-content:center;align-items:center;padding:70px 0}
        .nx-spinner{width:34px;height:34px;border-radius:50%;border:3px solid #efe7da;border-top-color:#FF5000;animation:nxSpin .8s linear infinite;display:inline-block}
        @keyframes nxSpin{to{transform:rotate(360deg)}}
        .nx-line{display:grid;grid-template-columns:86px 1fr;gap:14px;padding:18px 0;border-bottom:1px solid #f0e8dc}
        .nx-line:last-child{border-bottom:0}
        .nx-line__img img{width:86px;height:108px;object-fit:cover;border-radius:10px;border:1px solid #f0e8dc;display:block}
        .nx-line__cat{font-size:10.5px;letter-spacing:.1em;text-transform:uppercase;color:#8a948d;font-weight:700;margin-bottom:2px}
        .nx-line__name{display:block;font-size:14.5px;font-weight:600;color:#1f2f20;line-height:1.35;margin-bottom:3px}
        .nx-line__name:hover{color:#0B8A44}
        .nx-line__sub{font-size:12px;color:#8a948d;line-height:1.4;margin-bottom:2px}
        .nx-line__price{font-size:14px;font-weight:700;color:#002A1C}
        .nx-line__warn{font-size:11.5px;color:#c2410c;font-weight:600}
        .nx-line__actions{display:flex;align-items:center;gap:14px;margin-top:10px;flex-wrap:wrap}
        .nx-qty{display:inline-flex;align-items:center;border:1px solid #e2dacb;border-radius:10px;overflow:hidden;background:#fff}
        .nx-qty button{width:32px;height:34px;border:0;background:#faf6ee;color:#002A1C;font-size:17px;line-height:1;cursor:pointer;display:inline-flex;align-items:center;justify-content:center}
        .nx-qty button:hover{background:#f1e9d9}
        .nx-qty__val{min-width:34px;text-align:center;font-weight:700;font-size:14px}
        .nx-qty__update{height:34px;border:0;background:#002A1C;color:#fff;font-size:12px;padding:0 10px}
        .nx-line__remove{border:0;background:none;padding:0;font-size:13px;font-weight:600;color:#7a8780;text-decoration:underline;text-underline-offset:3px;cursor:pointer}
        .nx-line__remove:hover{color:#c53030}
        .nx-drawer__foot{flex:0 0 auto;border-top:1px solid var(--nx-border);background:#FFFDF9;padding:14px 22px 18px}
        .nx-drawer__ship{font-size:12.5px;color:#4a5a50;background:#FFF4E6;border:1px solid #f0e4d4;border-radius:10px;padding:8px 12px;margin-bottom:12px}
        .nx-drawer__ship.is-done{background:#edf7ef;border-color:#cfe6d8;color:#1f7a3a}
        .nx-total{display:flex;justify-content:space-between;gap:14px;font-size:14px;color:#4a5a50;padding:3px 0}
        .nx-total.is-green{color:#0B8A44;font-weight:600}
        .nx-total--grand{font-size:18px;font-weight:800;color:#002A1C;border-top:1px dashed #e0d6c4;margin-top:6px;padding-top:10px}
        .nx-drawer__note{font-size:11.5px;color:#8a948d;margin:8px 0}
        .nx-drawer__checkout{display:flex;justify-content:center;align-items:center;gap:10px;padding:13px 18px;font-weight:700;letter-spacing:.03em;text-transform:uppercase;font-size:14px}
        .nx-drawer__checkout .dot{opacity:.6}
        .nx-drawer__viewcart{display:block;text-align:center;margin-top:10px;font-size:13.5px;font-weight:600;color:#002A1C;text-decoration:underline;text-underline-offset:3px}
        .nx-drawer__viewcart:hover{color:#0B8A44}
        .nx-drawer__empty{text-align:center;padding:56px 8px}
        .nx-drawer__empty-ic{width:70px;height:70px;border-radius:50%;background:#FFF4E6;color:#0B8A44;display:flex;align-items:center;justify-content:center;margin:0 auto 14px}
        .nx-drawer__empty h3{font-family:'DM Serif Display',serif;font-size:24px;color:#002A1C;margin-bottom:6px}
        .nx-drawer__empty p{color:#6b7a70;font-size:14px;margin-bottom:18px}
        @media (max-width:575px){
            .nx-drawer__panel{width:100%}
            .nx-line{grid-template-columns:76px 1fr}
            .nx-line__img img{width:76px;height:96px}
        }

        /* ---- Mobile hero (centered banner layout) ---- */
        @media (max-width:767px){
            .hero{padding:26px 0 0;background:linear-gradient(180deg,#F4FAF5 0%,#FFF9F1 100%)}
            .hero-leaf{display:none}
            .hero .row{--bs-gutter-y:0;--bs-gutter-x:0}
            .hero .col-lg-6.reveal{text-align:center;margin-bottom:22px}
            .hero .eyebrow{background:#FF5000;color:#fff;border-radius:40px;padding:9px 20px;font-size:12px;font-weight:700;letter-spacing:.09em;margin-bottom:18px;box-shadow:0 10px 22px -12px rgba(255,80,0,.7)}
            .hero-title{font-family:'Manrope',sans-serif!important;font-weight:800;text-transform:uppercase;font-size:27px;line-height:1.18;letter-spacing:.005em;color:#002A1C;max-width:none;margin:0 auto 20px}
            .hero-title .text-accent-serif{font-family:inherit;font-style:normal;color:#0B8A44}
            .hero-text,.hero-trust,.hero-stats{display:none}
            .hero .col-lg-6.reveal>.d-flex{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px!important;margin-top:0!important}
            .hero .col-lg-6.reveal>.d-flex .btn{width:100%;padding:13px 6px!important;font-size:14px;font-weight:700;border-radius:10px;white-space:nowrap;min-width:0}
            .hero-visual{padding:0;width:100vw;margin-left:calc(50% - 50vw);margin-right:calc(50% - 50vw)}
            .hero-circle,.hero-float-card{display:none}
            .hero-main-img{height:auto;aspect-ratio:1/1;border-radius:0;box-shadow:none;object-position:center}
            .hero-indicators{position:absolute;left:0;right:0;bottom:16px;margin:0;z-index:5;display:flex;justify-content:center}
            .hero-indicators [data-bs-target]{width:8px;height:8px;margin:0 4px;background:#fff;opacity:.6;border-radius:8px;transition:width .3s,opacity .3s;box-shadow:0 1px 4px rgba(0,0,0,.25)}
            .hero-indicators .active{width:26px;opacity:1;background:#fff}
        }
        @media (max-width:359px){.hero-title{font-size:23px}.hero .col-lg-6.reveal>.d-flex .btn{font-size:12.5px;padding-left:4px!important;padding-right:4px!important}}

        /* ---- Doctor consultation ---- */
        .consult{position:relative;padding:8px 0 88px;overflow:hidden}
        .consult::before{content:"";position:absolute;inset:0;background:url('{{ asset('images/nx-logo.png') }}') center 70%/520px auto no-repeat;opacity:.05;pointer-events:none}
        .consult .container{position:relative}
        .consult-head h2{font-family:'Manrope',sans-serif;font-weight:800;font-size:34px;color:#002A1C;margin:0 0 8px;letter-spacing:-.01em}
        .consult-head p{color:#6b7a70;font-size:15px;max-width:520px;margin:0 0 28px}
        .consult-grid{display:grid;grid-template-columns:1.05fr 1fr;gap:26px;align-items:stretch}
        .consult-card{background:#fff;border:1px solid #efe6d8;border-radius:26px;padding:28px;box-shadow:0 22px 50px -30px rgba(0,42,28,.45);display:flex;flex-direction:column;gap:20px}
        .consult-card--dark{background:linear-gradient(150deg,#0b4a2a 0%,#002A1C 100%);border-color:#0b4a2a;color:#d6e8dc;box-shadow:0 26px 54px -28px rgba(0,42,28,.8);justify-content:center}
        .doc{display:flex;align-items:center;gap:18px}
        .doc-photo{width:76px;height:76px;border-radius:50%;object-fit:cover;border:3px solid #fff;box-shadow:0 0 0 3px #FF5000;flex:0 0 76px;background:#e8f1ec}
        .doc-name{font-family:'Manrope',sans-serif;font-weight:800;font-size:19px;color:#002A1C;line-height:1.25}
        .doc-spec{font-size:15px;color:#33433a;font-weight:500;margin-top:2px}
        .doc-qual{font-size:13px;color:#0B8A44;font-weight:700;margin-top:2px}
        .consult-mode{display:flex;align-items:center;gap:14px;border:2px solid #efe3d2;background:#FFFBF5;border-radius:16px;padding:16px 18px}
        .consult-mode__ic{color:#FF5000;flex:0 0 auto;display:inline-flex}
        .consult-mode b{display:block;font-family:'Manrope',sans-serif;font-size:16px;color:#002A1C}
        .consult-mode span:not(.consult-mode__ic){display:block;font-size:13px;color:#7a8a80;margin-top:1px}
        .consult-actions{display:flex;gap:12px;margin-top:auto}
        .consult-actions--wrap{flex-wrap:wrap;margin-top:6px}
        .cbtn{display:inline-flex;align-items:center;justify-content:center;padding:13px 26px;border-radius:40px;font-weight:700;font-size:14.5px;text-decoration:none;transition:.25s;border:2px solid transparent;text-align:center}
        .consult-actions:not(.consult-actions--wrap) .cbtn{flex:1}
        .cbtn-outline{border-color:#002A1C;color:#002A1C;background:#fff}.cbtn-outline:hover{background:#002A1C;color:#fff}
        .cbtn-dark{background:#002A1C;color:#fff}.cbtn-dark:hover{background:#0B8A44;color:#fff}
        .cbtn-wa{background:#19c463;color:#fff}.cbtn-wa:hover{background:#12a652;color:#fff}
        .cbtn-light{background:#fff;color:#002A1C}.cbtn-light:hover{background:#FFE7D6;color:#002A1C}
        .consult-card--dark h3{font-family:'Manrope',sans-serif;font-weight:800;font-size:24px;color:#fff;margin:0}
        .consult-card--dark p{margin:0;font-size:15px;line-height:1.75;color:#cfe3d6}
        .consult-info{list-style:none;padding:0;margin:0;display:grid;gap:12px}
        .consult-info li{display:flex;align-items:center;gap:12px;font-size:14.5px;color:#fff}
        .consult-info li span{width:34px;height:34px;border-radius:50%;background:#FF5000;color:#fff;display:inline-flex;align-items:center;justify-content:center;flex:0 0 34px}
        .consult-info a{color:#fff;text-decoration:none;word-break:break-all}
        @media (max-width:991px){.consult-grid{grid-template-columns:1fr}.consult-head h2{font-size:30px}}
        @media (max-width:575px){
            .consult{padding-bottom:56px}
            .consult-card{padding:20px;border-radius:22px}
            .consult-actions:not(.consult-actions--wrap){flex-direction:column}
            .consult-actions--wrap .cbtn{flex:1 1 calc(50% - 6px);padding-left:10px;padding-right:10px}
            .consult-actions--wrap .cbtn-wa{flex-basis:100%}
            .doc-photo{width:64px;height:64px;flex-basis:64px}
            .consult-head h2{font-size:27px}
        }
    </style>
    @stack('head')
</head>
<body>
<div class="announcement">
    <div class="container d-flex justify-content-between align-items-center gap-3">
        <div class="small">
            <span>{{ $settings['announcement_text'] ?: 'Free Shipping on Orders Over Rs. '.number_format((float)$settings['free_shipping_over']) }}</span>
            @foreach(($settings['announcement_items'] ?? []) as $ai)
                <span class="sep d-none d-md-inline">|</span>
                <span class="d-none d-md-inline">{{ $ai['text'] ?? '' }}</span>
            @endforeach
        </div>
        <div class="ann-right d-flex align-items-center gap-3 small">
            @if(!empty($settings['facebook']))<a href="{{ $settings['facebook'] }}" target="_blank" rel="noopener">Facebook</a>@endif
            @if(!empty($settings['instagram']))<a href="{{ $settings['instagram'] }}" target="_blank" rel="noopener">Instagram</a>@endif
            <a href="{{ route('track.order') }}">Track Order</a>
        </div>
    </div>
</div>

<header class="site-header">
    <nav class="navbar navbar-expand-lg py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <img src="{{ \App\Support\Media::url($settings['site_logo'] ?? '', asset('images/nx-logo.png')) }}" alt="{{ $settings['site_name'] }}" class="brand-logo">
            </a>
            <div class="d-flex align-items-center gap-2 d-lg-none ms-auto">
                <button class="nav-icon" type="button" data-search-toggle aria-label="Search" title="Search"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg></button>
                <a class="nav-icon" href="{{ route('cart') }}" data-cart-open aria-label="Cart" title="Cart">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M6 8V6a6 6 0 1 1 12 0v2"/><path d="M3 8h18l-1 13H4L3 8z"/></svg>
                    <span class="cart-badge">{{ collect(session('cart',[]))->sum() }}</span>
                </a>
                <button class="navbar-toggler border-0 px-1" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 align-items-lg-center">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home')?'active':'' }}" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('shop')?'active':'' }}" href="{{ route('shop') }}" data-bs-toggle="dropdown">Shop</a>
                        <ul class="dropdown-menu border-0 shadow-sm rounded-3 p-2">
                            <li><a class="dropdown-item rounded-2" href="{{ route('shop') }}">All Products</a></li>
                            @foreach(($navCategories ?? collect()) as $navCat)
                                <li><a class="dropdown-item rounded-2" href="{{ route('shop',['category'=>$navCat->slug]) }}">{{ $navCat->name }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                    @foreach($headerMenu as $mi)
                        <li class="nav-item"><a class="nav-link {{ url()->current() === \App\Support\Media::link($mi->url) ? 'active' : '' }}" href="{{ \App\Support\Media::link($mi->url) }}">{{ $mi->title }}</a></li>
                    @endforeach
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <form class="d-none d-xl-flex search-form" action="{{ route('shop') }}">
                        <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Search products..." aria-label="Search">
                        <button class="btn" type="submit" aria-label="Search">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                        </button>
                    </form>
                    <button class="nav-icon d-none d-lg-inline-flex d-xl-none" type="button" data-search-toggle aria-label="Search" title="Search"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg></button>
                    <a class="nav-icon" href="{{ route('track.order') }}" aria-label="Account" title="Track Order / Account">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/></svg>
                    </a>
                    <a class="nav-icon d-none d-lg-inline-flex" href="{{ route('cart') }}" data-cart-open aria-label="Cart" title="Cart">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M6 8V6a6 6 0 1 1 12 0v2"/><path d="M3 8h18l-1 13H4L3 8z"/></svg>
                        <span class="cart-badge">{{ collect(session('cart',[]))->sum() }}</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>
    <div class="search-panel" id="searchPanel" hidden>
        <div class="container">
            <form action="{{ route('shop') }}" method="GET" role="search" class="search-panel__form">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search products..." aria-label="Search products" autocomplete="off">
                <button type="submit" class="btn btn-nx">Search</button>
                <button type="button" class="search-panel__close" data-search-toggle aria-label="Close search">&times;</button>
            </form>
        </div>
    </div>
</header>

@if(session('success'))<div class="container mt-3"><div class="alert alert-success mb-0">{{ session('success') }}</div></div>@endif
@if(session('error'))<div class="container mt-3"><div class="alert alert-danger mb-0">{{ session('error') }}</div></div>@endif
@if($errors->any())<div class="container mt-3"><div class="alert alert-danger mb-0"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div></div>@endif

@yield('content')


<section class="trust-strip">
    <div class="container"><div class="row g-0">
        <div class="col-6 col-lg-3"><div class="ti"><div class="ti-ic"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="1" y="6" width="14" height="11" rx="1"/><path d="M15 9h4l3 3v5h-7"/><circle cx="6" cy="18" r="2"/><circle cx="18" cy="18" r="2"/></svg></div><div><b>Free Shipping</b><span>On orders over Rs. {{ number_format((float)$settings['free_shipping_over']) }}</span></div></div></div>
        <div class="col-6 col-lg-3"><div class="ti"><div class="ti-ic"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/></svg></div><div><b>Cash on Delivery</b><span>Pay when it arrives</span></div></div></div>
        <div class="col-6 col-lg-3"><div class="ti"><div class="ti-ic"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 3-6.7"/><path d="M3 4v5h5"/></svg></div><div><b>Easy Returns</b><span>Hassle-free exchanges</span></div></div></div>
        <div class="col-6 col-lg-3"><div class="ti"><div class="ti-ic"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></svg></div><div><b>100% Natural</b><span>Pure herbal, chemical-free</span></div></div></div>
    </div></div>
</section>
<footer class="footer">
    <div class="container">
        <div class="footer-cta" style="margin-top:-34px">
            <div><h5>Questions about an order?</h5><p>Track it in seconds or chat with us on WhatsApp.</p></div>
            <div class="d-flex gap-2 flex-wrap"><a class="btn btn-light" href="{{ route('track.order') }}">Track Order</a>@if(!empty($settings['whatsapp']))<a class="btn btn-outline-light" style="border-radius:30px;font-weight:700;padding:.6rem 1.4rem" href="https://wa.me/{{ preg_replace('/[^0-9]/','',$settings['whatsapp']) }}" target="_blank">WhatsApp Us</a>@endif</div>
        </div>
        <div class="row g-4 g-lg-5">
            <div class="col-lg-4 col-md-6">
                <a href="{{ route('home') }}" class="d-inline-block">
                    @php $flogo = $settings['footer_logo'] ?? ''; @endphp
                    <img src="{{ $flogo ? \App\Support\Media::url($flogo) : \App\Support\Media::url($settings['site_logo'] ?? '', asset('images/nx-logo.png')) }}" alt="{{ $settings['site_name'] }}" class="footer-logo {{ $flogo ? 'footer-logo-raw' : '' }}">
                </a>
                <div style="color:#A5D6A7;font-size:12px;letter-spacing:2px;text-transform:uppercase;">Pure Herbal Care</div>
                <p class="footer-about">{{ $settings['footer_about'] ?? 'NX Organics brings you pure herbal products for natural everyday care. Thoughtfully crafted with nature-inspired ingredients for you and your family.' }}</p>
                <div class="socials">
                    @if(!empty($settings['facebook']))<a class="social" href="{{ $settings['facebook'] }}" aria-label="Facebook"><svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M14 8V6.5c0-.7.3-1 1-1h2V2h-3c-3 0-4.5 1.8-4.5 4.5V8H7v3.5h2.5V22H14V11.5h2.8L17.5 8H14z"/></svg></a>@endif
                    @if(!empty($settings['instagram']))<a class="social" href="{{ $settings['instagram'] }}" aria-label="Instagram"><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a>@endif
                    <a class="social" href="https://wa.me/{{ preg_replace('/[^0-9]/','', $settings['whatsapp'] ?? '923000000000') }}" aria-label="WhatsApp"><svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M20.5 11.9a8.5 8.5 0 0 1-12.6 7.4L3 21l1.8-4.7A8.5 8.5 0 1 1 20.5 12z"/></svg></a>
                </div>
            </div>
            <div class="col-6 col-lg-2 col-md-6">
                <h6>Quick Links</h6>
                <ul class="list-unstyled footer-links">
                    @foreach($footerMenu as $mi)
                        <li><a href="{{ \App\Support\Media::link($mi->url) }}">{{ $mi->title }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="col-6 col-lg-2 col-md-6">
                <h6>Shop Categories</h6>
                <ul class="list-unstyled footer-links">
                    @forelse(($navCategories ?? collect())->take(5) as $navCat)
                        <li><a href="{{ route('shop',['category'=>$navCat->slug]) }}">{{ $navCat->name }}</a></li>
                    @empty
                        <li><a href="{{ route('shop') }}">Hair Care</a></li>
                        <li><a href="{{ route('shop') }}">Skin Care</a></li>
                        <li><a href="{{ route('shop') }}">Body Care</a></li>
                        <li><a href="{{ route('shop') }}">Wellness</a></li>
                    @endforelse
                </ul>
            </div>
            <div class="col-6 col-lg-2 col-md-6">
                <h6>Customer Support</h6>
                <ul class="list-unstyled footer-links">
                    @foreach($supportMenu as $mi)
                        <li><a href="{{ \App\Support\Media::link($mi->url) }}">{{ $mi->title }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="col-lg-2 col-md-6">
                <h6>Contact Info</h6>
                <ul class="list-unstyled footer-contact">
                    <li><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><span>{{ $settings['address'] ?? 'Pakistan' }}</span></li>
                    <li><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg><span><a href="tel:{{ preg_replace('/[^0-9+]/','',$settings['phone'] ?? '') }}">{{ $settings['phone'] ?? '+92 300 0000000' }}</a></span></li>
                    <li><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg><span><a href="mailto:{{ $settings['email'] ?? 'info@nxorganics.com' }}">{{ $settings['email'] ?? 'info@nxorganics.com' }}</a></span></li>
                    <li style="color:#A5D6A7;"><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg><span>Cash on Delivery Available</span></li>
                </ul>
            </div>
        </div>
        @if(($settings['show_payment_methods'] ?? 'yes') !== 'no' && !empty($settings['payment_methods']))
        <div class="pay-strip">
            <span class="pay-strip__label"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>{{ $settings['payment_title'] ?? 'We accept' }}</span>
            <div class="pay-strip__list">
                @foreach($settings['payment_methods'] as $pm)
                    @include('storefront.partials.payment-badge', ['name' => $pm['name'] ?? '', 'logo' => $pm['logo'] ?? null])
                @endforeach
            </div>
            @if(!empty($settings['payment_note']))<span class="pay-strip__note">{{ $settings['payment_note'] }}</span>@endif
        </div>
        @endif
        <div class="footer-bottom d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center gap-4 flex-wrap">
                <span>&copy; {{ date('Y') }} {{ $settings['site_name'] }}. All rights reserved.</span>
                <nav class="footer-legal" aria-label="Legal">
                    <a href="{{ url('/page/privacy-policy') }}">Privacy</a>
                    <a href="{{ url('/page/terms-and-conditions') }}">Terms</a>
                    <a href="{{ url('/page/shipping-policy') }}">Shipping</a>
                </nav>
            </div>
        </div>
    </div>
</footer>

@if(!empty($settings['whatsapp']))
<a class="wa-float" href="https://wa.me/{{ preg_replace('/[^0-9]/','',$settings['whatsapp']) }}" target="_blank" aria-label="WhatsApp">
    <svg width="26" height="26" fill="currentColor" viewBox="0 0 24 24"><path d="M20.5 11.9a8.5 8.5 0 0 1-12.6 7.4L3 21l1.8-4.7A8.5 8.5 0 1 1 20.5 12zm-4.3 2.5c-.2-.1-1.3-.7-1.5-.7-.2-.1-.4-.1-.5.1l-.6.8c-.1.1-.2.2-.5.1-.2-.1-1-.4-1.8-1.2-.7-.6-1.1-1.4-1.3-1.6-.1-.2 0-.3.1-.4l.4-.5.2-.4c.1-.1 0-.3 0-.4l-.7-1.7c-.2-.4-.4-.4-.5-.4h-.5c-.2 0-.4.1-.6.3-.2.2-.8.8-.8 2 0 1.1.8 2.2 1 2.4.1.2 1.6 2.6 4 3.6.6.2 1 .4 1.4.5.6.2 1.1.1 1.5.1.5-.1 1.3-.6 1.5-1.1.2-.5.2-1 .1-1.1-.1-.1-.2-.2-.4-.3z"/></svg>
</a>
@endif
<button class="to-top" id="toTop" aria-label="Back to top"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 15l6-6 6 6"/></svg></button>
@include('storefront.partials.cart-drawer')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(() => {
  const items = document.querySelectorAll('.reveal');
  if (!('IntersectionObserver' in window) || !items.length) {
    items.forEach(el => el.classList.add('visible'));
    return;
  }
  const io = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); io.unobserve(e.target); } });
  }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
  items.forEach(el => io.observe(el));
})();
</script>
<script>(()=>{const el=document.querySelector('.cz-section');if(!el)return;const on=()=>el.classList.add('cz-in');if(!('IntersectionObserver' in window)){on();return;}const io=new IntersectionObserver(e=>{if(e[0].isIntersecting){on();io.disconnect();}},{threshold:.15});io.observe(el);})();</script>
<script>(()=>{const h=document.querySelector('.site-header'),t=document.getElementById('toTop');const f=()=>{h.classList.toggle('scrolled',scrollY>8);t.classList.toggle('show',scrollY>600)};addEventListener('scroll',f,{passive:true});f();t.onclick=()=>scrollTo({top:0,behavior:'smooth'})})();</script>
<script>(()=>{const p=document.getElementById('searchPanel');if(!p)return;document.querySelectorAll('[data-search-toggle]').forEach(b=>b.addEventListener('click',()=>{p.hidden=!p.hidden;if(!p.hidden){p.querySelector('input').focus();}}));document.addEventListener('keydown',e=>{if(e.key==='Escape')p.hidden=true});})();</script>
<script>
/* Cart drawer: slides in from the right on cart clicks / add-to-cart, without a page reload. */
(() => {
  const drawer = document.getElementById('cartDrawer');
  if (!drawer) return;
  const content = document.getElementById('cartDrawerBody');
  const msg = drawer.querySelector('[data-cart-msg]');
  const url = drawer.dataset.url;
  let lastFocus = null, loaded = false, busy = false, msgTimer;

  const isOpen = () => drawer.classList.contains('is-open');
  const setCount = n => document.querySelectorAll('.cart-badge, [data-cart-count]').forEach(el => { el.textContent = n; });

  function render(data) {
    if (typeof data.html === 'string') content.innerHTML = data.html;
    if (typeof data.count === 'number') setCount(data.count);
    loaded = true;
  }

  function showMsg(text, ok) {
    if (!msg || !text) return;
    clearTimeout(msgTimer);
    msg.textContent = text;
    msg.className = 'nx-drawer__msg ' + (ok ? 'is-ok' : 'is-err');
    msg.hidden = false;
    msgTimer = setTimeout(() => { msg.hidden = true; }, 4500);
  }

  function open(refresh) {
    if (!isOpen()) {
      lastFocus = document.activeElement;
      drawer.classList.add('is-open');
      drawer.setAttribute('aria-hidden', 'false');
      document.body.classList.add('nx-drawer-open');
      const c = drawer.querySelector('.nx-drawer__close');
      if (c) setTimeout(() => c.focus({ preventScroll: true }), 80);
    }
    if (refresh !== false) refreshDrawer();
  }

  function close() {
    if (!isOpen()) return;
    drawer.classList.remove('is-open');
    drawer.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('nx-drawer-open');
    if (lastFocus && lastFocus.focus) lastFocus.focus({ preventScroll: true });
  }

  async function refreshDrawer() {
    if (busy) return;
    busy = true;
    if (!loaded) content.innerHTML = '<div class="nx-drawer__loading"><span class="nx-spinner"></span></div>';
    try {
      const res = await fetch(url, { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' });
      if (res.ok) render(await res.json());
    } catch (e) { /* keep previous content */ }
    busy = false;
  }

  async function submitCartForm(form) {
    const btn = form.querySelector('button[type="submit"], button:not([type="button"])');
    if (btn) btn.disabled = true;
    try {
      const res = await fetch(form.action, {
        method: 'POST',
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: new FormData(form),
        credentials: 'same-origin',
      });
      const data = await res.json().catch(() => null);
      if (!res.ok) {
        const first = data && data.errors ? Object.values(data.errors)[0] : (data && data.message);
        showMsg(Array.isArray(first) ? first[0] : (first || 'Something went wrong. Please try again.'), false);
        return;
      }
      if (!data) return;
      render(data);
      const extra = data.notices && data.notices.length ? ' ' + data.notices.join(' ') : '';
      showMsg((data.message || 'Cart updated.') + extra, data.ok !== false);
      if (form.hasAttribute('data-cart-add') && data.open !== false) open(false);
    } catch (e) {
      showMsg('Network error. Please try again.', false);
    } finally {
      if (btn) btn.disabled = false;
    }
  }

  document.addEventListener('submit', e => {
    const form = e.target;
    if (!(form instanceof HTMLFormElement)) return;
    if (form.matches('[data-cart-add], [data-cart-drawer-form]')) {
      e.preventDefault();
      submitCartForm(form);
    }
  });

  document.addEventListener('click', e => {
    const step = e.target.closest('[data-qty-step]');
    if (step) {
      const form = step.closest('form');
      if (!form) return;
      const input = form.querySelector('[data-qty-input]');
      const val = form.querySelector('[data-qty-val]');
      const max = parseInt(form.dataset.max, 10) || 99;
      const cur = parseInt(input.value, 10) || 1;
      const next = Math.min(max, Math.max(1, cur + parseInt(step.dataset.qtyStep, 10)));
      if (next === cur) return;
      input.value = next;
      if (val) val.textContent = next;
      if (form.requestSubmit) form.requestSubmit();
      else form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
      return;
    }
    if (e.target.closest('[data-cart-open]')) { e.preventDefault(); open(); return; }
    if (e.target.closest('[data-cart-close]')) close();
  });

  document.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });
})();
</script>
    @stack('scripts')
</body>
</html>
