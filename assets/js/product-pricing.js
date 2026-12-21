(function (root, factory) {
    const pricing = factory();
    if (typeof module === 'object' && module.exports) module.exports = pricing;
    if (root) root.NivisPricing = pricing;
}(typeof window === 'undefined' ? null : window, function () {
    const DISCOUNT_PERCENT = 10;

    function amount(value) {
        const clean = typeof value === 'string'
            ? value.trim().replace(/^(?:Rs\.?|INR)\s*/i, '').replace(/[,\s\u20b9]/g, '')
            : value;
        const number = Number(clean);
        return Number.isFinite(number) && number > 0 ? number : 0;
    }
    function format(value) {
        const price = amount(value);
        return '₹' + price.toLocaleString('en-IN', {
            minimumFractionDigits: Number.isInteger(price) ? 0 : 2,
            maximumFractionDigits: 2
        });
    }
    function referencePrice(value) {
        // The catalogue price is already the selling price.
        return Math.round(amount(value) / (1 - DISCOUNT_PERCENT / 100) * 100) / 100;
    }
    function html(value, { showDiscount = true } = {}) {
        const price = amount(value);
        if (!price) return '';

        const current = `<span class="nivis-price-current">${format(price)}</span>`;
        if (!showDiscount) return current;

        const reference = referencePrice(price);
        if (!Number.isFinite(reference) || reference <= price) return current;

        return `<span class="nivis-price-pair">` +
            `<s class="nivis-price-reference"><span class="visually-hidden">Reference price </span>${format(reference)}</s>` +
            current +
            `<span class="nivis-price-off">${DISCOUNT_PERCENT}% OFF</span></span>`;
    }
    return { amount, format, referencePrice, html };
}));
