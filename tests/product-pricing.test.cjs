const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const pricing = require('../assets/js/product-pricing.js');

test('rupee formatting retains the exact catalogue price', () => {
    assert.equal(pricing.amount('Rs. 1,000'), 1000);
    assert.equal(pricing.amount('INR 1,000.50'), 1000.5);
    assert.equal(pricing.amount('\u20b91,000'), 1000);
    assert.equal(pricing.format(1100), '\u20b91,100');
    assert.equal(pricing.format(713.9), '\u20b9713.90');
});

test('product markup shows a single catalogue price', () => {
    assert.equal(pricing.html(335), '<span class="nivis-price-current">\u20b9335</span>');
    assert.equal(pricing.html('\u20b91,249.50'), '<span class="nivis-price-current">\u20b91,249.50</span>');
    for (const price of [0, -100, null, undefined, Infinity, 'Unavailable', '<script>1000</script>']) {
        assert.equal(pricing.html(price), '');
    }
});

test('cart subtotal keeps catalogue prices for existing items and quantities', () => {
    const window = {};
    vm.runInNewContext(fs.readFileSync(require.resolve('../assets/js/graphql-client.js'), 'utf8'), { window });
    const cart = window.NivisCart.toCart([{ price: 335, quantity: 1 }, { price: 1249.10, quantity: 2 }]);
    assert.equal(cart.total, 2833.20);
    assert.equal(cart.count, 3);
});
