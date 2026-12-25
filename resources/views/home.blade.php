@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section id="beranda" class="bg-light-primary text-white">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 py-12 md:py-20 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
            <div class="lg:col-span-7 flex flex-col gap-5">
                <div class="inline-flex items-center self-start px-3 py-1 rounded-sm bg-accent text-on-accent">
                    <span class="text-xs font-bold tracking-wide">Portal Resmi Riset &amp; Pengabdian</span>
                </div>
                <h1 class="font-[family-name:var(--font-headline)] text-3xl md:text-5xl font-bold leading-tight text-balance">
                    Mendorong Riset Unggul dan Pengabdian Masyarakat Berdampak
                </h1>
                <p class="text-base md:text-lg text-light-primary-container max-w-prose">
                    Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM) Universitas Nusantara Cendekia memfasilitasi pendanaan hibah, publikasi ilmiah, dan hilirisasi inovasi bagi sivitas akademika.
                </p>
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2">
                    <a href="{{ route('hibah') }}" class="inline-flex items-center justify-center gap-2 bg-accent text-on-accent px-5 py-3 rounded font-bold text-sm hover:bg-[#ddb52f] transition-colors">
                        <span>Lihat Info Hibah</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </a>
                    <a href="#pengumuman" class="inline-flex items-center justify-center gap-2 border border-light-primary-container text-white px-5 py-3 rounded font-bold text-sm hover:bg-light-tertiary transition-colors">
                        <span>Panduan Pengajuan</span>
                    </a>
                </div>
            </div>
            <div class="lg:col-span-5">
                <div class="rounded-lg overflow-hidden border-2 border-accent shadow-lg">
                    <img src="https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=900&q=80" alt="Gedung kampus Universitas Nusantara Cendekia" class="w-full h-56 md:h-80 object-cover">
                </div>
            </div>
        </div>
    </section>

    <section class="bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 py-12 md:py-16 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-4">
                <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-white p-2 max-w-sm mx-auto lg:max-w-none">
                    <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=700&q=80" alt="Prof. Dr. Ir. Hendra Wijaya, M.Sc., Kepala LPPM" class="w-full h-72 md:h-80 object-cover object-top rounded">
                </div>
            </div>
            <div class="lg:col-span-8 flex flex-col gap-4">
                <div class="w-12 h-1 bg-accent"></div>
                <h2 class="font-[family-name:var(--font-headline)] text-2xl md:text-3xl font-bold text-light-primary">Sambutan Kepala LPPM</h2>
                <p class="text-base md:text-lg text-light-on-surface max-w-prose leading-relaxed">
                    "Pada tahun {{ date('Y') }}, LPPM memperluas pendanaan riset terapan dan pengabdian desa binaan agar karya ilmiah dosen berdampak nyata bagi masyarakat. Kami mengajak seluruh sivitas akademika untuk berkolaborasi menghadirkan inovasi yang bermanfaat."
                </p>
                <div class="pt-2">
                    <p class="font-bold text-light-primary text-lg">Prof. Dr. Ir. Hendra Wijaya, M.Sc.</p>
                    <p class="text-sm text-light-on-surface-variant">Kepala Lembaga Penelitian dan Pengabdian kepada Masyarakat</p>
                </div>
            </div>
        </div>
    </section>

    <section id="hibah-terbaru" class="bg-light-surface">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 py-12 md:py-16 flex flex-col gap-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-light-outline-variant pb-4">
                <div class="flex flex-col gap-1">
                    <h2 class="font-[family-name:var(--font-headline)] text-2xl md:text-3xl font-bold text-light-primary">Info Hibah Terbaru</h2>
                    <p class="text-sm md:text-base text-light-on-surface-variant">Skema pendanaan penelitian dan pengabdian masyarakat yang sedang dibuka.</p>
                </div>
                <a href="{{ route('hibah') }}" class="inline-flex items-center gap-1 font-bold text-sm text-light-primary hover:text-light-secondary transition-colors">
                    <span>Lihat Semua Hibah</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            @if($grants->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($grants as $grant)
                        <article class="h-full bg-white border border-light-outline-variant rounded-lg p-5 flex flex-col justify-between gap-4 shadow-sm">
                            <header class="flex flex-col gap-3">
                                <div class="flex items-center justify-between gap-2 flex-wrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-sm text-xs font-bold {{ $grant->type === 'penelitian' ? 'bg-light-primary-container text-light-on-primary-container' : 'bg-success-container text-on-success-container' }}">
                                        {{ $grant->type === 'penelitian' ? 'Penelitian' : 'Pengabdian' }}
                                    </span>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-sm bg-accent-soft text-on-accent-soft text-xs font-bold">Terbaru</span>
                                </div>
                                <h3 class="font-bold text-lg text-light-on-surface leading-snug">{{ $grant->title }}</h3>
                                <p class="text-sm text-light-on-surface-variant">{{ $grant->funder }}</p>
                                <p class="text-sm text-light-on-surface-variant leading-relaxed">{{ \Illuminate\Support\Str::limit($grant->description, 110) }}</p>
                            </header>
                            <div class="pt-4 border-t border-light-outline-variant grid grid-cols-2 gap-4">
                                <div>
                                    <span class="block text-xs text-light-on-surface-variant mb-1">Jumlah Dana</span>
                                    <span class="font-[family-name:var(--font-mono)] text-sm text-light-primary font-bold">Rp {{ number_format($grant->amount, 0, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs text-light-on-surface-variant mb-1">Batas Pendaftaran</span>
                                    <span class="text-sm text-light-on-surface font-bold">{{ \Carbon\Carbon::parse($grant->deadline)->translatedFormat('d F Y') }}</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="bg-light-surface-container-low border border-light-outline-variant rounded-lg p-8 text-center">
                    <p class="text-light-on-surface-variant">Belum ada data hibah yang tersedia saat ini.</p>
                </div>
            @endif
        </div>
    </section>
    <section id="berita" class="bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 py-12 md:py-16 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
            <div class="lg:col-span-7 flex flex-col gap-6">
                <h2 class="font-[family-name:var(--font-headline)] text-2xl md:text-3xl font-bold text-light-primary">Berita Terkini</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <article class="bg-white border border-light-outline-variant rounded-lg overflow-hidden flex flex-col h-full">
                        <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=800&q=80" alt="Suasana workshop penulisan proposal" class="w-full h-44 object-cover">
                        <div class="p-5 flex flex-col gap-2 flex-1">
                            <span class="text-xs font-bold text-light-secondary">12 April {{ date('Y') }}</span>
                            <h3 class="font-bold text-base text-light-on-surface leading-snug">Workshop Penulisan Proposal Hibah Nasional {{ date('Y') + 1 }}</h3>
                            <p class="text-sm text-light-on-surface-variant leading-relaxed">Diikuti 120 dosen lintas fakultas untuk meningkatkan mutu usulan riset kompetitif dan pengabdian masyarakat.</p>
                        </div>
                    </article>
                    <article class="bg-white border border-light-outline-variant rounded-lg overflow-hidden flex flex-col h-full">
                        <img src="https://images.unsplash.com/photo-1592982537447-7440770cbfc9?auto=format&fit=crop&w=800&q=80" alt="Kegiatan pengabdian masyarakat di desa mitra" class="w-full h-44 object-cover">
                        <div class="p-5 flex flex-col gap-2 flex-1">
                            <span class="text-xs font-bold text-light-secondary">4 April {{ date('Y') }}</span>
                            <h3 class="font-bold text-base text-light-on-surface leading-snug">Panen Perdana Program Desa Mitra Pangan Mandiri</h3>
                            <p class="text-sm text-light-on-surface-variant leading-relaxed">Implementasi irigasi pintar bersama kelompok tani meningkatkan hasil panen hingga 28% di desa binaan.</p>
                        </div>
                    </article>
                </div>
            </div>

            <div id="pengumuman" class="lg:col-span-5 flex flex-col gap-6">
                <h2 class="font-[family-name:var(--font-headline)] text-2xl md:text-3xl font-bold text-light-primary">Pengumuman Resmi</h2>
                <div class="flex flex-col gap-4">
                    <article class="bg-white border border-light-outline-variant rounded-lg p-5 flex flex-col gap-1.5">
                        <span class="text-xs font-bold text-light-secondary">18 Mei {{ date('Y') }}</span>
                        <h3 class="font-bold text-base text-light-on-surface">Pembukaan Unggah Proposal Hibah Internal Gelombang I</h3>
                        <p class="text-sm text-light-on-surface-variant leading-relaxed">Batas akhir pengunggahan berkas melalui sistem LPPM ditetapkan pada akhir bulan ini.</p>
                    </article>
                    <article class="bg-white border border-light-outline-variant rounded-lg p-5 flex flex-col gap-1.5">
                        <span class="text-xs font-bold text-light-secondary">10 Mei {{ date('Y') }}</span>
                        <h3 class="font-bold text-base text-light-on-surface">Jadwal Desk Evaluation &amp; Klinik Proposal</h3>
                        <p class="text-sm text-light-on-surface-variant leading-relaxed">Peninjauan substansi oleh reviewer internal dilaksanakan pada minggu keempat bulan ini.</p>
                    </article>
                    <article class="bg-white border border-light-outline-variant rounded-lg p-5 flex flex-col gap-1.5">
                        <span class="text-xs font-bold text-light-secondary">1 Mei {{ date('Y') }}</span>
                        <h3 class="font-bold text-base text-light-on-surface">Batas Pelaporan Akhir &amp; Luaran Publikasi</h3>
                        <p class="text-sm text-light-on-surface-variant leading-relaxed">Seluruh ketua peneliti wajib melampirkan bukti luaran jurnal terindeks sebelum batas waktu yang ditentukan.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section id="profil" class="bg-light-surface">
        <div class="max-w-[1200px] mx-auto px-4 md:px-6 py-12 md:py-16 flex flex-col gap-10 md:gap-14">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                <div class="lg:col-span-5 bg-light-primary text-white rounded-lg p-6 md:p-8 flex flex-col gap-4">
                    <div class="w-10 h-1 bg-accent"></div>
                    <h2 class="font-[family-name:var(--font-headline)] text-2xl md:text-3xl font-bold">Visi LPPM</h2>
                    <p class="text-base md:text-lg text-light-primary-container leading-relaxed">
                        Menjadi pusat unggulan penelitian terapan dan pengabdian kepada masyarakat yang berdaya saing internasional serta berkontribusi nyata bagi pembangunan berkelanjutan pada tahun 2035.
                    </p>
                </div>
                <div class="lg:col-span-7 bg-light-surface-container-low border border-light-outline-variant rounded-lg p-6 md:p-8 flex flex-col gap-4">
                    <h2 class="font-[family-name:var(--font-headline)] text-2xl md:text-3xl font-bold text-light-primary">Misi LPPM</h2>
                    <ul class="flex flex-col gap-3 text-sm md:text-base text-light-on-surface">
                        <li class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-light-secondary text-[20px] mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                            <span>Menyelenggarakan penelitian interdisipliner yang bermutu dan berorientasi pada publikasi bereputasi serta hak kekayaan intelektual.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-light-secondary text-[20px] mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                            <span>Mengembangkan program pengabdian masyarakat berbasis teknologi tepat guna dan kemitraan strategis bersama pemerintah daerah serta UMKM.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-light-secondary text-[20px] mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                            <span>Membangun tata kelola hibah yang transparan, akuntabel, dan mendukung produktivitas dosen serta mahasiswa.</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="flex flex-col gap-6">
                <div class="flex flex-col gap-1">
                    <h2 class="font-[family-name:var(--font-headline)] text-2xl md:text-3xl font-bold text-light-primary">Program Studi Terkait</h2>
                    <p class="text-sm md:text-base text-light-on-surface-variant">Gugus riset dan pengabdian LPPM terintegrasi dengan program studi unggulan di lingkungan universitas.</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white border border-light-outline-variant rounded-lg p-5 flex flex-col gap-2">
                        <span class="material-symbols-outlined text-light-primary text-[32px]" aria-hidden="true">precision_manufacturing</span>
                        <h3 class="font-bold text-light-on-surface">Teknik Elektro &amp; Energi</h3>
                        <p class="text-sm text-light-on-surface-variant">Fokus riset mikrogrid surya dan sistem kendali cerdas.</p>
                    </div>
                    <div class="bg-white border border-light-outline-variant rounded-lg p-5 flex flex-col gap-2">
                        <span class="material-symbols-outlined text-light-primary text-[32px]" aria-hidden="true">biotech</span>
                        <h3 class="font-bold text-light-on-surface">Teknologi Pangan</h3>
                        <p class="text-sm text-light-on-surface-variant">Inovasi ketahanan pangan lokal dan pengolahan hasil tani.</p>
                    </div>
                    <div class="bg-white border border-light-outline-variant rounded-lg p-5 flex flex-col gap-2">
                        <span class="material-symbols-outlined text-light-primary text-[32px]" aria-hidden="true">computer</span>
                        <h3 class="font-bold text-light-on-surface">Informatika &amp; Sains Data</h3>
                        <p class="text-sm text-light-on-surface-variant">Digitalisasi layanan publik, UMKM, dan analitik spasial.</p>
                    </div>
                    <div class="bg-white border border-light-outline-variant rounded-lg p-5 flex flex-col gap-2">
                        <span class="material-symbols-outlined text-light-primary text-[32px]" aria-hidden="true">groups</span>
                        <h3 class="font-bold text-light-on-surface">Ekonomi Pembangunan</h3>
                        <p class="text-sm text-light-on-surface-variant">Penguatan koperasi desa dan inklusi keuangan masyarakat.</p>
                    </div>
                </div>
            </div>

            <div id="fasilitas" class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center bg-light-surface-container-low border border-light-outline-variant rounded-lg p-6 md:p-8">
                <div class="lg:col-span-6 flex flex-col gap-4">
                    <h2 class="font-[family-name:var(--font-headline)] text-2xl md:text-3xl font-bold text-light-primary">Fasilitas Riset &amp; Inkubasi</h2>
                    <p class="text-sm md:text-base text-light-on-surface-variant leading-relaxed">
                        LPPM menyediakan fasilitas pendukung terpadu untuk menunjang kelancaran pelaksanaan penelitian dan hilirisasi hasil pengabdian.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                        <div class="bg-white border border-light-outline-variant rounded p-4">
                            <h3 class="font-bold text-light-primary mb-1">Lab Riset Terpadu</h3>
                            <p class="text-sm text-light-on-surface-variant">Uji material, energi, dan analisis pangan terakreditasi.</p>
                        </div>
                        <div class="bg-white border border-light-outline-variant rounded p-4">
                            <h3 class="font-bold text-light-primary mb-1">Sentra HKI &amp; Publikasi</h3>
                            <p class="text-sm text-light-on-surface-variant">Pendampingan paten, hak cipta, dan jurnal internasional.</p>
                        </div>
                        <div class="bg-white border border-light-outline-variant rounded p-4">
                            <h3 class="font-bold text-light-primary mb-1">Klinik Proposal</h3>
                            <p class="text-sm text-light-on-surface-variant">Konsultasi metodologi dan anggaran bersama reviewer.</p>
                        </div>
                        <div class="bg-white border border-light-outline-variant rounded p-4">
                            <h3 class="font-bold text-light-primary mb-1">Inkubator Desa Mitra</h3>
                            <p class="text-sm text-light-on-surface-variant">Ruang kolaborasi mitra industri dan pemerintah daerah.</p>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-6">
                    <img src="https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=900&q=80" alt="Laboratorium riset LPPM" class="w-full h-64 md:h-80 object-cover rounded-lg border border-light-outline-variant">
                </div>
            </div>
        </div>
    </section>
@endsection
