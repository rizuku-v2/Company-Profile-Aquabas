document.addEventListener('DOMContentLoaded', () => {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const produkCards = document.querySelectorAll('.produk-card');

    // ─────────────────────────────────────────────
    // Helper: cek apakah sedang dalam mode dark
    // ─────────────────────────────────────────────
    const isDarkMode = () => document.documentElement.classList.contains('dark');

    // ─────────────────────────────────────────────
    // FILTER BUTTON: atur state aktif / non-aktif
    // Tailwind tidak bisa memproses prefix "dark:"
    // yang di-inject via JS, jadi pakai inline style.
    // ─────────────────────────────────────────────
    function setActiveButton(activeBtn) {
        filterBtns.forEach(btn => {
            const isActive = btn === activeBtn;
            btn.setAttribute('data-active', isActive ? 'true' : 'false');

            if (isActive) {
                btn.style.backgroundColor = '#f97316';
                btn.style.color            = '#ffffff';
                btn.style.borderColor      = '#f97316';
                btn.style.boxShadow        = '0 4px 14px rgba(249, 115, 22, 0.45)';
                btn.style.transform        = 'scale(1.07)';
                btn.style.fontWeight       = '700';
            } else {
                const dark = isDarkMode();
                btn.style.backgroundColor = dark ? '#1f2937' : '#ffffff';
                btn.style.color           = dark ? '#e0f2fe' : '#1e3a8a';
                btn.style.borderColor     = dark ? '#374151' : '#e5e7eb';
                btn.style.boxShadow       = '0 1px 4px rgba(0,0,0,0.08)';
                btn.style.transform       = 'scale(1)';
                btn.style.fontWeight      = '600';
            }
        });
    }

    // Aktifkan tombol "Semua" saat halaman dimuat
    const defaultBtn = document.querySelector('.filter-btn[data-filter="all"]');
    if (defaultBtn) setActiveButton(defaultBtn);

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            setActiveButton(btn);

            const filterValue = btn.getAttribute('data-filter');

            produkCards.forEach(card => {
                card.style.transition = 'opacity 0.3s ease, transform 0.3s ease';

                if (filterValue === 'all' || card.getAttribute('data-category') === filterValue) {
                    card.style.display = 'block';
                    setTimeout(() => {
                        card.style.opacity   = '1';
                        card.style.transform = 'scale(1)';
                    }, 50);
                } else {
                    card.style.opacity   = '0';
                    card.style.transform = 'scale(0.9)';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        });
    });

    // ─────────────────────────────────────────────
    // KERANJANG BUTTON: sinkronisasi warna SVG
    // dengan dark/light mode secara konsisten.
    // SVG pakai currentColor → cukup atur warna
    // teks button-nya, tapi Tailwind "text-white"
    // di HTML bisa konflik saat mode berganti.
    // Solusi: atur via inline style dari JS.
    // ─────────────────────────────────────────────
    function syncKeranjangButtons() {
        const keranjangBtns = document.querySelectorAll('.btn-keranjang');
        keranjangBtns.forEach(btn => {
            // Warna ikon (currentColor) selalu putih karena background oranye
            // di kedua mode — tidak perlu berubah.
            // Yang perlu dijaga: pastikan inline style tidak ada yang override.
            btn.style.color           = '#ffffff';
            btn.style.backgroundColor = '#fb923c'; // orange-400 default
        });
    }

    syncKeranjangButtons();

    // ─────────────────────────────────────────────
    // MutationObserver: pantau perubahan dark/light
    // mode (toggle class "dark" pada <html>)
    // ─────────────────────────────────────────────
    const themeObserver = new MutationObserver(() => {
        const activeBtn = document.querySelector('.filter-btn[data-active="true"]');
        if (activeBtn) setActiveButton(activeBtn);
        syncKeranjangButtons();
    });
    themeObserver.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['class']
    });

    // ─────────────────────────────────────────────
    // REVEAL ON SCROLL
    // ─────────────────────────────────────────────
    const revealElements = document.querySelectorAll('.reveal');
    const revealObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('active');
            });
        },
        { threshold: 0.1, rootMargin: '0px 0px -50px 0px' }
    );
    revealElements.forEach(el => revealObserver.observe(el));
});

// ─────────────────────────────────────────────
// PESAN SEKARANG via SweetAlert2 + WhatsApp
// ─────────────────────────────────────────────
function pesanSekarang(nama, varian) {
    Swal.fire({
        title: 'Pesan Sekarang?',
        html: `Lanjutkan ke WhatsApp untuk memesan <br><b>${nama} (${varian})</b>?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#f97316',
        cancelButtonColor:  '#1e3a8a',
        confirmButtonText: `
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 inline mr-1" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12.031 21.5c-1.636 0-3.222-.416-4.646-1.205l-5.185 1.36 1.385-5.053a9.464 9.464 0 01-1.275-4.717c0-5.238 4.262-9.5 9.5-9.5 5.24 0 9.5 4.262 9.5 9.5s-4.26 9.5-9.279 9.615zM12.031 4.385c-4.145 0-7.519 3.374-7.519 7.519 0 1.325.346 2.622 1.004 3.766l-.821 2.996 3.064-.803a7.483 7.483 0 003.801 1.026c4.143-.053 7.498-3.427 7.498-7.568 0-4.145-3.375-7.519-7.52-7.519zm4.015 10.224c-.22-.11-1.303-.644-1.505-.718-.201-.074-.348-.111-.495.111-.147.222-.569.718-.697.865-.128.148-.257.166-.477.055-.22-.11-1.04-.384-1.982-1.226-.733-.655-1.228-1.464-1.375-1.685-.147-.222-.016-.341.094-.451.099-.099.22-.259.33-.389.11-.129.147-.222.22-.37.073-.148.037-.277-.018-.388-.055-.111-.495-1.194-.678-1.635-.178-.429-.36-.37-.495-.377-.128-.007-.275-.009-.422-.009s-.385.055-.587.277c-.202.222-.77.753-.77 1.838s.789 2.133.899 2.28c.11.148 1.555 2.373 3.767 3.328 1.52.656 2.062.748 2.822.632.842-.128 2.133-.872 2.435-1.714.302-.843.302-1.564.211-1.714-.092-.148-.33-.24-.55-.35z"/>
            </svg> Ya, Pesan!`,
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const waNumber = '6281234567890';
            const message  = encodeURIComponent(
                `Halo Admin Aqua-Bas, saya tertarik untuk memesan ${nama} varian ${varian}. Apakah produk ini masih tersedia?`
            );
            window.open(`https://wa.me/${waNumber}?text=${message}`, '_blank');
        }
    });
}