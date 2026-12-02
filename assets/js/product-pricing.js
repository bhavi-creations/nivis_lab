(function (root, factory) {
    const pricing = factory();
    if (typeof module === 'object' && module.exports) module.exports = pricing;
    if (root) root.NivisPricing = pricing;
}(typeof window === 'undefined' ? null : window, function () {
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
    function html(value) {
        const price = amount(value);
        return price ? `<span class="nivis-price-current">${format(price)}</span>` : '';
    }
    return { amount, format, html };
}));
