/**
 * Textile & Mobile Shop ERP System - Main JavaScript
 */

const App = {
    init() {
        this.initSidebar();
        this.initAlerts();
        this.initDeleteConfirm();
        this.initFormValidation();
    },

    initSidebar() {
        const toggle = document.getElementById('sidebar-toggle');
        const sidebar = document.querySelector('.sidebar');
        if (toggle && sidebar) {
            toggle.addEventListener('click', () => sidebar.classList.toggle('open'));
        }
        // Highlight active menu
        const currentPath = window.location.pathname;
        document.querySelectorAll('.sidebar-menu a').forEach(a => {
            if (a.getAttribute('href') === currentPath) {
                a.classList.add('active');
            }
        });
    },

    initAlerts() {
        document.querySelectorAll('.alert').forEach(alert => {
            setTimeout(() => {
                alert.style.transition = 'opacity 0.3s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 300);
            }, 5000);
        });
    },

    initDeleteConfirm() {
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', (e) => {
                if (!confirm('Are you sure you want to delete this item?')) {
                    e.preventDefault();
                }
            });
        });
    },

    initFormValidation() {
        document.querySelectorAll('form[data-validate]').forEach(form => {
            form.addEventListener('submit', (e) => {
                let valid = true;
                form.querySelectorAll('[required]').forEach(input => {
                    if (!input.value.trim()) {
                        input.style.borderColor = '#ef4444';
                        valid = false;
                    } else {
                        input.style.borderColor = '';
                    }
                });
                if (!valid) e.preventDefault();
            });
        });
    },

    formatCurrency(amount) {
        return '₹ ' + parseFloat(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
    }
};

/**
 * POS Module
 */
const POS = {
    cart: [],
    products: [],

    init(products) {
        this.products = products || [];
        this.bindEvents();
        this.renderProducts();
    },

    bindEvents() {
        const barcodeInput = document.getElementById('barcode-input');
        if (barcodeInput) {
            barcodeInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    this.addByBarcode(barcodeInput.value.trim());
                    barcodeInput.value = '';
                }
            });
            barcodeInput.focus();
        }

        const searchInput = document.getElementById('product-search');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                this.filterProducts(e.target.value);
            });
        }
    },

    filterProducts(query) {
        query = query.toLowerCase();
        document.querySelectorAll('.product-tile').forEach(tile => {
            const name = tile.dataset.name.toLowerCase();
            const barcode = tile.dataset.barcode || '';
            tile.style.display = (name.includes(query) || barcode.includes(query)) ? '' : 'none';
        });
    },

    addByBarcode(barcode) {
        const product = this.products.find(p => p.barcode === barcode);
        if (product) {
            this.addToCart(product);
        } else {
            // Try API lookup
            fetch('/barcodes/scan?barcode=' + encodeURIComponent(barcode))
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        this.addToCart(data.product);
                    } else {
                        alert('Product not found for barcode: ' + barcode);
                    }
                })
                .catch(() => alert('Product not found'));
        }
    },

    addToCart(product) {
        const existing = this.cart.find(item => {
            if (product.variant_id) {
                return item.product_id === product.id && item.variant_id === product.variant_id;
            }
            return item.product_id === product.id && !item.variant_id;
        });

        if (existing) {
            existing.quantity++;
            existing.total = existing.quantity * existing.unit_price;
        } else {
            this.cart.push({
                product_id: product.id,
                variant_id: product.variant_id || null,
                imei_id: product.imei_id || null,
                name: product.name + (product.variant_label ? ' - ' + product.variant_label : ''),
                barcode: product.barcode,
                unit_price: parseFloat(product.selling_price),
                quantity: 1,
                tax_rate: parseFloat(product.tax_rate || 0),
                discount: 0,
                total: parseFloat(product.selling_price)
            });
        }

        this.renderCart();
    },

    removeFromCart(index) {
        this.cart.splice(index, 1);
        this.renderCart();
    },

    updateQuantity(index, qty) {
        qty = parseInt(qty);
        if (qty <= 0) {
            this.removeFromCart(index);
            return;
        }
        this.cart[index].quantity = qty;
        this.cart[index].total = qty * this.cart[index].unit_price - this.cart[index].discount;
        this.renderCart();
    },

    updateDiscount(index, discount) {
        discount = parseFloat(discount) || 0;
        this.cart[index].discount = discount;
        this.cart[index].total = this.cart[index].quantity * this.cart[index].unit_price - discount;
        this.renderCart();
    },

    getSubtotal() {
        return this.cart.reduce((sum, item) => sum + item.total, 0);
    },

    getTaxTotal() {
        return this.cart.reduce((sum, item) => {
            return sum + (item.total * item.tax_rate / 100);
        }, 0);
    },

    getGrandTotal() {
        return this.getSubtotal() + this.getTaxTotal();
    },

    getDiscountTotal() {
        return this.cart.reduce((sum, item) => sum + item.discount, 0);
    },

    renderCart() {
        const container = document.getElementById('cart-items');
        const subtotalEl = document.getElementById('cart-subtotal');
        const taxEl = document.getElementById('cart-tax');
        const discountEl = document.getElementById('cart-discount');
        const totalEl = document.getElementById('cart-total');
        const countEl = document.getElementById('cart-count');

        if (!container) return;

        if (this.cart.length === 0) {
            container.innerHTML = '<div style="text-align:center;padding:40px;color:#94a3b8">No items in cart</div>';
        } else {
            container.innerHTML = this.cart.map((item, i) => `
                <div class="pos-cart-item">
                    <div style="flex:1">
                        <div class="item-name">${this.escapeHtml(item.name)}</div>
                        <div class="item-qty">
                            <button onclick="POS.updateQuantity(${i}, ${item.quantity - 1})" class="btn btn-sm btn-outline">-</button>
                            <input type="number" value="${item.quantity}" min="1" style="width:50px;text-align:center;border:1px solid #e2e8f0;border-radius:4px;padding:2px"
                                onchange="POS.updateQuantity(${i}, this.value)">
                            <button onclick="POS.updateQuantity(${i}, ${item.quantity + 1})" class="btn btn-sm btn-outline">+</button>
                            x ${App.formatCurrency(item.unit_price)}
                        </div>
                    </div>
                    <div class="item-price">${App.formatCurrency(item.total)}</div>
                    <button onclick="POS.removeFromCart(${i})" style="background:none;border:none;color:#ef4444;cursor:pointer;padding:4px">&times;</button>
                </div>
            `).join('');
        }

        if (subtotalEl) subtotalEl.textContent = App.formatCurrency(this.getSubtotal());
        if (taxEl) taxEl.textContent = App.formatCurrency(this.getTaxTotal());
        if (discountEl) discountEl.textContent = App.formatCurrency(this.getDiscountTotal());
        if (totalEl) totalEl.textContent = App.formatCurrency(this.getGrandTotal());
        if (countEl) countEl.textContent = this.cart.length;
    },

    renderProducts() {
        const container = document.getElementById('product-grid');
        if (!container || !this.products.length) return;

        container.innerHTML = this.products.map(p => `
            <div class="product-tile" onclick='POS.addToCart(${JSON.stringify(p)})' data-name="${this.escapeHtml(p.name)}" data-barcode="${p.barcode || ''}">
                <div class="name">${this.escapeHtml(p.name)}</div>
                <div class="price">${App.formatCurrency(p.selling_price)}</div>
                <div style="font-size:11px;color:#94a3b8">${p.barcode || ''}</div>
            </div>
        `).join('');
    },

    checkout(paymentMethod) {
        if (this.cart.length === 0) {
            alert('Cart is empty!');
            return;
        }

        const data = {
            items: this.cart,
            payment_method: paymentMethod,
            subtotal: this.getSubtotal(),
            tax_amount: this.getTaxTotal(),
            discount_amount: this.getDiscountTotal(),
            total: this.getGrandTotal(),
            customer_id: document.getElementById('customer-select')?.value || '',
            csrf_token: document.querySelector('[name=csrf_token]')?.value || ''
        };

        fetch('/sales/store', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': data.csrf_token },
            body: JSON.stringify(data)
        })
        .then(r => r.json())
        .then(response => {
            if (response.success) {
                alert('Sale completed! Invoice: ' + response.invoice_number);
                if (response.redirect) {
                    window.open(response.redirect, '_blank');
                }
                this.cart = [];
                this.renderCart();
            } else {
                alert('Error: ' + (response.message || 'Sale failed'));
            }
        })
        .catch(err => alert('Error processing sale'));
    },

    escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }
};

/**
 * Dynamic form fields based on business type
 */
const DynamicForm = {
    init() {
        const typeSelect = document.getElementById('product-type');
        if (typeSelect) {
            typeSelect.addEventListener('change', () => this.toggleFields(typeSelect.value));
            this.toggleFields(typeSelect.value);
        }
    },

    toggleFields(type) {
        const textileFields = document.querySelectorAll('.textile-fields');
        const mobileFields = document.querySelectorAll('.mobile-fields');

        textileFields.forEach(el => el.style.display = (type === 'textile' ? '' : 'none'));
        mobileFields.forEach(el => el.style.display = (type === 'mobile' ? '' : 'none'));
    }
};

/**
 * Variant Management
 */
const VariantManager = {
    variants: [],
    counter: 0,

    addVariant() {
        this.counter++;
        const container = document.getElementById('variants-container');
        if (!container) return;

        const type = document.getElementById('product-type')?.value || 'textile';
        const html = `
            <div class="variant-row" id="variant-${this.counter}" style="display:flex;gap:10px;margin-bottom:10px;align-items:end">
                ${type === 'textile' ? `
                    <div class="form-group" style="flex:1">
                        <label>Size</label>
                        <select name="variants[${this.counter}][size]" class="form-control">
                            <option value="">Select</option>
                            <option>S</option><option>M</option><option>L</option>
                            <option>XL</option><option>XXL</option><option>Free Size</option>
                        </select>
                    </div>
                    <div class="form-group" style="flex:1">
                        <label>Color</label>
                        <input type="text" name="variants[${this.counter}][color]" class="form-control" placeholder="Color">
                    </div>
                    <div class="form-group" style="flex:1">
                        <label>Pattern</label>
                        <input type="text" name="variants[${this.counter}][pattern]" class="form-control" placeholder="Pattern">
                    </div>
                ` : `
                    <div class="form-group" style="flex:1">
                        <label>Storage</label>
                        <select name="variants[${this.counter}][storage]" class="form-control">
                            <option value="">Select</option>
                            <option>32GB</option><option>64GB</option><option>128GB</option>
                            <option>256GB</option><option>512GB</option><option>1TB</option>
                        </select>
                    </div>
                    <div class="form-group" style="flex:1">
                        <label>Color</label>
                        <input type="text" name="variants[${this.counter}][color]" class="form-control" placeholder="Color">
                    </div>
                `}
                <div class="form-group" style="flex:1">
                    <label>Purchase Price</label>
                    <input type="number" name="variants[${this.counter}][purchase_price]" class="form-control" step="0.01">
                </div>
                <div class="form-group" style="flex:1">
                    <label>Selling Price</label>
                    <input type="number" name="variants[${this.counter}][selling_price]" class="form-control" step="0.01">
                </div>
                <div class="form-group" style="flex:1">
                    <label>MRP</label>
                    <input type="number" name="variants[${this.counter}][mrp]" class="form-control" step="0.01">
                </div>
                <div class="form-group" style="flex:1">
                    <label>Stock</label>
                    <input type="number" name="variants[${this.counter}][stock]" class="form-control" value="0">
                </div>
                <button type="button" class="btn btn-danger btn-sm" onclick="VariantManager.removeVariant(${this.counter})">X</button>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
    },

    removeVariant(id) {
        document.getElementById('variant-' + id)?.remove();
    }
};

/**
 * Purchase Items Manager
 */
const PurchaseItems = {
    counter: 0,

    addItem() {
        this.counter++;
        const tbody = document.getElementById('purchase-items');
        if (!tbody) return;

        const row = document.createElement('tr');
        row.id = 'purchase-item-' + this.counter;
        row.innerHTML = `
            <td>
                <select name="items[${this.counter}][product_id]" class="form-control" required onchange="PurchaseItems.onProductChange(this, ${this.counter})">
                    <option value="">Select Product</option>
                </select>
            </td>
            <td><select name="items[${this.counter}][variant_id]" class="form-control" id="variant-select-${this.counter}"><option value="">-</option></select></td>
            <td><input type="number" name="items[${this.counter}][quantity]" class="form-control" value="1" min="1" onchange="PurchaseItems.calcRow(${this.counter})"></td>
            <td><input type="number" name="items[${this.counter}][unit_price]" class="form-control" step="0.01" value="0" onchange="PurchaseItems.calcRow(${this.counter})"></td>
            <td><input type="number" name="items[${this.counter}][tax_rate]" class="form-control" step="0.01" value="0" onchange="PurchaseItems.calcRow(${this.counter})"></td>
            <td><input type="number" name="items[${this.counter}][discount]" class="form-control" step="0.01" value="0" onchange="PurchaseItems.calcRow(${this.counter})"></td>
            <td><span id="row-total-${this.counter}">0.00</span></td>
            <td><button type="button" class="btn btn-danger btn-sm" onclick="PurchaseItems.removeItem(${this.counter})">X</button></td>
        `;

        // Populate product dropdown
        const select = row.querySelector('select');
        if (window.productList) {
            window.productList.forEach(p => {
                const opt = document.createElement('option');
                opt.value = p.id;
                opt.textContent = p.name + (p.product_code ? ' [' + p.product_code + ']' : '');
                opt.dataset.price = p.purchase_price;
                opt.dataset.tax = p.tax_rate;
                select.appendChild(opt);
            });
        }

        tbody.appendChild(row);
    },

    removeItem(id) {
        document.getElementById('purchase-item-' + id)?.remove();
        this.calcTotals();
    },

    onProductChange(select, id) {
        const opt = select.options[select.selectedIndex];
        const priceInput = select.closest('tr').querySelector('[name$="[unit_price]"]');
        const taxInput = select.closest('tr').querySelector('[name$="[tax_rate]"]');
        if (opt.dataset.price) priceInput.value = opt.dataset.price;
        if (opt.dataset.tax) taxInput.value = opt.dataset.tax;
        this.calcRow(id);
    },

    calcRow(id) {
        const row = document.getElementById('purchase-item-' + id);
        if (!row) return;
        const qty = parseFloat(row.querySelector('[name$="[quantity]"]').value) || 0;
        const price = parseFloat(row.querySelector('[name$="[unit_price]"]').value) || 0;
        const tax = parseFloat(row.querySelector('[name$="[tax_rate]"]').value) || 0;
        const disc = parseFloat(row.querySelector('[name$="[discount]"]').value) || 0;
        const subtotal = qty * price - disc;
        const taxAmt = subtotal * tax / 100;
        const total = subtotal + taxAmt;
        document.getElementById('row-total-' + id).textContent = total.toFixed(2);
        this.calcTotals();
    },

    calcTotals() {
        let subtotal = 0, taxTotal = 0, discTotal = 0;
        document.querySelectorAll('#purchase-items tr').forEach(row => {
            const qty = parseFloat(row.querySelector('[name$="[quantity]"]')?.value) || 0;
            const price = parseFloat(row.querySelector('[name$="[unit_price]"]')?.value) || 0;
            const tax = parseFloat(row.querySelector('[name$="[tax_rate]"]')?.value) || 0;
            const disc = parseFloat(row.querySelector('[name$="[discount]"]')?.value) || 0;
            const rowSub = qty * price - disc;
            subtotal += rowSub;
            taxTotal += rowSub * tax / 100;
            discTotal += disc;
        });
        const el = (id) => document.getElementById(id);
        if (el('purchase-subtotal')) el('purchase-subtotal').textContent = subtotal.toFixed(2);
        if (el('purchase-tax')) el('purchase-tax').textContent = taxTotal.toFixed(2);
        if (el('purchase-discount')) el('purchase-discount').textContent = discTotal.toFixed(2);
        if (el('purchase-total')) el('purchase-total').textContent = (subtotal + taxTotal).toFixed(2);
    }
};

// Initialize
document.addEventListener('DOMContentLoaded', () => {
    App.init();
    DynamicForm.init();
});
