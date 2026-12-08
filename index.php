<?php include 'navbar.php'; ?>
<style>
    html:has(#indexHero),
    body:has(#indexHero) {
        margin: 0 !important;
        padding-top: 0 !important;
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
                    <source media="(max-width: 640px)" srcset="./assets/img/1000.webp" width="1254" height="1254" data-alt="Nivis Labs Skin &amp; Hair Wellness for Every Climate">
                    <img class="index_img_section__product" src="./assets/img/2.webp" width="1600" height="500" alt="Nivis Labs Korean Moon Light Night Cream" fetchpriority="high">
                </picture>
            </a>
            <a class="index_img_section__slide" href="products.php" data-desktop-product="nlfc01" data-mobile-product="nivis-labs-korean-moon-light-night-cream">
                <picture>
                    <source media="(max-width: 640px)" data-srcset="./assets/img/mobile2_jpeg.webp" width="802" height="802" data-alt="Nivis Labs Korean Moon Light Night Cream">
                    <img class="index_img_section__product" data-src="./assets/img/6.webp" width="1600" height="500" alt="Nivis Labs Foot Cream">
                </picture>
            </a>
            <a class="index_img_section__slide" href="products.php">
                <picture>
                    <source media="(max-width: 640px)" data-srcset="./assets/img/mobile3_jpeg.webp" width="1003" height="1003">
                    <img class="index_img_section__product" data-src="./assets/img/7.webp" width="1600" height="500" alt="Nivis Labs Skincare, Simplified">
                </picture>
            </a>
            <a class="index_img_section__slide" href="products.php" data-mobile-product="nlfc01">
                <picture>
                    <source media="(max-width: 640px)" data-srcset="./assets/img/mobile4_jpeg.webp" width="1003" height="1003" data-alt="Nivis Labs Foot Cream">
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


<!-- <div class="container my-5 mb-5">

    <div class="skin-wrapper_index">


        <div class="skin-label_index">SKIN ASSESSMENT</div>


        <div class="skin-section_index">

            <div class="row align-items-center">


                <div class="col-md-7">
                    <p class="text-danger fw-semibold mb-1">
                        AI-POWERED SKIN ANALYSIS
                    </p>

                    <h2 class="skin-title_index">
                        GET CURATED HELP FOR YOUR SKIN
                    </h2>

                    <p class="text-muted">
                        Answer 3 quick questions — our AI dermat advisor will build a personalised routine just for
                        you.
                    </p>

                    <button class="skin-btn_index">
                        START MY SKIN ASSESSMENT →
                    </button>
                </div>


                <div class="col-md-5">

                    <div class="feature-box_index">
                        <div class="feature-icon_index">
                            <i class="fa fa-user"></i>
                        </div>
                        <div>
                            <strong>Know your skin</strong><br>
                            <small>Identify your skin type in seconds</small>
                        </div>
                    </div>

                    <div class="feature-box_index">
                        <div class="feature-icon_index">
                            <i class="fa fa-heartbeat"></i>
                        </div>
                        <div>
                            <strong>Target concerns</strong><br>
                            <small>Acne, pigmentation, aging & more</small>
                        </div>
                    </div>

                    <div class="feature-box_index">
                        <div class="feature-icon_index">
                            <i class="fa fa-image"></i>
                        </div>
                        <div>
                            <strong>Photo analysis</strong><br>
                            <small>AI analyses your skin for better results</small>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>



</div>  -->




<!-- <div class="container my-5">
    <div class="count_section text-center">
        <div class="sale-badge mb-3">SALE ENDS IN</div>
        <div class="d-flex justify-content-center align-items-center gap-2">
            <div class="timer-box">
                <div class="time-num" id="hrs">09</div>
                <div class="time-label">HRS</div>
            </div>
            <span class="fs-3 fw-bold">:</span>
            <div class="timer-box">
                <div class="time-num" id="min">19</div>
                <div class="time-label">MIN</div>
            </div>
            <span class="fs-3 fw-bold">:</span>
            <div class="timer-box border-danger">
                <div class="time-num red-text" id="sec">53</div>
                <div class="time-label">SEC</div>
            </div>
        </div>
        <div class="mt-3 small"><span class="dot"></span> <strong>2743</strong> people viewing right now</div>
        <div class="progress-container mx-auto">
            <div class="progress-bar-custom"></div>
        </div>
    </div>
</div> -->











<!-- <div class="container mb-5">
    <div class="img_section text-center">
        <h2 class="fw-bold mb-4">SHOP BY CONCERN</h2>
        <div class="row g-2 justify-content-center">

            <div class="col-lg-2-custom">
                <div class="concern-card"><img loading="lazy" decoding="async" src="./assets/img/logo.webp" alt="2">
                    <div class="concern-overlay">Acne </div>
                </div>
            </div>

            <div class="col-lg-2-custom">
                <div class="concern-card"><img loading="lazy" decoding="async" src="./assets/img/logo.webp" alt="1">
                    <div class="concern-overlay">Pigmentation </div>
                </div>
            </div>
            <div class="col-lg-2-custom">
                <div class="concern-card"><img loading="lazy" decoding="async" src="./assets/img/logo.webp" alt="3">
                    <div class="concern-overlay">Acne Marks </div>
                </div>
            </div>

            <div class="col-lg-2-custom">
                <div class="concern-card"><img loading="lazy" decoding="async" src="./assets/img/logo.webp" alt="1">
                    <div class="concern-overlay">Dark Spot </div>
                </div>
            </div>
            <div class="col-lg-2-custom">
                <div class="concern-card"><img loading="lazy" decoding="async" src="./assets/img/logo.webp" alt="1">
                    <div class="concern-overlay">Anti-Ageing </div>
                </div>
            </div>






            <div class="col-lg-2-custom">
                <div class="concern-card"><img loading="lazy" decoding="async" src="./assets/img/logo.webp" alt="4">
                    <div class="concern-overlay">Dehydration</div>
                </div>
            </div>
            <div class="col-lg-2-custom">
                <div class="concern-card"><img loading="lazy" decoding="async" src="./assets/img/logo.webp" alt="5">
                    <div class="concern-overlay">Eczema </div>
                </div>
            </div>

        </div>
    </div>
</div> -->


<style>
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

    #dermatConcernRow .routine-concern-arrow {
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
        border-color: var(--nivis-gold, #b02a37);
    }

    @media (max-width: 576px) {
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

        #dermatConcernRow .routine-concern-arrow {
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


            <div class="concern-item" onclick="showDermatRoutine('acne', this, 1)">
                <div class="concern-card">
                    <div class="routine-concern-image" style="--concern-photo-zoom: 2; --concern-photo-position: 75% center;">
                        <div class="routine-concern-photo"><img src="./assets/img/Acne.webp" loading="lazy" decoding="async" alt="Nivis Labs Acne"></div>
                        <span class="routine-concern-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 5 7 7-7 7" />
                            </svg></span>
                    </div>
                    <div class="concern-overlay">Acne</div>
                </div>
            </div>



            <div class="concern-item" onclick="showDermatRoutine('pigmentation', this, 2)">
                <div class="concern-card">
                    <div class="routine-concern-image" style="--concern-photo-zoom: 2; --concern-photo-origin: 65% 25%;">
                        <div class="routine-concern-photo"><img src="./assets/img/pigmentation.webp" loading="lazy" decoding="async" alt="Nivis Labs Pigmentation"></div>
                        <span class="routine-concern-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 5 7 7-7 7" />
                            </svg></span>
                    </div>
                    <div class="concern-overlay">Pigmentation</div>
                </div>
            </div>

            <div class="concern-item" onclick="showDermatRoutine('acne-marks', this, 3)">
                <div class="concern-card">
                    <div class="routine-concern-image" style="--concern-photo-zoom: 1.3;">
                        <div class="routine-concern-photo"><img src="./assets/img/Acne Marks.webp" loading="lazy" decoding="async" alt="Nivis Labs Acne Marks"></div>
                        <span class="routine-concern-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 5 7 7-7 7" />
                            </svg></span>
                    </div>
                    <div class="concern-overlay">Acne Marks</div>
                </div>
            </div>

            <div class="concern-item" onclick="showDermatRoutine('dark-spots', this, 4)">
                <div class="concern-card">
                    <div class="routine-concern-image" style="--concern-photo-zoom: 1.2;">
                        <div class="routine-concern-photo"><img src="./assets/img/Dark Spots.webp" loading="lazy" decoding="async" alt="Nivis Labs Dark Spots"></div>
                        <span class="routine-concern-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 5 7 7-7 7" />
                            </svg></span>
                    </div>
                    <div class="concern-overlay">Dark Spots</div>
                </div>
            </div>

            <div class="concern-item" onclick="showDermatRoutine('anti-ageing', this, 5)">
                <div class="concern-card">
                    <div class="routine-concern-image">
                        <div class="routine-concern-photo"><img src="./assets/img/Anti-Aging.webp" loading="lazy" decoding="async" alt="Nivis Labs Anti-Aging"></div>
                        <span class="routine-concern-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 5 7 7-7 7" />
                            </svg></span>
                    </div>
                    <div class="concern-overlay">Anti-Aging</div>
                </div>
            </div>

            <div class="concern-item" onclick="showDermatRoutine('dehydration', this, 6)">
                <div class="concern-card">
                    <div class="routine-concern-image" style="--concern-photo-zoom: 1.2;">
                        <div class="routine-concern-photo"><img src="./assets/img/Dehydration.webp" loading="lazy" decoding="async" alt="Nivis Labs Dehydration"></div>
                        <span class="routine-concern-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 5 7 7-7 7" />
                            </svg></span>
                    </div>
                    <div class="concern-overlay">Dehydration</div>
                </div>
            </div>

        </div>

        <div id="dermat-results" class="mt-4" style="display:none;">
            <!-- <p class="text-muted small mb-3" id="dermatResultHint">Choose a product to build your routine:</p> -->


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

    const dermatCategoryMap = {
        acne: 'acne',
        'anti-ageing': 'anti-ageing',
        dehydration: 'dehydration',
        'grey-hair': 'grey-hair',
        'thin-hair': 'thin-hair',
        'hair-fall': 'hair-fall',
        dandruff: 'dandruff',
        'sun-protection': 'sunscreen'
    };
    const dermatAssignedTopics = new Set(['acne', 'anti-ageing', 'dehydration']);
    const dermatBrightTopics = new Map([
        ['pigmentation', 'Pigmentation'],
        ['acne-marks', 'Acne Marks'],
        ['dark-spots', 'Dark Spots']
    ]);

    let dermatSelectedIndex = 1;
    let dermatCurrentType = '';
    let dermatVisibleProducts = [];
    let dermatAllProducts = [];
    let dermatCurrentRoutine = [];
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

    function dermatFallbackProducts(type) {
        const samples = {
            acne: [{
                    name: 'Acne Control Treatment',
                    urlKey: 'acne',
                    category: 'Acne',
                    concern: 'Acne',
                    type: 'Treatment',
                    priceNumber: 500,
                    price: 'Rs. 500',
                    imageUrl: './assets/img/Acne.webp'
                },
                {
                    name: 'Acne Marks Care',
                    urlKey: 'acnemarks',
                    category: 'Acne',
                    concern: 'Acne Marks',
                    type: 'Treatment',
                    priceNumber: 520,
                    price: 'Rs. 520',
                    imageUrl: './assets/img/Acne Marks.webp'
                }
            ],
            pigmentation: [{
                    name: 'Pigmentation Brightening Care',
                    urlKey: 'pigmentation',
                    category: 'Pigmentation',
                    concern: 'Pigmentation',
                    type: 'Treatment',
                    priceNumber: 520,
                    price: 'Rs. 520',
                    imageUrl: './assets/img/pigmentation.webp'
                },
                {
                    name: 'Dark Spots Correcting Care',
                    urlKey: 'dark-spots',
                    category: 'Pigmentation',
                    concern: 'Dark Spots',
                    type: 'Treatment',
                    priceNumber: 500,
                    price: 'Rs. 500',
                    imageUrl: './assets/img/Dark Spots.webp'
                }
            ],
            'acne-marks': [{
                    name: 'Acne Marks Care',
                    urlKey: 'acnemarks',
                    category: 'Acne',
                    concern: 'Acne Marks',
                    type: 'Treatment',
                    priceNumber: 520,
                    price: 'Rs. 520',
                    imageUrl: './assets/img/Acne Marks.webp'
                },
                {
                    name: 'Post Acne Spot Care',
                    urlKey: 'acne-marks',
                    category: 'Acne',
                    concern: 'Acne Marks',
                    type: 'Treatment',
                    priceNumber: 500,
                    price: 'Rs. 500',
                    imageUrl: './assets/img/Acne.webp'
                }
            ],
            'dark-spots': [{
                    name: 'Dark Spots Correcting Care',
                    urlKey: 'dark-spots',
                    category: 'Pigmentation',
                    concern: 'Dark Spots',
                    type: 'Treatment',
                    priceNumber: 500,
                    price: 'Rs. 500',
                    imageUrl: './assets/img/Dark Spots.webp'
                },
                {
                    name: 'Brightening Support Care',
                    urlKey: 'pigmentation',
                    category: 'Pigmentation',
                    concern: 'Pigmentation',
                    type: 'Treatment',
                    priceNumber: 520,
                    price: 'Rs. 520',
                    imageUrl: './assets/img/pigmentation.webp'
                }
            ],
            'anti-ageing': [{
                    name: 'Anti-Aging Routine Care',
                    urlKey: 'anti-aging',
                    category: 'Anti-Aging',
                    concern: 'Anti-Aging',
                    type: 'Treatment',
                    priceNumber: 540,
                    price: 'Rs. 540',
                    imageUrl: './assets/img/Anti-Aging.webp'
                },
                {
                    name: 'Night Repair Cream',
                    urlKey: 'korean-moon-light-night-cream',
                    category: 'Night Cream',
                    concern: 'Anti-Aging',
                    type: 'Night Cream',
                    priceNumber: 360,
                    price: 'Rs. 360',
                    imageUrl: './assets/img/night cream.webp'
                }
            ],
            dehydration: [{
                    name: 'Hydration Support Care',
                    urlKey: 'dehydration',
                    category: 'Dehydration',
                    concern: 'Dehydration',
                    type: 'Moisturizer',
                    priceNumber: 500,
                    price: 'Rs. 500',
                    imageUrl: './assets/img/Dehydration.webp'
                },
                {
                    name: 'Hydromist Moisturizing Spray',
                    urlKey: 'hydromist-moisturizing-spray',
                    category: 'Face Mist',
                    concern: 'Dehydration',
                    type: 'Spray',
                    priceNumber: 260,
                    price: 'Rs. 260',
                    imageUrl: './assets/img/face spray.webp'
                }
            ]
        };

        return (samples[type] || samples.acne).map(product => ({
            ...product,
            id: product.urlKey,
            sku: product.urlKey,
            images: [product.imageUrl],
            subtitle: product.concern,
            displayConcern: product.concern,
            reviewsCount: '120',
            boughtTag: 'Sample routine pick'
        }));
    }

    function dermatHasNivisImage(product) {
        const image = dermatProductImage(product);
        if (!image) return false;

        const normalized = String(image).toLowerCase();
        const isUsableImage = !normalized.includes('/assets/img/product.webp') &&
            !normalized.includes('/assets/img/logo.webp');

        return isUsableImage &&
            (normalized.includes('localhost:3000') ||
                normalized.includes('/assets/img/') ||
                /^https?:\/\//.test(normalized) ||
                normalized.startsWith('./assets/img/'));
    }

    function dermatPriceNumber(product) {
        const displayPrice = String(product.price || '').replace(/,/g, '');
        const displayAmount = Number(displayPrice.replace(/[^0-9.]/g, ''));
        if (displayAmount) return displayAmount;

        const rawAmount = Number(product.priceNumber || 0);
        if (!rawAmount) return 0;

        return rawAmount;
    }

    function dermatPriceLabel(product) {
        const amount = dermatPriceNumber(product);
        return amount ? `Rs. ${amount.toLocaleString('en-IN')}` : 'Rs. 0';
    }

    function dermatCartAttrs(product) {
        const imageUrl = dermatProductImage(product);
        const priceNumber = dermatPriceNumber(product);

        return `
            data-product-id="${escapeDermatHtml(dermatProductKey(product))}"
            data-sku="${escapeDermatHtml(product.sku || '')}"
            data-product-name="${escapeDermatHtml(product.name || 'Product')}"
            data-product-price="${escapeDermatHtml(priceNumber)}"
            data-product-image="${escapeDermatHtml(imageUrl)}"
            data-price="${escapeDermatHtml(priceNumber)}"
        `;
    }

    function dermatProductCard(product, index, active = false) {
        const fallbackImage = './assets/img/product.webp';
        const imageUrl = dermatProductImage(product);
        const name = product.name || 'Product';
        const price = dermatPriceLabel(product);
        const productKey = product.urlKey || product.url_key || product.sku || product.id || product.name || '';
        const detailLink = `product-detail.php?product=${encodeURIComponent(productKey)}`;

        return `
            <div class="product-card dermat-choice-card${active ? ' active' : ''}" ${dermatCartAttrs(product)} data-dermat-select="${index}">
                <div class="dermat-choice-inner">
                    <div class="product-img-wrap">
                        <img class="img-primary" src="${escapeDermatHtml(imageUrl)}" alt="${escapeDermatHtml(name)}" loading="lazy" onerror="this.onerror=null;this.src='${fallbackImage}';">
                    </div>
                    <div class="product-info">
                        <div class="product-name">${escapeDermatHtml(name)}</div>
                        <div class="dermat-choice-footer">
                            <span class="product-price">${window.NivisPricing.html(price)}</span>
                            <button class="dermat-select-pill" type="button" aria-label="Select ${escapeDermatHtml(name)}" aria-pressed="${active}">Select</button>
                        </div>
                    </div>
                </div>
                <a class="dermat-product-details-link dermat-select-pill" href="${escapeDermatHtml(detailLink)}">View details</a>
            </div>
        `;
    }

    function dermatRoutineItem(step, item, label) {
        const product = item.product || item;
        const imageUrl = dermatProductImage(product);
        const price = dermatPriceLabel(product);

        return `
            <div class="dermat-routine-step${item.active === false ? ' inactive' : ''}" ${dermatCartAttrs(product)}>
                <button class="dermat-routine-check" type="button" data-routine-toggle="${step - 1}" aria-label="Toggle ${escapeDermatHtml(product.name || 'Product')}"><i class="fa fa-check"></i></button>
                <img src="${escapeDermatHtml(imageUrl)}" alt="${escapeDermatHtml(product.name || 'Product')}" loading="lazy" onerror="this.onerror=null;this.src='./assets/img/product.webp';">
                <div class="dermat-routine-step-copy">
                    <div class="dermat-routine-step-label">STEP ${step}  ${escapeDermatHtml(label)}</div>
                    <div class="dermat-routine-step-name">${escapeDermatHtml(product.name || 'Product')}</div>
                    <div class="dermat-routine-step-price">${window.NivisPricing.html(price)}</div>
                </div>
                <button class="dermat-direct-cart" type="button">ADD</button>
            </div>
        `;
    }

    function dermatProductSearchText(product) {
        return [
            product.name,
            product.subtitle,
            product.description,
            product.type,
            product.category,
            product.concern,
            product.displayConcern,
            product.ingredient,
            product.urlKey,
            product.sku
        ].filter(Boolean).join(' ').toLowerCase();
    }

    function dermatFindProduct(products, matchers, excludedKeys = new Set()) {
        return (products || []).find(product => {
            const key = dermatProductKey(product);
            const text = dermatProductSearchText(product);
            return key && !excludedKeys.has(key) && matchers.some(matcher => matcher(text, product));
        });
    }

    function dermatBuildRoutine(type, selectedProduct, products = dermatAllProducts) {
        const availableProducts = mergeDermatProducts(type, products);
        if (dermatBrightTopics.has(type)) {
            const serum = availableProducts.find(product => dermatCatalogKey(product) === 'biowallice-skarstat-face-serums');
            const moisturizer = availableProducts.find(product => dermatCatalogKey(product) === 'nivis-labs-hydrofresh-hydrating-light-moisturiser-lotion')
                || availableProducts.find(product => /^moisturi[sz]er$/i.test(product.type || ''));
            const sunscreen = availableProducts.find(product => /\bsunscreen\b/i.test(product.type || product.name || ''));

            return [
                { label: 'CLEANSER', product: selectedProduct },
                { label: 'SERUM', product: serum },
                { label: 'MOISTURIZER', product: moisturizer },
                { label: 'SUNSCREEN', product: sunscreen }
            ].filter(item => item.product);
        }

        const selectedKey = dermatProductKey(selectedProduct);
        const usedKeys = new Set(selectedKey ? [selectedKey] : []);
        const routine = [];

        const cleanser = dermatFindProduct(availableProducts, [
            text => text.includes('cleanser') || text.includes('face wash') || text.includes('face-wash')
        ], usedKeys);
        if (cleanser) {
            routine.push({
                label: 'CLEANSER',
                product: cleanser
            });
            usedKeys.add(dermatProductKey(cleanser));
        }

        if (selectedProduct) {
            routine.push({
                label: 'TREATMENT',
                product: selectedProduct
            });
        }

        const moisturizer = dermatFindProduct(availableProducts, [
            text => text.includes('moisturizer') || text.includes('moisturiser') || text.includes('cream')
        ], usedKeys);
        if (moisturizer) {
            routine.push({
                label: 'MOISTURIZER',
                product: moisturizer
            });
            usedKeys.add(dermatProductKey(moisturizer));
        }

        const sunscreen = dermatFindProduct(availableProducts, [
            text => text.includes('sunscreen') || text.includes('spf') || text.includes('sun protection')
        ], usedKeys);
        if (sunscreen) {
            routine.push({
                label: 'SUNSCREEN',
                product: sunscreen
            });
        }

        return routine;
    }

    function dermatRoutineDoctor(type) {
        return 'Nivis Labs International';
    }

    function dermatAddCardToCart(card) {
        if (!card || !window.NivisCart) return;

        const product = window.NivisCart.fromCard(card);
        if (!product) return;

        window.NivisCart.add(product, 1);

        const drawer = document.getElementById('cartDrawer');
        if (drawer && window.bootstrap) {
            bootstrap.Offcanvas.getOrCreateInstance(drawer).show();
        }
    }

    function dermatUpdateRoutineSummary() {
        const activeItems = dermatCurrentRoutine.filter(item => item.active !== false);
        const total = activeItems.reduce((sum, item) => sum + dermatPriceNumber(item.product), 0);
        const oldTotal = total ? Math.round(total / 0.72) : 0;
        const save = oldTotal - total;

        const countEl = document.getElementById('dermatRoutineCount');
        const oldEl = document.getElementById('dermatRoutineOld');
        const totalEl = document.getElementById('dermatRoutineTotal');
        const saveEl = document.getElementById('dermatRoutineSave');
        const offerEl = document.getElementById('dermatRoutineOffer');

        if (countEl) countEl.textContent = `${activeItems.length} items selected`;
        if (oldEl) oldEl.textContent = oldTotal ? `Rs. ${oldTotal.toLocaleString('en-IN')}` : '';
        if (totalEl) totalEl.textContent = `Rs. ${total.toLocaleString('en-IN')}`;
        if (saveEl) saveEl.textContent = `You save Rs. ${save.toLocaleString('en-IN')}`;
        if (offerEl) offerEl.textContent = `Buy ${activeItems.length} @ Rs. ${total.toLocaleString('en-IN')}`;
    }

    function dermatSetRoutineFromProduct(type, selectedProduct) {
        dermatCurrentRoutine = dermatBuildRoutine(type, selectedProduct).map(item => ({
            product: item.product,
            label: item.label,
            active: true
        }));
    }

    function renderDermatRoutineMode(type, visibleProducts, selectedProductIndex = 0, includeChoices = false) {
        const contentArea = document.getElementById('routine-content');
        const hint = document.getElementById('dermatResultHint');
        const selectedProduct = visibleProducts[selectedProductIndex] || visibleProducts[0];
        if (!contentArea || !selectedProduct) return;

        dermatSetRoutineFromProduct(type, selectedProduct);
        const choicesHtml = includeChoices ?
            `<div class="dermat-products-grid dermat-choice-grid text-start">${visibleProducts.map((product, index) => dermatProductCard(product, index, index === selectedProductIndex)).join('')}</div>` :
            '';
        if (hint) {
            hint.textContent = 'Selected product and related routine:';
        }
        const routineConcern = dermatBrightTopics.get(type) || selectedProduct.displayConcern || selectedProduct.concern || selectedProduct.category || 'Skincare';

        contentArea.innerHTML = `
            ${choicesHtml}

            <div class="dermat-routine-card">
                <div class="dermat-routine-head">
                    <div class="dermat-brand-mark">NIVIS<br>LABS</div>
                    <div>
                        <div class="dermat-routine-doctor">${escapeDermatHtml(dermatRoutineDoctor(type))}</div>
                        <div class="dermat-routine-tag">ROUTINE FOR ${escapeDermatHtml(routineConcern.toUpperCase())}</div>
                    </div>
                </div>
                <div class="dermat-routine-body">
                    ${dermatCurrentRoutine.map((item, index) => dermatRoutineItem(index + 1, item, item.label || 'PRODUCT')).join('')}
                </div>
                <div class="dermat-routine-summary">
                    <span id="dermatRoutineCount">4 items selected</span>
                    <span class="dermat-routine-old" id="dermatRoutineOld"></span>
                    <strong id="dermatRoutineTotal">Rs. 0</strong>
                </div>
                <div class="dermat-routine-saving"><span id="dermatRoutineOffer"></span> <em id="dermatRoutineSave"></em></div>
                <button class="dermat-complete-cart" type="button">ADD COMPLETE ROUTINE</button>
                <div class="dermat-routine-individual">or add products individually</div>
            </div>
        `;

        dermatUpdateRoutineSummary();
    }

    function renderDermatProductChoices(type, visibleProducts) {
        const contentArea = document.getElementById('routine-content');
        const hint = document.getElementById('dermatResultHint');
        if (!contentArea) return;

        visibleProducts = dedupeDermatProducts(visibleProducts);
        dermatCurrentType = type;
        dermatVisibleProducts = visibleProducts;
        dermatCurrentRoutine = [];

        if (hint) {
            hint.textContent = 'Choose a product to build your routine:';
        }

        contentArea.innerHTML = `
            <div class="dermat-products-grid dermat-choice-grid text-start">
                ${visibleProducts.map((product, index) => dermatProductCard(product, index)).join('')}
            </div>
        `;
    }

    // Drop repeats: same id/sku, same product name, or same image file (even if hosted under a different folder).
    function dedupeDermatProducts(products) {
        const seen = new Set();

        return (products || []).filter(product => {
            const idKey = String(product.id || product.sku || product.urlKey || product.url_key || '').trim().toLowerCase();
            const nameKey = String(product.name || '').trim().toLowerCase().replace(/[^a-z0-9]+/g, ' ').trim();
            const image = String(dermatProductImage(product) || '').split(/[?#]/)[0];
            const imageFile = image.split('/').pop().toLowerCase();
            const imageKey = imageFile && !imageFile.startsWith('product.') ? imageFile : '';

            const keys = [
                idKey && `id:${idKey}`,
                nameKey && `name:${nameKey}`,
                imageKey && `img:${imageKey}`
            ].filter(Boolean);

            if (!keys.length || keys.some(key => seen.has(key))) return false;
            keys.forEach(key => seen.add(key));
            return true;
        });
    }

    function mergeDermatProducts(type, products) {
        return dedupeDermatProducts((products || []).filter(dermatHasNivisImage));
    }

    function dermatConcernProductsFromAll(type, products) {
        const concernAliases = {
            acne: ['acne', 'pimple', 'breakout', 'salicylic'],
            pigmentation: ['pigmentation', 'brightening', 'vitamin c', 'alpha arbutin', 'depigmentation'],
            'acne-marks': ['acne mark', 'acne marks', 'blemish', 'spot correcting'],
            'dark-spots': ['dark spot', 'dark spots', 'pigmentation', 'alpha arbutin'],
            'anti-ageing': ['anti ageing', 'anti aging', 'wrinkle', 'retinol', 'bakuchiol', 'peptide'],
            dehydration: ['dehydration', 'hydrating', 'hyaluronic', 'ceramide', 'moisture'],
            'sun-protection': ['sunscreen', 'spf', 'sun protection'],
            'grey-hair': ['grey hair', 'gray hair', 'premature greying', 'hair color'],
            'thin-hair': ['thin hair', 'hair volume', 'hair growth', 'hair density'],
            'hair-fall': ['hair fall', 'hair loss', 'alopecia', 'scalp', 'anti hair fall'],
            dandruff: ['dandruff', 'dry scalp', 'scalp']
        };
        const aliases = concernAliases[type] || [type.replace(/-/g, ' ')];

        return mergeDermatProducts(type, products).filter(product => {
            const text = dermatProductSearchText(product);
            return aliases.some(alias => text.includes(alias));
        });
    }

    function renderDermatProducts(type, products) {
        const contentArea = document.getElementById('routine-content');
        if (!contentArea) return;

        let visibleProducts = dermatConcernProductsFromAll(type, products);
        if (!visibleProducts.length) {
            visibleProducts = mergeDermatProducts(type, products);
        }

        if (!visibleProducts.length) {
            visibleProducts = dermatFallbackProducts(type);
        }

        dermatCurrentType = type;
        dermatVisibleProducts = visibleProducts;
        renderDermatProductChoices(type, visibleProducts);
    }

    function dermatCatalogKey(product) {
        return String(product.urlKey || product.url_key || '').trim().toLowerCase();
    }

    async function loadDermatProducts(type) {
        const requestId = ++dermatRequestId;
        const contentArea = document.getElementById('routine-content');
        if (!contentArea) return;

        const category = dermatBrightTopics.has(type) ? 'all' : (dermatCategoryMap[type] || type);
        contentArea.innerHTML = homeConcernProducts.has(category) ? '' : `
            <div class="text-center py-4">
                <div class="spinner-border text-dark" role="status"></div>
                <p class="mt-2 mb-0">Loading products...</p>
            </div>
        `;

        try {
            if (dermatBrightTopics.has(type)) {
                const products = await loadHomeConcernProducts(category);
                if (requestId !== dermatRequestId) return;

                const faceWash = products.find(product => dermatCatalogKey(product) === 'nivis-bright-glutathione-vit-c-face-wash');
                if (!faceWash) {
                    contentArea.innerHTML = '<p class="text-center">Nivis Bright Face Wash is currently unavailable.</p>';
                    return;
                }

                dermatAllProducts = products;
                renderDermatProductChoices(type, [{ ...faceWash, name: 'Nivis Bright Face Wash' }]);
                return;
            }

            if (dermatAssignedTopics.has(type)) {
                const products = await loadHomeConcernProducts(category);
                if (requestId !== dermatRequestId) return;

                dermatAllProducts = products;
                dermatVisibleProducts = products;
                dermatCurrentRoutine = [];
                if (products.length) {
                    renderDermatProductChoices(type, products);
                } else {
                    contentArea.innerHTML = '<p class="text-center">No products in this category yet.</p>';
                }
                return;
            }

            const [categoryProducts, allProducts] = await Promise.all([
                loadHomeConcernProducts(category),
                loadHomeConcernProducts('all')
            ]);
            if (requestId !== dermatRequestId) return;
            dermatAllProducts = mergeDermatProducts('all', allProducts.length ? allProducts : categoryProducts);
            const matchedProducts = dermatConcernProductsFromAll(type, dermatAllProducts);
            renderDermatProducts(type, categoryProducts.length ? categoryProducts.concat(matchedProducts) : matchedProducts);
        } catch (error) {
            if (requestId !== dermatRequestId) return;
            if (dermatAssignedTopics.has(type) || dermatBrightTopics.has(type)) {
                contentArea.innerHTML = '<p class="text-center">Unable to load products right now.</p>';
                return;
            }
            renderDermatProducts(type, []);
        }
    }

    function showDermatRoutine(type, element, index = 1) {
        const results = document.getElementById('dermat-results');
        const shouldClose = dermatCurrentType === type && results && results.style.display !== 'none';
        document.querySelectorAll('.dermat-routine-section .concern-card').forEach(card => {
            card.classList.remove('active-dermat');
        });

        if (shouldClose) {
            ++dermatRequestId;
            results.style.display = 'none';
            dermatCurrentType = '';
            dermatVisibleProducts = [];
            dermatCurrentRoutine = [];
            const contentArea = document.getElementById('routine-content');
            if (contentArea) contentArea.innerHTML = '';
            return;
        }

        dermatSelectedIndex = index;
        dermatCurrentType = type;
        if (results) results.style.display = '';

        if (element) {
            element.querySelector('.concern-card')?.classList.add('active-dermat');
        }

        loadDermatProducts(type);
        document.getElementById('routine-content')?.scrollIntoView({
            behavior: 'smooth',
            block: 'nearest'
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const dermatSection = document.querySelector('.dermat-routine-section');
        dermatSection?.addEventListener('click', function(event) {
            const selectionCard = event.target.closest('[data-dermat-select]');
            if (selectionCard && !event.target.closest('.dermat-product-details-link')) {
                const selectedIndex = Number(selectionCard.dataset.dermatSelect || 0);
                renderDermatRoutineMode(dermatCurrentType, dermatVisibleProducts, selectedIndex, true);
                document.querySelector('.dermat-routine-card')?.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
                event.preventDefault();
                return;
            }

            const toggleButton = event.target.closest('[data-routine-toggle]');
            if (toggleButton) {
                const index = Number(toggleButton.dataset.routineToggle || 0);
                if (dermatCurrentRoutine[index]) {
                    dermatCurrentRoutine[index].active = dermatCurrentRoutine[index].active === false;
                    toggleButton.closest('.dermat-routine-step')?.classList.toggle('inactive', dermatCurrentRoutine[index].active === false);
                    dermatUpdateRoutineSummary();
                }
                event.preventDefault();
                return;
            }

            const directButton = event.target.closest('.dermat-direct-cart');
            if (directButton) {
                const card = directButton.closest('[data-product-id]');
                dermatAddCardToCart(card);
                event.preventDefault();
                return;
            }

            const completeButton = event.target.closest('.dermat-complete-cart');
            if (completeButton && window.NivisCart) {
                dermatCurrentRoutine.filter(item => item.active !== false).forEach(item => {
                    const product = item.product;
                    window.NivisCart.add({
                        id: dermatProductKey(product),
                        sku: product.sku || product.productCode || product.id || '',
                        name: product.name || 'Product',
                        price: dermatPriceNumber(product),
                        image: dermatProductImage(product),
                        quantity: 1
                    }, 1);
                });
                const drawer = document.getElementById('cartDrawer');
                if (drawer && window.bootstrap) bootstrap.Offcanvas.getOrCreateInstance(drawer).show();
                event.preventDefault();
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

                const nextLeft = row.scrollLeft + item.offsetWidth + 12;
                const maxLeft = row.scrollWidth - row.clientWidth - 4;
                row.scrollTo({
                    left: nextLeft >= maxLeft ? 0 : nextLeft,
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
                            <img src="./assets/img/grey-hair.webp" loading="lazy" decoding="async" alt="Grey hair care">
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
                            <img src="./assets/img/thin-hair.webp" loading="lazy" decoding="async" alt="Thin hair care">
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
                            <img src="./assets/img/hair_fall.webp" loading="lazy" decoding="async" alt="Hair fall care">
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
                            <img src="./assets/img/dandruff.webp" loading="lazy" decoding="async" alt="Nivis Labs Anti-Aging">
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
<!-- <section class="video_section_wrapper">
    <div class="container">
        <h2 class="video_section_title">NIVIS LABS FORMULAS IN FOCUS</h2>
        <div class="video_section_carousel">

            <div class="px-2">
                <div class="video_section_card">
                    <div class="video_section_container">
                        <video autoplay controls muted loop playsinline poster="./assets/img/reel_1.mp4">
                            <source src="./assets/img/reel_1.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>

                </div>
            </div>

            <div class="px-2">
                <div class="video_section_card">
                    <div class="video_section_container">
                        <video autoplay muted loop playsinline controls poster="./assets/img/reel_2.mp4">
                            <source src="./assets/img/reel_2.mp4" type="video/mp4">
                        </video>
                    </div>

                </div>
            </div>

           <div class="px-2">
                <div class="video_section_card">
                    <div class="video_section_container">
                        <video autoplay muted loop playsinline controls>
                            <source src="./assets/img/reel_3.mp4" type="video/mp4">
                        </video>
                    </div>

                </div>
            </div>

            <div class="px-2">
                <div class="video_section_card">
                    <div class="video_section_container">
                        <video autoplay muted loop playsinline controls>
                            <source src="./assets/img/reel_4.mp4" type="video/mp4">
                        </video>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section> -->


<!-- <section class="video_section_wrapper d-none d-lg-block">
    <div class="container">
        <h2 class="video_section_title text-center fw-bold">NIVIS LABS FORMULAS IN FOCUS</h2>
        <div class="video_section_carousel ">

            <div class="px-2">
                <div class="video_section_card">
                    <div class="video_section_container">
                        <video autoplay controls muted loop playsinline poster="./assets/img/reel_1.mp4">
                            <source src="./assets/img/reel_1.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>

                </div>
            </div>

            <div class="px-2">
                <div class="video_section_card">
                    <div class="video_section_container">
                        <video autoplay muted loop playsinline controls poster="./assets/img/reel_2.mp4">
                            <source src="./assets/img/new_video_1.mp4" type="video/mp4">
                        </video>
                    </div>

                </div>
            </div>

            <div class="px-2">
                <div class="video_section_card">
                    <div class="video_section_container">
                        <video autoplay muted loop playsinline controls>
                            <source src="./assets/img/UV Aqua.mp4" type="video/mp4">
                        </video>
                    </div>

                </div>
            </div>

            <div class="px-2">
                <div class="video_section_card">
                    <div class="video_section_container">
                        <video autoplay muted loop playsinline controls>
                            <source src="./assets/img/nivis glow.mp4" type="video/mp4">
                        </video>
                    </div>

                </div>
            </div>

        </div>






    </div>
</section>


<section class="video_section_wrapper d-block d-lg-none">
    <div class="container">
        <h2 class="video_section_title">NIVIS LABS FORMULAS IN FOCUS</h2>
        <div class="video_section_carousel ">

            <div class="swiper-container team-slider">
                <div class="swiper-wrapper">

                    <div class="swiper-slide">
                        <div class="px-2">
                            <div class="video_section_card">
                                <div class="video_section_container">
                                    <video autoplay controls muted loop playsinline poster="./assets/img/reel_1.mp4">
                                        <source src="./assets/img/reel_1.mp4" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide ">
                        <div class="px-2">
                            <div class="video_section_card">
                                <div class="video_section_container">
                                    <video autoplay controls muted loop playsinline poster="./assets/img/new_video_1.mp4">
                                        <source src="./assets/img/new_video_1.mp4" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>

                            </div>
                        </div>
                    </div>



                    <div class="swiper-slide">
                        <div class="px-2">
                            <div class="video_section_card">
                                <div class="video_section_container">
                                    <video autoplay controls muted loop playsinline poster="./assets/img/UV Aqua.mp4">
                                        <source src="./assets/img/UV Aqua.mp4" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>

                            </div>
                        </div>
                    </div>




                    <div class="swiper-slide">
                        <div class="px-2">
                            <div class="video_section_card">
                                <div class="video_section_container">
                                    <video autoplay controls muted loop playsinline poster="./assets/img/nivis glow.mp4">
                                        <source src="./assets/img/nivis glow.mp4" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>






    </div>
</section> -->


















<!-- <hr> -->

<!-- <section class="explore_section_wrapper">
    <div class="container ">

        <h2 class="explore_section_title">EXPLORE OUR CATEGORIES</h2>
        <div class="row">
            <div class="col-md-6 col-lg-3">
                <div class="explore_section_carousel">
                    <div>
                        <div class="explore_section_card">
                            <div class="explore_section_content">
                                <h4>SERUMS</h4>
                                <p>Derm-backed actives for pigmentation, aging & acne.</p>
                            </div>
                            <img loading="lazy" decoding="async" src="./assets/img/logo.webp" class="explore_section_img" alt="Serums">
                            <a href="#" class="explore_section_shop_now">SHOP NOW</a>
                        </div>
                    </div>
                </div>

            </div>
            <div class="col-md-6 col-lg-3">
                <div class="explore_section_carousel">
                    <div>
                        <div class="explore_section_card">
                            <div class="explore_section_content">
                                <h4>SERUMS</h4>
                                <p>Derm-backed actives for pigmentation, aging & acne.</p>
                            </div>
                            <img loading="lazy" decoding="async" src="./assets/img/logo.webp" class="explore_section_img" alt="Serums">
                            <a href="#" class="explore_section_shop_now">SHOP NOW</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="explore_section_carousel">
                    <div>
                        <div class="explore_section_card">
                            <div class="explore_section_content">
                                <h4>SERUMS</h4>
                                <p>Derm-backed actives for pigmentation, aging & acne.</p>
                            </div>
                            <img loading="lazy" decoding="async" src="./assets/img/logo.webp" class="explore_section_img" alt="Serums">
                            <a href="#" class="explore_section_shop_now">SHOP NOW</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="explore_section_carousel">
                    <div>
                        <div class="explore_section_card">
                            <div class="explore_section_content">
                                <h4>SERUMS</h4>
                                <p>Derm-backed actives for pigmentation, aging & acne.</p>
                            </div>
                            <img loading="lazy" decoding="async" src="./assets/img/logo.webp" class="explore_section_img" alt="Serums">
                            <a href="#" class="explore_section_shop_now">SHOP NOW</a>
                        </div>
                    </div>
                </div>
            </div>








        </div>

    </div>
</section> -->



<!-- <section class="video_section_wrapper d-block d-lg-none">
    <div class="container">
        <h2 class="video_section_title">EXPLORE OUR CATEGORIES</h2>
        <div class="video_section_carousel ">

            <div class="swiper-container team-slider">
                <div class="swiper-wrapper">

                    <div class="swiper-slide">
                        <div class="px-2">
                            <div class="video_section_card">
                                <div class="video_section_container">
                                    <video autoplay controls muted loop playsinline poster="./assets/img/reel_1.mp4">
                                        <source src="./assets/img/reel_1.mp4" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide " >
                        <div class="px-2">
                            <div class="video_section_card">
                                <div class="video_section_container">
                                    <video autoplay controls muted loop playsinline poster="./assets/img/new_video_1.mp4">
                                        <source src="./assets/img/new_video_1.mp4" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>

                            </div>
                        </div>
                    </div>



                    <div class="swiper-slide">
                        <div class="px-2">
                            <div class="video_section_card">
                                <div class="video_section_container">
                                    <video autoplay controls muted loop playsinline poster="./assets/img/UV Aqua.mp4">
                                        <source src="./assets/img/UV Aqua.mp4" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>

                            </div>
                        </div>
                    </div>




                    <div class="swiper-slide">
                        <div class="px-2">
                            <div class="video_section_card">
                                <div class="video_section_container">
                                    <video autoplay controls muted loop playsinline poster="./assets/img/nivis glow.mp4">
                                        <source src="./assets/img/nivis glow.mp4" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>






    </div>
</section> -->







<!-- skinthesis section  -->
<!-- SECTION 1: STRAIGHT UP (FORMER SKINTHESIS) -->
<!-- <section class="index_straight-up_section">
    <div class="container">
        <h5 class="text-uppercase ls-2 text-white">/NIVIS SKIN GUIDE/</h5>
        <h2 class="fw-bold mb-4 text-white">Clear answers for everyday skincare decisions</h2>

        <div class="search-box mx-auto nivis-inline-search">
            <div class="input-group">
                <span class="input-group-text bg-white border-0">
                    <i class="fa fa-search text-muted"></i>
                </span>
                <input type="search" class="form-control border-0" id="indexGuideSearchInput" autocomplete="off" placeholder="Search products and categories">
            </div>
            <div class="nivis-search-results nivis-search-results--inline" id="indexGuideSearchResults"></div>
        </div>

        <div class="d-flex flex-wrap justify-content-center mt-4">

            <a href="general_advice.php" class="index_img_section__badge mx-1">Advice</a>
            <a href="skin_condition.php" class="index_img_section__badge mx-1">Conditions</a>
            <a href="how-tos.php" class="index_img_section__badge mx-1">How-To</a>
            <a href="integrety.php" class="index_img_section__badge mx-1">Ingredients</a>
            <a href="index.php" class="index_img_section__badge mx-1">Index</a>

        </div>
    </div>
</section> -->



<?php include __DIR__ . '/skin_assessment.php'; ?>






<!-- <section class="index_straight-up_section">
    <div class="container">

        <h5 class="text-uppercase ls-2">NIVIS SKIN GUIDE</h5>

        <h2 class="fw-bold mb-4">
            Clear answers for everyday
            <span>skincare decisions</span>
        </h2>

        <div class="search-box mx-auto nivis-inline-search">
            <div class="input-group">
                <span class="input-group-text bg-white border-0">
                    <i class="fa fa-search"></i>
                </span>

                <input type="search"
                    class="form-control border-0"
                    id="indexGuideSearchInput"
                    autocomplete="off"
                    placeholder="Search products and categories">

            </div>

            <div class="nivis-search-results nivis-search-results--inline"
                id="indexGuideSearchResults">
            </div>
        </div>


        <div class="d-flex flex-wrap justify-content-center mt-4 index-guide-categories">

            <a href="general_advice.php"
                class="index_img_section__badge mx-1">
                Advice
            </a>

            <a href="skin_condition.php"
                class="index_img_section__badge mx-1">
                Conditions
            </a>

            <a href="how-tos.php"
                class="index_img_section__badge mx-1">
                How-To
            </a>

            <a href="integrety.php"
                class="index_img_section__badge mx-1">
                Ingredients
            </a>

            <a href="index.php"
                class="index_img_section__badge mx-1">
                Index
            </a>

        </div>

    </div>
</section> -->
<!-- SECTION 2: ICONS -->
<!-- <section class="index_last_second">
    <div class="container">
        <div class="row text-center">
            <div class="col-6 col-md-3 mb-3 icon-box">
                <img loading="lazy" decoding="async" src="https://cdn-icons-png.flaticon.com/512/2833/2833315.png" style="width: 100px;">
                <p>Quality-Focused Formulas</p>
            </div>
            <div class="col-6 col-md-3 mb-3 icon-box">
                <img loading="lazy" decoding="async" src="https://cdn-icons-png.flaticon.com/512/3063/3063822.png" style="width: 100px;">
                <p>Skin-Friendly Approach</p>
            </div>
            <div class="col-6 col-md-3 mb-3 icon-box">
                <img loading="lazy" decoding="async" src="https://cdn-icons-png.flaticon.com/512/2913/2913564.png" style="width: 100px;">
                <p>Thoughtful Ingredient Selection</p>
            </div>
            <div class="col-6 col-md-3 mb-3 icon-box">
                <img loading="lazy" decoding="async" src="https://cdn-icons-png.flaticon.com/512/802/802826.png" style="width: 100px;">
                <p>Built for Daily Routines</p>
            </div>
        </div>
    </div>
</section> -->


<!-- <section class="explore_section_wrapper">
    <div class="container">

        <h2 class="explore_section_title">EXPLORE OUR CATEGORIES</h2>

        <div class="row g-3">
            <div class="col-md-6 col-xl-3">

                <a href="category.php?category=face-serum" class="explore_section_card">

                    <div class="explore_section_content">
                        <h4>Face Serum</h4>
                        <p>Targeted actives for glow, acne marks, and uneven tone.</p>
                    </div>
                    <img loading="lazy" decoding="async" src="./assets/img/FACE SERUM.webp" class="explore_section_img" alt="Face Serum">
                    <span class="explore_section_shop_now">SHOP NOW</span>

                </a>

            </div>

            <div class="col-md-6 col-xl-3">

                <a href="category.php?category=moisturizers" class="explore_section_card">
                    <div class="explore_section_content">
                        <h4>Moisturizers</h4>
                        <p>Hydration and barrier repair for daily skin comfort.</p>
                    </div>
                    <img loading="lazy" decoding="async" src="./assets/img/foot cream.webp" class="explore_section_img" alt="Moisturizers">
                    <span class="explore_section_shop_now">SHOP NOW</span>
                </a>

            </div>

            <div class="col-md-6 col-xl-3">

                <a href="category.php?category=sunscreen" class="explore_section_card">
                    <div class="explore_section_content">
                        <h4>Sunscreen</h4>
                        <p>Advanced UV protection for everyday outdoor care.</p>
                    </div>
                    <img loading="lazy" decoding="async" src="./assets/img/face spray.webp" class="explore_section_img" alt="Sunscreen">
                    <span class="explore_section_shop_now">SHOP NOW</span>
                </a>

            </div>

            <div class="col-md-6 col-xl-3">
                <a href="category.php?category=face-cleanser" class="explore_section_card">
                    <div class="explore_section_content">
                        <h4>Face Cleanser</h4>
                        <p>Gentle daily cleansing for fresh, balanced skin.</p>
                    </div>
                    <img loading="lazy" decoding="async" src="./assets/img/SUNSCFREEN.webp" class="explore_section_img" alt="Face Cleanser">
                    <span class="explore_section_shop_now">SHOP NOW</span>
                </a>
            </div>
        </div>


    </div>




</section>




<section>
    <div class="faq-section">

        <h2 class="faq-title">FREQUENTLY ASKED</h2>
        <p class="faq-subtitle">
            Quick answers about Nivis Labs, our product approach, and how to choose the right formula for your routine.
        </p>

        <div class="accordion" id="faqAccordion">


            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                        What is Nivis Labs?
                    </button>
                </h2>
                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Nivis Labs is a skincare brand focused on practical, science-aware formulas for everyday skin
                        needs like hydration, cleansing, sun protection, brightening, and barrier support.
                    </div>
                </div>
            </div>


            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faq2">
                        How does Nivis Labs choose products?
                    </button>
                </h2>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        We build around real use cases first, then choose ingredients, textures, and product formats
                        that make the formula easy to understand and easy to use consistently.
                    </div>
                </div>
            </div>


            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faq3">
                        Why choose Nivis Labs?
                    </button>
                </h2>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Nivis Labs keeps skincare simple: clear categories, focused formulas, transparent product
                        information, and routines that support healthy-looking skin without unnecessary confusion.
                    </div>
                </div>
            </div>

        </div>

    </div>
</section> -->


<!-- <section class="featured-section">
    <div class="container">

        <h2 class="featured-title">FEATURED IN</h2>
        <div class="featured-line"></div>

        <p class="featured-subtitle">
            Trusted by customers looking for clear, practical skincare from Nivis Labs.
        </p>

         <div class="row g-4 justify-content-center">

            <div class="col-6 col-md-4 col-lg-2">
                <div class="last_section">
                    <img loading="lazy" decoding="async" src="./assets/img/FACE SERUM.webp" alt="products" class="img-fluid">
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <div class="last_section">
                    <img loading="lazy" decoding="async" src="./assets/img/face spray.webp" alt="product" class="img-fluid">
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <div class="last_section">
                    <img loading="lazy" decoding="async" src="./assets/img/foot cream.webp" alt="product" class="img-fluid">
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <div class="last_section">
                    <img loading="lazy" decoding="async" src="./assets/img/SUNSCFREEN.webp" alt="product" class="img-fluid">
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <div class="last_section">
                    <img loading="lazy" decoding="async" src="./assets/img/INSTA GLOW.webp" alt="product" class="img-fluid">
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <div class="last_section">
                    <img loading="lazy" decoding="async" src="./assets/img/face spray.webp" alt="product" class="img-fluid">
                </div>
            </div>

        </div>

    </div>
</section> -->




<!-- =========================================================
     NIVIS INDEX FIFTH SECTION
     EXPLORE OUR CATEGORIES
========================================================= -->

<!-- <section class=" py-5">

 
    <div class="container ">

       
        <div class="nivis_index_fifth_section__kicker">
            <span></span>
            DISCOVER SOLUTIONS
            <span></span>
        </div>

       
        <h2 class="nivis_index_fifth_section__title">
            Explore Our <strong>Categories</strong>
        </h2>

        
        <p class="nivis_index_fifth_section__subtitle">
            Science-backed skincare for every unique need
        </p>


        
        <div class="row g-3
                    nivis_index_fifth_section__cards">

         
            <div class="col-md-6 col-xl-3">

                <a href="category.php?category=face-serum"
                    class="nivis_index_fifth_section__card">

                    <span class="nivis_index_fifth_section__number">
                        01
                    </span>

                    <div class="nivis_index_fifth_section__content">

                        <h4>Face Serum</h4>

                        <p>
                            Targeted actives for glow, acne marks,
                            and uneven tone.
                        </p>

                    </div>

                    <div class="nivis_index_fifth_section__product">

                        <img loading="lazy" decoding="async" src="./assets/img/FACE SERUM.webp"
                            alt="Face Serum">

                    </div>

                    <span class="nivis_index_fifth_section__shop">

                        <span>SHOP NOW</span>

                        <b>
                            <i class="fa-solid fa-arrow-right"></i>
                        </b>

                    </span>

                </a>

            </div>


           
            <div class="col-md-6 col-xl-3">

                <a href="category.php?category=moisturizers"
                    class="nivis_index_fifth_section__card">

                    <span class="nivis_index_fifth_section__number">
                        02
                    </span>

                    <div class="nivis_index_fifth_section__content">

                        <h4>Moisturizers</h4>

                        <p>
                            Hydration and barrier repair for daily
                            skin comfort.
                        </p>

                    </div>

                    <div class="nivis_index_fifth_section__product">

                        <img loading="lazy" decoding="async" src="./assets/img/foot cream.webp"
                            alt="Moisturizers">

                    </div>

                    <span class="nivis_index_fifth_section__shop">

                        <span>SHOP NOW</span>

                        <b>
                            <i class="fa-solid fa-arrow-right"></i>
                        </b>

                    </span>

                </a>

            </div>


           
            <div class="col-md-6 col-xl-3">

                <a href="category.php?category=sunscreen"
                    class="nivis_index_fifth_section__card">

                    <span class="nivis_index_fifth_section__number">
                        03
                    </span>

                    <div class="nivis_index_fifth_section__content">

                        <h4>Sunscreen</h4>

                        <p>
                            Advanced UV protection for everyday
                            outdoor care.
                        </p>

                    </div>

                    <div class="nivis_index_fifth_section__product">

                        <img loading="lazy" decoding="async" src="./assets/img/face spray.webp"
                            alt="Sunscreen">

                    </div>

                    <span class="nivis_index_fifth_section__shop">

                        <span>SHOP NOW</span>

                        <b>
                            <i class="fa-solid fa-arrow-right"></i>
                        </b>

                    </span>

                </a>

            </div>


            
            <div class="col-md-6 col-xl-3">

                <a href="category.php?category=face-cleanser"
                    class="nivis_index_fifth_section__card">

                    <span class="nivis_index_fifth_section__number">
                        04
                    </span>

                    <div class="nivis_index_fifth_section__content">

                        <h4>Face Cleanser</h4>

                        <p>
                            Gentle daily cleansing for fresh,
                            balanced skin.
                        </p>

                    </div>

                    <div class="nivis_index_fifth_section__product">

                        <img loading="lazy" decoding="async" src="./assets/img/SUNSCFREEN.webp"
                            alt="Face Cleanser">

                    </div>

                    <span class="nivis_index_fifth_section__shop">

                        <span>SHOP NOW</span>

                        <b>
                            <i class="fa-solid fa-arrow-right"></i>
                        </b>

                    </span>

                </a>

            </div>

        </div>

    </div>

</section> -->



<!-- =========================================================
     NIVIS INDEX SIXTH SECTION
     FREQUENTLY ASKED QUESTIONS
========================================================= -->

<!-- <section class="nivis_index_sixth_section">

   
    <div class="nivis_index_sixth_section__side
                nivis_index_sixth_section__side--left">

        <span>FORMULAS</span>
        <span>FOR A</span>
        <span>BRIGHTER</span>
        <span>YOU</span>

        <i></i>

    </div>


  
    <div class="container">

        <div class="nivis_index_sixth_section__panel">

           
            <div class="nivis_index_sixth_section__kicker">

                ANSWERS YOU CAN TRUST

                <span></span>

            </div>


           
            <h2 class="nivis_index_sixth_section__title">
                Frequently Asked
                <strong>Questions</strong>
            </h2>


           
            <p class="nivis_index_sixth_section__subtitle">

                Quick answers about Nivis Labs, our product approach,
                and how to choose the right formula for your routine.

            </p>


         
            <div class="accordion
                        nivis_index_sixth_section__accordion"
                id="faqAccordion">


               
                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faq1"
                            aria-expanded="true"
                            aria-controls="faq1">

                            What is Nivis Labs?

                        </button>

                    </h2>


                    <div id="faq1"
                        class="accordion-collapse collapse show"
                        data-bs-parent="#faqAccordion">

                        <div class="accordion-body">

                            Nivis Labs is a skincare brand focused on
                            practical, science-aware formulas for everyday
                            skin needs like hydration, cleansing,
                            sun protection, brightening, and barrier support.

                        </div>

                    </div>

                </div>


               
                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faq2"
                            aria-expanded="false"
                            aria-controls="faq2">

                            How does Nivis Labs choose products?

                        </button>

                    </h2>


                    <div id="faq2"
                        class="accordion-collapse collapse"
                        data-bs-parent="#faqAccordion">

                        <div class="accordion-body">

                            We build around real use cases first, then choose
                            ingredients, textures, and product formats that
                            make the formula easy to understand and easy to
                            use consistently.

                        </div>

                    </div>

                </div>


               
                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faq3"
                            aria-expanded="false"
                            aria-controls="faq3">

                            Why choose Nivis Labs?

                        </button>

                    </h2>


                    <div id="faq3"
                        class="accordion-collapse collapse"
                        data-bs-parent="#faqAccordion">

                        <div class="accordion-body">

                            Nivis Labs keeps skincare simple: clear categories,
                            focused formulas, transparent product information,
                            and routines that support healthy-looking skin
                            without unnecessary confusion.

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section> -->








<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

<script>
    $(document).ready(function() {
        const spotlightCarousel = $('#spotlightProductCarousel');
        const SPOTLIGHT_IMAGE_INTERVAL_MS = 2500;
        const SPOTLIGHT_SLIDE_MS = 400;
        const spotlightReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
        let spotlightImageTimer;
        let lastSpotlightSnapshot = null;
        let spotlightRequestPending = false;

        function escapeSpotlightHtml(value) {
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

        function spotlightProductCard(product) {
            const fallbackImage = './assets/img/logo.webp';
            const imageUrl = (product.images && product.images.length > 0) ?
                product.images[0] :
                (product.imageUrl || product.primaryImage || fallbackImage);
            const slideImages = [
                ...(Array.isArray(product.images) ? product.images : []),
                product.imageUrl,
                product.primaryImage,
                product.secondaryImageUrl
            ].filter(Boolean)
                .filter((image, index, list) => list.indexOf(image) === index)
                .filter(image => !String(image).toLowerCase().includes('/assets/img/product.webp'));
            if (!slideImages.length) slideImages.push(imageUrl);
            // A copy of the first image goes at the end, so the last image slides
            // forward into the first one instead of rewinding back through all of them.
            const loopImages = slideImages.length > 1 ? [...slideImages, slideImages[0]] : slideImages;
            const slidesHtml = loopImages.map((image, index) => `
                <img class="spotlight-slide" ${index === 0 ? 'src' : 'data-src'}="${escapeSpotlightHtml(image)}" alt="${index >= slideImages.length ? '' : `${escapeSpotlightHtml(product.name || 'Product')}${index ? ` view ${index + 1}` : ''}`}"${index >= slideImages.length ? ' aria-hidden="true"' : ''} ${index === 0 ? 'loading="lazy"' : ''} decoding="async" onerror="this.onerror=null;this.src='${fallbackImage}';">
            `).join('');
            const dotsHtml = slideImages.length > 1 ?
                `<div class="spotlight-slide-dots">${slideImages.map((_, index) => `<span class="${index === 0 ? 'is-active' : ''}"></span>`).join('')}</div>` :
                '';
            const productKey = product.urlKey || product.url_key || product.sku || product.id || product.name || '';
            const link = `product-detail.php?product=${encodeURIComponent(productKey)}`;
            const subtitle = product.subtitle || product.displayConcern || product.concern || product.category || 'Skincare';
            const size = product.size ? `<span class="spotlight-product-size">${escapeSpotlightHtml(product.size)}</span>` : '';
            const priceNumber = Number(String(product.priceNumber || product.price || '0').replace(/,/g, '').replace(/[^0-9.]/g, '')) || 0;
            const priceLabel = window.NivisPricing.html(priceNumber);

            return `
                <div class="px-2">
                    <div class="spotlight-card"
                        data-product-id="${escapeSpotlightHtml(productKey)}"
                        data-product-name="${escapeSpotlightHtml(product.name || 'Product')}"
                        data-product-price="${escapeSpotlightHtml(priceNumber)}"
                        data-product-image="${escapeSpotlightHtml(imageUrl)}"
                        data-price="${escapeSpotlightHtml(priceNumber)}">
                        <a href="${escapeSpotlightHtml(link)}">
                            <div class="product-img-wrap spotlight-image-wrap spotlight-image-slider mb-3" data-slide-index="0" data-slide-count="${slideImages.length}">
                                <div class="spotlight-slides">${slidesHtml}</div>
                                ${dotsHtml}
                            </div>
                            <h6 class="fw-bold">${escapeSpotlightHtml(product.name || 'Product')} ${size}</h6>
                            <p class="small text-muted mb-2">${escapeSpotlightHtml(subtitle)}</p>
                            
                            <div class="spotlight-card__price mb-3"><span class="ms-1">${priceLabel}</span></div>
                        </a>
                        <div class="spotlight-card__popover">
                            <div class="spotlight-card__popover-title">${escapeSpotlightHtml(product.name || 'Product')}</div>
                            <p class="spotlight-card__popover-text">${escapeSpotlightHtml(subtitle)}</p>
                            <div class="spotlight-card__popover-meta">${escapeSpotlightHtml(product.type || 'Product')} ${product.size ? `• ${escapeSpotlightHtml(product.size)}` : ''} • <span class="nivis-product-price">${priceLabel}</span></div>
                        </div>
                        <button type="button" class="btn btn-dark spotlight-card__btn w-100 rounded-0">ADD TO CART</button>
                    </div>
                </div>
            `;
        }

        function initProductCarousel() {
            if (!spotlightCarousel.length || spotlightCarousel.hasClass('slick-initialized')) return;

            spotlightCarousel.slick({
                slidesToShow: 4,
                slidesToScroll: 1,
                autoplay: true,
                // Slow enough that each card's image slider is visible before the cards move on.
                autoplaySpeed: 3000,
                speed: 450,
                responsive: [{
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 3
                        }
                    },
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 2
                        }
                    },
                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 1
                        }
                    }
                ]
            });
        }

        async function loadSpotlightProducts() {
            if (!spotlightCarousel.length || spotlightRequestPending) return;
            spotlightRequestPending = true;

            try {
                const earlyRequest = window.nivisHomeCatalogRequest;
                window.nivisHomeCatalogRequest = null;
                let result = await earlyRequest;
                if (!result) {
                    const response = await fetch('fetch_category_products.php?category=all', {
                        headers: { Accept: 'application/json' }
                    });
                    if (!response.ok) throw new Error('Product request failed');
                    result = await response.json();
                }
                if (!Array.isArray(result.products)) throw new Error('Invalid product response');
                const products = result.products;
                window.dispatchEvent(new CustomEvent('nivis-home-catalog', { detail: products }));
                const snapshot = JSON.stringify(products);
                if (snapshot === lastSpotlightSnapshot) return;

                if (spotlightCarousel.hasClass('slick-initialized')) {
                    spotlightCarousel.slick('unslick');
                }
                if (products.length > 0) {
                    spotlightCarousel.html(products.map(spotlightProductCard).join(''));
                } else {
                    spotlightCarousel.html('<p class="text-muted mb-0 px-3">No products found.</p>');
                }
                lastSpotlightSnapshot = snapshot;
            } catch (error) {
                console.error('Unable to load spotlight products:', error);
                if (lastSpotlightSnapshot === null) {
                    spotlightCarousel.html('<p class="text-danger mb-0 px-3">Unable to load products.</p>');
                }
            } finally {
                spotlightRequestPending = false;
            }

            if (spotlightCarousel.children().length > 1) {
                initProductCarousel();
                if (spotlightCarousel.is(':hover') || spotlightCarousel[0].contains(document.activeElement)) {
                    spotlightCarousel.slick('slickPause');
                }
            }
            restartSpotlightImageTimer();
        }

        spotlightCarousel.on('mouseenter focusin', function() {
            if (spotlightCarousel.hasClass('slick-initialized')) {
                spotlightCarousel.slick('slickPause');
            }
        });

        spotlightCarousel.on('mouseleave focusout', function() {
            if (!this.matches(':hover') && !this.contains(document.activeElement) &&
                spotlightCarousel.hasClass('slick-initialized')) {
                spotlightCarousel.slick('slickPlay');
                restartSpotlightImageTimer();
            }
        });

        spotlightCarousel.on('click', '.spotlight-card__btn', function(e) {
            e.preventDefault();
            e.stopPropagation();

            const card = this.closest('[data-product-id]');
            if (!card || !window.NivisCart) return;

            const product = window.NivisCart.fromCard(card);
            if (!product) return;

            if (typeof window.addProductToCart === 'function') {
                window.addProductToCart(product);
                return;
            }

            window.NivisCart.add(product, 1);

            const drawer = document.getElementById('cartDrawer');
            if (drawer && window.bootstrap) {
                bootstrap.Offcanvas.getOrCreateInstance(drawer).show();
            }
        });

        $(document).on('click', '#hair-routine-content .hair-result-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();

            const card = this.closest('[data-product-id]');
            if (!card || !window.NivisCart) return;

            const product = window.NivisCart.fromCard(card);
            if (!product) return;

            if (typeof window.addProductToCart === 'function') {
                window.addProductToCart(product);
                return;
            }

            window.NivisCart.add(product, 1);

            const drawer = document.getElementById('cartDrawer');
            if (drawer && window.bootstrap) {
                bootstrap.Offcanvas.getOrCreateInstance(drawer).show();
            }
        });

        spotlightCarousel.on('mouseenter focusin', '.spotlight-card', function() {
            this.classList.add('is-hovered');
        });

        spotlightCarousel.on('mouseleave focusout', '.spotlight-card', function() {
            this.classList.remove('is-hovered');
        });

        function setSpotlightTrack(track, index, animate) {
            track.style.transition = animate && !spotlightReducedMotion.matches ? `transform ${SPOTLIGHT_SLIDE_MS}ms ease-in-out` : 'none';
            track.style.transform = `translateX(-${index * 100}%)`;
        }

        function getSpotlightImageSliders() {
            const selector = spotlightCarousel.hasClass('slick-initialized') ?
                '.slick-active .spotlight-image-slider' : '.spotlight-image-slider';
            return Array.from(spotlightCarousel[0]?.querySelectorAll(selector) ?? []);
        }

        function prepareSpotlightSlide(slider) {
            const count = Number(slider.dataset.slideCount) || 1;
            const track = slider.querySelector('.spotlight-slides');
            if (!track || count < 2) return null;

            const current = Number(slider.dataset.slideIndex) || 0;
            const next = (current % count) + 1;
            const image = track.children[next];
            if (!image) return null;

            if (image.dataset.src) {
                image.src = image.dataset.src;
                delete image.dataset.src;
            }
            return { slider, track, count, current, next, image };
        }

        function advanceSpotlightSlide({ slider, track, count, current, next }) {
            // The last slide is a copy of the first image for a seamless loop.
            if (current === count) {
                setSpotlightTrack(track, 0, false);
                void track.offsetWidth;
            }

            slider.dataset.slideIndex = String(next);
            setSpotlightTrack(track, next, true);

            slider.querySelectorAll('.spotlight-slide-dots span').forEach((dot, dotIndex) => {
                dot.classList.toggle('is-active', dotIndex === next % count);
            });

            if (next === count) {
                window.setTimeout(function() {
                    if (Number(slider.dataset.slideIndex) !== count) return;
                    slider.dataset.slideIndex = '0';
                    setSpotlightTrack(track, 0, false);
                }, SPOTLIGHT_SLIDE_MS + 50);
            }
        }

        function advanceSpotlightSlides() {
            const carousel = spotlightCarousel[0];
            if (document.hidden || !carousel) return;
            const bounds = carousel.getBoundingClientRect();
            if (bounds.bottom <= 0 || bounds.top >= window.innerHeight) return;

            const slides = getSpotlightImageSliders().map(prepareSpotlightSlide).filter(Boolean);
            // Keep the group on its current images while any next image is still loading.
            if (slides.some(({ image }) => !image.complete)) return;

            const readySlides = slides.filter(({ image }) => image.naturalWidth > 0);
            readySlides.forEach(advanceSpotlightSlide);
            readySlides.forEach(({ slider }) => prepareSpotlightSlide(slider));
        }

        function restartSpotlightImageTimer() {
            window.clearInterval(spotlightImageTimer);
            const sliders = getSpotlightImageSliders();
            if (!sliders.length) return;
            const bounds = spotlightCarousel[0].getBoundingClientRect();
            if (bounds.bottom > -200 && bounds.top < window.innerHeight + 200) {
                sliders.forEach(prepareSpotlightSlide);
            }
            spotlightImageTimer = window.setInterval(advanceSpotlightSlides, SPOTLIGHT_IMAGE_INTERVAL_MS);
        }

        spotlightCarousel.on('beforeChange', function() {
            window.clearInterval(spotlightImageTimer);
        });
        spotlightCarousel.on('afterChange breakpoint', restartSpotlightImageTimer);

        loadSpotlightProducts();
        window.setInterval(function() {
            if (!document.hidden) loadSpotlightProducts();
        }, 60000);

        // 2. Countdown Timer Logic
        function startTimer(duration) {
            var timer = duration,
                hours, minutes, seconds;
            setInterval(function() {
                hours = parseInt(timer / 3600, 10);
                minutes = parseInt((timer % 3600) / 60, 10);
                seconds = parseInt(timer % 60, 10);

                $('#hrs').text(hours < 10 ? "0" + hours : hours);
                $('#min').text(minutes < 10 ? "0" + minutes : minutes);
                $('#sec').text(seconds < 10 ? "0" + seconds : seconds);

                if (--timer < 0) {
                    timer = duration;
                }
            }, 1000);
        }
        startTimer(33593); // 09:19:53 in seconds
    });
</script>

<!-- explore stylings  -->
<script>
    $(document).ready(function() {
        const labsCarousel = $('.nivis_labs_section__carousel');
        labsCarousel.slick({
            slidesToShow: 4,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 4000,
            arrows: true,
            dots: false,
            responsive: [{
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1,
                        arrows: false
                    }
                }
            ]
        });

        labsCarousel.on('mouseenter focusin', function() {
            labsCarousel.slick('slickPause');
        });
        labsCarousel.on('mouseleave focusout', function() {
            if (!this.matches(':hover') && !this.contains(document.activeElement)) {
                labsCarousel.slick('slickPlay');
            }
        });

        $('.explore_section_carousel').slick({
            slidesToShow: 4,
            slidesToScroll: 1,
            infinite: false,
            responsive: [{
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        });
    });
</script>




<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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

<!-- Elfsight Google Reviews | Untitled Google Reviews -->
<script src="https://elfsightcdn.com/platform.js" async></script>
<div class="elfsight-app-8c17be01-a274-45f5-9624-9ee479de203a" data-elfsight-app-lazy></div>
</div>


<?php include 'footer.php'; ?>
