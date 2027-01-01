@php
  $colClass = $colClass ?? 'col-md-6 col-lg-4 mb-4';
  $useModal = $useModal ?? false;
  $hargaMulai = $item->layanan->harga_per_hari ?? 0;
@endphp

<div class="{{ $colClass }}">
  <article class="vr-event-card">
    <div class="vr-cover-wrap">
      @if ($item->fotos->count())
        <img src="{{ $item->cover_url }}" class="vr-cover-img" alt="{{ $item->judul_acara }}">
      @else
        <div class="vr-cover-empty">
          <i class="fa fa-image fa-2x mb-1"></i>
          <span>Belum ada foto</span>
        </div>
      @endif
      <span class="vr-strip" aria-hidden="true"></span>
    </div>

    <div class="vr-event-body">
      <div class="d-flex justify-content-between align-items-center gap-2">
        <span class="vr-badge-cat">{{ $item->jenisAcara->nama_jenis ?? 'Acara' }}</span>
        @if ($item->fotos->count())
          <span class="vr-badge-meta">
            <i class="fa fa-camera me-1"></i>{{ $item->fotos->count() }} foto
          </span>
        @endif
      </div>

      <h3 class="vr-event-title">{{ $item->judul_acara }}</h3>
      <p class="vr-event-sub mb-2">{{ $item->layanan->nama_layanan ?? 'Paket Audio & Lighting' }}</p>

      <div class="vr-event-meta">
        <div class="vr-meta-row">
          <i class="fa fa-calendar-alt vr-meta-icon"></i>
          <div>
            <span class="vr-meta-label">Tanggal Acara</span>
            <span class="vr-meta-value">{{ date('d M Y', strtotime($item->tanggal_acara)) }}</span>
          </div>
        </div>

        <div class="vr-meta-row">
          <i class="fa fa-map-marker-alt vr-meta-icon"></i>
          <div>
            <span class="vr-meta-label">Lokasi</span>
            <span class="vr-meta-value">{{ $item->lokasi }}</span>
          </div>
        </div>

        <div class="vr-meta-grid">
          <div>
            <span class="vr-meta-label">Kategori</span>
            <span class="vr-meta-value">{{ $item->layanan->kategori ?? '-' }}</span>
          </div>
          <div>
            <span class="vr-meta-label">Stok Paket</span>
            <span class="vr-meta-value">{{ isset($item->layanan->stok) ? $item->layanan->stok . ' unit' : '-' }}</span>
          </div>
        </div>
      </div>

      <div class="vr-price-row">
        <span class="vr-price-label">Mulai dari /hari</span>
        <span class="vr-price-value">Rp{{ number_format($hargaMulai, 0, ',', '.') }}</span>
      </div>

      @if ($useModal)
        <button type="button" class="vr-event-cta"
                data-bs-toggle="modal" data-bs-target="#modalAcara-{{ $item->portofolio_id }}">
          <span>Pesan / Detail</span>
          <i class="fa fa-arrow-right"></i>
        </button>
      @else
        <a href="{{ route('acara.show', $item->portofolio_id) }}" class="vr-event-cta">
          <span>Pesan / Detail</span>
          <i class="fa fa-arrow-right"></i>
        </a>
      @endif
    </div>
  </article>
</div>
