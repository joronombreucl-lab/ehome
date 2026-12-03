document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile navigation toggle
    const menuBtn = document.getElementById('mobileMenuBtn');
    const mainNav = document.getElementById('mainNav');
    if (menuBtn && mainNav) {
        menuBtn.addEventListener('click', () => {
            const isOpen = mainNav.classList.toggle('open');
            menuBtn.setAttribute('aria-expanded', String(isOpen));
        });
    }

    // 2. Live search suggestions via Fetch API
    const searchInput = document.getElementById('globalSearchInput');
    const suggestionsBox = document.getElementById('searchSuggestions');
    let debounceTimer = null;

    if (searchInput && suggestionsBox) {
        searchInput.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            const q = searchInput.value.trim();
            if (q.length < 2) {
                suggestionsBox.hidden = true;
                suggestionsBox.innerHTML = '';
                return;
            }
            debounceTimer = setTimeout(async () => {
                try {
                    const res = await fetch(`api/search-suggestions.php?q=${encodeURIComponent(q)}`);
                    const data = await res.json();
                    if (!data.results || data.results.length === 0) {
                        suggestionsBox.hidden = true;
                        return;
                    }
                    suggestionsBox.innerHTML = data.results.map(item => `
                        <a href="product-details.php?slug=${encodeURIComponent(item.slug)}" class="suggestion-item">
                            <img src="${item.image}" alt="">
                            <div>
                                <strong>${escapeHtml(item.name)}</strong>
                                <small>${escapeHtml(item.category)} &bull; ${escapeHtml(item.price)}</small>
                            </div>
                        </a>
                    `).join('');
                    suggestionsBox.hidden = false;
                } catch (_) {
                    suggestionsBox.hidden = true;
                }
            }, 240);
        });

        document.addEventListener('click', (e) => {
            if (!searchInput.contains(e.target) && !suggestionsBox.contains(e.target)) {
                suggestionsBox.hidden = true;
            }
        });
    }

    // 3. Product gallery thumbnail switcher
    const mainImg = document.getElementById('mainProductImg');
    const thumbBtns = document.querySelectorAll('#detailThumbs .thumb-btn');
    if (mainImg && thumbBtns.length) {
        thumbBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                mainImg.src = btn.dataset.src;
                thumbBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            });
        });
    }

    // 4. AJAX Contact Inquiry submission (falls back to standard POST if JS fails)
    const contactForm = document.getElementById('contactForm');
    const statusBox = document.getElementById('contactFormStatus');
    if (contactForm && statusBox) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = contactForm.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.textContent = 'Sending...';
            try {
                const res = await fetch(contactForm.action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: new FormData(contactForm)
                });
                const data = await res.json();
                statusBox.className = `alert ${data.ok ? 'alert-success' : 'alert-error'}`;
                statusBox.textContent = data.message;
                statusBox.hidden = false;
                if (data.ok) contactForm.reset();
            } catch (_) {
                contactForm.submit();
            } finally {
                btn.disabled = false;
                btn.textContent = 'Submit Inquiry';
            }
        });
    }

    // 5. Back-to-top button
    const topBtn = document.getElementById('backToTop');
    if (topBtn) {
        window.addEventListener('scroll', () => {
            topBtn.hidden = window.scrollY < 400;
        });
        topBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }
});

function escapeHtml(str) {
    return String(str).replace(/[&<>"']/g, m => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
    }[m]));
}