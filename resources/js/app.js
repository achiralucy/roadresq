// Dropdown jenis kerusakan mengikuti kategori infrastruktur
document.querySelectorAll('[data-infra-select]').forEach((infra) => {
    const damage = document.querySelector(infra.dataset.infraSelect);
    const all = Array.from(damage.querySelectorAll('option[data-infra]'));
    const sync = () => {
        all.forEach((opt) => {
            const show = opt.dataset.infra === infra.value;
            opt.hidden = !show;
            opt.disabled = !show;
        });
        if (damage.selectedOptions[0]?.disabled) damage.value = '';
    };
    infra.addEventListener('change', sync);
    sync();
});

// Ambil koordinat dari GPS browser (peta masih placeholder, jadi koordinat bisa juga diisi manual)
document.querySelectorAll('[data-geolocate]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const info = document.querySelector('#geo-info');
        if (!navigator.geolocation) {
            info.textContent = 'Browser tidak mendukung GPS, isi koordinat manual.';
            return;
        }
        info.textContent = 'Mengambil lokasi...';
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                document.querySelector('#latitude').value = pos.coords.latitude.toFixed(7);
                document.querySelector('#longitude').value = pos.coords.longitude.toFixed(7);
                info.textContent = 'Lokasi berhasil diambil (akurasi kurang lebih ' + Math.round(pos.coords.accuracy) + ' m).';
            },
            () => { info.textContent = 'Gagal mengambil lokasi. Izinkan akses lokasi atau isi manual.'; },
        );
    });
});

// Cek foto di sisi browser dulu (server tetap memvalidasi ulang)
document.querySelectorAll('input[type=file][data-max-files]').forEach((input) => {
    input.addEventListener('change', () => {
        const max = parseInt(input.dataset.maxFiles, 10);
        const errors = [];
        const files = Array.from(input.files);
        if (files.length > max) errors.push(`Maksimal ${max} foto.`);
        files.forEach((f) => {
            if (!['image/jpeg', 'image/webp'].includes(f.type)) errors.push(`${f.name}: harus JPEG atau WebP.`);
            if (f.size > 1024 * 1024) errors.push(`${f.name}: lebih dari 1 MB.`);
        });
        const box = document.querySelector(input.dataset.errorBox);
        box.textContent = errors.join(' ');
        input.setCustomValidity(errors.length ? errors.join(' ') : '');
    });
});

// Konfirmasi sebelum aksi penting
document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (e) => {
        if (!confirm(form.dataset.confirm)) e.preventDefault();
    });
});
