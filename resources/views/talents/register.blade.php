<x-app-layout>
    <div class="py-12 bg-neutral-950 text-white min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-neutral-900 border border-neutral-800 rounded-3xl p-8 shadow-2xl">
                
                <div class="mb-8 border-b border-neutral-800 pb-6">
                    <h2 class="text-2xl font-bold tracking-tight text-amber-400">Formulir Kurasi Talent Vibe Crew Indonesia</h2>
                    <p class="text-sm text-neutral-400 mt-1">Lengkapi identitas diri, pilih <span class="text-amber-400 font-semibold">3 hingga 5 Job Role</span>, alamat, spesifikasi fisik, serta 4 dokumen wajib dengan jelas.</p>
                </div>

                @if(session('success'))
                    <div class="mb-6 p-4 bg-emerald-950/50 border border-emerald-500/50 text-emerald-400 rounded-2xl text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-950/60 border border-red-500/60 text-red-300 rounded-2xl text-sm">
                        <p class="font-bold text-red-400 mb-1">Gagal mengirim! Mohon lengkapi kekurangan berikut:</p>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('talent.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" id="talentForm">
                    @csrf

                    <!-- Identitas Utama: Nama & Usia -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="md:col-span-1">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-400 mb-2">Nama Lengkap (Sesuai KTP) <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $talent->name ?? '') }}" required placeholder="Nama Lengkap Anda" class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:ring-amber-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-400 mb-2">Nama Panggilan <span class="text-red-500">*</span></label>
                            <input type="text" name="nickname" value="{{ old('nickname', $talent->nickname ?? '') }}" required placeholder="Panggilan" class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:ring-amber-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-400 mb-2">Usia (Tahun) <span class="text-red-500">*</span></label>
                            <input type="number" name="age" value="{{ old('age', $talent->age ?? '') }}" required min="17" max="50" placeholder="Contoh: 22" class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:ring-amber-400">
                        </div>
                    </div>

                    <!-- Pilihan Job Role (Checkbox: Minimal 3, Maksimal 5) -->
                    <div class="bg-neutral-950 p-6 rounded-2xl border border-neutral-800">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-amber-400 mb-3">
                            Pilih Job Role / Kategori (Pilih Min. 3, Maks. 5) <span class="text-red-500">*</span>
                        </label>
                        
                        @php
                            $selectedCategories = old('category', $talent->category ?? []);
                            if(is_string($selectedCategories)) { $selectedCategories = json_decode($selectedCategories, true) ?? []; }
                            
                            $allRoles = [
                                'SPG (Sales Promotion Girl)',
                                'SPB (Sales Promotion Boy)',
                                'Crew Event',
                                'Runner',
                                'LO (Liaison Officer)',
                                'Crew Register',
                                'Usher',
                                'Model',
                                'Brand Ambassador',
                                'MC',
                                'Host',
                                'Booth Assistant',
                                'Logistik',
                                'Security Event',
                                'Promoter',
                                'Translation / Interpreter',
                                'KOL / Influencer'
                            ];
                        @endphp

                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                            @foreach($allRoles as $role)
                                <label class="flex items-center space-x-3 p-3 bg-neutral-900 border border-neutral-800 rounded-xl cursor-pointer hover:border-amber-500/50 transition">
                                    <input type="checkbox" name="category[]" value="{{ $role }}" 
                                        {{ in_array($role, $selectedCategories) ? 'checked' : '' }}
                                        class="role-checkbox rounded border-neutral-700 text-amber-500 focus:ring-amber-500 bg-neutral-950 w-4 h-4">
                                    <span class="text-sm text-neutral-300">{{ $role }}</span>
                                </label>
                            @endforeach
                        </div>
                        <p class="text-xs text-neutral-500 mt-3" id="counterText">Dipilih: 0 dari maksimal 5 (Minimal 3)</p>
                    </div>

                    <!-- Kota Domisili & No WhatsApp -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-400 mb-2">Kota Domisili <span class="text-red-500">*</span></label>
                            <input type="text" name="city" value="{{ old('city', $talent->city ?? '') }}" required placeholder="Contoh: Jakarta Selatan" class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:ring-amber-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-400 mb-2">Nomor WhatsApp Aktif <span class="text-red-500">*</span></label>
                            <input type="text" name="phone" value="{{ old('phone', $talent->phone ?? '') }}" required placeholder="Contoh: 085771059049" class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:ring-amber-400">
                        </div>
                    </div>

                    <!-- Alamat Lengkap -->
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-400 mb-2">Alamat Lengkap (Domisili Saat Ini) <span class="text-red-500">*</span></label>
                        <textarea name="address" rows="2" required placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan..." class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:ring-amber-400">{{ old('address', $talent->address ?? '') }}</textarea>
                    </div>

                    <!-- Spesifikasi Fisik & Pengalaman -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-400 mb-2">Tinggi Badan (cm) <span class="text-red-500">*</span></label>
                            <input type="number" name="height" value="{{ old('height', $talent->height ?? '') }}" required min="140" max="220" placeholder="172" class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:ring-amber-400">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-400 mb-2">Berat Badan (kg) <span class="text-red-500">*</span></label>
                            <input type="number" name="weight" value="{{ old('weight', $talent->weight ?? '') }}" required min="35" max="150" placeholder="55" class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:ring-amber-400">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-400 mb-2">Pengalaman Event <span class="text-red-500">*</span></label>
                            <select name="experience_years" required class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:ring-amber-400">
                                <option value="">-- Pilih Pengalaman --</option>
                                <option value="Fresh / Pemula (< 1 Tahun)" {{ old('experience_years', $talent->experience_years ?? '') == 'Fresh / Pemula (< 1 Tahun)' ? 'selected' : '' }}>Fresh / Pemula (&lt; 1 Tahun)</option>
                                <option value="1 - 2 Tahun" {{ old('experience_years', $talent->experience_years ?? '') == '1 - 2 Tahun' ? 'selected' : '' }}>1 - 2 Tahun</option>
                                <option value="3 - 5 Tahun" {{ old('experience_years', $talent->experience_years ?? '') == '3 - 5 Tahun' ? 'selected' : '' }}>3 - 5 Tahun</option>
                                <option value="Lebih dari 5 Tahun" {{ old('experience_years', $talent->experience_years ?? '') == 'Lebih dari 5 Tahun' ? 'selected' : '' }}>Lebih dari 5 Tahun</option>
                            </select>
                        </div>
                    </div>

                    <!-- Bio Spesifik -->
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-400 mb-2">Bio Profesional & Riwayat Event (Min. 80 Karakter) <span class="text-red-500">*</span></label>
                        <textarea name="bio" rows="4" required minlength="80" placeholder="Sebutkan event yang pernah ditangani, brand, serta keahlian khusus..." class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:ring-amber-400">{{ old('bio', $talent->bio ?? '') }}</textarea>
                    </div>

                    <!-- Grid 4 Upload Berkas & Foto (PREVIEW BESAR & JELAS) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 border-t border-neutral-800">
                        
                        <!-- Upload CV -->
                        <div class="bg-neutral-950 p-5 rounded-2xl border border-neutral-800 flex flex-col justify-between">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-amber-400 mb-2">1. CV Profesional (PDF/DOC) <span class="text-red-500">*</span></label>
                                <input type="file" name="cv" accept=".pdf,.doc,.docx" {{ (isset($talent) && $talent->cv) ? '' : 'required' }} class="w-full text-xs text-neutral-400 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-amber-400 file:text-neutral-950 hover:file:bg-amber-300">
                            </div>
                            @if(isset($talent) && $talent->cv)
                                <div class="mt-4 pt-3 border-t border-neutral-800 flex items-center justify-between">
                                    <span class="text-xs text-neutral-400">Status: Tersimpan</span>
                                    <a href="{{ Storage::url($talent->cv) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-amber-500/10 border border-amber-500/40 text-amber-400 hover:bg-amber-500/20 text-xs font-bold transition">📄 Lihat Dokumen CV</a>
                                </div>
                            @endif
                        </div>

                        <!-- Upload Selfie -->
                        <div class="bg-neutral-950 p-5 rounded-2xl border border-neutral-800 flex flex-col justify-between">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-amber-400 mb-2">2. Foto Selfie Close-up <span class="text-red-500">*</span></label>
                                <input type="file" name="selfie_photo" accept="image/*" {{ (isset($talent) && $talent->selfie_photo) ? '' : 'required' }} class="w-full text-xs text-neutral-400 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-amber-400 file:text-neutral-950 hover:file:bg-amber-300">
                            </div>
                            @if(isset($talent) && $talent->selfie_photo)
                                <div class="mt-4 pt-3 border-t border-neutral-800 flex items-center gap-4">
                                    <img src="{{ Storage::url($talent->selfie_photo) }}" class="w-20 h-20 object-cover rounded-xl border-2 border-amber-500 shadow-md">
                                    <div class="text-xs text-neutral-400">
                                        <p class="font-semibold text-emerald-400">✓ Foto Selfie Aktif</p>
                                        <a href="{{ Storage::url($talent->selfie_photo) }}" target="_blank" class="text-amber-400 underline mt-1 block">Buka ukuran penuh</a>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Upload Full Body -->
                        <div class="bg-neutral-950 p-5 rounded-2xl border border-neutral-800 flex flex-col justify-between">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-amber-400 mb-2">3. Foto Full Body <span class="text-red-500">*</span></label>
                                <input type="file" name="fullbody_photo" accept="image/*" {{ (isset($talent) && $talent->fullbody_photo) ? '' : 'required' }} class="w-full text-xs text-neutral-400 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-amber-400 file:text-neutral-950 hover:file:bg-amber-300">
                            </div>
                            @if(isset($talent) && $talent->fullbody_photo)
                                <div class="mt-4 pt-3 border-t border-neutral-800 flex items-center gap-4">
                                    <img src="{{ Storage::url($talent->fullbody_photo) }}" class="w-20 h-28 object-cover rounded-xl border-2 border-amber-500 shadow-md">
                                    <div class="text-xs text-neutral-400">
                                        <p class="font-semibold text-emerald-400">✓ Foto Full Body Aktif</p>
                                        <a href="{{ Storage::url($talent->fullbody_photo) }}" target="_blank" class="text-amber-400 underline mt-1 block">Buka ukuran penuh</a>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Upload Foto Aksi Event -->
                        <div class="bg-neutral-950 p-5 rounded-2xl border border-neutral-800 flex flex-col justify-between">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-amber-400 mb-2">4. Foto Aksi Dokumentasi Event <span class="text-red-500">*</span></label>
                                <input type="file" name="action_photo" accept="image/*" {{ (isset($talent) && $talent->action_photo) ? '' : 'required' }} class="w-full text-xs text-neutral-400 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-amber-400 file:text-neutral-950 hover:file:bg-amber-300">
                            </div>
                            @if(isset($talent) && $talent->action_photo)
                                <div class="mt-4 pt-3 border-t border-neutral-800 flex items-center gap-4">
                                    <img src="{{ Storage::url($talent->action_photo) }}" class="w-24 h-20 object-cover rounded-xl border-2 border-amber-500 shadow-md">
                                    <div class="text-xs text-neutral-400">
                                        <p class="font-semibold text-emerald-400">✓ Foto Aksi Aktif</p>
                                        <a href="{{ Storage::url($talent->action_photo) }}" target="_blank" class="text-amber-400 underline mt-1 block">Buka ukuran penuh</a>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Input Video Profil Talenta -->
<div class="space-y-2">
    <label class="block text-xs uppercase tracking-wider text-neutral-300 font-semibold">Video Profil Talenta (Opsional)</label>
    <div class="flex items-center gap-4">
        <input type="file" name="video_profile" accept="video/mp4,video/mov,video/avi,webm" 
               class="w-full bg-neutral-950 border border-neutral-800 rounded-2xl px-4 py-3 text-xs text-neutral-300 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-extrabold file:bg-yellow-500 file:text-black hover:file:bg-yellow-400 cursor-pointer">
    </div>
    <p class="text-[11px] text-neutral-500">Format yang didukung: MP4, MOV, AVI, WEBM. Ukuran maksimal 10MB.</p>
</div>

                    </div>

                    <!-- Tombol Submit -->
                    <div class="pt-6">
                        <button type="submit" class="w-full py-4 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-neutral-950 font-bold rounded-2xl shadow-lg transition tracking-wide uppercase text-sm">
                            Kirim Data Lengkap & Kurasi Profil
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <!-- Skrip Validasi Client-side (Minimal 3, Maksimal 5 Checkbox) -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkboxes = document.querySelectorAll('.role-checkbox');
            const counterText = document.getElementById('counterText');
            const form = document.getElementById('talentForm');

            function updateCounter() {
                const checkedCount = document.querySelectorAll('.role-checkbox:checked').length;
                counterText.textContent = `Dipilih: ${checkedCount} dari maksimal 5 (Minimal 3)`;
                
                if (checkedCount >= 5) {
                    checkboxes.forEach(cb => {
                        if (!cb.checked) cb.disabled = true;
                    });
                } else {
                    checkboxes.forEach(cb => cb.disabled = false);
                }
            }

            checkboxes.forEach(cb => {
                cb.addEventListener('change', updateCounter);
            });

            form.addEventListener('submit', function(e) {
                const checkedCount = document.querySelectorAll('.role-checkbox:checked').length;
                if (checkedCount < 3) {
                    e.preventDefault();
                    alert('Anda harus memilih minimal 3 job role!');
                } else if (checkedCount > 5) {
                    e.preventDefault();
                    alert('Maksimal Anda hanya boleh memilih 5 job role!');
                }
            });

            updateCounter();
        });
    </script>
</x-app-layout>