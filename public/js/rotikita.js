document.addEventListener('DOMContentLoaded', () => {
    const STORAGE_KEY = 'rotikita_cart_v1';
    const navbar = document.getElementById('mainNavbar');
    const cartCountEl = document.getElementById('cartBadgeCount');
    const cartItemsContainer = document.getElementById('cartItemsContainer');
    const cartTotalEl = document.getElementById('cartTotalAmount');
    const cartCheckoutBtn = document.getElementById('cartWhatsappCheckout');
    const cartClearBtn = document.getElementById('cartClearBtn');
    const toastEl = document.getElementById('cartToast');
    const toastBodyEl = document.getElementById('cartToastBody');

    // Sticky navbar shadow on scroll
    if (navbar) {
        const onScroll = () => {
            if (window.scrollY > 12) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    function getCart() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            return raw ? JSON.parse(raw) : [];
        } catch {
            return [];
        }
    }

    function saveCart(cart) {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(cart));
        renderCart();
    }

    function formatRupiah(amount) {
        return 'Rp' + Number(amount || 0).toLocaleString('id-ID');
    }

    function showToast(message) {
        if (!toastEl || !toastBodyEl || typeof bootstrap === 'undefined') return;
        toastBodyEl.textContent = message;
        const toast = bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 2500 });
        toast.show();
    }

    function addToCart(item, qty = 1) {
        const cart = getCart();
        const existing = cart.find(c => String(c.id) === String(item.id));
        if (existing) {
            existing.qty += qty;
        } else {
            cart.push({
                id: item.id,
                name: item.name,
                price: Number(item.price),
                image: item.image,
                qty: qty
            });
        }
        saveCart(cart);
        showToast(`${item.name} (${qty}x) ditambahkan ke keranjang.`);
    }

    function renderCart() {
        const cart = getCart();
        const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
        const totalPrice = cart.reduce((sum, item) => sum + item.price * item.qty, 0);

        if (cartCountEl) {
            cartCountEl.textContent = totalQty;
            cartCountEl.style.display = totalQty > 0 ? 'inline-flex' : 'none';
        }

        if (!cartItemsContainer || !cartTotalEl) return;

        if (cart.length === 0) {
            cartItemsContainer.innerHTML = `
                <div class="text-center py-5 px-3">
                    <div class="mb-3" style="font-size: 2.5rem; color: #D99042;">
                        <i class="bi bi-basket2"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Keranjang masih kosong</h6>
                    <p class="small text-muted mb-0">Yuk pilih roti dan pastry hangat favoritmu!</p>
                </div>
            `;
            cartTotalEl.textContent = 'Rp0';
            if (cartCheckoutBtn) {
                cartCheckoutBtn.classList.add('disabled');
                cartCheckoutBtn.setAttribute('href', '#');
            }
            return;
        }

        cartItemsContainer.innerHTML = cart.map((item, idx) => `
            <div class="rk-cart-item d-flex align-items-center gap-3 mb-3">
                <img src="${item.image}" alt="${item.name}" class="rounded-3" style="width: 60px; height: 60px; object-fit: cover; background: #FFF4E2;">
                <div class="flex-grow-1 min-w-0">
                    <div class="fw-bold text-truncate" style="color: #4B2B19;">${item.name}</div>
                    <div class="small fw-semibold" style="color: #A64218;">${formatRupiah(item.price)}</div>
                    <div class="d-flex align-items-center gap-2 mt-2">
                        <button type="button" class="rk-qty-btn" data-cart-action="dec" data-index="${idx}" aria-label="Kurangi jumlah">-</button>
                        <span class="fw-bold small px-1">${item.qty}</span>
                        <button type="button" class="rk-qty-btn" data-cart-action="inc" data-index="${idx}" aria-label="Tambah jumlah">+</button>
                    </div>
                </div>
                <button type="button" class="btn btn-sm text-danger border-0" data-cart-action="remove" data-index="${idx}" aria-label="Hapus item">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        `).join('');

        cartTotalEl.textContent = formatRupiah(totalPrice);

        if (cartCheckoutBtn) {
            const waNumber = cartCheckoutBtn.dataset.whatsapp || '6281234567890';
            const lines = cart.map(i => `- ${i.name} (${i.qty}x) = ${formatRupiah(i.price * i.qty)}`);
            const message = `Halo RotiKita Bakery, saya ingin memesan:\n${lines.join('\n')}\n\nTotal: ${formatRupiah(totalPrice)}\nMohon info ketersediaannya ya, terima kasih!`;
            cartCheckoutBtn.classList.remove('disabled');
            cartCheckoutBtn.setAttribute('href', `https://wa.me/${waNumber}?text=${encodeURIComponent(message)}`);
        }
    }

    // Add-to-cart buttons
    document.addEventListener('click', (e) => {
        const addBtn = e.target.closest('.js-add-to-cart');
        if (addBtn) {
            const qtyInputId = addBtn.dataset.qtyTarget;
            let qty = 1;
            if (qtyInputId) {
                const input = document.getElementById(qtyInputId);
                if (input) qty = Math.max(1, parseInt(input.value, 10) || 1);
            }
            addToCart({
                id: addBtn.dataset.id,
                name: addBtn.dataset.name,
                price: addBtn.dataset.price,
                image: addBtn.dataset.image
            }, qty);
            return;
        }

        const actionBtn = e.target.closest('[data-cart-action]');
        if (actionBtn) {
            const action = actionBtn.dataset.cartAction;
            const idx = parseInt(actionBtn.dataset.index, 10);
            const cart = getCart();
            if (!cart[idx]) return;

            if (action === 'inc') {
                cart[idx].qty += 1;
            } else if (action === 'dec') {
                cart[idx].qty -= 1;
                if (cart[idx].qty <= 0) cart.splice(idx, 1);
            } else if (action === 'remove') {
                cart.splice(idx, 1);
            }
            saveCart(cart);
        }
    });

    if (cartClearBtn) {
        cartClearBtn.addEventListener('click', () => {
            saveCart([]);
        });
    }

    // Detail page quantity selector
    const detailQtyInput = document.getElementById('detailQty');
    const detailQtyMinus = document.getElementById('detailQtyMinus');
    const detailQtyPlus = document.getElementById('detailQtyPlus');

    if (detailQtyInput && detailQtyMinus && detailQtyPlus) {
        detailQtyMinus.addEventListener('click', () => {
            const current = parseInt(detailQtyInput.value, 10) || 1;
            if (current > 1) detailQtyInput.value = current - 1;
        });
        detailQtyPlus.addEventListener('click', () => {
            const current = parseInt(detailQtyInput.value, 10) || 1;
            if (current < 99) detailQtyInput.value = current + 1;
        });
    }

    renderCart();
});
