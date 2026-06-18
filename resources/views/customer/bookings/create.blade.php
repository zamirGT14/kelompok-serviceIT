@extends('layouts.customer')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Buat Booking Perbaikan Baru</h1>
        <p class="text-sm text-slate-400 mt-1">Silakan isi form di bawah ini secara lengkap untuk mengajukan service perangkat IT Anda</p>
    </div>

    @if($errors->any())
        <div class="bg-red-950/50 border border-red-500/50 rounded-xl p-4 text-sm text-red-200">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('customer.bookings.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Device & Category -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-6">
            <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Kategori & Layanan</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="service_category_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Kategori Perangkat</label>
                    <select name="service_category_id" id="service_category_id" required
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('service_category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="service_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Pilihan Service (Opsional)</label>
                    <select name="service_id" id="service_id"
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all">
                        <option value="">-- Pilih Layanan Detail --</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Device Info -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-6">
            <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Informasi Perangkat</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="device_type" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Tipe Perangkat</label>
                    <input type="text" name="device_type" id="device_type" value="{{ old('device_type') }}" required
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                        placeholder="Contoh: Laptop, Printer, PC">
                </div>

                <div>
                    <label for="device_brand" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Merk Perangkat</label>
                    <input type="text" name="device_brand" id="device_brand" value="{{ old('device_brand') }}" required
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                        placeholder="Contoh: ASUS, HP, Epson">
                </div>

                <div>
                    <label for="device_model" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Model / Seri (Opsional)</label>
                    <input type="text" name="device_model" id="device_model" value="{{ old('device_model') }}"
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                        placeholder="Contoh: ROG Zephyrus G14">
                </div>
            </div>

            <div>
                <label for="problem_description" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Deskripsi Kerusakan / Masalah</label>
                <textarea name="problem_description" id="problem_description" rows="4" required
                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                    placeholder="Jelaskan secara rinci kendala perangkat Anda. Contoh: Layar laptop blank hitam tapi lampu indikator menyala. Sering mati mendadak saat render video.">{{ old('problem_description') }}</textarea>
            </div>
        </div>

        <!-- Location & Scheduling -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-6">
            <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Lokasi & Jadwal Service</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">Tipe Kunjungan</label>
                    <div class="flex gap-4">
                        <label class="flex items-center bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 cursor-pointer select-none hover:border-indigo-500 transition-colors flex-grow">
                            <input type="radio" name="location_type" value="in_store" class="mr-2 text-indigo-500 focus:ring-0" 
                                {{ old('location_type', 'in_store') === 'in_store' ? 'checked' : '' }}>
                            <span class="text-sm text-slate-200">Onsite (Bawa ke Toko)</span>
                        </label>
                        <label class="flex items-center bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 cursor-pointer select-none hover:border-indigo-500 transition-colors flex-grow">
                            <input type="radio" name="location_type" value="on_site" class="mr-2 text-indigo-500 focus:ring-0" 
                                {{ old('location_type') === 'on_site' ? 'checked' : '' }}>
                            <span class="text-sm text-slate-200">Home Service (Panggil ke Rumah)</span>
                        </label>
                    </div>
                </div>

                <div id="address_container" class="{{ old('location_type') === 'on_site' ? '' : 'hidden' }} space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="district" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Kecamatan (Khusus Samarinda)</label>
                            <select name="district" id="district"
                                class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all">
                                <option value="">-- Pilih Kecamatan --</option>
                            </select>
                        </div>
                        <div>
                            <label for="village" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Kelurahan / Desa</label>
                            <select name="village" id="village" disabled
                                class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all disabled:opacity-50">
                                <option value="">-- Pilih Kelurahan --</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="service_address" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Alamat Lengkap Kunjungan</label>
                        <textarea name="service_address" id="service_address" rows="2"
                            class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                            placeholder="Masukkan alamat lengkap rumah/kantor Anda">{{ old('service_address') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                <div>
                    <label for="scheduled_date" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Tanggal Rencana Perbaikan</label>
                    <input type="date" name="scheduled_date" id="scheduled_date" value="{{ old('scheduled_date') }}" required
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all">
                </div>

                <div>
                    <label for="scheduled_time" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Waktu Rencana</label>
                    <select name="scheduled_time" id="scheduled_time" required
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all">
                        <option value="">-- Pilih Jam Kunjungan --</option>
                        <option value="09:00 - 11:00" {{ old('scheduled_time') === '09:00 - 11:00' ? 'selected' : '' }}>Pagi (09:00 - 11:00)</option>
                        <option value="11:00 - 13:00" {{ old('scheduled_time') === '11:00 - 13:00' ? 'selected' : '' }}>Siang Awal (11:00 - 13:00)</option>
                        <option value="13:00 - 15:00" {{ old('scheduled_time') === '13:00 - 15:00' ? 'selected' : '' }}>Siang Akhir (13:00 - 15:00)</option>
                        <option value="15:00 - 17:00" {{ old('scheduled_time') === '15:00 - 17:00' ? 'selected' : '' }}>Sore (15:00 - 17:00)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end gap-4">
            <a href="{{ route('customer.dashboard') }}" class="px-6 py-3 bg-slate-900 border border-slate-800 text-slate-300 font-semibold rounded-xl text-sm hover:bg-slate-800 transition-colors">
                Batal
            </a>
            <button type="submit" 
                class="bg-gradient-to-r from-indigo-500 to-cyan-500 hover:from-indigo-600 hover:to-cyan-600 text-slate-950 font-bold px-8 py-3 rounded-xl text-sm shadow-lg shadow-indigo-500/20 transition-all hover:scale-[1.01]">
                Kirim Pengajuan Service
            </button>
        </div>
    </form>
</div>

<!-- Dynamic category -> service filtration & dynamic location loading -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const categories = @json($categories);
        const categorySelect = document.getElementById('service_category_id');
        const serviceSelect = document.getElementById('service_id');
        const locationRadios = document.getElementsByName('location_type');
        const addressContainer = document.getElementById('address_container');
        const serviceAddressInput = document.getElementById('service_address');
        const districtSelect = document.getElementById('district');
        const villageSelect = document.getElementById('village');

        // Filter services on category change
        categorySelect.addEventListener('change', function() {
            const categoryId = this.value;
            serviceSelect.innerHTML = '<option value="">-- Pilih Layanan Detail --</option>';

            if (categoryId) {
                const selectedCategory = categories.find(cat => cat.id == categoryId);
                if (selectedCategory && selectedCategory.services) {
                    selectedCategory.services.forEach(service => {
                        const option = document.createElement('option');
                        option.value = service.id;
                        option.textContent = `${service.name} - Rp ${parseFloat(service.price).toLocaleString('id-ID')}`;
                        
                        // Old input matching
                        if (service.id == "{{ old('service_id') }}") {
                            option.selected = true;
                        }
                        
                        serviceSelect.appendChild(option);
                    });
                }
            }
        });

        // Trigger change once to load old values if validation failed
        if (categorySelect.value) {
            categorySelect.dispatchEvent(new Event('change'));
        }

        // Fetch Samarinda Districts
        function loadSamarindaDistricts() {
            fetch('/location/samarinda/districts')
                .then(response => response.json())
                .then(data => {
                    districtSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
                    data.forEach(district => {
                        const option = document.createElement('option');
                        option.value = district.id;
                        option.textContent = district.name;
                        
                        if (district.id == "{{ old('district') }}") {
                            option.selected = true;
                        }
                        
                        districtSelect.appendChild(option);
                    });
                    
                    if (districtSelect.value) {
                        loadVillages(districtSelect.value);
                    }
                })
                .catch(error => console.error('Error fetching Samarinda districts:', error));
        }

        // Fetch Villages based on District
        function loadVillages(districtId) {
            villageSelect.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
            villageSelect.disabled = true;

            if (districtId) {
                fetch(`/location/villages/${districtId}`)
                    .then(response => response.json())
                    .then(data => {
                        data.forEach(village => {
                            const option = document.createElement('option');
                            option.value = village.id;
                            option.textContent = village.name;
                            
                            if (village.id == "{{ old('village') }}") {
                                option.selected = true;
                            }
                            
                            villageSelect.appendChild(option);
                        });
                        villageSelect.disabled = false;
                    })
                    .catch(error => console.error('Error fetching villages:', error));
            }
        }

        districtSelect.addEventListener('change', function() {
            loadVillages(this.value);
        });

        // Initialize Samarinda districts loading
        loadSamarindaDistricts();

        // Toggle address display based on location type
        locationRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.value === 'on_site') {
                    addressContainer.classList.remove('hidden');
                    serviceAddressInput.setAttribute('required', 'required');
                    districtSelect.setAttribute('required', 'required');
                    villageSelect.setAttribute('required', 'required');
                } else {
                    addressContainer.classList.add('hidden');
                    serviceAddressInput.removeAttribute('required');
                    districtSelect.removeAttribute('required');
                    villageSelect.removeAttribute('required');
                    serviceAddressInput.value = '';
                    districtSelect.value = '';
                    villageSelect.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
                    villageSelect.disabled = true;
                }
            });
        });

        // Initial setup for required attributes on load
        const checkedLocation = document.querySelector('input[name="location_type"]:checked');
        if (checkedLocation && checkedLocation.value === 'on_site') {
            serviceAddressInput.setAttribute('required', 'required');
            districtSelect.setAttribute('required', 'required');
            villageSelect.setAttribute('required', 'required');
        }
    });
</script>
@endsection
