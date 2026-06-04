document.addEventListener('DOMContentLoaded', () => {
    if (!sessionStorage.getItem('welcomed')) {
        Swal.fire({
            title: 'Selamat Datang di Aqua-Bas!',
            text: 'Segarnya Beda, Renyahnya Nendang!',
            icon: 'info',
            confirmButtonText: 'Jelajahi',
            confirmButtonColor: '#f97316'
        });
        sessionStorage.setItem('welcomed', 'true');
    }

    const revealElements = document.querySelectorAll('.reveal');

    const revealCallback = (entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
            }
        });
    };

    const revealOptions = {
        threshold: 0.1,
        rootMargin: "0px 0px -50px 0px"
    };

    const revealObserver = new IntersectionObserver(revealCallback, revealOptions);

    revealElements.forEach(el => {
        revealObserver.observe(el);
    });
});