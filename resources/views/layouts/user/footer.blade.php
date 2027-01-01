<footer class="footer-section">
  <div class="container relative">

    @if (request()->routeIs('beranda'))
      <div class="sofa-img">
        <img src="{{ asset('assets-user/images/alat.png') }}" alt="Peralatan Vand Audio Light Rent" class="img-fluid shadow-alat">
      </div>
    @endif

    <div class="row">
      <div class="col-lg-8">
        <div class="subscription-form">
          <h3 class="d-flex align-items-center">
            <span class="me-1"><img src="{{ asset('assets-user/images/envelope-outline.svg') }}" alt="Newsletter" class="img-fluid"></span>
            <span>Dapatkan Info &amp; Promo Sewa Terbaru</span>
          </h3>

          <form action="{{ route('acara') }}" method="GET" class="row g-3">
            <div class="col-auto">
              <input type="text" name="cari" class="form-control" placeholder="Cari acara atau lokasi...">
            </div>
            <div class="col-auto">
              <button type="submit" class="btn btn-primary" aria-label="Cari">
                <span class="fa fa-search"></span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="row g-5 mb-5">
      <div class="col-lg-4">
        <div class="mb-4 footer-logo-wrap">
          <a href="{{ route('beranda') }}" class="footer-logo d-flex align-items-center">
            <img src="{{ asset('assets-user/images/vand.png') }}" alt="Vand Audio Light Rent" style="height:60px">
            <strong class="ms-2" style="font-size:24px">VandRent.</strong>
          </a>
        </div>
        <p class="mb-4">Penyedia jasa sewa sound system, videotron LED, lighting panggung, dan perlengkapan event profesional untuk berbagai skala acara.</p>

        <ul class="list-unstyled custom-social">
          <li><a href="#" aria-label="Facebook"><span class="fa fa-brands fa-facebook-f"></span></a></li>
          <li><a href="#" aria-label="Instagram"><span class="fa fa-brands fa-instagram"></span></a></li>
          <li><a href="#" aria-label="WhatsApp"><span class="fa fa-brands fa-whatsapp"></span></a></li>
          <li><a href="#" aria-label="YouTube"><span class="fa fa-brands fa-youtube"></span></a></li>
        </ul>
      </div>

      <div class="col-lg-8">
        <div class="row links-wrap">
          <div class="col-6 col-sm-6 col-md-4">
            <ul class="list-unstyled">
              <li><a href="{{ route('beranda') }}">Home</a></li>
              <li><a href="{{ route('acara') }}">Acara &amp; Pemesanan</a></li>
              <li><a href="{{ route('beranda') }}#layanan">Layanan</a></li>
            </ul>
          </div>

          <div class="col-6 col-sm-6 col-md-4">
            <ul class="list-unstyled">
              @auth
                <li><a href="{{ route('pemesanan.index') }}">Pesanan Saya</a></li>
                <li><a href="{{ route('profil.edit') }}">Profil Saya</a></li>
              @else
                <li><a href="{{ route('login') }}">Login</a></li>
                <li><a href="{{ route('register') }}">Register</a></li>
              @endauth
            </ul>
          </div>

          <div class="col-6 col-sm-6 col-md-4">
            <ul class="list-unstyled">
              <li><a href="{{ route('acara') }}">Sound System</a></li>
              <li><a href="{{ route('acara') }}">Videotron / LED</a></li>
              <li><a href="{{ route('acara') }}">Lighting &amp; Rigging</a></li>
              <li><a href="{{ route('acara') }}">Paket Lengkap</a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <div class="border-top copyright">
      <div class="row pt-4">
        <div class="col-lg-6">
          <p class="mb-2 text-center text-lg-start">
            Copyright &copy;<script>document.write(new Date().getFullYear());</script>. <strong>Vand Audio Light Rent</strong>. All Rights Reserved. &mdash;
            Template by <a href="https://untree.co">Untree.co</a> / <a href="https://themewagon.com">ThemeWagon</a>
          </p>
        </div>

        <div class="col-lg-6 text-center text-lg-end">
          <ul class="list-unstyled d-inline-flex ms-auto">
            <li class="me-4"><a href="{{ route('acara') }}">Syarat &amp; Ketentuan</a></li>
            <li><a href="{{ route('beranda') }}">Kebijakan Privasi</a></li>
          </ul>
        </div>
      </div>
    </div>

  </div>
</footer>

