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

    <form action="{{ route('customer.bookings.store') }}" method="POST" class="space-y-6" id="booking-form">
        @csrf

        {{-- ═══════════════════════════════════════════════════
             SECTION 1: KATEGORI & LAYANAN
        ═══════════════════════════════════════════════════ --}}
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-6">
            <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Kategori &amp; Layanan</h2>

            {{-- Kategori — Visual Card Selector --}}
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">Kategori Perangkat</label>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3" id="category-cards">
                    @foreach($categories as $category)
                    <label id="card-{{ $category->id }}"
                        class="relative flex flex-col items-center gap-2 bg-slate-950 border-2 rounded-2xl p-4 cursor-pointer transition-all
                               {{ old('service_category_id') == $category->id ? 'border-indigo-500 ring-2 ring-indigo-500/30' : 'border-slate-800 hover:border-slate-600' }}">
                        <input type="radio" name="service_category_id" value="{{ $category->id }}"
                            class="sr-only category-radio"
                            {{ old('service_category_id') == $category->id ? 'checked' : '' }}
                            required>
                        @php
                            $iconMap = [
                                'laptop'   => '💻', 'komputer' => '🖥️', 'pc' => '🖥️',
                                'printer'  => '🖨️', 'hp' => '📱', 'ponsel' => '📱',
                                'tablet'   => '📱', 'jaringan' => '🌐', 'network' => '🌐',
                                'server'   => '🗄️',
                            ];
                            $icon = '🔧';
                            foreach ($iconMap as $key => $emoji) {
                                if (str_contains(strtolower($category->name), $key)) { $icon = $emoji; break; }
                            }
                        @endphp
                        <span class="text-3xl select-none">{{ $icon }}</span>
                        <span class="text-xs font-semibold text-slate-200 text-center leading-tight">{{ $category->name }}</span>
                        <span class="absolute top-2 right-2 w-4 h-4 rounded-full bg-indigo-500 text-white text-[10px] items-center justify-center
                                     {{ old('service_category_id') == $category->id ? 'flex' : 'hidden' }}"
                              data-check="{{ $category->id }}">✓</span>
                    </label>
                    @endforeach
                </div>
                <select name="service_category_id" id="service_category_id" class="hidden" required>
                    <option value=""></option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('service_category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Pilihan Service (dinamis per kategori, tanpa harga) --}}
            <div id="service_wrapper" class="{{ old('service_category_id') ? '' : 'hidden' }}">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                    Pilihan Masalah / Layanan
                </label>
                <div id="service-cards" class="grid grid-cols-1 sm:grid-cols-2 gap-3"></div>
                <p class="text-[11px] text-slate-500 mt-2">💡 Anda dapat memilih lebih dari satu masalah. Pilih yang paling mendekati kondisi perangkat Anda.</p>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════
             SECTION 2: INFORMASI PERANGKAT
        ═══════════════════════════════════════════════════ --}}
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-6">
            <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Informasi Perangkat</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="device_brand" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Merk Perangkat</label>
                    <input type="text" name="device_brand" id="device_brand" value="{{ old('device_brand') }}" required
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                        placeholder="Contoh: ASUS, HP, Epson, Canon">
                </div>
                <div>
                    <label for="device_model" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Model / Seri (Opsional)</label>
                    <input type="text" name="device_model" id="device_model" value="{{ old('device_model') }}"
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                        placeholder="Contoh: ROG G14, L120, DCP-T420W">
                </div>
            </div>

            <div>
                <label for="problem_description" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Deskripsi Kerusakan / Masalah</label>
                <textarea name="problem_description" id="problem_description" rows="4" required
                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                    placeholder="Jelaskan secara rinci kendala perangkat Anda...">{{ old('problem_description') }}</textarea>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════
             SECTION 3: LOKASI & JADWAL
        ═══════════════════════════════════════════════════ --}}
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-6">
            <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Lokasi &amp; Jadwal Service</h2>

            {{-- Tipe kunjungan --}}
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">Tipe Kunjungan</label>
                <div class="flex gap-4">
                    <label class="flex items-center bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 cursor-pointer select-none hover:border-indigo-500 transition-colors flex-grow">
                        <input type="radio" name="location_type" value="in_store" class="mr-2 text-indigo-500 focus:ring-0"
                            {{ old('location_type', 'in_store') === 'in_store' ? 'checked' : '' }}>
                        <span class="text-sm text-slate-200">🏪 Onsite (Bawa ke Toko)</span>
                    </label>
                    <label class="flex items-center bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 cursor-pointer select-none hover:border-indigo-500 transition-colors flex-grow">
                        <input type="radio" name="location_type" value="on_site" class="mr-2 text-indigo-500 focus:ring-0"
                            {{ old('location_type') === 'on_site' ? 'checked' : '' }}>
                        <span class="text-sm text-slate-200">🏠 Home Service (Panggil ke Rumah)</span>
                    </label>
                </div>
            </div>

            {{-- Alamat (hanya jika on_site) --}}
            <div id="address_container" class="{{ old('location_type') === 'on_site' ? '' : 'hidden' }} space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="district" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Kecamatan (Samarinda)</label>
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
                    <label for="service_address" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Alamat Lengkap</label>
                    <textarea name="service_address" id="service_address" rows="2"
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                        placeholder="Masukkan alamat lengkap rumah/kantor Anda">{{ old('service_address') }}</textarea>
                </div>
            </div>

            {{-- ════════════════════════════════
                 CUSTOM CALENDAR PICKER
            ════════════════════════════════ --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">
                        📅 Tanggal Rencana Perbaikan
                    </label>

                    {{-- Trigger button --}}
                    <button type="button" id="cal-trigger"
                        class="w-full flex items-center justify-between bg-slate-950 border border-slate-800 hover:border-indigo-500 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all text-left">
                        <span id="cal-display" class="text-slate-500">Pilih tanggal...</span>
                        <svg class="w-4 h-4 text-slate-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </button>
                    <input type="hidden" name="scheduled_date" id="scheduled_date" value="{{ old('scheduled_date') }}" required>
                    <p class="text-[11px] text-slate-500 mt-1">Pilih tanggal minimal H+1 dari hari ini.</p>

                    {{-- Calendar Popup --}}
                    <div id="cal-popup"
                        class="hidden z-50 bg-slate-900 border border-slate-700 rounded-2xl shadow-2xl shadow-black/50 p-4 w-72">
                        {{-- Calendar Header --}}
                        <div class="flex items-center justify-between mb-4">
                            <button type="button" id="cal-prev"
                                class="w-8 h-8 flex items-center justify-center rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 transition-colors">
                                ‹
                            </button>
                            <span id="cal-month-year" class="font-outfit font-bold text-slate-200 text-sm"></span>
                            <button type="button" id="cal-next"
                                class="w-8 h-8 flex items-center justify-center rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 transition-colors">
                                ›
                            </button>
                        </div>

                        {{-- Day Headers --}}
                        <div class="grid grid-cols-7 mb-2">
                            @foreach(['Min','Sen','Sel','Rab','Kam','Jum','Sab'] as $d)
                                <div class="text-center text-[10px] font-semibold text-slate-500 py-1">{{ $d }}</div>
                            @endforeach
                        </div>

                        {{-- Day Grid --}}
                        <div id="cal-days" class="grid grid-cols-7 gap-1"></div>

                        {{-- Quick-select month shortcuts --}}
                        <div class="mt-4 pt-3 border-t border-slate-800 grid grid-cols-3 gap-1">
                            <button type="button" class="cal-quick text-[10px] bg-slate-800 hover:bg-indigo-500/20 hover:text-indigo-400 text-slate-400 rounded-lg py-1.5 transition-colors" data-offset="0">Bln Ini</button>
                            <button type="button" class="cal-quick text-[10px] bg-slate-800 hover:bg-indigo-500/20 hover:text-indigo-400 text-slate-400 rounded-lg py-1.5 transition-colors" data-offset="1">Bln Depan</button>
                            <button type="button" class="cal-quick text-[10px] bg-slate-800 hover:bg-indigo-500/20 hover:text-indigo-400 text-slate-400 rounded-lg py-1.5 transition-colors" data-offset="2">+2 Bln</button>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="scheduled_time" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">⏰ Waktu Rencana</label>
                    <select name="scheduled_time" id="scheduled_time" required
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all">
                        <option value="">-- Pilih Jam Kunjungan --</option>
                        <option value="09:00 - 11:00" {{ old('scheduled_time') === '09:00 - 11:00' ? 'selected' : '' }}>🌅 Pagi (09:00 - 11:00)</option>
                        <option value="11:00 - 13:00" {{ old('scheduled_time') === '11:00 - 13:00' ? 'selected' : '' }}>☀️ Siang Awal (11:00 - 13:00)</option>
                        <option value="13:00 - 15:00" {{ old('scheduled_time') === '13:00 - 15:00' ? 'selected' : '' }}>🌤 Siang Akhir (13:00 - 15:00)</option>
                        <option value="15:00 - 17:00" {{ old('scheduled_time') === '15:00 - 17:00' ? 'selected' : '' }}>🌇 Sore (15:00 - 17:00)</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Submit --}}
        <div class="flex justify-end gap-4">
            <a href="{{ route('customer.dashboard') }}"
                class="px-6 py-3 bg-slate-900 border border-slate-800 text-slate-300 font-semibold rounded-xl text-sm hover:bg-slate-800 transition-colors">
                Batal
            </a>
            <button type="submit"
                class="bg-gradient-to-r from-indigo-500 to-cyan-500 hover:from-indigo-600 hover:to-cyan-600 text-slate-950 font-bold px-8 py-3 rounded-xl text-sm shadow-lg shadow-indigo-500/20 transition-all hover:scale-[1.01]">
                Kirim Pengajuan Service
            </button>
        </div>
    </form>
</div>

{{-- ════════════════════════════════════════════════════════════
     JAVASCRIPT
════════════════════════════════════════════════════════════ --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ─── DATA ─── */
    const categoriesData    = @json($categories);
    const categoryHidden    = document.getElementById('service_category_id');
    const serviceWrapper    = document.getElementById('service_wrapper');
    const serviceContainer  = document.getElementById('service-cards');

    /* ══════════════════════════════════════════════════════════
       1. KATEGORI & PILIHAN SERVICE
    ══════════════════════════════════════════════════════════ */

    function selectCategory(categoryId) {
        categoryHidden.value = categoryId;

        // Update card UI
        document.querySelectorAll('#category-cards label').forEach(lbl => {
            lbl.classList.remove('border-indigo-500', 'ring-2', 'ring-indigo-500/30');
            lbl.classList.add('border-slate-800');
        });
        const activeCard = document.getElementById('card-' + categoryId);
        if (activeCard) {
            activeCard.classList.add('border-indigo-500', 'ring-2', 'ring-indigo-500/30');
            activeCard.classList.remove('border-slate-800');
        }

        // Update checkmark
        document.querySelectorAll('[data-check]').forEach(chk => {
            chk.classList.add('hidden'); chk.classList.remove('flex');
        });
        const chk = document.querySelector('[data-check="' + categoryId + '"]');
        if (chk) { chk.classList.remove('hidden'); chk.classList.add('flex'); }

        renderServices(categoryId);
    }

    function renderServices(categoryId) {
        serviceContainer.innerHTML = '';

        const cat = categoriesData.find(c => c.id == categoryId);
        if (!cat || !cat.services || cat.services.length === 0) {
            serviceWrapper.classList.add('hidden');
            return;
        }

        serviceWrapper.classList.remove('hidden');

        // "Tidak memilih" option
        const noneWrap = createServiceCard('', 'Tidak Memilih Layanan Spesifik / Umum', 'Teknisi akan mendiagnosa secara umum', true, false);
        serviceContainer.appendChild(noneWrap);

        // Pre-selected from old input
        const oldSelected = @json(old('service_id', []));
        const oldArray = Array.isArray(oldSelected) ? oldSelected : [oldSelected];

        cat.services.forEach(svc => {
            const isSelected = oldArray.includes(String(svc.id)) || oldArray.includes(svc.id);
            const card = createServiceCard(svc.id, svc.name, svc.description, false, isSelected);
            serviceContainer.appendChild(card);
        });

        bindServiceCheckboxes();
    }

    function createServiceCard(value, name, desc, isNone, isSelected) {
        const lbl = document.createElement('label');
        const borderClass = isSelected ? 'border-indigo-500 ring-2 ring-indigo-500/20' : 'border-slate-800';
        lbl.className = `flex items-center gap-3 bg-slate-950 border-2 ${borderClass} rounded-xl p-3 cursor-pointer transition-all hover:border-indigo-400`;

        const input = document.createElement('input');
        input.type  = 'checkbox';
        input.name  = 'service_id[]';
        input.value = value;
        input.className = 'accent-indigo-500 service-checkbox flex-shrink-0';
        if (isSelected) input.checked = true;
        
        if (isNone) {
            input.classList.add('service-none-checkbox');
        }

        const textDiv = document.createElement('div');
        textDiv.innerHTML = `
            <div class="text-xs font-bold ${isNone ? 'text-slate-400' : 'text-slate-200'}">${name}</div>
            ${desc ? `<div class="text-[10px] text-slate-500 mt-0.5">${desc}</div>` : ''}
        `;

        lbl.appendChild(input);
        lbl.appendChild(textDiv);
        return lbl;
    }

    function bindServiceCheckboxes() {
        const allCheckboxes = document.querySelectorAll('.service-checkbox');
        const noneCheckbox = document.querySelector('.service-none-checkbox');

        allCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function () {
                if (this.classList.contains('service-none-checkbox') && this.checked) {
                    allCheckboxes.forEach(cb => {
                        if (cb !== this) {
                            cb.checked = false;
                            cb.closest('label').classList.remove('border-indigo-500', 'ring-2', 'ring-indigo-500/20');
                            cb.closest('label').classList.add('border-slate-800');
                        }
                    });
                } 
                else if (this.checked && noneCheckbox) {
                    noneCheckbox.checked = false;
                    noneCheckbox.closest('label').classList.remove('border-indigo-500', 'ring-2', 'ring-indigo-500/20');
                    noneCheckbox.closest('label').classList.add('border-slate-800');
                }

                const lbl = this.closest('label');
                if (this.checked) {
                    lbl.classList.add('border-indigo-500', 'ring-2', 'ring-indigo-500/20');
                    lbl.classList.remove('border-slate-800');
                } else {
                    lbl.classList.remove('border-indigo-500', 'ring-2', 'ring-indigo-500/20');
                    lbl.classList.add('border-slate-800');
                }
            });
        });
    }

    document.querySelectorAll('.category-radio').forEach(r => {
        r.addEventListener('change', () => selectCategory(r.value));
    });

    const oldCat = "{{ old('service_category_id') }}";
    if (oldCat) selectCategory(oldCat);


    /* ══════════════════════════════════════════════════════════
       2. CUSTOM CALENDAR
    ══════════════════════════════════════════════════════════ */

    const trigger    = document.getElementById('cal-trigger');
    const popup      = document.getElementById('cal-popup');
    const display    = document.getElementById('cal-display');
    const hiddenDate = document.getElementById('scheduled_date');
    const daysGrid   = document.getElementById('cal-days');
    const monthLabel = document.getElementById('cal-month-year');
    const prevBtn    = document.getElementById('cal-prev');
    const nextBtn    = document.getElementById('cal-next');

    const today      = new Date(); today.setHours(0, 0, 0, 0);
    const tomorrow   = new Date(today); tomorrow.setDate(today.getDate() + 1);

    let viewYear  = tomorrow.getFullYear();
    let viewMonth = tomorrow.getMonth();
    let selectedDate = null;

    const MONTHS_ID = ['Januari','Februari','Maret','April','Mei','Juni',
                       'Juli','Agustus','September','Oktober','November','Desember'];

    if (hiddenDate.value) {
        const parts = hiddenDate.value.split('-');
        if (parts.length === 3) {
            selectedDate = new Date(parts[0], parts[1] - 1, parts[2]);
            viewYear  = selectedDate.getFullYear();
            viewMonth = selectedDate.getMonth();
            display.textContent = formatDisplay(selectedDate);
            display.classList.remove('text-slate-500');
            display.classList.add('text-slate-100');
        }
    }

    function formatDisplay(d) {
        return `${d.getDate()} ${MONTHS_ID[d.getMonth()]} ${d.getFullYear()}`;
    }

    function renderCalendar() {
        monthLabel.textContent = `${MONTHS_ID[viewMonth]} ${viewYear}`;
        daysGrid.innerHTML = '';

        const firstDay = new Date(viewYear, viewMonth, 1).getDay();
        const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();

        for (let i = 0; i < firstDay; i++) {
            const empty = document.createElement('div');
            daysGrid.appendChild(empty);
        }

        for (let d = 1; d <= daysInMonth; d++) {
            const cellDate = new Date(viewYear, viewMonth, d);
            const isPast   = cellDate < tomorrow;
            const isToday  = cellDate.toDateString() === today.toDateString();
            const isSelected = selectedDate && cellDate.toDateString() === selectedDate.toDateString();

            const btn = document.createElement('button');
            btn.type        = 'button';
            btn.textContent = d;

            let cls = 'w-8 h-8 mx-auto flex items-center justify-center rounded-lg text-xs font-semibold transition-all ';

            if (isSelected) {
                cls += 'bg-indigo-500 text-white shadow-lg shadow-indigo-500/30';
            } else if (isPast) {
                cls += 'text-slate-700 cursor-not-allowed';
            } else if (isToday) {
                cls += 'text-indigo-400 border border-indigo-500/40 hover:bg-indigo-500/20';
            } else {
                cls += 'text-slate-300 hover:bg-slate-700/70 hover:text-white';
            }

            btn.className = cls;
            btn.disabled  = isPast;

            if (!isPast) {
                btn.addEventListener('click', function () {
                    selectedDate = cellDate;
                    const mm = String(viewMonth + 1).padStart(2, '0');
                    const dd = String(d).padStart(2, '0');
                    hiddenDate.value = `${viewYear}-${mm}-${dd}`;
                    display.textContent = formatDisplay(selectedDate);
                    display.classList.remove('text-slate-500');
                    display.classList.add('text-slate-100');
                    closePopup();
                });
            }

            const cell = document.createElement('div');
            cell.className = 'flex justify-center';
            cell.appendChild(btn);
            daysGrid.appendChild(cell);
        }
    }

    function openPopup() {
        const rect = trigger.getBoundingClientRect();
        
        popup.style.position   = 'fixed';
        
        // Calculate position to the right of the button
        let topPos = rect.top;
        let leftPos = rect.right + 16; // 16px gap to the right

        // If it goes off-screen to the right, fall back to showing it below
        if (leftPos + 300 > window.innerWidth) { // 300 is approx popup width
            leftPos = rect.left;
            topPos = rect.bottom + 8;
        }

        popup.style.top        = topPos + 'px';
        popup.style.left       = leftPos + 'px';
        
        popup.classList.remove('hidden');
        renderCalendar();
    }

    function closePopup() {
        popup.classList.add('hidden');
    }

    trigger.addEventListener('click', function (e) {
        e.stopPropagation();
        if (popup.classList.contains('hidden')) { openPopup(); }
        else { closePopup(); }
    });

    // Click outside to close
    document.addEventListener('click', function (e) {
        if (!popup.contains(e.target) && e.target !== trigger) {
            closePopup();
        }
    });

    prevBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        viewMonth--;
        if (viewMonth < 0) { viewMonth = 11; viewYear--; }
        renderCalendar();
    });

    nextBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        viewMonth++;
        if (viewMonth > 11) { viewMonth = 0; viewYear++; }
        renderCalendar();
    });

    // Quick-select buttons
    document.querySelectorAll('.cal-quick').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            const offset = parseInt(this.dataset.offset);
            const target = new Date(today.getFullYear(), today.getMonth() + offset, 1);
            viewYear  = target.getFullYear();
            viewMonth = target.getMonth();
            renderCalendar();
        });
    });


    /* ══════════════════════════════════════════════════════════
       3. FORM SUBMIT VALIDATION
    ══════════════════════════════════════════════════════════ */

    document.getElementById('booking-form').addEventListener('submit', function (e) {
        if (!categoryHidden.value) {
            e.preventDefault();
            alert('Silakan pilih kategori perangkat terlebih dahulu.');
            return;
        }
        if (!hiddenDate.value) {
            e.preventDefault();
            alert('Silakan pilih tanggal rencana perbaikan.');
            return;
        }
        const sel = new Date(hiddenDate.value);
        if (sel <= today) {
            e.preventDefault();
            alert('Tanggal perbaikan harus minimal besok (H+1).');
        }
    });


    /* ══════════════════════════════════════════════════════════
       4. LOCATION TYPE TOGGLE
    ══════════════════════════════════════════════════════════ */

    const locationRadios    = document.getElementsByName('location_type');
    const addressContainer  = document.getElementById('address_container');
    const serviceAddrInput  = document.getElementById('service_address');
    const districtSelect    = document.getElementById('district');
    const villageSelect     = document.getElementById('village');

    function loadSamarindaDistricts() {
        fetch('/location/samarinda/districts')
            .then(r => r.json())
            .then(data => {
                districtSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
                data.forEach(d => {
                    const o = document.createElement('option');
                    o.value = d.id; o.textContent = d.name;
                    if (d.id == "{{ old('district') }}") o.selected = true;
                    districtSelect.appendChild(o);
                });
                if (districtSelect.value) loadVillages(districtSelect.value);
            });
    }

    function loadVillages(districtId) {
        villageSelect.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
        villageSelect.disabled  = true;
        if (!districtId) return;
        fetch(`/location/villages/${districtId}`)
            .then(r => r.json())
            .then(data => {
                data.forEach(v => {
                    const o = document.createElement('option');
                    o.value = v.id; o.textContent = v.name;
                    if (v.id == "{{ old('village') }}") o.selected = true;
                    villageSelect.appendChild(o);
                });
                villageSelect.disabled = false;
            });
    }

    districtSelect.addEventListener('change', () => loadVillages(districtSelect.value));
    loadSamarindaDistricts();

    locationRadios.forEach(radio => {
        radio.addEventListener('change', function () {
            if (this.value === 'on_site') {
                addressContainer.classList.remove('hidden');
                serviceAddrInput.setAttribute('required', 'required');
                districtSelect.setAttribute('required', 'required');
                villageSelect.setAttribute('required', 'required');
            } else {
                addressContainer.classList.add('hidden');
                serviceAddrInput.removeAttribute('required');
                districtSelect.removeAttribute('required');
                villageSelect.removeAttribute('required');
                serviceAddrInput.value = '';
                districtSelect.value = '';
                villageSelect.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
                villageSelect.disabled = true;
            }
        });
    });

    const checkedLoc = document.querySelector('input[name="location_type"]:checked');
    if (checkedLoc && checkedLoc.value === 'on_site') {
        serviceAddrInput.setAttribute('required', 'required');
        districtSelect.setAttribute('required', 'required');
        villageSelect.setAttribute('required', 'required');
    }
});
</script>

{{-- ── Calendar Styles ── --}}
<style>
#cal-popup {
    animation: calFadeIn .15s ease;
}
@keyframes calFadeIn {
    from { opacity: 0; transform: translateY(-6px) scale(.97); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}
</style>
@endsection
