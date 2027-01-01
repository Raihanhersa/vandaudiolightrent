@php
  $isModal = $isModal ?? false;
  $today = now()->format('Y-m-d');
  $defaultMulai = old('tanggal_mulai', $today);
  $defaultSelesai = old('tanggal_selesai', $today);
  $uid = 'vr-' . ($isModal ? 'modal-' : 'page-') . $acara->portofolio_id;
@endphp

<div class="vr-split-wrap position-relative">
  @if ($isModal)
    <button type="button" class="vr-split-close" data-bs-dismiss="modal" aria-label="Tutup">
      <i class="fa fa-times"></i>
    </button>
  @endif

  <form action="{{ route('pemesanan.store') }}" method="POST" data-vr-booking-form>
    @csrf
    <input type="hidden" name="portofolio_id" value="{{ $acara->portofolio_id }}">

    <div class="row g-0">
      {{-- Left Sidebar Panel --}}
      <div class="col-lg-5 vr-split-left">
        <div class="vr-cover-wrap">
          @if ($acara->fotos->count())
            <img src="{{ $acara->cover_url }}" class="vr-cover-img" alt="{{ $acara->judul_acara }}">
          @else
            <div class="vr-cover-empty">
              <i class="fa fa-image fa-2x mb-1"></i>
              <span>Belum ada foto acara</span>
            </div>
          @endif
          <span class="vr-strip" aria-hidden="true"></span>
        </div>

        <div class="vr-venue-card">
          <div>
            <div class="vr-venue-kicker">Lokasi Referensi</div>
            <div class="vr-venue-name">{{ $acara->lokasi }}</div>
            <div class="vr-venue-sub">
              <i class="fa fa-calendar-alt me-1"></i>{{ date('d M Y', strtotime($acara->tanggal_acara)) }}
            </div>
          </div>
          <i class="fa fa-map-marked-alt vr-venue-icon" aria-hidden="true"></i>
        </div>

        <div class="vr-metric-grid">
          <div class="vr-metric-box">
            <div class="vr-metric-head">
              <span class="vr-metric-label">Durasi Sewa</span>
              <i class="fa fa-clock"></i>
            </div>
            <div class="vr-metric-value" data-vr-durasi>1 hari</div>
            <div class="vr-metric-sub">Otomatis terhitung</div>
          </div>

          <div class="vr-metric-box">
            <div class="vr-metric-head">
              <span class="vr-metric-label">Jenis Acara</span>
              <i class="fa fa-tag"></i>
            </div>
            <div class="vr-metric-value">{{ $acara->jenisAcara->nama_jenis ?? '-' }}</div>
            <div class="vr-metric-sub">Kategori portofolio</div>
          </div>

          <div class="vr-metric-box">
            <div class="vr-metric-head">
              <span class="vr-metric-label">Galeri Foto</span>
              <i class="fa fa-images"></i>
            </div>
            <div class="vr-metric-value">{{ $acara->fotos->count() }} foto</div>
            <div class="vr-metric-sub">Dokumentasi acara</div>
          </div>

          <div class="vr-metric-box">
            <div class="vr-metric-head">
              <span class="vr-metric-label">Layanan Utama</span>
              <i class="fa fa-volume-up"></i>
            </div>
            <div class="vr-metric-value">{{ $acara->layanan->kategori ?? '-' }}</div>
            <div class="vr-metric-sub">{{ $acara->layanan->nama_layanan ?? '-' }}</div>
          </div>
        </div>

        @if ($acara->fotos->count() > 1)
          <div class="px-3 pb-3 mt-auto">
            <div class="d-flex flex-wrap gap-2">
              @foreach ($acara->fotos->take(4) as $foto)
                <a href="{{ $foto->url }}" target="_blank" class="rounded overflow-hidden border"
                   style="width:62px;height:46px;display:block">
                  <img src="{{ $foto->url }}" alt="" style="width:100%;height:100%;object-fit:cover">
                </a>
              @endforeach
            </div>
          </div>
        @endif
      </div>

      {{-- Right Main Panel --}}
      <div class="col-lg-7 vr-split-right">
        <div class="d-flex flex-wrap align-items-center gap-2">
          <span class="vr-badge-cat">{{ $acara->jenisAcara->nama_jenis ?? 'Acara' }}</span>
          @if ($isModal)
            <a href="{{ route('acara.show', $acara->portofolio_id) }}" class="small fw-semibold text-decoration-none"
               style="color:#14212f">
              Buka halaman detail <i class="fa fa-external-link-alt ms-1"></i>
            </a>
          @endif
        </div>

        <h2 class="vr-split-title">{{ $acara->judul_acara }}</h2>
        <div class="vr-split-sub">
          Paket utama: <strong>{{ $acara->layanan->nama_layanan ?? '-' }}</strong>
          &middot; {{ date('d M Y', strtotime($acara->tanggal_acara)) }}
        </div>
        @if ($acara->deskripsi)
          <p class="vr-split-desc">{{ $acara->deskripsi }}</p>
        @endif

        {{-- Step 1 --}}
        <div class="vr-step-head">
          <span class="vr-step-num">1</span>
          <span>Pilih tanggal &amp; informasi acara</span>
        </div>

        <div class="row g-2 mb-2">
          <div class="col-sm-6">
            <label class="form-label small fw-semibold text-dark mb-1" for="{{ $uid }}-mulai">Tanggal Mulai</label>
            <input type="date" id="{{ $uid }}-mulai" name="tanggal_mulai"
                   class="form-control" min="{{ $today }}" value="{{ $defaultMulai }}"
                   data-vr-start required>
          </div>
          <div class="col-sm-6">
            <label class="form-label small fw-semibold text-dark mb-1" for="{{ $uid }}-selesai">Tanggal Selesai</label>
            <input type="date" id="{{ $uid }}-selesai" name="tanggal_selesai"
                   class="form-control" min="{{ $today }}" value="{{ $defaultSelesai }}"
                   data-vr-end required>
          </div>
          <div class="col-sm-6">
            <label class="form-label small fw-semibold text-dark mb-1" for="{{ $uid }}-nama">Nama Acara Anda</label>
            <input type="text" id="{{ $uid }}-nama" name="nama_acara"
                   class="form-control" value="{{ old('nama_acara', $acara->judul_acara) }}"
                   placeholder="Contoh: Pernikahan Dita & Raka" required>
          </div>
          <div class="col-sm-6">
            <label class="form-label small fw-semibold text-dark mb-1" for="{{ $uid }}-lokasi">Lokasi Acara</label>
            <input type="text" id="{{ $uid }}-lokasi" name="lokasi_acara"
                   class="form-control" value="{{ old('lokasi_acara', $acara->lokasi) }}"
                   placeholder="Gedung / alamat acara" required>
          </div>
          <div class="col-sm-6">
            <label class="form-label small fw-semibold text-dark mb-1" for="{{ $uid }}-telp">No. Telepon / WhatsApp</label>
            <input type="text" id="{{ $uid }}-telp" name="no_telepon"
                   class="form-control" value="{{ old('no_telepon') }}"
                   placeholder="08xxxxxxxxxx">
          </div>
          <div class="col-sm-6">
            <label class="form-label small fw-semibold text-dark mb-1" for="{{ $uid }}-rekening">Rekening Tujuan Transfer</label>
            <select id="{{ $uid }}-rekening" name="rekening_id" class="form-select">
              <option value="">Pilih saat konfirmasi</option>
              @foreach ($dataRekening as $rek)
                <option value="{{ $rek->rekening_id }}" {{ (string) old('rekening_id') === (string) $rek->rekening_id ? 'selected' : '' }}>
                  {{ $rek->nama_bank }} - {{ $rek->nomor_rekening }} (a.n. {{ $rek->atas_nama }})
                </option>
              @endforeach
            </select>
          </div>
        </div>

        {{-- Step 2 --}}
        <div class="vr-step-head">
          <span class="vr-step-num">2</span>
          <span>Pilih layanan / paket sewa</span>
        </div>

        @forelse ($dataLayanan as $layanan)
          @php
            $oldQty = old('items.' . $layanan->layanan_id);
            $defaultQty = $oldQty !== null
                ? (int) $oldQty
                : ((int) $acara->layanan_id === (int) $layanan->layanan_id && $layanan->stok > 0 ? 1 : 0);
          @endphp
          <div class="vr-service-row {{ $defaultQty > 0 ? 'is-selected' : '' }}"
               data-vr-row
               data-price="{{ (float) $layanan->harga_per_hari }}"
               data-max="{{ (int) $layanan->stok }}">
            <div>
              <div class="vr-service-name">
                {{ $layanan->nama_layanan }}
                @if ((int) $acara->layanan_id === (int) $layanan->layanan_id)
                  <span class="badge ms-1" style="background:#f9bf29;color:#14212f;font-size:10px">Utama</span>
                @endif
              </div>
              <div class="vr-service-meta">
                {{ $layanan->kategori }} &middot; Sisa {{ $layanan->stok }} unit
              </div>
            </div>

            <div class="d-flex align-items-center gap-3 vr-service-controls">
              <div class="text-end">
                <div class="vr-service-price">Rp{{ number_format($layanan->harga_per_hari, 0, ',', '.') }}</div>
                <div class="small text-muted" style="font-size:11px">/ hari</div>
              </div>

              <input type="hidden" name="items[{{ $layanan->layanan_id }}]"
                     value="{{ $defaultQty }}" data-vr-qty-input>

              <button type="button" class="vr-pick-btn {{ $defaultQty > 0 ? 'd-none' : '' }}"
                      data-vr-pick {{ $layanan->stok < 1 ? 'disabled' : '' }}>
                {{ $layanan->stok < 1 ? 'Habis' : 'Pilih' }}
              </button>

              <div class="vr-stepper {{ $defaultQty > 0 ? '' : 'd-none' }}" data-vr-stepper>
                <button type="button" data-vr-minus aria-label="Kurangi">&minus;</button>
                <span class="vr-qty-val" data-vr-qty-val>{{ $defaultQty }}</span>
                <button type="button" data-vr-plus aria-label="Tambah">+</button>
              </div>
            </div>
          </div>
        @empty
          <div class="alert alert-light border small mb-0">
            Saat ini belum ada layanan yang tersedia.
          </div>
        @endforelse

        <div class="mt-3">
          <label class="form-label small fw-semibold text-dark mb-1" for="{{ $uid }}-catatan">Catatan Tambahan (Opsional)</label>
          <textarea id="{{ $uid }}-catatan" name="catatan" rows="2" class="form-control"
                    placeholder="Contoh: kebutuhan daya listrik, waktu loading alat, dll.">{{ old('catatan') }}</textarea>
        </div>
      </div>
    </div>

    {{-- Bottom Navy Summary Bar --}}
    <div class="vr-summary-bar">
      <div>
        <div class="vr-summary-total" data-vr-total>Rp0</div>
        <div class="vr-summary-sub" data-vr-summary>Belum ada layanan dipilih</div>
      </div>

      @auth
        <button type="submit" class="vr-summary-cta" data-vr-submit>
          <i class="fa fa-shopping-bag"></i>
          <span>Lanjut Pesan</span>
          <i class="fa fa-arrow-right"></i>
        </button>
      @else
        <a href="{{ route('login') }}" class="vr-summary-cta">
          <i class="fa fa-sign-in-alt"></i>
          <span>Login untuk Pesan</span>
          <i class="fa fa-arrow-right"></i>
        </a>
      @endauth
    </div>
  </form>
</div>
