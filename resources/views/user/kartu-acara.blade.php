<div class="col-md-6 col-lg-4 mb-4">
  <div class="card h-100 shadow-sm border-0">

    @if ($item->fotos->count())
      <img src="{{ $item->cover_url }}" class="card-img-top" alt="{{ $item->judul_acara }}"
           style="height:200px;object-fit:cover">
    @else
      <div class="bg-light d-flex align-items-center justify-content-center text-muted"
           style="height:200px">Belum ada foto</div>
    @endif

    <div class="card-body">
      <span class="badge bg-dark mb-2">{{ $item->jenisAcara->nama_jenis ?? '-' }}</span>
      @if ($item->fotos->count() > 1)
        <span class="badge bg-secondary mb-2">{{ $item->fotos->count() }} foto</span>
      @endif

      <h5 class="card-title text-black">{{ $item->judul_acara }}</h5>

      <p class="mb-1">
        <small>{{ $item->lokasi }} &middot; {{ date('d M Y', strtotime($item->tanggal_acara)) }}</small>
      </p>

      <p class="mb-3">
        <span class="badge bg-warning text-dark">
          Layanan: {{ $item->layanan->nama_layanan ?? '-' }}
        </span>
      </p>

      <p class="card-text mb-3">{{ \Illuminate\Support\Str::limit($item->deskripsi, 90) }}</p>

      <a href="{{ route('acara.show', $item->portofolio_id) }}" class="btn btn-secondary btn-sm">
        Lihat foto
      </a>
    </div>
  </div>
</div>
