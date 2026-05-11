document.querySelectorAll('.category-pill').forEach(btn => {
    btn.addEventListener('click', function () {
        document.querySelectorAll('.category-pill').forEach(b => {
            b.classList.remove('active');
        });
        this.classList.add('active');

        const filter = this.dataset.filter;
        document.querySelectorAll('.barang-card').forEach(card => {
            card.style.display = (filter === 'all' || card.dataset.kategori === filter) ? '' : 'none';
        });
    });
});
