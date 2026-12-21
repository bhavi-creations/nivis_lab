<?php
// The homepage renders public content and can be compressed when the web server does not do so.
if (function_exists('ob_gzhandler') && !ini_get('zlib.output_compression')
    && (!function_exists('apache_get_modules') || !in_array('mod_deflate', apache_get_modules(), true))) {
    $acceptedEncoding = $_SERVER['HTTP_ACCEPT_ENCODING'] ?? '';
    if (preg_match('/(?:^|,)\s*gzip\s*(?:;\s*q=(?:1(?:\.0+)?|0\.[0-9]*[1-9][0-9]*))?\s*(?:,|$)/i', $acceptedEncoding)) {
        ob_start('ob_gzhandler');
    } else {
        header('Vary: Accept-Encoding', false);
    }
}
include 'navbar.php';
?>
<style>
    html:has(#indexHero),
    body:has(#indexHero) {
        margin: 0 !important;
        padding-top: 0 !important;
    }

    body:has(#indexHero) {
        padding-top: 1.5rem !important;
    }

    body:has(#indexHero) .new_navbr_section__offer_bar {
        margin-top: 0 !important;
    }

    #indexHero.index_img_section {
        aspect-ratio: auto;
        cursor: auto;
    }

    #indexHero .index_img_section__viewport {
        position: relative;
        aspect-ratio: 3 / 1;
        overflow: hidden;
    }

    #indexHero .index_img_section__nav {
        display: inline-flex;
    }

    #indexHero .index_img_section__dots {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px;
        padding: 8px;
    }

    #indexHero .index_img_section__dots button {
        display: grid;
        place-items: center;
        width: 48px;
        height: 48px;
        padding: 0;
        border: 0;
        background: transparent;
        cursor: pointer;
    }

    #indexHero .index_img_section__dots button::before {
        content: "";
        box-sizing: border-box;
        width: 9px;
        height: 9px;
        border: 1px solid rgba(9, 47, 70, .5);
        border-radius: 50%;
        background: rgba(255, 255, 255, .7);
    }

    #indexHero .index_img_section__dots button.active::before {
        background: #075563;
        border-color: #075563;
    }

    @media (max-width: 767.98px) {
        #indexHero .index_img_section__viewport {
            aspect-ratio: auto;
        }

        #indexHero .index_img_section__slides {
            position: relative;
            inset: auto;
        }

        #indexHero .index_img_section__slide {
            display: none;
            position: relative;
            inset: auto;
            aspect-ratio: auto;
            opacity: 1;
            visibility: visible;
            transition: none;
        }

        #indexHero .index_img_section__slide.active {
            display: block;
        }

        #indexHero .index_img_section__slide::after {
            display: none;
        }

        #indexHero .index_img_section__product,
        #indexHero .index_img_section__slide picture {
            position: relative;
            inset: auto;
            display: block;
            width: 100%;
            height: auto;
            max-height: 72vh;
            object-fit: contain;
        }

        #indexHero .index_img_section__nav--prev {
            left: 8px;
        }

        #indexHero .index_img_section__nav--next {
            right: 8px;
        }
    }

</style>

<section class="index_img_section" id="indexHero" aria-label="Featured products image slider" aria-roledescription="carousel">
    <div class="index_img_section__viewport">
        <div class="index_img_section__bg"></div>
        <div class="index_img_section__stripes"></div>
        <div class="index_img_section__glow"></div>
        <svg class="index_img_section__rays" viewBox="0 0 1440 800" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <line class="ray ray-1" x1="820" y1="380" x2="1440" y2="60" />
            <line class="ray ray-2" x1="820" y1="380" x2="1440" y2="200" />
            <line class="ray ray-3" x1="820" y1="380" x2="1440" y2="720" />
            <line class="ray ray-4" x1="820" y1="380" x2="200" y2="800" />
            <line class="ray ray-1" x1="820" y1="380" x2="100" y2="50" />
            <line class="ray ray-3" x1="820" y1="380" x2="600" y2="800" />
        </svg>
        <div class="index_img_section__slides" id="indexHeroSlides" aria-live="polite">
            <a class="index_img_section__slide active" href="products.php" data-desktop-product="nivis-labs-korean-moon-light-night-cream" style="--hero-img: url('./assets/img/2.webp');">
                <picture>
                    <source media="(max-width: 640px)" srcset="./assets/img/1000-480w.webp 480w, ./assets/img/1000.webp 800w" sizes="100vw" width="800" height="800" data-alt="Nivis Labs Skin &amp; Hair Wellness for Every Climate">
                    <img class="index_img_section__product" src="./assets/img/2.webp" width="1600" height="500" alt="Nivis Labs Korean Moon Light Night Cream" fetchpriority="high">
                </picture>
            </a>
            <a class="index_img_section__slide" href="products.php" data-desktop-product="nlfc01" data-mobile-product="nivis-labs-korean-moon-light-night-cream">
                <picture>
                    <source media="(max-width: 640px)" data-srcset="./assets/img/mobile2_jpeg-480w.webp 480w, ./assets/img/mobile2_jpeg.webp 800w" sizes="100vw" width="800" height="800" data-alt="Nivis Labs Korean Moon Light Night Cream">
                    <img class="index_img_section__product" data-src="./assets/img/6.webp" width="1600" height="500" alt="Nivis Labs Foot Cream">
                </picture>
            </a>
            <a class="index_img_section__slide" href="products.php">
                <picture>
                    <source media="(max-width: 640px)" data-srcset="./assets/img/mobile3_jpeg-480w.webp 480w, ./assets/img/mobile3_jpeg.webp 800w" sizes="100vw" width="800" height="800">
                    <img class="index_img_section__product" data-src="./assets/img/7.webp" width="1600" height="500" alt="Nivis Labs Skincare, Simplified">
                </picture>
            </a>
            <a class="index_img_section__slide" href="products.php" data-mobile-product="nlfc01">
                <picture>
                    <source media="(max-width: 640px)" data-srcset="./assets/img/mobile4_jpeg-480w.webp 480w, ./assets/img/mobile4_jpeg.webp 800w" sizes="100vw" width="800" height="800" data-alt="Nivis Labs Foot Cream">
                    <img class="index_img_section__product" data-src="./assets/img/8_jpeg.webp" width="1600" height="500" alt="Nivis Labs Skin &amp; Hair Wellness for Every Climate">
                </picture>
            </a>
        </div>
        <button type="button" class="index_img_section__nav index_img_section__nav--prev" id="classicHeroPrev" aria-label="Previous image">
            <i class="bi bi-chevron-left" aria-hidden="true"></i>
        </button>
        <button type="button" class="index_img_section__nav index_img_section__nav--next" id="classicHeroNext" aria-label="Next image">
            <i class="bi bi-chevron-right" aria-hidden="true"></i>
        </button>
    </div>
    <div class="index_img_section__dots" id="classicHeroDots" role="group" aria-label="Image slider navigation"></div>
</section>

<script>
    (function() {
        const hero = document.getElementById('indexHero');
        const slides = Array.from(hero?.querySelectorAll('.index_img_section__slide') || []);
        const dotsWrap = document.getElementById('classicHeroDots');
        if (!hero || !slides.length || !dotsWrap) return;

        dotsWrap.innerHTML = slides.map((_, index) =>
            `<button type="button" aria-label="Show image ${index + 1}"></button>`
        ).join('');
        const dots = Array.from(dotsWrap.querySelectorAll('button'));
        const posters = slides.map(slide => {
            const mobileSource = slide.querySelector('source');
            const image = slide.querySelector('img');
            return { slide, image, desktopAlt: image.alt, mobileSource };
        });
        const mobilePosters = window.matchMedia(posters[0].mobileSource.media);
        const initialCatalog = window.nivisHomeCatalogRequest;
        const supportsIntersectionObserver = 'IntersectionObserver' in window;
        const rotationDelay = 5000;
        const preloadLeadTime = 1200;
        let heroVisible = !supportsIntersectionObserver;
        let current = 0;
        let timer = null;
        let preloadTimer = null;
        let touchStartX = null;
        let catalogPending = Boolean(initialCatalog);
        let availableProducts = new Map();

        function posterProduct(slide) {
            return mobilePosters.matches ? slide.dataset.mobileProduct : slide.dataset.desktopProduct;
        }

        function posterHref(product) {
            const productKey = availableProducts.get(product);
            return productKey ? `product-detail.php?product=${encodeURIComponent(productKey)}` : 'products.php';
        }

        function updatePosterLinks() {
            posters.forEach(({ slide, image, desktopAlt, mobileSource }) => {
                slide.href = posterHref(posterProduct(slide));
                image.alt = mobilePosters.matches ? (mobileSource.dataset.alt || desktopAlt) : desktopAlt;
            });
        }

        function useCatalog(products) {
            if (!Array.isArray(products)) return;
            availableProducts = new Map();
            for (const product of products) {
                const urlKey = product.urlKey || product.url_key;
                const sku = String(product.sku ?? '').trim();
                const skuKey = sku.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
                if (skuKey) availableProducts.set(skuKey, urlKey || sku);
                if (urlKey) availableProducts.set(urlKey, urlKey);
            }
            updatePosterLinks();
        }

        mobilePosters.addEventListener('change', updatePosterLinks);
        window.addEventListener('nivis-home-catalog', event => useCatalog(event.detail));
        initialCatalog?.then(result => {
            catalogPending = false;
            useCatalog(result?.products);
        });
        hero.addEventListener('click', event => {
            if (!catalogPending || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
            const slide = event.target.closest('.index_img_section__slide');
            const product = slide && posterProduct(slide);
            if (!product) return;
            event.preventDefault();
            initialCatalog.then(() => window.location.assign(posterHref(product)));
        });
        updatePosterLinks();

        function requestPoster(index) {
            const { slide, image, mobileSource } = posters[index];
            if (image.dataset.src) {
                mobileSource.srcset = mobileSource.dataset.srcset;
                image.src = image.dataset.src;
                slide.style.setProperty('--hero-img', `url('${image.dataset.src}')`);
                delete image.dataset.src;
                delete mobileSource.dataset.srcset;
            }
            return image;
        }

        async function showSlide(index) {
            current = (index + slides.length) % slides.length;
            const selected = current;
            const image = requestPoster(selected);
            if (!slides[selected].classList.contains('active') && (!image.complete || !image.naturalWidth)) {
                // Keep the current slide visible while a newly selected poster loads.
                await image.decode().catch(() => {});
                if (current !== selected) return;
            }
            slides.forEach((slide, slideIndex) => {
                const active = slideIndex === selected;
                slide.classList.toggle('active', active);
                slide.setAttribute('aria-hidden', String(!active));
                slide.tabIndex = active ? 0 : -1;
                dots[slideIndex]?.classList.toggle('active', active);
            });
        }

        function startAutoplay() {
            stopAutoplay();
            if (!heroVisible || document.hidden || slides.length < 2) return;
            preloadTimer = window.setTimeout(() => {
                requestPoster((current + 1) % slides.length);
            }, rotationDelay - preloadLeadTime);
            timer = window.setTimeout(() => {
                showSlide(current + 1);
                startAutoplay();
            }, rotationDelay);
        }

        function stopAutoplay() {
            window.clearTimeout(timer);
            window.clearTimeout(preloadTimer);
        }

        function resumeAutoplay() {
            if (!hero.matches(':hover') && !hero.contains(document.activeElement)) startAutoplay();
        }

        document.getElementById('classicHeroPrev')?.addEventListener('click', () => {
            showSlide(current - 1);
            startAutoplay();
        });
        document.getElementById('classicHeroNext')?.addEventListener('click', () => {
            showSlide(current + 1);
            startAutoplay();
        });
        dots.forEach((dot, index) => dot.addEventListener('click', () => {
            showSlide(index);
            startAutoplay();
        }));
        hero.addEventListener('mouseenter', stopAutoplay);
        hero.addEventListener('mouseleave', startAutoplay);
        hero.addEventListener('focusin', stopAutoplay);
        hero.addEventListener('focusout', event => {
            if (!hero.contains(event.relatedTarget)) startAutoplay();
        });
        hero.addEventListener('touchstart', event => {
            touchStartX = event.changedTouches[0]?.clientX ?? null;
        }, {
            passive: true
        });
        hero.addEventListener('touchend', event => {
            const endX = event.changedTouches[0]?.clientX;
            const deltaX = touchStartX === null || typeof endX !== 'number' ? 0 : endX - touchStartX;
            touchStartX = null;
            if (Math.abs(deltaX) < 45) return;
            if (event.cancelable) event.preventDefault();
            showSlide(current + (deltaX < 0 ? 1 : -1));
            startAutoplay();
        });
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) stopAutoplay();
            else resumeAutoplay();
        });

        showSlide(0);
        if (supportsIntersectionObserver) {
            const observer = new IntersectionObserver(([entry]) => {
                heroVisible = entry.isIntersecting;
                if (heroVisible) resumeAutoplay();
                else stopAutoplay();
            });
            observer.observe(hero);
        } else {
            startAutoplay();
        }
    })();
</script>



<!-- our spot light  -->



<!-- <div class="container">
    <div class="col-3">
        <div class="card">

        </div>
    </div>
    <div class="col-3"></div>
    <div class="col-3"></div>
    <div class="col-3"></div>
</div> -->






















<style>
    #dermatConcernRow .concern-item {
        padding: 0;
        background: transparent;
        border: 0;
    }

    #dermatConcernRow .concern-item:focus-visible {
        outline-offset: -2px;
    }

    #dermatConcernRow .concern-item span {
        display: block;
    }

    #dermatConcernRow .concern-card {
        overflow: visible;
        border: 0;
        border-radius: 0;
        background: transparent;
        box-shadow: none;
    }

    #dermatConcernRow .routine-concern-image {
        position: relative;
        width: 147px;
        height: 147px;
        margin: 0 auto;
    }

    #dermatConcernRow .routine-concern-photo {
        position: absolute;
        inset: 0;
        overflow: hidden;
        /* border: 5px solid #eeeeee; */
        border: 5px solid #edc58e;

        border-radius: 50%;
    }

    #dermatConcernRow .routine-concern-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: var(--concern-photo-position, center);
        border-radius: 0;
        filter: none;
        transform: scale(var(--concern-photo-zoom, 1));
        transform-origin: var(--concern-photo-origin, center);
    }

    #dermatConcernRow .concern-item .routine-concern-arrow {
        position: absolute;
        bottom: 0;
        left: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 22%;
        min-width: 34px;
        max-width: 58px;
        aspect-ratio: 1;
        border: 2px solid #eeeeee;
        border-radius: 50%;
        background: #ffffff;
        color: #b02a37;
        box-shadow: 0 3px 8px rgba(0, 0, 0, .08);
        transform: translateX(-50%);
        pointer-events: none;
    }

    #dermatConcernRow .routine-concern-arrow svg {
        width: 35%;
        height: 35%;
    }

    #dermatConcernRow .concern-overlay {
        position: static;
        padding: 14px 8px 0;
        background: none;
        text-shadow: none;
        color: #075563;
    }

    #dermatConcernRow .concern-card.active-dermat .routine-concern-photo {
        border-color: #075563;
    }

    #routine-content .dermat-choice-grid {
        grid-template-columns: repeat(2, minmax(0, 242px));
    }

    #routine-content .dermat-choice-grid:has(> :only-child) {
        grid-template-columns: minmax(0, 242px);
    }

    #routine-content .dermat-choice-card {
        min-width: 0;
        padding: clamp(10px, 2vw, 16px);
    }

    #routine-content .dermat-choice-card.active {
        border-color: #075563 !important;
        box-shadow: 0 0 0 1px #075563 !important;
    }

    #routine-content .product-name {
        font-size: clamp(14px, 1.5vw, 17px) !important;
        overflow-wrap: anywhere;
    }

    #routine-content .dermat-choice-footer {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
    }

    #routine-content .product-price {
        font-size: 16px !important;
    }

    #routine-content .nivis-price-current {
        color: #075563;
    }

    #routine-content .dermat-select-pill {
        width: 100%;
        min-height: 40px;
        margin-top: 8px;
        font-size: 13px !important;
        font-weight: 700;
    }

    #routine-content .dermat-choice-card > .dermat-product-details-link {
        border: 1px solid #075563;
        background: white !important;
        color: #075563 !important;
    }

    #routine-content .dermat-choice-card .dermat-select-pill:hover,
    #routine-content .dermat-select-pill[aria-expanded="true"] {
        background: #092f46 !important;
        color: white !important;
    }

    #routine-content .dermat-routine-check {
        width: 22px;
        height: 22px;
        cursor: pointer;
        accent-color: #075563;
    }

    #routine-content .dermat-complete-cart:disabled {
        opacity: .5;
        cursor: not-allowed;
    }

    #routine-content .dermat-routine-step-copy {
        overflow-wrap: anywhere;
    }

    #routine-content .dermat-routine-summary {
        flex-wrap: wrap;
    }

    @media (max-width: 576px) {
        #routine-content, #dermatRoutineDetails {
            scroll-margin-bottom: 84px;
        }

        #routine-content .product-price {
            font-size: 14px !important;
        }

        #routine-content .dermat-choice-footer .nivis-price-pair {
            gap: 4px;
        }

        #routine-content .dermat-routine-step {
            padding: 14px 8px;
            gap: 8px;
        }

        #dermatConcernRow .concern-item {
            flex: 0 0 calc((100% - 24px) / 3);
            min-width: 0;
        }

        #dermatConcernRow .routine-concern-image {
            width: 100%;
            max-width: 117px;
            height: auto;
            aspect-ratio: 1;
        }

        #dermatConcernRow .routine-concern-photo {
            border-width: 3px;
        }

        #dermatConcernRow .concern-item .routine-concern-arrow {
            min-width: 26px;
        }

        #dermatConcernRow .concern-overlay {
            padding: 10px 0 0;
            font-size: 12px;
            overflow-wrap: anywhere;
        }
    }
</style>

<div class="container py-5 img_section_container dermat-routine-section">
    <div class="img_section text-center">
        <h2 class="fw-bold mb-4 concern-section-title" style="letter-spacing: 1px">Build Your Perfect Skin Routine</h2>


        <div class="d-flex flex-nowrap justify-content-start overflow-auto pb-3 no-scrollbar dermat-concern-row" id="dermatConcernRow">


            <button type="button" class="concern-item" aria-expanded="false" aria-controls="dermat-results" onclick="showDermatRoutine('acne', this)">
                <span class="concern-card">
                    <span class="routine-concern-image" style="--concern-photo-zoom: 2; --concern-photo-position: 75% center;">
                        <span class="routine-concern-photo"><img src="./assets/img/Acne.webp" srcset="./assets/img/Acne-320w.webp 320w, ./assets/img/Acne.webp 400w" sizes="320px" width="400" height="400" loading="lazy" decoding="async" alt=""></span>
                        <span class="routine-concern-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 5 7 7-7 7" />
                            </svg></span>
                    </span>
                    <span class="concern-overlay">Acne</span>
                </span>
            </button>



            <button type="button" class="concern-item" aria-expanded="false" aria-controls="dermat-results" onclick="showDermatRoutine('pigmentation', this)">
                <span class="concern-card">
                    <span class="routine-concern-image" style="--concern-photo-zoom: 2; --concern-photo-origin: 65% 25%;">
                        <span class="routine-concern-photo"><img src="./assets/img/pigmentation.webp" srcset="./assets/img/pigmentation-320w.webp 320w, ./assets/img/pigmentation.webp 400w" sizes="320px" width="400" height="400" loading="lazy" decoding="async" alt=""></span>
                        <span class="routine-concern-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 5 7 7-7 7" />
                            </svg></span>
                    </span>
                    <span class="concern-overlay">Pigmentation</span>
                </span>
            </button>

            <button type="button" class="concern-item" aria-expanded="false" aria-controls="dermat-results" onclick="showDermatRoutine('acne-marks', this)">
                <span class="concern-card">
                    <span class="routine-concern-image" style="--concern-photo-zoom: 1.3;">
                        <span class="routine-concern-photo"><img src="./assets/img/Acne Marks.webp" srcset="./assets/img/Acne%20Marks-320w.webp 320w, ./assets/img/Acne%20Marks.webp 400w" sizes="320px" width="400" height="400" loading="lazy" decoding="async" alt=""></span>
                        <span class="routine-concern-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 5 7 7-7 7" />
                            </svg></span>
                    </span>
                    <span class="concern-overlay">Acne Marks</span>
                </span>
            </button>

            <button type="button" class="concern-item" aria-expanded="false" aria-controls="dermat-results" onclick="showDermatRoutine('dark-spots', this)">
                <span class="concern-card">
                    <span class="routine-concern-image" style="--concern-photo-zoom: 1.2;">
                        <span class="routine-concern-photo"><img src="./assets/img/Dark Spots.webp" srcset="./assets/img/Dark%20Spots-320w.webp 320w, ./assets/img/Dark%20Spots.webp 400w" sizes="320px" width="400" height="400" loading="lazy" decoding="async" alt=""></span>
                        <span class="routine-concern-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 5 7 7-7 7" />
                            </svg></span>
                    </span>
                    <span class="concern-overlay">Dark Spots</span>
                </span>
            </button>

            <button type="button" class="concern-item" aria-expanded="false" aria-controls="dermat-results" onclick="showDermatRoutine('anti-ageing', this)">
                <span class="concern-card">
                    <span class="routine-concern-image">
                        <span class="routine-concern-photo"><img src="./assets/img/Anti-Aging.webp" srcset="./assets/img/Anti-Aging-320w.webp 320w, ./assets/img/Anti-Aging.webp 400w" sizes="320px" width="400" height="400" loading="lazy" decoding="async" alt=""></span>
                        <span class="routine-concern-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 5 7 7-7 7" />
                            </svg></span>
                    </span>
                    <span class="concern-overlay">Anti-Aging</span>
                </span>
            </button>

            <button type="button" class="concern-item" aria-expanded="false" aria-controls="dermat-results" onclick="showDermatRoutine('dehydration', this)">
                <span class="concern-card">
                    <span class="routine-concern-image" style="--concern-photo-zoom: 1.2;">
                        <span class="routine-concern-photo"><img src="./assets/img/Dehydration.webp" srcset="./assets/img/Dehydration-320w.webp 320w, ./assets/img/Dehydration.webp 400w" sizes="320px" width="400" height="400" loading="lazy" decoding="async" alt=""></span>
                        <span class="routine-concern-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 5 7 7-7 7" />
                            </svg></span>
                    </span>
                    <span class="concern-overlay">Dehydration</span>
                </span>
            </button>

        </div>

        <div id="dermat-results" class="mt-4" style="display:none;">
            <div id="routine-content" class="mx-auto" style="max-width: 1100px;"></div>
        </div>
    </div>
</div>








<?php
// Read the last successful catalog responses without waiting for EverShop during page rendering.
$homeConcernProducts = [];
foreach (['all', 'acne', 'anti-ageing', 'dehydration', 'grey-hair', 'thin-hair', 'hair-fall'] as $homeConcernCategory) {
    $cacheFile = __DIR__ . '/cache/category-products-' . NIVIS_CATEGORY_CACHE_VERSION . '-' . $homeConcernCategory . '.json';
    $cached = is_file($cacheFile) ? @file_get_contents($cacheFile) : false;
    $products = $cached !== false ? (json_decode($cached, true)['products'] ?? null) : null;
    if (is_array($products)) {
        $homeConcernProducts[$homeConcernCategory] = $products;
    }
}
?>
<script type="application/json" id="homeConcernProducts"><?= json_encode((object) $homeConcernProducts, JSON_HEX_TAG | JSON_INVALID_UTF8_SUBSTITUTE) ?></script>
<script>
    const homeConcernProducts = new Map(Object.entries(JSON.parse(document.getElementById('homeConcernProducts').textContent)));
    const homeConcernRequests = new Map();
    const homeConcernRefreshTimes = new Map();
    let initialHomeConcernCatalog = window.nivisHomeCatalogRequest;

    async function loadHomeConcernProducts(category) {
        if (homeConcernRefreshTimes.get(category) > Date.now()) {
            return homeConcernProducts.get(category);
        }

        if (!homeConcernRequests.has(category)) {
            const initialRequest = category === 'all' ? initialHomeConcernCatalog : null;
            if (initialRequest) initialHomeConcernCatalog = null;

            const request = (initialRequest || requestHomeCatalog(category))
                .then(result => {
                    if (!result) throw new Error('Product request failed');
                    const { products } = result;
                    homeConcernProducts.set(category, products);
                    homeConcernRefreshTimes.set(category, Date.now() + <?= NIVIS_CATALOG_CACHE_TTL * 1000 ?>);
                    return products;
                })
                .finally(() => {
                    homeConcernRequests.delete(category);
                });
            homeConcernRequests.set(category, request);
        }

        const request = homeConcernRequests.get(category);
        if (homeConcernProducts.has(category)) {
            request.catch(() => {});
            return homeConcernProducts.get(category);
        }
        return request;
    }

    <?php readfile(__DIR__ . '/assets/js/home-skin-routine.js'); ?>

    let dermatCurrentType = '';
    let dermatRoutine = null;
    let dermatRequestId = 0;

    function escapeDermatHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function(char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            } [char];
        });
    }

    function dermatProductKey(product) {
        return String(product.sku || product.id || product.urlKey || product.url_key || product.name || 'product')
            .trim()
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-|-$/g, '');
    }

    function dermatProductImage(product) {
        return (product.images && product.images.length > 0) ?
            product.images[0] :
            (product.imageUrl || product.primaryImage || './assets/img/product.webp');
    }

    function dermatPriceNumber(product) {
        return window.NivisPricing.amount(product.price) || window.NivisPricing.amount(product.priceNumber);
    }

    function dermatCartAttrs(product) {
        const imageUrl = dermatProductImage(product);
        const priceNumber = dermatPriceNumber(product);

        return `
            data-product-id="${escapeDermatHtml(dermatProductKey(product))}"
            data-sku="${escapeDermatHtml(product.sku || product.productCode || product.id || '')}"
            data-product-name="${escapeDermatHtml(product.name || 'Product')}"
            data-product-price="${escapeDermatHtml(priceNumber)}"
            data-product-image="${escapeDermatHtml(imageUrl)}"
            data-price="${escapeDermatHtml(priceNumber)}"
        `;
    }

    function dermatProductCard(product, index) {
        const fallbackImage = './assets/img/product.webp';
        const imageUrl = dermatProductImage(product);
        const name = product.name || 'Product';
        const price = dermatPriceNumber(product);
        const productKey = product.urlKey || product.url_key || product.sku || product.id || product.name || '';
        const detailLink = `product-detail.php?product=${encodeURIComponent(productKey)}`;

        return `
            <div class="product-card dermat-choice-card" ${dermatCartAttrs(product)} data-dermat-select="${index}">
                <div class="dermat-choice-inner">
                    <div class="product-img-wrap">
                        <img class="img-primary" src="${escapeDermatHtml(imageUrl)}" alt="${escapeDermatHtml(name)}" loading="lazy" onerror="this.onerror=null;this.src='${fallbackImage}';">
                    </div>
                    <div class="product-info">
                        <div class="product-name">${escapeDermatHtml(name)}</div>
                        <div class="dermat-choice-footer">
                            <span class="product-price">${window.NivisPricing.html(price)}</span>
                            <button class="dermat-select-pill" type="button" aria-label="Select ${escapeDermatHtml(name)}" aria-expanded="false" aria-controls="dermatRoutineDetails">Select</button>
                        </div>
                    </div>
                </div>
                <a class="dermat-product-details-link dermat-select-pill" href="${escapeDermatHtml(detailLink)}" aria-label="View details for ${escapeDermatHtml(name)}">View details</a>
            </div>
        `;
    }

    function dermatRoutineItem({ product, label }, index, selectedProduct) {
        const name = escapeDermatHtml(product.name || 'Product');
        const imageUrl = dermatProductImage(product);

        return `
            <div class="dermat-routine-step" ${dermatCartAttrs(product)}>
                <input class="dermat-routine-check" type="checkbox" data-routine-toggle="${index}" aria-label="Include ${name}" checked>
                <img src="${escapeDermatHtml(imageUrl)}" alt="${name}" loading="lazy" onerror="this.onerror=null;this.src='./assets/img/product.webp';">
                <div class="dermat-routine-step-copy">
                    <div class="dermat-routine-step-label">Step ${index + 1} &middot; ${escapeDermatHtml(label)}${product === selectedProduct ? ' &middot; Your pick' : ''}</div>
                    <div class="dermat-routine-step-name">${name}</div>
                    <div class="dermat-routine-step-price">${window.NivisPricing.html(dermatPriceNumber(product))}</div>
                </div>
                <button class="dermat-direct-cart" type="button" aria-label="Add ${name} to cart">ADD</button>
            </div>
        `;
    }

    function dermatAddCardToCart(...cards) {
        if (!cards.length || !window.NivisCart) return;
        for (const card of cards) {
            const product = window.NivisCart.fromCard(card);
            if (product) window.NivisCart.add(product, 1);
        }

        const drawer = document.getElementById('cartDrawer');
        if (drawer && window.bootstrap) {
            bootstrap.Offcanvas.getOrCreateInstance(drawer).show();
        }
    }

    function dermatSelectedSteps() {
        return Array.from(document.querySelectorAll('#dermatRoutineDetails [data-routine-toggle]:checked'),
            checkbox => checkbox.closest('.dermat-routine-step'));
    }

    function dermatUpdateRoutineSummary() {
        const { format, referencePrice } = window.NivisPricing;
        const selected = dermatSelectedSteps();
        const prices = selected.map(card => Number(card.dataset.price));
        const total = prices.reduce((sum, price) => sum + Math.round(price * 100), 0) / 100;
        const oldTotal = prices.reduce((sum, price) => sum + Math.round(referencePrice(price) * 100), 0) / 100;
        const count = selected.length;

        document.getElementById('dermatRoutineCount').textContent = `${count} item${count === 1 ? '' : 's'} selected`;
        document.getElementById('dermatRoutineOld').textContent = count ? format(oldTotal) : '';
        document.getElementById('dermatRoutineTotal').textContent = format(total);
        document.getElementById('dermatRoutineSave').textContent = count ? `You save ${format(oldTotal - total)}` : '';
        const button = document.querySelector('#dermatRoutineDetails .dermat-complete-cart');
        button.disabled = !count;
        button.textContent = count === dermatRoutine.steps.length ? 'ADD COMPLETE ROUTINE' : 'ADD SELECTED TO CART';
    }

    function toggleDermatRoutine(selectionCard) {
        const details = document.getElementById('dermatRoutineDetails');
        const selectedProduct = dermatRoutine?.choices[selectionCard.dataset.dermatSelect];
        if (!details || !selectedProduct) return;

        const shouldClose = selectionCard.classList.contains('active');
        document.querySelectorAll('#routine-content [data-dermat-select]').forEach(card => {
            const active = !shouldClose && card === selectionCard;
            card.classList.toggle('active', active);
            const select = card.querySelector('button.dermat-select-pill');
            select.setAttribute('aria-expanded', String(active));
            select.setAttribute('aria-label', `${active ? 'Close routine for' : 'Select'} ${card.dataset.productName}`);
            select.textContent = active ? 'Close' : 'Select';
        });

        details.hidden = shouldClose;
        if (shouldClose) {
            details.replaceChildren();
            selectionCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            return;
        }

        details.innerHTML = `
            <div class="dermat-routine-card">
                <div class="dermat-routine-head">
                    <div class="dermat-brand-mark">NIVIS<br>LABS</div>
                    <div>
                        <div class="dermat-routine-doctor">Nivis Labs International</div>
                        <div class="dermat-routine-tag">ROUTINE FOR ${escapeDermatHtml(dermatRoutine.title.toUpperCase())}</div>
                    </div>
                </div>
                <div class="dermat-routine-body">
                    ${dermatRoutine.steps.map((item, index) => dermatRoutineItem(item, index, selectedProduct)).join('')}
                </div>
                <div class="dermat-routine-summary" aria-live="polite">
                    <span id="dermatRoutineCount"></span>
                    <span class="dermat-routine-old" id="dermatRoutineOld"></span>
                    <strong id="dermatRoutineTotal"></strong>
                </div>
                <div class="dermat-routine-saving" id="dermatRoutineSave"></div>
                <button class="dermat-complete-cart" type="button"></button>
                <div class="dermat-routine-individual">or add products individually</div>
            </div>
        `;

        dermatUpdateRoutineSummary();
        details.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    async function loadDermatProducts(type) {
        const requestId = ++dermatRequestId;
        const contentArea = document.getElementById('routine-content');
        if (!contentArea) return;
        dermatRoutine = null;
        contentArea.innerHTML = `
            <div class="text-center py-4" role="status">
                <div class="spinner-border text-dark"></div>
                <p class="mt-2 mb-0">Loading products...</p>
            </div>
        `;

        // Reuse the homepage catalogue. Only request separate categories if a pick is missing.
        const category = {
            pigmentation: 'anti-ageing', // Nivis Glow Face Serum
            'acne-marks': 'acne',
            'dark-spots': 'sunscreen'
        }[type] || type;
        const products = await loadHomeConcernProducts('all').catch(() => []);
        if (requestId !== dermatRequestId) return;

        let routine = buildHomeSkinRoutine(type, products, homeConcernProducts.get(category));
        if (routine.choices.length < 2) {
            // EverShop assigns both the bright face wash and Korean night cream to Brightening.
            const [assigned, brightening] = await Promise.all([
                loadHomeConcernProducts(category).catch(() => []),
                type === 'acne' || type === 'dehydration' ? [] : loadHomeConcernProducts('brightening').catch(() => [])
            ]);
            if (requestId !== dermatRequestId) return;
            routine = buildHomeSkinRoutine(type, [...products, ...brightening], assigned);
        }
        dermatRoutine = routine;
        if (!dermatRoutine.choices.length) {
            contentArea.innerHTML = '<p class="text-center" role="status">No products available for this concern right now.</p>';
            return;
        }

        contentArea.innerHTML = `
            <div class="dermat-products-grid dermat-choice-grid text-start">
                ${dermatRoutine.choices.map((product, index) => dermatProductCard(product, index)).join('')}
            </div>
            <div id="dermatRoutineDetails" hidden></div>
        `;
        contentArea.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function showDermatRoutine(type, element) {
        const results = document.getElementById('dermat-results');
        const shouldClose = dermatCurrentType === type;
        document.querySelectorAll('#dermatConcernRow .concern-item').forEach(item => {
            const active = !shouldClose && item === element;
            item.setAttribute('aria-expanded', String(active));
            item.querySelector('.concern-card').classList.toggle('active-dermat', active);
        });

        results.style.display = shouldClose ? 'none' : '';
        dermatCurrentType = shouldClose ? '' : type;
        if (shouldClose) {
            ++dermatRequestId;
            dermatRoutine = null;
            document.getElementById('routine-content').innerHTML = '';
            return;
        }
        loadDermatProducts(type);
    }

    document.addEventListener('DOMContentLoaded', function() {
        const content = document.getElementById('routine-content');
        content.addEventListener('change', function(event) {
            const checkbox = event.target.closest('[data-routine-toggle]');
            if (!checkbox) return;
            checkbox.closest('.dermat-routine-step').classList.toggle('inactive', !checkbox.checked);
            dermatUpdateRoutineSummary();
        });

        content.addEventListener('click', function(event) {
            if (event.target.closest('a')) return;
            const selectionCard = event.target.closest('[data-dermat-select]');
            if (selectionCard) {
                toggleDermatRoutine(selectionCard);
            } else if (event.target.closest('.dermat-direct-cart')) {
                dermatAddCardToCart(event.target.closest('.dermat-routine-step'));
            } else if (event.target.closest('.dermat-complete-cart')) {
                dermatAddCardToCart(...dermatSelectedSteps());
            }
        });
        initDermatMobileSlider();
    });

    function initDermatMobileSlider() {
        const row = document.getElementById('dermatConcernRow');
        if (!row) return;

        let timer = null;

        function start() {
            if (timer || !window.matchMedia('(max-width: 576px)').matches) return;
            timer = setInterval(function() {
                const item = row.querySelector('.concern-item');
                if (!item) return;

                if (dermatCurrentType || row.contains(document.activeElement)) return;
                const maxLeft = row.scrollWidth - row.clientWidth;
                row.scrollTo({
                    left: row.scrollLeft >= maxLeft - 4 ? 0 : row.scrollLeft + item.offsetWidth + 12,
                    behavior: 'smooth'
                });
            }, 2600);
        }

        function stop() {
            clearInterval(timer);
            timer = null;
        }

        row.addEventListener('mouseenter', stop);
        row.addEventListener('mouseleave', start);
        row.addEventListener('touchstart', stop, {
            passive: true
        });
        row.addEventListener('touchend', start, {
            passive: true
        });
        window.addEventListener('resize', function() {
            stop();
            start();
        });

        start();
    }
</script>






<section class="my-5 ">
    <style>
        #hairConcernRow {
            justify-content: center !important;
        }

        #hairConcernRow .concern-item {
            flex: 0 0 140px;
        }

        #hairConcernRow .concern-card img {
            width: calc(100% - 3px);
            margin-inline: auto;
        }

        #hairConcernRow .hair-concern-image {
            display: contents;
        }

        #hairConcernRow .hair-concern-arrow {
            display: none;
        }

        #hair-routine-content {
            width: 100%;
        }

        #hair-routine-content .dermat-products-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            align-items: stretch;
        }

        #hair-routine-content .hair-result-card {
            position: relative;
            display: flex;
            flex-direction: column;
            height: 100%;
            min-height: 340px;
            padding: 0;
            border: 1px solid rgba(210, 175, 112, .8);
            border-radius: 22px;
            background: linear-gradient(180deg, rgba(2, 28, 47, .96), rgba(7, 37, 56, .96));
            color: #fff;
            box-shadow: 0 14px 28px rgba(0, 8, 18, .24);
            text-align: left;
            text-decoration: none;
            overflow: hidden;
        }

        #hair-routine-content .hair-result-card .hair-result-number {
            position: absolute;
            top: 12px;
            left: 12px;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: rgba(237, 197, 142, .96);
            color: #0a2b4a;
            font-size: .9rem;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(237, 197, 142, .3);
        }

        #hair-routine-content .hair-result-card--coming-soon {
            justify-content: center;
            align-items: center;
            text-align: center;
            border-style: dashed;
            background: rgba(4, 27, 43, .7);
        }

        #hair-routine-content .hair-result-card--coming-soon .hair-result-number {
            display: none;
        }

        #hair-routine-content a.hair-result-card:hover {
            border-color: rgba(237, 197, 142, .72);
            transform: translateY(-2px);
            color: #fff;
        }

        #hair-routine-content .hair-result-card img {
            display: block;
            width: 100%;
            height: 170px;
            object-fit: contain;
            object-position: center;
            border: 1px solid rgba(162, 215, 239, .16);
            border-radius: 12px;
            background: #082f49;
        }

        @media (max-width: 767px) {
            #hair-routine-content .dermat-products-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 480px) {
            #hair-routine-content .dermat-products-grid {
                grid-template-columns: 1fr;
            }
        }

        #hair-routine-content .hair-result-card--coming-soon img {
            width: 78%;
            height: 120px;
            object-fit: contain;
            background: transparent;
            margin-top: 0;
        }

        #hair-routine-content .hair-result-card__body {
            display: flex;
            flex-direction: column;
            flex: 1;
            padding: 18px 18px 14px;
        }

        #hair-routine-content .hair-result-card h3 {
            margin: 0 0 10px;
            color: #fff;
            font-size: 1.1rem;
            line-height: 1.4;
            min-height: 52px;
        }

        #hair-routine-content .hair-result-card .hair-result-sub {
            margin: 0 0 10px;
            color: #f2d4a5;
            font-size: .9rem;
            font-weight: 600;
            line-height: 1.4;
        }

        #hair-routine-content .hair-result-card .hair-result-meta {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 12px;
            color: #f1c76d;
            font-size: .9rem;
            font-weight: 700;
        }

        #hair-routine-content .hair-result-card .hair-result-price {
            margin-top: auto;
            margin-bottom: 12px;
            color: #f0ce8a;
            font-size: 1.12rem;
            font-weight: 800;
        }

        #hair-routine-content .hair-result-card .hair-result-btn {
            display: block;
            width: 100%;
            padding: 14px 16px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(180deg, #e4c189, #d4a85f);
            color: #04263c;
            font-weight: 800;
            letter-spacing: .04em;
            text-transform: uppercase;
            cursor: pointer;
            margin-top: auto;
        }

        #hair-routine-content .hair-result-card--coming-soon h3 {
            margin-top: 14px;
        }

        #hair-routine-content .hair-result-card--coming-soon p {
            margin: 0;
        }

        @media (max-width: 576px) {
            #hairConcernRow {
                justify-content: flex-start !important;
                gap: 8px;
                padding-bottom: 0 !important;
            }

            #hairConcernRow .concern-item {
                flex: 0 0 calc((100% - 8px) / 2);
                min-width: 0;
            }

            #hairConcernRow .concern-card img {
                height: 145px;
            }
        }

        @media (max-width: 767px) {
            #hairConcernRow .concern-card {
                overflow: visible;
                border: 0;
                border-radius: 0;
                background: transparent;
                box-shadow: none;
            }

            #hairConcernRow .hair-concern-image {
                position: relative;
                display: block;
                width: min(100%, 119px);
                margin-inline: auto;
                aspect-ratio: 1;
            }

            #hairConcernRow .concern-card .hair-concern-image img {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
                border: 5px solid var(--nivis-gold, #edc58e);
                border-radius: 50%;
                filter: none;
                transform: none;
                transition: border-color .3s;
            }

            #hairConcernRow .hair-concern-arrow {
                position: absolute;
                bottom: 0;
                left: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                width: 22%;
                min-width: 34px;
                max-width: 58px;
                aspect-ratio: 1;
                border: 2px solid #eeeeee;
                border-radius: 50%;
                background: #ffffff;
                color: #b02a37;
                box-shadow: 0 3px 8px rgba(0, 0, 0, .08);
                transform: translateX(-50%);
                pointer-events: none;
            }

            #hairConcernRow .hair-concern-arrow svg {
                width: 35%;
                height: 35%;
            }

            #hairConcernRow .concern-overlay {
                position: static;
                padding: 14px 8px 0;
                background: none;
                text-shadow: none;
            }

            #hairConcernRow .concern-card.active-dermat .hair-concern-image img {
                border-color: var(--nivis-gold, #b02a37);
            }
        }
    </style>
    <div class="container ">
        <div class="img_section text-center text-center">
            <h2 class="fw-bold mb-4 concern-section-title" style="letter-spacing: 1px">Hair Concern</h2>


            <div class="d-flex flex-wrap justify-content-center overflow-auto pb-3 no-scrollbar dermat-concern-row" id="hairConcernRow">

                <!-- <div class="concern-item" onclick="showDermatRoutine('acne', this, 1)">
                    <div class="concern-card">
                        <img src="./assets/img/Acne.webp" loading="lazy" decoding="async" alt="Nivis Labs Acne">
                        <div class="concern-overlay">Acne</div>
                    </div>
                </div> -->

                <div class="concern-item" onclick="showHairConcern('grey-hair', this)">
                    <div class="concern-card">
                        <div class="hair-concern-image">
                            <img src="./assets/img/grey-hair.webp" srcset="./assets/img/grey-hair-320w.webp 320w, ./assets/img/grey-hair.webp 576w" sizes="180px" width="576" height="576" loading="lazy" decoding="async" alt="Grey hair care">
                            <span class="hair-concern-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m9 5 7 7-7 7" />
                                </svg></span>
                        </div>
                        <div class="concern-overlay">Grey Hair</div>
                    </div>
                </div>

                <div class="concern-item" onclick="showHairConcern('thin-hair', this)">
                    <div class="concern-card">
                        <div class="hair-concern-image">
                            <img src="./assets/img/thin-hair.webp" srcset="./assets/img/thin-hair-320w.webp 320w, ./assets/img/thin-hair.webp 900w" sizes="180px" width="900" height="900" loading="lazy" decoding="async" alt="Thin hair care">
                            <span class="hair-concern-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m9 5 7 7-7 7" />
                                </svg></span>
                        </div>
                        <div class="concern-overlay">Thin Hair</div>
                    </div>
                </div>

                <div class="concern-item" onclick="showHairConcern('hair-fall', this)">
                    <div class="concern-card">
                        <div class="hair-concern-image">
                            <img src="./assets/img/hair_fall.webp" srcset="./assets/img/hair_fall-320w.webp 320w, ./assets/img/hair_fall.webp 500w" sizes="180px" width="500" height="500" loading="lazy" decoding="async" alt="Hair fall care">
                            <span class="hair-concern-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m9 5 7 7-7 7" />
                                </svg></span>
                        </div>
                        <div class="concern-overlay">Hair Fall</div>
                    </div>
                </div>

                <div class="concern-item" onclick="showHairConcern('dandruff', this)">
                    <div class="concern-card">
                        <div class="hair-concern-image">
                            <img src="./assets/img/dandruff.webp" srcset="./assets/img/dandruff-320w.webp 320w, ./assets/img/dandruff.webp 500w" sizes="180px" width="500" height="500" loading="lazy" decoding="async" alt="Dandruff care">
                            <span class="hair-concern-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m9 5 7 7-7 7" />
                                </svg></span>
                        </div>
                        <div class="concern-overlay">Dandruff </div>
                    </div>
                </div>

                <!-- <div class="concern-item" onclick="showDermatRoutine('dehydration', this, 6)">
                    <div class="concern-card">
                        <img src="./assets/img/Dehydration.webp" loading="lazy" decoding="async" alt="Nivis Labs Dehydration">
                        <div class="concern-overlay">Dehydration</div>
                    </div>
                </div> -->

            </div>


            <div id="hair-results" class="mt-4" style="display:none;">
                <!-- <p class="text-muted small mb-3" id="dermatResultHint">Choose a product to build your routine:</p> -->


                <div id="hair-routine-content" class="mx-auto" style="max-width: 1100px;"></div>
            </div>
        </div>
    </div>
</section>

<script>
    let hairConcernRequestId = 0;
    let activeHairConcern = '';

    function escapeHairHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        } [character]));
    }

    function hairConcernImage(category) {
        const imageMap = {
            'grey-hair': './assets/img/grey-hair.webp',
            'thin-hair': './assets/img/thin-hair.webp',
            'hair-fall': './assets/img/hair_fall.webp',
            'dandruff': './assets/img/dandruff.webp'
        };
        return imageMap[category] || './assets/img/hair_fall.webp';
    }

    function hairConcernComingSoonCard(category) {
        const titleMap = {
            'grey-hair': 'Grey Hair',
            'thin-hair': 'Thin Hair',
            'hair-fall': 'Hair Fall',
            'dandruff': 'Dandruff'
        };
        const title = titleMap[category] || 'Hair Care';
        const image = hairConcernImage(category);

        return `
        <div class="hair-result-card hair-result-card--coming-soon" role="status" aria-live="polite">
            <img src="${escapeHairHtml(image)}" alt="${escapeHairHtml(title)}" loading="lazy" onerror="this.onerror=null;this.src='./assets/img/product.webp';">
            <h3>${escapeHairHtml(title)}</h3>
            <p>New products coming soon</p>
        </div>`;
    }

    async function showHairConcern(category, element) {
        const results = document.getElementById('hair-results');
        const content = document.getElementById('hair-routine-content');
        if (!results || !content) return;
        const shouldClose = activeHairConcern === category && results.style.display !== 'none';
        const requestId = ++hairConcernRequestId;
        document.querySelectorAll('#hairConcernRow .concern-card').forEach(card => card.classList.remove('active-dermat'));

        if (shouldClose) {
            activeHairConcern = '';
            results.style.display = 'none';
            content.innerHTML = '';
            return;
        }

        activeHairConcern = category;
        element?.querySelector('.concern-card')?.classList.add('active-dermat');
        results.style.display = '';

        if (category === 'dandruff') {
            content.innerHTML = `<div class="dermat-products-grid text-start">${hairConcernComingSoonCard(category)}</div>`;
            results.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });
            return;
        }

        content.innerHTML = homeConcernProducts.has(category) ? '' : '<div class="text-center py-4"><div class="spinner-border text-dark"></div><p>Loading products...</p></div>';
        try {
            const products = await loadHomeConcernProducts(category);
            if (requestId !== hairConcernRequestId) return;

            const productCards = products.map((product, index) => {
                const key = product.urlKey || product.url_key || product.sku || product.id || product.name || '';
                const image = product.imageUrl || './assets/img/product.webp';
                const link = `product-detail.php?product=${encodeURIComponent(key)}`;
                const price = product.price || '';
                const priceNumber = Number(String(product.priceNumber || price).replace(/,/g, '').replace(/[^0-9.]/g, '')) || 0;
                const name = product.name || 'Hair care product';
                return `
                <div class="hair-result-card"
                    data-product-id="${escapeHairHtml(key)}"
                    data-product-name="${escapeHairHtml(name)}"
                    data-product-price="${escapeHairHtml(priceNumber)}"
                    data-product-image="${escapeHairHtml(image)}"
                    data-price="${escapeHairHtml(priceNumber)}">
                    <span class="hair-result-number">${index + 1}</span>
                    <a href="${escapeHairHtml(link)}" aria-label="${escapeHairHtml(name)}">
                        <img src="${escapeHairHtml(image)}" alt="${escapeHairHtml(name)}" loading="lazy" onerror="this.onerror=null;this.src='./assets/img/product.webp';">
                    </a>
                    <div class="hair-result-card__body">
                        <h3>${escapeHairHtml(name)}</h3>
                        <div class="hair-result-price">${window.NivisPricing.html(priceNumber)}</div>
                        <button type="button" class="hair-result-btn">Add to cart</button>
                    </div>
                </div>`;
            }).join('');

            content.innerHTML = `<div class="dermat-products-grid text-start">${productCards}${hairConcernComingSoonCard(category)}</div>`;
        } catch (error) {
            if (requestId !== hairConcernRequestId) return;
            content.innerHTML = '<p class="text-center">Unable to load products right now.</p>';
        }
        results.scrollIntoView({
            behavior: 'smooth',
            block: 'nearest'
        });
    }
</script>








<!-- <section class="py-5 px-3 " style="background-color:#0a2b4a;">
    <div class="container px-lg-5">
        <h2 class="fw-bold mb-4 px-3 text-center text-white">SHOP OUR SPOTLIGHTS</h2>
        <div class="product-carousel" id="spotlightProductCarousel">
            <div class="spotlight-loading text-center py-4 w-100">
                <div class="spinner-border text-dark" role="status"></div>
                <p class="mt-2 mb-0">Loading products...</p>
            </div>
        </div>
    </div>
</section> -->


<!-- =========================================================
     NIVIS INDEX THIRD SECTION
     SHOP OUR SPOTLIGHTS
========================================================= -->

<style>
    .nivis_index_third_section #spotlightProductCarousel .spotlight-image-slider .spotlight-slides {
        position: absolute;
        inset: 0;
        display: flex;
        will-change: transform;
    }

    .nivis_index_third_section #spotlightProductCarousel .spotlight-image-slider .spotlight-slides img.spotlight-slide {
        position: relative;
        inset: auto;
        flex: 0 0 100%;
        width: 100%;
        height: 100%;
        opacity: 1 !important;
        object-fit: contain;
    }

    .nivis_index_third_section #spotlightProductCarousel .spotlight-slide-dots {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 8px;
        display: flex;
        justify-content: center;
        gap: 5px;
        pointer-events: none;
    }

    .nivis_index_third_section #spotlightProductCarousel .spotlight-slide-dots span {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: rgba(8, 47, 73, .25);
        transition: background .3s ease, width .3s ease;
    }

    .nivis_index_third_section #spotlightProductCarousel .spotlight-slide-dots span.is-active {
        width: 14px;
        border-radius: 3px;
        background: #082f49;
    }
</style>

<section class="nivis_index_third_section">

    <!-- LEFT DECORATIVE TEXT -->
    <!-- <div class="nivis_index_third_section__left_text">

        <strong>NIVIS LABS</strong>

        <span>TRUSTED</span>
        <span>SKINCARE</span>
        <span>FOR BRIGHTER</span>
        <span>TOMORROWS</span>

        <i></i>

    </div> -->


    <!-- RIGHT DECORATIVE TEXT -->
    <div class="nivis_index_third_section__right_text">

        <span>SCIENCE</span>
        <span>FOR A BRIGHTER</span>
        <span>YOU</span>

        <i></i>

    </div>


    <div class="container nivis_index_third_section__container">

        <!-- TOP HEADING -->
        <div class="nivis_index_third_section__heading_wrap">

            <div class="nivis_index_third_section__heading_line">
                <span></span>

                <h2>
                    SHOP OUR SPOTLIGHTS
                </h2>

                <span></span>
            </div>


            <p class="nivis_index_third_section__subtitle">
                SKINCARE THAT CARES A LITTLE DEEPER
            </p>

        </div>



        <div
            class="product-carousel nivis_index_third_section__carousel"
            id="spotlightProductCarousel">


            <div class="spotlight-loading text-center py-4 w-100">

                <div
                    class="spinner-border"
                    role="status">
                </div>

                <p class="mt-2 mb-0">
                    Loading products...
                </p>

            </div>

        </div>

    </div>

</section>

<!-- formulated sesction   -->
<!-- explore  section stylings  -->






















<!-- <hr> -->













<!-- skinthesis section  -->
<!-- SECTION 1: STRAIGHT UP (FORMER SKINTHESIS) -->




<?php include __DIR__ . '/skin_assessment.php'; ?>







<!-- SECTION 2: ICONS -->











<!-- =========================================================
     NIVIS INDEX FIFTH SECTION
     EXPLORE OUR CATEGORIES
========================================================= -->





<!-- =========================================================
     NIVIS INDEX SIXTH SECTION
     FREQUENTLY ASKED QUESTIONS
========================================================= -->










<script src="./assets/js/home-carousels.min.js?v=<?= filemtime(__DIR__ . '/assets/js/home-carousels.min.js') ?>" defer></script>




<!-- Preserve Bootstrap's homepage cascade order using the stylesheet already loaded in the head. -->
<link rel="stylesheet" href="./assets/vendor/bootstrap-5.3.3.min.css?v=5.3.3-2">
<section class="trust-features-section">
    <div class="container">
        <div class="row g-4 justify-content-center">

            <!-- Item 1 -->
            <div class="col-6 col-md-3">
                <div class="trust-feature-item">
                    <div class="trust-icon-box">
                        <!-- <span class="fda-text">FDA</span> -->
                         <img loading="lazy" decoding="async" src="./assets/img/fdx.png" alt="fdx" class="img-fluid">
                    </div>
                    <p class="trust-feature-title">Indian FDA Approved</p>
                </div>
            </div>

            <!-- Item 2 -->
            <div class="col-6 col-md-3">
                <div class="trust-feature-item">
                    <div class="trust-icon-box">
                        <!-- <svg viewBox="0 0 80 80" aria-hidden="true">
                            <circle cx="31" cy="26" r="12"></circle>
                            <circle cx="47" cy="45" r="15"></circle>
                            <circle cx="58" cy="22" r="7"></circle>
                            <circle cx="17" cy="52" r="6"></circle>
                            <line x1="22" y1="47" x2="27" y2="36"></line>
                            <line x1="39" y1="32" x2="43" y2="35"></line>
                            <line x1="48" y1="29" x2="53" y2="25"></line>
                        </svg> -->

                            <img loading="lazy" decoding="async" src="./assets/img/dermatologically-tested.png" alt="fdx" class="img-fluid">
                    </div>
                    <p class="trust-feature-title">Dermatologically Tested</p>
                </div>
            </div>

            <!-- Item 3 -->
            <div class="col-6 col-md-3">
                <div class="trust-feature-item">
                    <div class="trust-icon-box">
                        <!-- <svg viewBox="0 0 80 80" aria-hidden="true">
                            <path d="M33 11h18"></path>
                            <path d="M37 11v23l-16 28c-2 4 1 8 5 8h32c4 0 7-4 5-8L47 34V11"></path>
                            <path d="M31 50h23"></path>
                            <circle cx="38" cy="57" r="2"></circle>
                            <circle cx="48" cy="62" r="2"></circle>
                            <line x1="9" y1="57" x2="69" y2="31"></line>
                        </svg> -->
                            <img loading="lazy" decoding="async" src="./assets/img/no-toxic-chemicals.png" alt="fdx" class="img-fluid">
                    </div>
                    <p class="trust-feature-title">No Toxic Chemicals</p>
                </div>
            </div>

            <!-- Item 4 -->
            <div class="col-6 col-md-3">
                <div class="trust-feature-item">
                    <div class="trust-icon-box">
                        <!-- <svg viewBox="0 0 80 80" aria-hidden="true">
                            <path d="M34 16h13v7l5 5v31c0 5-4 8-8 8H34c-5 0-8-3-8-8V28l5-5v-7h3"></path>
                            <path d="M35 44c4-6 10-5 11 0 1 5-4 8-8 11-3-3-7-6-7-10 0-3 2-5 4-5"></path>
                            <path d="M18 25c7-9 16-14 27-14 10 0 19 4 25 12"></path>
                            <polyline points="65,15 70,23 61,24"></polyline>
                            <path d="M62 61c-7 7-15 10-24 10-11 0-20-5-26-13"></path>
                            <polyline points="17,66 12,58 21,56"></polyline>
                        </svg> -->
                            <img loading="lazy" decoding="async" src="./assets/img/plastic-positive.png" alt="fdx" class="img-fluid">
                    </div>
                    <p class="trust-feature-title">Plastic Positive</p>
                </div>
            </div>

        </div>
    </div>
</section>


<style>
    /* Keep the Google reviews block close to the footer. */
    .index-google-reviews {
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .index-google-reviews [class*="elfsight-app-"] {
        margin-bottom: 0 !important;
        padding-bottom: 0 !important;
    }

    .index-google-reviews + .nivis_footer_new_section {
        margin-top: 0;
        padding-top: 40px;
    }

    @media (max-width: 767px) {
        .index-google-reviews + .nivis_footer_new_section {
            padding-top: 24px;
        }
    }
</style>


<div class="container">

<!-- Elfsight Google Reviews -->
<div class="elfsight-app-8c17be01-a274-45f5-9624-9ee479de203a" data-elfsight-app-lazy data-home-reviews></div>
</div>


<?php include 'footer.php'; ?>
