const test = require('node:test');
const assert = require('node:assert/strict');
const buildRoutine = require('../assets/js/home-skin-routine.js');

function product(urlKey, type) {
    return { urlKey, sku: 'sku-' + urlKey, type, images: [urlKey + '.webp'], priceNumber: 499 };
}

const wash = product('olnatures-advanced-foaming-face-wash', 'Face Wash');
const serum = product('biowallice-skarstat-face-serum', 'Serum');
const brightWash = product('nivis-bright-glutathione-vit-c-face-wash', 'Face Wash');
const glow = product('nivis-glow-face-serum', 'Serum');
const nightCream = product('nivis-labs-korean-moon-light-night-cream', 'Night Cream');
const mist = product('nivis-labs-hydromist-revitalizing-face-calming-mist', 'Face Mist');
const lotion = product('nivis-labs-hydrofresh-hydrating-light-moisturiser-lotion', 'Moisturizer');
const sunscreen = product('b-uv-best-sunscreen-gel-spf-50-pa', 'Sunscreen');
const catalog = [product('hair-serum', 'Serum'), glow, nightCream, serum, wash, mist, lotion, brightWash, sunscreen];

test('each concern offers two distinct products with their catalogue links, prices and images', () => {
    const pairs = {
        acne: [wash, serum],
        pigmentation: [brightWash, glow],
        'acne-marks': [brightWash, serum],
        'dark-spots': [brightWash, sunscreen],
        'anti-ageing': [glow, nightCream],
        dehydration: [mist, lotion]
    };
    for (const [type, expected] of Object.entries(pairs)) {
        const { choices, steps } = buildRoutine(type, catalog);
        const identity = ({ sku, urlKey, images, priceNumber }) => ({ sku, urlKey, images, priceNumber });
        assert.deepEqual(choices.map(identity), expected.map(identity), type);
        for (const choice of choices) {
            assert.equal(steps.filter(step => step.product === choice).length, 1, type);
        }
    }
});

test('the three Bright Face Wash cards have different companion products even with separate category feeds', () => {
    const pigmentation = buildRoutine('pigmentation', [brightWash], [glow]);
    const marks = buildRoutine('acne-marks', [brightWash], [wash, serum]);
    const spots = buildRoutine('dark-spots', [brightWash], [product('spray', 'Sunscreen Spray'), sunscreen]);
    const routines = [pigmentation, marks, spots];
    assert.ok(routines.every(routine => routine.choices[0].urlKey === brightWash.urlKey));
    assert.deepEqual(routines.map(routine => routine.choices[1].sku), [glow.sku, serum.sku, sunscreen.sku]);
});

test('the Dark Spots sunscreen is the second choice and appears once at the end of the routine', () => {
    const { choices, steps } = buildRoutine('dark-spots', catalog);
    assert.deepEqual(steps.map(step => step.label), ['Cleanser', 'Moisturizer', 'Sunscreen']);
    assert.equal(steps.at(-1).product, choices[1]);
    assert.equal(steps.at(-1).product.sku, sunscreen.sku);
});

test('the Acne serum appears once as a serum in the Acne Marks routine', () => {
    const routine = buildRoutine('acne-marks', [brightWash, lotion, sunscreen], [wash, serum]);
    assert.equal(routine.title, 'Acne Marks');
    assert.deepEqual(routine.steps.map(step => step.label), ['Cleanser', 'Serum', 'Moisturizer', 'Sunscreen']);
    assert.equal(routine.steps[1].product.sku, serum.sku);
});

test('Anti-Aging keeps its title when the second product comes from Brightening', () => {
    const routine = buildRoutine('anti-ageing', [{ ...nightCream, displayConcern: 'Brightening' }], [glow]);
    assert.equal(routine.title, 'Anti-Aging');
    assert.equal(routine.choices[1].name, 'Korean Moon Light Night Cream');
    assert.equal(routine.steps[1].label, 'Night Cream');
});

test('old catalogue aliases cannot duplicate a product or override its current link', () => {
    const alias = product('biowallice-skarstat-face-serums', 'Serum');
    const routine = buildRoutine('acne-marks', [alias, ...catalog], [serum]);
    assert.equal(routine.choices[1].urlKey, serum.urlKey);
    assert.equal(buildRoutine('acne-marks', [alias, brightWash]).choices[1].urlKey, alias.urlKey);
});

test('missing products never introduce sample cards or unrelated catalogue items', () => {
    const partial = buildRoutine('acne-marks', [serum, serum, product('hair-serum', 'Serum')]);
    assert.deepEqual(partial.choices.map(p => p.sku), [serum.sku]);
    assert.equal(partial.steps[0].label, 'Serum');
    assert.deepEqual(buildRoutine('dark-spots', [serum, lotion]).choices, []);
    assert.deepEqual(buildRoutine('pigmentation', [serum, lotion]).choices, []);
    assert.deepEqual(buildRoutine('anti-ageing', []).choices, []);
});
