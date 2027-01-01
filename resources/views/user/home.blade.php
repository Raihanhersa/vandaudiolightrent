@extends('layouts.user.app')
@section('title', 'Vand Audio Light Rent — Sewa Sound, Videotron & Lighting')

@section('content')
<!-- Start Hero Section -->
<section class="vr-home-hero">
  <div class="container">
    <div class="row align-items-center justify-content-between g-4">
      <div class="col-lg-6">
        <span class="vr-hero-kicker">
          <i class="fa fa-bolt"></i> Vand Audio Light Rent
        </span>
        <h1>
          Sewa <span class="vr-accent">Sound System</span>, Videotron &amp; Lighting untuk Acara Anda
        </h1>
        <p>
          Layanan penyewaan perlengkapan audio, visual, dan tata cahaya profesional untuk konser,
          pernikahan, seminar, hingga event skala besar. Pesan online, hitung estimasi sewa otomatis,
          dan pantau status pemesanan dalam satu tempat.
        </p>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('acara') }}" class="btn btn-secondary">
            <i class="fa fa-calendar-check me-1"></i> Pesan Sekarang
          </a>
          <a href="#layanan" class="btn btn-white-outline">
            Lihat Layanan
          </a>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="vr-home-hero-img">
          <img src="{{ asset('assets-user/images/alat.png') }}"
               alt="Peralatan Sound System, Videotron dan Lighting VandRent"
               class="img-fluid shadow-alat">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Start Stat Strip -->
<section class="vr-stat-strip">
  <div class="container">
    <div class="row g-3">
      <div class="col-6 col-md-3">
        <div class="vr-stat-item">
          <div class="vr-stat-num">{{ $statistik['layanan'] }}</div>
          <div class="vr-stat-label">Paket Layanan Tersedia</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="vr-stat-item">
          <div class="vr-stat-num">{{ $statistik['acara'] }}</div>
          <div class="vr-stat-label">Acara Ditangani</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="vr-stat-item">
          <div class="vr-stat-num">{{ $statistik['operator'] }}</div>
          <div class="vr-stat-label">Operator Aktif</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="vr-stat-item">
          <div class="vr-stat-num">{{ $statistik['jenis'] }}</div>
          <div class="vr-stat-label">Kategori Acara</div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- End Hero Section -->

<!-- Start Product / Layanan Section (Furni) -->
<div class="product-section" id="layanan">
  <div class="container">
    <div class="row">

      <!-- Start Column 1 -->
      <div class="col-md-12 col-lg-3 mb-5 mb-lg-0">
        <h2 class="mb-4 section-title">Peralatan audio, visual &amp; lighting berkualitas.</h2>
        <p class="mb-4">Tersedia {{ $statistik['layanan'] }} paket layanan siap pakai dengan stok terpantau dan harga sewa transparan per hari.</p>
        <p><a href="{{ route('acara') }}" class="btn">Lihat Acara &amp; Pesan</a></p>
      </div>
      <!-- End Column 1 -->

      @forelse ($layananUnggulan as $item)
        @php
          $icon = match ($item->kategori) {
              'Sound System' => 'fa-volume-up',
              'Videotron' => 'fa-tv',
              'Lighting' => 'fa-lightbulb',
              default => 'fa-sliders-h',
          };
        @endphp
        <div class="col-12 col-md-4 col-lg-3 mb-5 mb-md-0">
          <a class="product-item" href="{{ route('acara') }}">
            <div class="product-thumbnail d-flex align-items-center justify-content-center mx-auto"
                 style="height:170px;width:170px;border-radius:20px;background:#14212f;color:#f9bf29">
              <i class="fa {{ $icon }} fa-3x"></i>
            </div>
            <h3 class="product-title">{{ $item->nama_layanan }}</h3>
            <p class="small text-muted mb-1">{{ $item->kategori }} &middot; Stok {{ $item->stok }}</p>
            <strong class="product-price">Rp{{ number_format($item->harga_per_hari, 0, ',', '.') }}/hari</strong>

            <span class="icon-cross">
              <img src="{{ asset('assets-user/images/cross.svg') }}" class="img-fluid" alt="Pesan">
            </span>
          </a>
        </div>
      @empty
        <div class="col-12 col-lg-9 d-flex align-items-center">
          <div class="alert alert-light border w-100 text-center py-4 mb-0">
            Belum ada data layanan tersedia. Tambahkan layanan melalui panel Admin.
          </div>
        </div>
      @endforelse

    </div>
  </div>
</div>
<!-- End Product / Layanan Section -->

<!-- Start Why Choose Us Section (Furni) -->
<div class="why-choose-section">
  <div class="container">
    <div class="row justify-content-between align-items-center">
      <div class="col-lg-6">
        <h2 class="section-title">Mengapa Memilih Kami</h2>
        <p>Dipercaya menangani {{ $statistik['acara'] }} acara dari berbagai kategori dengan dukungan {{ $statistik['operator'] }} operator aktif berpengalaman.</p>

        <div class="row my-5">
          <div class="col-6 col-md-6">
            <div class="feature">
              <div class="icon">
                <img src="{{ asset('assets-user/images/truck.svg') }}" alt="Pengiriman tepat waktu" class="img-fluid">
              </div>
              <h3>Loading &amp; Setup Tepat Waktu</h3>
              <p>Instalasi rapi dan terjadwal agar sound check serta gladi acara berjalan lancar.</p>
            </div>
          </div>

          <div class="col-6 col-md-6">
            <div class="feature">
              <div class="icon">
                <img src="{{ asset('assets-user/images/bag.svg') }}" alt="Pesan mudah" class="img-fluid">
              </div>
              <h3>Pemesanan Online Mudah</h3>
              <p>Pilih tanggal, atur jumlah unit, dan lihat estimasi total biaya sewa secara otomatis.</p>
            </div>
          </div>

          <div class="col-6 col-md-6">
            <div class="feature">
              <div class="icon">
                <img src="{{ asset('assets-user/images/support.svg') }}" alt="Dukungan operator" class="img-fluid">
              </div>
              <h3>Tim Operator Siaga</h3>
              <p>Didampingi sound engineer, operator lighting, dan teknisi videotron di lokasi acara.</p>
            </div>
          </div>

          <div class="col-6 col-md-6">
            <div class="feature">
              <div class="icon">
                <img src="{{ asset('assets-user/images/return.svg') }}" alt="Peralatan terawat" class="img-fluid">
              </div>
              <h3>Alat Terawat &amp; Teruji</h3>
              <p>Setiap unit diperiksa dan diuji fungsinya sebelum dikirim ke lokasi acara Anda.</p>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="img-wrap">
          <div class="rounded-4 p-4 text-center" style="background:#14212f;border-bottom:4px solid #f9bf29">
            <img src="{{ asset('assets-user/images/alat.png') }}"
                 alt="Rigging Sound System dan Lighting"
                 class="img-fluid">
            <div class="mt-3 text-white small">
              <strong style="color:#f9bf29">{{ $statistik['acara'] }} Acara</strong> &middot;
              <strong style="color:#f9bf29">{{ $statistik['layanan'] }} Layanan</strong> &middot;
              <strong style="color:#f9bf29">{{ $statistik['operator'] }} Operator</strong>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
<!-- End Why Choose Us Section -->

<!-- Start We Help Section (Furni) -->
@php
  $fotoAcara = $portofolioTerbaru->flatMap->fotos->values();
@endphp
<div class="we-help-section">
  <div class="container">
    <div class="row justify-content-between align-items-center">
      <div class="col-lg-7 mb-5 mb-lg-0">
        <div class="imgs-grid">
          <div class="grid grid-1">
            @if ($fotoAcara->get(0))
              <img src="{{ $fotoAcara->get(0)->url }}" alt="Dokumentasi acara VandRent" style="width:100%;height:340px;object-fit:cover">
            @else
              <div class="d-flex align-items-center justify-content-center p-4" style="background:#14212f;border-radius:20px;height:340px">
                <img src="{{ asset('assets-user/images/alat.png') }}" alt="Sound System VandRent" class="img-fluid">
              </div>
            @endif
          </div>
          <div class="grid grid-2">
            @if ($fotoAcara->get(1))
              <img src="{{ $fotoAcara->get(1)->url }}" alt="Dokumentasi panggung VandRent" style="width:100%;height:160px;object-fit:cover">
            @else
              <div class="d-flex flex-column align-items-center justify-content-center text-center p-3" style="background:#f9bf29;color:#14212f;border-radius:20px;height:160px">
                <i class="fa fa-volume-up fa-2x mb-2"></i>
                <strong class="small">Sound System</strong>
              </div>
            @endif
          </div>
          <div class="grid grid-3">
            @if ($fotoAcara->get(2))
              <img src="{{ $fotoAcara->get(2)->url }}" alt="Dokumentasi lighting VandRent" style="width:100%;height:210px;object-fit:cover">
            @else
              <div class="d-flex flex-column align-items-center justify-content-center text-center p-3 text-white" style="background:#1d2f44;border-radius:20px;height:210px">
                <i class="fa fa-lightbulb fa-2x mb-2" style="color:#f9bf29"></i>
                <strong>Videotron &amp; Lighting</strong>
                <span class="small opacity-75">Konser · Wedding · Seminar</span>
              </div>
            @endif
          </div>
        </div>
      </div>

      <div class="col-lg-5 ps-lg-5">
        <h2 class="section-title mb-4">Kami Bantu Wujudkan Tata Panggung &amp; Acara Terbaik</h2>
        <p>Dari acara pernikahan, seminar, hingga konser dan festival outdoor — Vand Audio Light Rent menyiapkan perangkat audio, videotron, dan lighting yang disesuaikan dengan kebutuhan lokasi.</p>

        <ul class="list-unstyled custom-list my-4">
          <li>Sound system &amp; line array jernih</li>
          <li>Videotron LED beresolusi tinggi</li>
          <li>Lighting moving head &amp; rigging</li>
          <li>Paket lengkap dengan operator</li>
        </ul>
        <p><a href="{{ route('acara') }}" class="btn">Pesan Sekarang</a></p>
      </div>
    </div>
  </div>
</div>
<!-- End We Help Section -->

<!-- Start Popular Product / Kategori Section (Furni) -->
<div class="popular-product">
  <div class="container">
    <div class="row">
      @foreach (array_slice($kategoriLayanan, 0, 3) as $kat)
        <div class="col-12 col-md-6 col-lg-4 mb-4 mb-lg-0">
          <div class="product-item-sm d-flex align-items-center">
            <div class="thumbnail d-flex align-items-center justify-content-center" style="height:120px">
              <i class="fa {{ $kat['icon'] }} fa-2x" style="color:#14212f"></i>
            </div>
            <div class="pt-2">
              <h3>{{ $kat['nama'] }}</h3>
              <p>{{ \Illuminate\Support\Str::limit($kat['desc'], 75) }}</p>
              <p><a href="{{ route('acara') }}">Lihat paket</a></p>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>
<!-- End Popular Product / Kategori Section -->

<!-- Start Testimonial Slider (Furni) -->
<div class="testimonial-section">
  <div class="container">
    <div class="row">
      <div class="col-lg-7 mx-auto text-center">
        <h2 class="section-title">Testimoni Klien</h2>
      </div>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-12">
        <div class="testimonial-slider-wrap text-center">

          <div id="testimonial-nav">
            <span class="prev" data-controls="prev"><span class="fa fa-chevron-left"></span></span>
            <span class="next" data-controls="next"><span class="fa fa-chevron-right"></span></span>
          </div>

          <div class="testimonial-slider">
            <div class="item">
              <div class="row justify-content-center">
                <div class="col-lg-8 mx-auto">
                  <div class="testimonial-block text-center">
                    <blockquote class="mb-5">
                      <p>&ldquo;Suara sound system sangat jernih dan tidak pecah selama konser berlangsung. Tim operator VandRent datang tepat waktu dan sangat responsif saat sound check.&rdquo;</p>
                    </blockquote>
                    <div class="author-info">
                      <div class="author-pic">
                        <img src="{{ asset('assets-user/images/person-1.png') }}" alt="Raka Pratama" class="img-fluid">
                      </div>
                      <h3 class="font-weight-bold">Raka Pratama</h3>
                      <span class="position d-block mb-3">Ketua Panitia Konser Kampus</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="item">
              <div class="row justify-content-center">
                <div class="col-lg-8 mx-auto">
                  <div class="testimonial-block text-center">
                    <blockquote class="mb-5">
                      <p>&ldquo;Videotron dan lighting panggung membuat acara resepsi kami terlihat sangat mewah. Proses pemesanan dari website juga gampang karena estimasi biayanya langsung muncul.&rdquo;</p>
                    </blockquote>
                    <div class="author-info">
                      <div class="author-pic">
                        <img src="{{ asset('assets-user/images/person_2.jpg') }}" alt="Dita &amp; Arya" class="img-fluid">
                      </div>
                      <h3 class="font-weight-bold">Dita &amp; Arya</h3>
                      <span class="position d-block mb-3">Klien Acara Pernikahan</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="item">
              <div class="row justify-content-center">
                <div class="col-lg-8 mx-auto">
                  <div class="testimonial-block text-center">
                    <blockquote class="mb-5">
                      <p>&ldquo;Setup audio dan layar LED untuk seminar nasional selesai lebih cepat dari jadwal. Sangat direkomendasikan untuk event indoor maupun outdoor.&rdquo;</p>
                    </blockquote>
                    <div class="author-info">
                      <div class="author-pic">
                        <img src="{{ asset('assets-user/images/person_3.jpg') }}" alt="Nadia Putri" class="img-fluid">
                      </div>
                      <h3 class="font-weight-bold">Nadia Putri</h3>
                      <span class="position d-block mb-3">Koordinator Event Organizer</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>
<!-- End Testimonial Slider -->

<!-- Start Blog / Portofolio Acara Section (Furni) -->
<div class="blog-section">
  <div class="container">
    <div class="row mb-5 align-items-end">
      <div class="col-md-6">
        <h2 class="section-title mb-0">Acara yang Pernah Kami Tangani</h2>
      </div>
      <div class="col-md-6 text-start text-md-end">
        <a href="{{ route('acara') }}" class="more">Lihat Semua Acara</a>
      </div>
    </div>

    <div class="row">
      @forelse ($portofolioTerbaru as $item)
        <div class="col-12 col-sm-6 col-md-4 mb-4 mb-md-0">
          <div class="post-entry">
            <a href="{{ route('acara.show', $item->portofolio_id) }}" class="post-thumbnail">
              @if ($item->fotos->count())
                <img src="{{ $item->cover_url }}" alt="{{ $item->judul_acara }}"
                     class="img-fluid w-100" style="height:240px;object-fit:cover">
              @else
                <div class="d-flex flex-column align-items-center justify-content-center text-white"
                     style="height:240px;border-radius:20px;background:#14212f">
                  <i class="fa fa-image fa-2x mb-2" style="color:#f9bf29"></i>
                  <span class="small opacity-75">Belum ada foto</span>
                </div>
              @endif
            </a>
            <div class="post-content-entry">
              <h3><a href="{{ route('acara.show', $item->portofolio_id) }}">{{ $item->judul_acara }}</a></h3>
              <div class="meta">
                <span>{{ $item->jenisAcara->nama_jenis ?? 'Acara' }}</span> &middot;
                <span>{{ $item->lokasi }}</span> &middot;
                <span>{{ date('d M Y', strtotime($item->tanggal_acara)) }}</span>
              </div>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12">
          <div class="alert alert-light border text-center py-4 mb-0">
            Belum ada data acara. Tambahkan portofolio melalui panel Admin.
          </div>
        </div>
      @endforelse
    </div>
  </div>
</div>
<!-- End Blog / Portofolio Acara Section -->
@endsection
