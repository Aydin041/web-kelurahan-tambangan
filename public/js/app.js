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
});
