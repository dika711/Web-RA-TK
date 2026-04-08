<style>
/* SECTION */
.section-berita {
    padding: 70px 0;
    background: #f4f6f9;
}

/* HEADER */
.section-title {
    font-weight: 700;
    font-size: 2rem;
    color: #1f2937;
}

/* CARD */
.berita-card {
    border-radius: 16px;
    background: #ffffff;
    transition: 0.3s ease;
}

.berita-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.08);
}

/* IMAGE */
.berita-img {
    width: 100%;
    height: 240px;
    object-fit: contain;
    background: #eef1f5;
    padding: 15px;
    border-radius: 14px;
}

/* META */
.berita-meta {
    font-size: 0.85rem;
    color: #6b7280;
}

/* TITLE */
.berita-title {
    font-weight: 700;
    font-size: 1.2rem;
    color: #111827;
}

/* BUTTON PRIMARY */
.btn-modern {
    background: #2563eb;
    color: #ffffff;
    border-radius: 50px;
    padding: 10px 26px;
    font-weight: 600;
    border: none;
    transition: 0.3s ease;
}

.btn-modern:hover {
    background: #1d4ed8;
    color: #fff;
}

/* BACK BUTTON */
.btn-back {
    background: #111827;
    color: #ffffff;
    border-radius: 50px;
    padding: 12px 30px;
    font-weight: 600;
    border: none;
    transition: 0.3s ease;
}

.btn-back:hover {
    background: #374151;
    color: #fff;
}
</style>


<div class="container section-berita">

    {{-- HEADER + BACK --}}
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="section-title mb-1">Berita & Informasi</h2>
            <p class="text-muted mb-0">Update resmi dan kegiatan terbaru sekolah</p>
        </div>

        <a href="{{ route('home') }}" class="btn btn-back">
            ⬅ Kembali ke Home
        </a>
    </div>


    <div class="row g-4">

        @foreach($beritas as $item)
        <div class="col-md-6 col-lg-4">

            <div class="card berita-card p-4 h-100 border-0">

                {{-- GAMBAR --}}
                <img src="{{ asset('storage/'.$item->gambar) }}"
                     alt="{{ $item->judul }}"
                     class="berita-img mb-3">

                {{-- META --}}
                <div class="berita-meta mb-2">
                    {{ $item->created_at->translatedFormat('d F Y') }}
                </div>

                {{-- TITLE --}}
                <div class="berita-title mb-3">
                    {{ $item->judul }}
                </div>

                {{-- DESC --}}
                <p class="text-muted small">
                    {{ Str::limit(strip_tags($item->konten), 120) }}
                </p>

                {{-- BUTTON --}}
                <a href="{{ route('berita.show', $item->slug) }}"
                   class="btn btn-modern mt-auto">
                    Baca Selengkapnya →
                </a>

            </div>

        </div>
        @endforeach

    </div>

</div>