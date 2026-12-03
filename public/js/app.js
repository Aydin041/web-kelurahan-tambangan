document.addEventListener('DOMContentLoaded', () => {
    const navToggle = document.querySelector('[data-nav-toggle]');
    const navMenu = document.querySelector('[data-nav-menu]');

    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            const terbuka = navMenu.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
        });
    }

    const kontakSelect = document.querySelector('[data-kontak-mode]');
    const waGroup = document.querySelector('[data-wa-group]');
    const kelurahanInfo = document.querySelector('[data-kelurahan-info]');

    if (kontakSelect) {
        const perbaruiKontakField = () => {
            const nilai = kontakSelect.value;
            if (waGroup) {
                waGroup.classList.toggle('hidden-field', nilai !== 'whatsapp');
            }
            if (kelurahanInfo) {
                kelurahanInfo.classList.toggle('hidden-field', nilai !== 'via_kelurahan');
            }
        };

        perbaruiKontakField();
        kontakSelect.addEventListener('change', perbaruiKontakField);
    }

    const modal = document.getElementById('galeri-modal');
    const modalImg = document.getElementById('galeri-modal-img');
    const modalTitle = document.getElementById('galeri-modal-title');
    const modalClose = document.getElementById('galeri-modal-close');

    if (modal && modalImg && modalTitle) {
        document.querySelectorAll('[data-zoom-src]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const src = btn.getAttribute('data-zoom-src');
                if (!src) return;
                modalImg.src = src;
                modalImg.alt = btn.getAttribute('data-zoom-title') || '';
                modalTitle.textContent = btn.getAttribute('data-zoom-title') || '';
                modal.showModal();
            });
        });

        if (modalClose) {
            modalClose.addEventListener('click', () => modal.close());
        }

        modal.addEventListener('click', (e) => {
            if (e.target === modal) modal.close();
        });
    }
});
