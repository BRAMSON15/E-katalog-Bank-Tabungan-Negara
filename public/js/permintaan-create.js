// barangsData di-inject dari blade via window.barangsData
document.addEventListener('DOMContentLoaded', function () {
    const barangs = window.barangsData || [];
    const optionsHtml = barangs.map(b =>
        `<option value="${b.id}" data-stok="${b.stok}" data-gambar="${b.gambar_url}" data-satuan="${b.satuan}">${b.nama_barang}${b.stok <= 10 ? ' ⚠️' : ''}</option>`
    ).join('');

    // Event delegation untuk select barang
    document.getElementById('itemList').addEventListener('change', function (e) {
        if (e.target.classList.contains('barang-select')) {
            handleBarangChange(e.target);
        }
    });

    // Event delegation untuk input quantity
    document.getElementById('itemList').addEventListener('input', function (e) {
        if (e.target.classList.contains('quantity-input')) {
            handleQuantityChange(e.target);
        }
    });

    // Tambah baris baru
    document.getElementById('addItem').addEventListener('click', function () {
        const row = document.createElement('div');
        row.className = 'row g-3 mb-3 item-row align-items-start p-3 bg-white rounded border mx-0 shadow-sm';
        row.innerHTML = `
            <div class="col-auto">
                <div class="barang-preview" style="width: 60px; height: 60px;">
                    <img src="/images/no-image.png" class="img-thumbnail w-100 h-100 object-fit-cover shadow-sm barang-img">
                </div>
            </div>
            <div class="col">
                <div class="row g-2">
                    <div class="col-md-8">
                        <label class="small text-muted fw-semibold mb-1">Pilih Barang</label>
                        <select name="barang_id[]" class="form-select barang-select" required>
                            <option value="">-- Pilih Barang --</option>${optionsHtml}
                        </select>
                        <div class="mt-2 d-flex align-items-center gap-2">
                            <span class="badge bg-secondary-subtle text-secondary border stock-badge">
                                Stok: <span class="stock-count">-</span>
                            </span>
                            <div class="stok-warning" style="display:none;">
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>Stok Terbatas (≤ 10)
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="small text-muted fw-semibold mb-1">Jumlah</label>
                        <div class="input-group">
                            <input type="number" name="quantity[]" class="form-control quantity-input" placeholder="0" min="1" required>
                            <span class="input-group-text bg-light small text-muted unit-text">-</span>
                        </div>
                        <small class="text-danger stok-error mt-1" style="display:none;">
                            <i class="bi bi-x-circle me-1"></i>Melebihi stok
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-auto pt-4">
                <button type="button" class="btn btn-outline-danger btn-sm remove-row"><i class="bi bi-trash"></i></button>
            </div>`;
        document.getElementById('itemList').appendChild(row);
        updateRemoveButtons();
    });

    // Hapus baris
    document.getElementById('itemList').addEventListener('click', function (e) {
        if (e.target.closest('.remove-row')) {
            e.target.closest('.item-row').remove();
            updateRemoveButtons();
        }
    });

    function handleBarangChange(selectEl) {
        const row = selectEl.closest('.item-row');
        const warning = row.querySelector('.stok-warning');
        const img = row.querySelector('.barang-img');
        const stockCount = row.querySelector('.stock-count');
        const unitText = row.querySelector('.unit-text');
        
        const selectedOption = selectEl.options[selectEl.selectedIndex];
        
        if (selectEl.value === "") {
            img.src = "/images/no-image.png";
            stockCount.textContent = "-";
            unitText.textContent = "-";
            warning.style.display = 'none';
            return;
        }

        const stok = parseInt(selectedOption.dataset.stok || 0);
        const gambar = selectedOption.dataset.gambar || "/images/no-image.png";
        const satuan = selectedOption.dataset.satuan || "-";

        img.src = gambar;
        stockCount.textContent = `${stok} ${satuan}`;
        unitText.textContent = satuan;

        if (stok > 0 && stok <= 10) {
            warning.style.display = 'block';
        } else {
            warning.style.display = 'none';
        }

        // Reset validasi quantity saat ganti barang
        const qtyInput = row.querySelector('.quantity-input');
        if (qtyInput.value) {
            handleQuantityChange(qtyInput);
        }
    }

    function handleQuantityChange(inputEl) {
        const row = inputEl.closest('.item-row');
        const selectEl = row.querySelector('.barang-select');
        const errorEl = row.querySelector('.stok-error');
        const selectedOption = selectEl.options[selectEl.selectedIndex];
        const stok = parseInt(selectedOption.dataset.stok || 0);
        const qty = parseInt(inputEl.value || 0);

        if (qty > stok) {
            errorEl.style.display = 'block';
            inputEl.classList.add('is-invalid');
        } else {
            errorEl.style.display = 'none';
            inputEl.classList.remove('is-invalid');
        }
    }

    function updateRemoveButtons() {
        const rows = document.querySelectorAll('.item-row');
        rows.forEach(row => {
            row.querySelector('.remove-row').disabled = rows.length === 1;
        });
    }

    // Trigger check untuk baris pertama jika sudah ada value
    const firstSelect = document.querySelector('.barang-select');
    if (firstSelect && firstSelect.value) {
        handleBarangChange(firstSelect);
    }
});
