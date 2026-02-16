export function calculateLineTotal(price, qty, discount) {
    return price * qty - discount;
}

export function calculateGrandTotal(lines) {
    return lines.reduce((total, item) => {
        return total + item.total;
    }, 0);
}
