</main>
<footer class="mt-auto p-8 border-t border-slate-200 bg-white">
    <div class="flex flex-col md:flex-row justify-between items-center text-slate-400 text-sm">
        <p>&copy; <?= date('Y') ?> <span class="font-bold text-slate-600">Koperasi </span>. Hak Cipta Dilindungi.</p>
        <div class="flex space-x-6 mt-4 md:mt-0">
            <span class="flex items-center">
                <span class="w-2 h-2 bg-emerald-500 rounded-full mr-2"></span>
                System Online
            </span>
            
        </div>
    </div>
</footer>
</div>
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Logika Notifikasi Berdasarkan Parameter URL (status=...)
    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get('status');

    if (status) {
        let config = {
            icon: 'success',
            confirmButtonColor: '#10b981', // emerald-600
            timer: 3000
        };

        switch (status) {
            case 'success_add':
                config.title = 'Berhasil!';
                config.text = 'Data bahan baku baru telah terdaftar.';
                break;
            case 'success_update':
                config.title = 'Terupdate!';
                config.text = 'Perubahan data berhasil disimpan.';
                break;
            case 'stok_in_success':
                config.title = 'Stok Masuk!';
                config.text = 'Persediaan gudang berhasil bertambah.';
                break;
            case 'stok_out_success':
                config.title = 'Distribusi Berhasil!';
                config.text = 'Bahan baku telah dikirim ke unit dapur.';
                break;
            case 'success_delete':
                config.icon = 'warning';
                config.title = 'Dihapus!';
                config.text = 'Data telah dihapus dari sistem.';
                break;
            case 'error_stok':
                config.icon = 'error';
                config.title = 'Gagal!';
                config.text = 'Jumlah stok tidak mencukupi!';
                config.confirmButtonColor = '#ef4444';
                break;
        }

        if (config.title) {
            Swal.fire(config).then(() => {
                // Bersihkan URL dari parameter status agar tidak muncul alert lagi saat refresh
                const cleanUrl = window.location.protocol + "//" + window.location.host + window.location.pathname;
                window.history.replaceState({ path: cleanUrl }, '', cleanUrl);
            });
        }
    }
</script>
<script>
    const burgerBtn = document.getElementById('burger-btn');
    const closeBtn = document.getElementById('close-sidebar');
    const sidebar = document.getElementById('main-sidebar');
    const overlay = document.getElementById('sidebar-overlay');

    function toggleSidebar() {
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }

    burgerBtn.addEventListener('click', toggleSidebar);
    closeBtn.addEventListener('click', toggleSidebar);
    overlay.addEventListener('click', toggleSidebar); // Klik di area gelap untuk menutup
</script>
</body>

</html>