<?php
require '../../config/db.php';
// Judul halaman untuk ditampilkan di <title> melalui header
$page_title = "Tambah Bahan Baku";
include '../../includes/header.php';
?>

<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <h2 class="text-3xl font-extrabold text-slate-800">Daftarkan Bahan Baru</h2>
        <p class="text-slate-500">Masukkan detail komoditas bahan baku untuk kebutuhan dapur.</p>
    </div>

    <div class="bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden">
        <!-- Tab Navigation -->
        <div class="border-b border-slate-200">
            <nav class="flex">
                <button type="button" id="tab-bahan" onclick="switchTab('bahan')" 
                    class="px-6 py-4 font-bold text-emerald-600 border-b-2 border-emerald-600 bg-emerald-50 transition-all">
                    Bahan Baku
                </button>
                <button type="button" id="tab-buah" onclick="switchTab('buah')" 
                    class="px-6 py-4 font-bold text-slate-500 hover:text-slate-700 transition-all">
                    Buah
                </button>
                <button type="button" id="tab-keringan" onclick="switchTab('keringan')" 
                    class="px-6 py-4 font-bold text-slate-500 hover:text-slate-700 transition-all">
                    Makanan Ringan
                </button>
            </nav>
        </div>

        <!-- Bahan Baku Form -->
        <div id="form-bahan" class="p-8 space-y-6">
            <form action="proses.php?action=insert" method="POST" class="space-y-6">
                <input type="hidden" name="tipe" value="bahan">
                
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nama Bahan Baku</label>
                    <input type="text" name="nama_bahan" placeholder="Contoh: Daging Sapi Sirloin" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-emerald-100 focus:border-emerald-500 outline-none transition-all">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Kategori</label>
                        <select name="kategori"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-emerald-100 outline-none appearance-none bg-white">
                            <option value="Karbohidrat">Karbohidrat</option>
                            <option value="Protein">Protein</option>
                            <option value="Sayuran">Sayuran</option>
                            <option value="Bumbu">Bumbu</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Satuan Ukur</label>
                        <select name="satuan"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-emerald-100 outline-none bg-white">
                            <option value="Kg">Kilogram (Kg)</option>
                            <option value="Liter">Liter</option>
                            <option value="Butir">Butir (Telur)</option>
                            <option value="Ikat">Ikat</option>
                            <option value="Pcs">PCS (Pieces)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Harga Estimasi (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-3 text-slate-400 font-bold">Rp</span>
                            <input type="number" name="harga_estimasi" placeholder="0" required
                                class="w-full pl-12 pr-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-emerald-100 outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Batas Stok Kritis (Alert)</label>
                        <input type="number" name="stok_minimal" placeholder="Contoh: 10" min="0"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-emerald-100 outline-none">
                        <p class="text-[10px] text-slate-400 mt-1 italic">* Kosongkan jika tidak ingin ada peringatan stok kritis.</p>
                    </div>
                </div>

                <div class="pt-6 flex items-center justify-end space-x-4">
                    <a href="index.php" class="text-slate-400 hover:text-slate-600 font-bold transition">Batal</a>
                    <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-emerald-200 transition-all transform hover:-translate-y-1">
                        Simpan Bahan Baru
                    </button>
                </div>
            </form>
        </div>

        <!-- Buah Form -->
        <div id="form-buah" class="p-8 space-y-6 hidden">
            <form action="proses.php?action=insert" method="POST" class="space-y-6">
                <input type="hidden" name="tipe" value="buah">
                
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nama Buah</label>
                    <input type="text" name="nama_bahan" placeholder="Contoh: Apel Malang, Pisang Cavendish" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-orange-100 focus:border-orange-500 outline-none transition-all">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Jenis Buah</label>
                        <select name="kategori"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-orange-100 outline-none appearance-none bg-white">
                            <option value="Buah Lokal">Buah Lokal</option>
                            <option value="Buah Impor">Buah Impor</option>
                            <option value="Buah Tropis">Buah Tropis</option>
                            <option value="Buah Beri">Buah Beri</option>
                            <option value="Buah Sitrus">Buah Sitrus (Jerukan)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Satuan Ukur</label>
                        <select name="satuan"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-orange-100 outline-none bg-white">
                            <option value="Kg">Kilogram (Kg)</option>
                            <option value="Butir">Butir (Satuan)</option>
                            <option value="Lusin">Lusin</option>
                            <option value="Keranjang">Keranjang</option>
                            <option value="Pak">Pak/Pack</option>
                            <option value="Pcs">PCS (Pieces)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Harga per Satuan (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-3 text-slate-400 font-bold">Rp</span>
                            <input type="number" name="harga_estimasi" placeholder="0" required
                                class="w-full pl-12 pr-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-orange-100 outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Stok Minimal (Alert)</label>
                        <input type="number" name="stok_minimal" placeholder="Contoh: 5" min="0"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-orange-100 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Kondisi Simpan</label>
                        <select name="kondisi_simpan"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-orange-100 outline-none bg-white">
                            <option value="Suhu Ruang">Suhu Ruang</option>
                            <option value="Refrigerator">Refrigerator (Dingin)</option>
                            <option value="Freezer">Freezer (Beku)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Estimasi Kadaluarsa</label>
                    <select name="estimasi_kadaluarsa"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-orange-100 outline-none bg-white">
                        <option value="1 hari">1 hari</option>
                        <option value="3 hari">3 hari</option>
                        <option value="1 minggu">1 minggu</option>
                        <option value="2 minggu">2 minggu</option>
                        <option value="1 bulan">1 bulan</option>
                        <option value="Lebih dari 1 bulan">Lebih dari 1 bulan</option>
                    </select>
                    <p class="text-[10px] text-slate-400 mt-1 italic">* Perkiraan masa simpan sebelum buah tidak layak konsumsi.</p>
                </div>

                <div class="pt-6 flex items-center justify-end space-x-4">
                    <a href="index.php" class="text-slate-400 hover:text-slate-600 font-bold transition">Batal</a>
                    <button type="submit"
                        class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-orange-200 transition-all transform hover:-translate-y-1">
                        Simpan Buah Baru
                    </button>
                </div>
            </form>
        </div>

        <!-- Keringan Form -->
        <div id="form-keringan" class="p-8 space-y-6 hidden">
            <form action="proses.php?action=insert" method="POST" class="space-y-6">
                <input type="hidden" name="tipe" value="keringan">
                
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nama Makanan Ringan</label>
                    <input type="text" name="nama_bahan" placeholder="Contoh: Kue Nastar, Kacang Mete, Rempeyek, Kerupuk" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-amber-100 focus:border-amber-500 outline-none transition-all">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Jenis Makanan Ringan</label>
                        <select name="kategori"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-amber-100 outline-none appearance-none bg-white">
                            <option value="Kue Kering">Kue Kering</option>
                            <option value="Kacang-Kacangan">Kacang-Kacangan (Mete, Goreng, dll)</option>
                            <option value="Kerupuk-Rempeyek">Kerupuk & Rempeyek</option>
                            <option value="Camilan Kering">Camilan Kering Lainnya</option>
                            <option value="Makanan Ringan">Makanan Ringan Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Satuan Ukur</label>
                        <select name="satuan"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-amber-100 outline-none bg-white">
                            <option value="Kg">Kilogram (Kg)</option>
                            <option value="Gram">Gram</option>
                            <option value="Pcs">PCS (Pieces)</option>
                            <option value="Bungkus">Bungkus</option>
                            <option value="Karung">Karung</option>
                            <option value="Dus">Dus</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Harga per Satuan (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-3 text-slate-400 font-bold">Rp</span>
                            <input type="number" name="harga_estimasi" placeholder="0" required
                                class="w-full pl-12 pr-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-amber-100 outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Stok Minimal (Alert)</label>
                        <input type="number" name="stok_minimal" placeholder="Contoh: 5" min="0"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-amber-100 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Cara Penyimpanan</label>
                        <select name="kondisi_simpan"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-amber-100 outline-none bg-white">
                            <option value="Suhu Ruang">Suhu Ruang</option>
                            <option value="Kering">Kering (Ruang Khusus)</option>
                            <option value="Vacuum Pack">Vacuum Pack</option>
                            <option value="Freezer">Freezer (Beku)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Estimasi Kadaluarsa</label>
                        <select name="estimasi_kadaluarsa"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-amber-100 outline-none bg-white">
                            <option value="1 bulan">1 bulan</option>
                            <option value="3 bulan">3 bulan</option>
                            <option value="6 bulan">6 bulan</option>
                            <option value="1 tahun">1 tahun</option>
                            <option value="Lebih dari 1 tahun">Lebih dari 1 tahun</option>
                        </select>
                        <p class="text-[10px] text-slate-400 mt-1 italic">* Perkiraan masa simpan sebelum kualitas menurun.</p>
                    </div>
                </div>

                <div class="pt-6 flex items-center justify-end space-x-4">
                    <a href="index.php" class="text-slate-400 hover:text-slate-600 font-bold transition">Batal</a>
                    <button type="submit"
                        class="bg-amber-500 hover:bg-amber-600 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-amber-200 transition-all transform hover:-translate-y-1">
                        Simpan Makanan Ringan Baru
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function switchTab(tab) {
    // Hide all forms
    document.getElementById('form-bahan').classList.add('hidden');
    document.getElementById('form-buah').classList.add('hidden');
    document.getElementById('form-keringan').classList.add('hidden');
    
    // Remove active state from all tabs
    document.getElementById('tab-bahan').classList.remove('text-emerald-600', 'border-b-2', 'border-emerald-600', 'bg-emerald-50');
    document.getElementById('tab-bahan').classList.add('text-slate-500');
    document.getElementById('tab-buah').classList.remove('text-orange-600', 'border-b-2', 'border-orange-600', 'bg-orange-50');
    document.getElementById('tab-buah').classList.add('text-slate-500');
    document.getElementById('tab-keringan').classList.remove('text-amber-600', 'border-b-2', 'border-amber-600', 'bg-amber-50');
    document.getElementById('tab-keringan').classList.add('text-slate-500');
    
    // Show selected form and activate tab
    if (tab === 'bahan') {
        document.getElementById('form-bahan').classList.remove('hidden');
        document.getElementById('tab-bahan').classList.remove('text-slate-500');
        document.getElementById('tab-bahan').classList.add('text-emerald-600', 'border-b-2', 'border-emerald-600', 'bg-emerald-50');
    } else if (tab === 'buah') {
        document.getElementById('form-buah').classList.remove('hidden');
        document.getElementById('tab-buah').classList.remove('text-slate-500');
        document.getElementById('tab-buah').classList.add('text-orange-600', 'border-b-2', 'border-orange-600', 'bg-orange-50');
    } else if (tab === 'keringan') {
        document.getElementById('form-keringan').classList.remove('hidden');
        document.getElementById('tab-keringan').classList.remove('text-slate-500');
        document.getElementById('tab-keringan').classList.add('text-amber-600', 'border-b-2', 'border-amber-600', 'bg-amber-50');
    }
}

// Form validation
function validateForm(form) {
    const namaBahan = form.querySelector('[name="nama_bahan"]');
    const kategori = form.querySelector('[name="kategori"]');
    const satuan = form.querySelector('[name="satuan"]');
    const hargaEstimasi = form.querySelector('[name="harga_estimasi"]');
    
    // Debug: Log semua nilai form
    console.log('Form validation debug:');
    console.log('nama_bahan element:', namaBahan);
    console.log('nama_bahan value:', namaBahan ? namaBahan.value : 'ELEMENT_NOT_FOUND');
    console.log('kategori value:', kategori ? kategori.value : 'ELEMENT_NOT_FOUND');
    console.log('satuan value:', satuan ? satuan.value : 'ELEMENT_NOT_FOUND');
    console.log('harga_estimasi value:', hargaEstimasi ? hargaEstimasi.value : 'ELEMENT_NOT_FOUND');
    
    // Log semua form data
    const formData = new FormData(form);
    console.log('All form data:');
    for (let [key, value] of formData.entries()) {
        console.log(`${key}: ${value}`);
    }
    
    let isValid = true;
    let errorMessage = '';
    
    // Reset error states
    form.querySelectorAll('.border-red-500').forEach(el => {
        el.classList.remove('border-red-500');
        el.classList.add('border-slate-200');
    });
    
    // Validate nama_bahan
    if (!namaBahan || !namaBahan.value || namaBahan.value.trim() === '') {
        if (namaBahan) {
            namaBahan.classList.add('border-red-500');
            namaBahan.classList.remove('border-slate-200');
        }
        errorMessage = 'Nama bahan tidak boleh kosong';
        isValid = false;
    }
    
    // Validate kategori
    if (!kategori || !kategori.value) {
        if (kategori) {
            kategori.classList.add('border-red-500');
            kategori.classList.remove('border-slate-200');
        }
        errorMessage = errorMessage || 'Kategori harus dipilih';
        isValid = false;
    }
    
    // Validate satuan
    if (!satuan || !satuan.value) {
        if (satuan) {
            satuan.classList.add('border-red-500');
            satuan.classList.remove('border-slate-200');
        }
        errorMessage = errorMessage || 'Satuan harus dipilih';
        isValid = false;
    }
    
    // Validate harga
    if (!hargaEstimasi || !hargaEstimasi.value || hargaEstimasi.value <= 0) {
        if (hargaEstimasi) {
            hargaEstimasi.classList.add('border-red-500');
            hargaEstimasi.classList.remove('border-slate-200');
        }
        errorMessage = errorMessage || 'Harga estimasi harus diisi dengan benar';
        isValid = false;
    }
    
    if (!isValid) {
        alert(errorMessage);
        console.log('Validation failed:', errorMessage);
        return false;
    }
    
    console.log('Validation passed, submitting form...');
    return true;
}

// Add validation to both forms
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, adding form listeners...');
    
    const forms = document.querySelectorAll('form');
    console.log('Found forms:', forms.length);
    
    forms.forEach((form, index) => {
        console.log(`Adding listener to form ${index + 1}:`, form);
        
        form.addEventListener('submit', function(e) {
            console.log(`Form ${index + 1} submit triggered`);
            console.log('Form action:', form.action);
            console.log('Form method:', form.method);
            
            // Debug: Log semua input values sebelum validation
            const inputs = form.querySelectorAll('input, select');
            console.log('Form inputs:');
            inputs.forEach(input => {
                console.log(`  ${input.name}: ${input.value}`);
            });
            
            if (!validateForm(form)) {
                console.log('Validation failed, preventing submit');
                e.preventDefault();
                return false;
            }
            
            console.log('Validation passed, allowing submit');
            return true;
        });
        
        // Tambahkan debugging untuk input changes
        const namaBahanInput = form.querySelector('[name="nama_bahan"]');
        if (namaBahanInput) {
            namaBahanInput.addEventListener('input', function() {
                console.log('nama_bahan changed:', this.value);
            });
            
            // Log nilai awal
            console.log('Initial nama_bahan value:', namaBahanInput.value);
        }
    });
});
</script>

<?php include '../../includes/footer.php'; ?>
