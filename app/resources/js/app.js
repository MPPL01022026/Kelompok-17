const CART_STORAGE_KEY = 'ayamo_cart_v1';

function readCart() {
    try {
        const parsed = JSON.parse(localStorage.getItem(CART_STORAGE_KEY) || '{}');

        return parsed && typeof parsed === 'object' ? parsed : {};
    } catch {
        return {};
    }
}

function showCartToast(message, isError = false) {
    const toast = document.createElement('div');
    toast.className = `fixed right-4 bottom-5 z-[80] rounded-full px-5 py-3 text-sm font-bold text-white shadow-2xl transition ${isError ? 'bg-red-700' : 'bg-sand-900'}`;
    toast.textContent = String(message);
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 1800);
}

if (! window.AyamoCart) {
    window.AyamoCart = {
        STORAGE_KEY: CART_STORAGE_KEY,

        getMap: readCart,

        saveMap(map) {
            localStorage.setItem(this.STORAGE_KEY, JSON.stringify(map));
            try { sessionStorage.removeItem('ayamo_cart_rehydrated'); } catch {}
            this.syncUI();
        },

        clear() {
            localStorage.removeItem(this.STORAGE_KEY);
            try { sessionStorage.removeItem('ayamo_cart_rehydrated'); } catch {}
            this.syncUI();
        },

        add(product, delta = 1) {
            const map = this.getMap();
            const stock = Math.max(0, Number.parseInt(product.stock ?? 0, 10));
            const existing = map[product.id] || {
                id: String(product.id),
                name: String(product.name),
                price: Math.max(0, Number.parseInt(product.price ?? 0, 10)),
                stock,
                qty: 0,
            };
            const nextQuantity = Math.max(0, Number.parseInt(existing.qty ?? 0, 10)) + delta;

            if (stock < 1 || nextQuantity > stock) {
                showCartToast(stock < 1 ? 'Produk sedang habis.' : `Stok tersedia hanya ${stock} porsi.`, true);
                return;
            }

            if (nextQuantity <= 0) {
                delete map[product.id];
            } else {
                map[product.id] = { ...existing, ...product, stock, qty: nextQuantity };
            }

            this.saveMap(map);
            showCartToast(`${existing.name} ditambahkan (${nextQuantity}x)`);
        },

        getSummary() {
            const items = Object.values(this.getMap()).filter((item) => Number.parseInt(item.qty ?? 0, 10) > 0);

            return items.reduce((summary, item) => {
                const quantity = Math.max(0, Number.parseInt(item.qty ?? 0, 10));
                summary.count += quantity;
                summary.total += quantity * Math.max(0, Number.parseInt(item.price ?? 0, 10));
                return summary;
            }, { count: 0, total: 0, items });
        },

        syncUI() {
            const map = this.getMap();
            const { count } = this.getSummary();

            document.querySelectorAll('[data-cart-count]').forEach((element) => {
                element.textContent = String(count);
            });

            document.querySelectorAll('[data-product-btn]').forEach((button) => {
                const quantity = Math.max(0, Number.parseInt(map[button.dataset.productBtn]?.qty ?? 0, 10));
                const label = button.querySelector('[data-product-btn-label]');

                if (label) {
                    label.textContent = quantity > 0 ? `Tambah (${quantity})` : 'Tambah';
                }
            });
        },

        async syncServer() {
            const config = window.AyamoWebCartConfig;

            if (! config?.syncUrl || ! config?.csrfToken) {
                return { ok: false, cartCount: 0, cart: null };
            }

            const body = new URLSearchParams();
            Object.values(this.getMap()).forEach((item) => {
                const quantity = Math.max(0, Number.parseInt(item.qty ?? 0, 10));
                if (quantity > 0) {
                    body.append(`quantities[${item.id}]`, String(quantity));
                }
            });

            const response = await fetch(config.syncUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                    'X-CSRF-TOKEN': config.csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: body.toString(),
            });

            if (! response.ok) {
                return { ok: false, status: response.status, cartCount: 0, cart: null };
            }

            const contentType = response.headers.get('content-type') || '';
            if (! contentType.includes('application/json')) {
                return { ok: true, cartCount: this.getSummary().count, cart: null };
            }

            const data = await response.json();

            return {
                ok: Boolean(data?.ok ?? true),
                cartCount: Number.parseInt(data?.cartCount ?? 0, 10),
                cart: data?.cart && typeof data.cart === 'object' ? data.cart : {},
            };
        },

        async rehydrateServerIfEmpty(serverCartEmpty) {
            if (! serverCartEmpty) {
                try { sessionStorage.removeItem('ayamo_cart_rehydrated'); } catch {}
                return;
            }

            if (this.getSummary().count <= 0) {
                return;
            }

            try {
                if (sessionStorage.getItem('ayamo_cart_rehydrated') === '1') {
                    return;
                }
                sessionStorage.setItem('ayamo_cart_rehydrated', '1');
            } catch {}

            try {
                const result = await this.syncServer();
                if (! result.ok) {
                    return;
                }

                if (result.cartCount > 0) {
                    window.location.reload();
                    return;
                }

                if (result.cartCount === 0 && result.cart !== null) {
                    this.clear();
                }
            } catch {}
        },
    };
}

document.addEventListener('submit', (event) => {
    const addForm = event.target.closest('form[data-local-cart]');

    if (addForm) {
        event.preventDefault();
        window.AyamoCart.add({
            id: addForm.dataset.productId,
            name: addForm.dataset.productName,
            price: Number.parseInt(addForm.dataset.productPrice ?? '0', 10),
            stock: Number.parseInt(addForm.dataset.productStock ?? '0', 10),
        });
        return;
    }

    const updateForm = event.target.closest('form[data-cart-update-form]');
    if (updateForm) {
        const map = window.AyamoCart.getMap();
        updateForm.querySelectorAll('input[name^="quantities["]').forEach((input) => {
            const productId = input.name.slice(11, -1);
            const quantity = Math.max(0, Number.parseInt(input.value || '0', 10));
            if (map[productId] && quantity > 0) {
                map[productId].qty = quantity;
            } else {
                delete map[productId];
            }
        });
        window.AyamoCart.saveMap(map);
    }
});

let cartSyncTimer = null;

function formatRupiah(value) {
    return `Rp${Math.max(0, Number.parseInt(value ?? 0, 10)).toLocaleString('id-ID')}`;
}

function scheduleServerCartSync() {
    clearTimeout(cartSyncTimer);
    cartSyncTimer = setTimeout(() => {
        window.AyamoCart?.syncServer().catch(() => {});
    }, 180);
}

function applyWebCartRowQuantity(row, nextQty, immediateSync = false) {
    const productId = row?.dataset.productId;
    const price = Math.max(0, Number.parseInt(row?.dataset.productPrice ?? '0', 10));
    const stock = Math.max(0, Number.parseInt(row?.dataset.productStock ?? '0', 10));
    const input = row?.querySelector('[data-cart-qty-input]');

    if (! row || ! productId || ! input) {
        return;
    }

    let clamped = Math.max(0, Number.parseInt(nextQty ?? 0, 10) || 0);
    if (clamped > stock) {
        clamped = stock;
        showCartToast(`Stok tersedia hanya ${stock} porsi.`, true);
    }

    input.value = String(clamped);

    const map = window.AyamoCart.getMap();
    if (clamped <= 0) {
        delete map[productId];
        row.remove();
    } else {
        map[productId] = {
            id: String(productId),
            name: String(row.dataset.productName || productId),
            price,
            stock,
            qty: clamped,
        };

        const rowSubtotal = row.querySelector('[data-cart-row-subtotal]');
        if (rowSubtotal) {
            rowSubtotal.textContent = formatRupiah(price * clamped);
        }

        const plusBtn = row.querySelector('[data-cart-step="1"]');
        if (plusBtn) {
            plusBtn.disabled = clamped >= stock;
        }
    }

    window.AyamoCart.saveMap(map);

    let totalItems = 0;
    let totalAmount = 0;
    document.querySelectorAll('[data-cart-item-row]').forEach((itemRow) => {
        const itemQty = Math.max(0, Number.parseInt(itemRow.querySelector('[data-cart-qty-input]')?.value ?? '0', 10));
        const itemPrice = Math.max(0, Number.parseInt(itemRow.dataset.productPrice ?? '0', 10));
        totalItems += itemQty;
        totalAmount += itemQty * itemPrice;
    });

    const summaryCount = document.querySelector('[data-cart-summary-count]');
    const summarySubtotal = document.querySelector('[data-cart-summary-subtotal]');
    const summaryTotal = document.querySelector('[data-cart-summary-total]');
    if (summaryCount) summaryCount.textContent = `${totalItems} Item`;
    if (summarySubtotal) summarySubtotal.textContent = formatRupiah(totalAmount);
    if (summaryTotal) summaryTotal.textContent = formatRupiah(totalAmount);

    if (totalItems === 0 || immediateSync) {
        clearTimeout(cartSyncTimer);
        window.AyamoCart.syncServer()
            .then(() => {
                if (totalItems === 0) {
                    window.location.reload();
                }
            })
            .catch(() => {
                if (totalItems === 0) {
                    window.location.reload();
                }
            });
        return;
    }

    scheduleServerCartSync();
}

document.addEventListener('click', async (event) => {
    const stepBtn = event.target.closest('button[data-cart-step]');
    if (stepBtn) {
        const row = stepBtn.closest('[data-cart-item-row]');
        const input = row?.querySelector('[data-cart-qty-input]');
        const delta = Number.parseInt(stepBtn.dataset.cartStep ?? '0', 10);
        if (row && input && delta !== 0) {
            const current = Number.parseInt(input.value || '0', 10) || 0;
            applyWebCartRowQuantity(row, current + delta);
        }
        return;
    }

    const removeBtn = event.target.closest('button[data-cart-remove]');
    if (removeBtn) {
        const row = removeBtn.closest('[data-cart-item-row]');
        if (row) {
            applyWebCartRowQuantity(row, 0, true);
        }
        return;
    }

    const link = event.target.closest('a[data-cart-sync-link]');
    if (! link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) {
        return;
    }

    event.preventDefault();
    link.setAttribute('aria-busy', 'true');
    clearTimeout(cartSyncTimer);

    try {
        await window.AyamoCart.syncServer();
    } finally {
        window.location.href = link.href;
    }
});

document.addEventListener('change', (event) => {
    const qtyInput = event.target.closest('[data-cart-qty-input]');
    if (! qtyInput) {
        return;
    }

    const row = qtyInput.closest('[data-cart-item-row]');
    if (row) {
        applyWebCartRowQuantity(row, qtyInput.value);
    }
});

window.addEventListener('storage', () => window.AyamoCart.syncUI());
window.addEventListener('pageshow', () => window.AyamoCart.syncUI());
document.addEventListener('DOMContentLoaded', () => {
    window.AyamoCart.syncUI();
    document.dispatchEvent(new CustomEvent('ayamo-cart-ready'));

    const rehydrateTarget = document.querySelector('[data-rehydrate-cart]');
    if (rehydrateTarget) {
        window.AyamoCart.rehydrateServerIfEmpty(rehydrateTarget.dataset.rehydrateCart === '1');
    }
});
