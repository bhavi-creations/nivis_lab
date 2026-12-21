// Keep the catalogue identifiers, images and prices when sharing a product across concerns.
function buildHomeSkinRoutine(type, products, assigned = []) {
    const titles = {
        acne: 'Acne',
        pigmentation: 'Pigmentation',
        'acne-marks': 'Acne Marks',
        'dark-spots': 'Dark Spots',
        'anti-ageing': 'Anti-Aging',
        dehydration: 'Dehydration'
    };
    const catalog = [...products, ...assigned];
    const slug = value => String(value || '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
    const find = (...keys) => {
        for (const key of keys) {
            const match = catalog.find(product => slug(product.urlKey || product.url_key) === key || slug(product.sku) === key);
            if (match) return match;
        }
    };
    const choices = [];
    const steps = [];
    const seen = new Set();
    function add(label, product, { name, choice = true } = {}) {
        if (!product) return;
        const key = slug(product.sku || product.id || product.urlKey || product.url_key || product.name);
        if (!key || seen.has(key)) return;
        seen.add(key);
        const item = name ? { ...product, name } : product;
        if (choice) choices.push(item);
        steps.push({ label, product: item });
    }

    const skarstat = find('biowallice-skarstat-face-serum', 'biowallice-skarstat-face-serums');
    const acneSerum = skarstat || assigned.find(product => /serum/i.test(product.type));
    const glow = find('nivis-glow-face-serum');
    const uvBest = find('b-uv-best-sunscreen-gel-spf-50-pa', 'nluv01');
    const sunscreen = uvBest || catalog.find(product => /\bsunscreen\b/i.test(product.type || product.name));
    const lotion = find('nivis-labs-hydrofresh-hydrating-light-moisturiser-lotion')
        || catalog.find(product => /^moisturi[sz]er$/i.test(product.type));

    switch (type) {
        case 'acne':
            add('Cleanser', find('olnatures-advanced-foaming-face-wash') || assigned.find(p => /face wash|cleanser/i.test(p.type)));
            add('Serum', acneSerum, { name: skarstat && 'BioWallice SKARSTAT Face Serum' });
            break;
        case 'pigmentation':
        case 'acne-marks':
        case 'dark-spots':
            add('Cleanser', find('nivis-bright-glutathione-vit-c-face-wash'), { name: 'Nivis Bright Face Wash' });
            if (type === 'pigmentation') {
                add('Serum', glow, { name: 'Nivis Glow Face Serum' });
            } else if (type === 'acne-marks') {
                add('Serum', acneSerum, { name: skarstat && 'BioWallice SKARSTAT Face Serum' });
            }
            // For Dark Spots the SPF is the second card but still the last routine step.
            add('Moisturizer', lotion, { choice: false });
            add('Sunscreen', sunscreen, {
                name: uvBest && 'UV Best Sunscreen Gel SPF 50 PA++++',
                choice: type === 'dark-spots'
            });
            break;
        case 'anti-ageing':
            add('Serum', glow || assigned.find(p => /serum/i.test(p.type)));
            add('Night Cream', find('nivis-labs-korean-moon-light-night-cream', 'nivis-labs-korean-moon-light-night-creams',
                'nivis-labs-korean-moon-light-night-cream-dehydration'), { name: 'Korean Moon Light Night Cream' });
            break;
        case 'dehydration':
            add('Face Mist', find('nivis-labs-hydromist-revitalizing-face-calming-mist') || assigned.find(p => /mist/i.test(p.type)));
            add('Moisturizer', lotion);
            break;
    }

    return { title: titles[type], choices, steps };
}

if (typeof module === 'object' && module.exports) module.exports = buildHomeSkinRoutine;
