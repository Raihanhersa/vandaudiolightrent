@extends('layouts.admin.app')
@section('title', 'Edit Portofolio')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Edit portofolio</h5>
    <a href="{{ route('admin.portofolio.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
  </div>

  <div class="card-body">
    @if ($errors->any())
      <div class="alert alert-danger" role="alert">
        Periksa kembali isian Anda, ada data yang belum benar.
      </div>
    @endif

    <form action="{{ route('admin.portofolio.update', $dataPortofolio->portofolio_id) }}"
          method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-6">
        <label class="form-label" for="judul_acara">Judul acara</label>
        <input type="text" id="judul_acara" name="judul_acara"
               class="form-control @error('judul_acara') is-invalid @enderror"
               value="{{ old('judul_acara', $dataPortofolio->judul_acara) }}">
        @error('judul_acara') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="mb-6">
        <label class="form-label" for="jenis_acara_id">Jenis acara</label>
        <select id="jenis_acara_id" name="jenis_acara_id"
                class="form-select @error('jenis_acara_id') is-invalid @enderror">
          <option value="">Pilih jenis acara</option>
          @foreach ($dataJenis as $j)
            <option value="{{ $j->jenis_acara_id }}"
              {{ old('jenis_acara_id', $dataPortofolio->jenis_acara_id) == $j->jenis_acara_id ? 'selected' : '' }}>
              {{ $j->nama_jenis }}
            </option>
          @endforeach
        </select>
        @error('jenis_acara_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="mb-6">
        <label class="form-label" for="layanan_id">Layanan yang dipakai</label>
        <select id="layanan_id" name="layanan_id"
                class="form-select @error('layanan_id') is-invalid @enderror">
          <option value="">Pilih layanan</option>
          @foreach ($dataLayanan as $l)
            <option value="{{ $l->layanan_id }}"
              {{ old('layanan_id', $dataPortofolio->layanan_id) == $l->layanan_id ? 'selected' : '' }}>
              {{ $l->nama_layanan }}
            </option>
          @endforeach
        </select>
        @error('layanan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="mb-6">
        <label class="form-label" for="lokasi">Lokasi</label>
        <input type="text" id="lokasi" name="lokasi"
               class="form-control @error('lokasi') is-invalid @enderror"
               value="{{ old('lokasi', $dataPortofolio->lokasi) }}">
        @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="mb-6">
        <label class="form-label" for="tanggal_acara">Tanggal acara</label>
        <input type="date" id="tanggal_acara" name="tanggal_acara"
               class="form-control @error('tanggal_acara') is-invalid @enderror"
               value="{{ old('tanggal_acara', $dataPortofolio->tanggal_acara) }}">
        @error('tanggal_acara') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="mb-6">
        <label class="form-label" for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="3"
                  class="form-control">{{ old('deskripsi', $dataPortofolio->deskripsi) }}</textarea>
      </div>

      {{-- FOTO YANG SUDAH ADA --}}
      @if ($dataPortofolio->fotos->count())
        <div class="mb-6">
          <label class="form-label">Foto saat ini (centang untuk menghapus)</label>
          <div class="d-flex flex-wrap gap-3">
            @foreach ($dataPortofolio->fotos as $foto)
              <div class="text-center">
                <img src="{{ $foto->url }}" alt="" class="rounded d-block mb-1"
                     style="width:110px;height:82px;object-fit:cover">
                <div class="form-check d-inline-block">
                  <input class="form-check-input" type="checkbox" name="hapus_foto[]"
                         value="{{ $foto->foto_id }}" id="hapus{{ $foto->foto_id }}">
                  <label class="form-check-label small" for="hapus{{ $foto->foto_id }}">Hapus</label>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      @endif

      {{-- TAMBAH FOTO BARU (MULTIPLE UPLOAD) --}}
      <div class="mb-6">
        <label class="form-label" for="foto">Tambah foto baru (total maksimal 6)</label>
        <input type="file" id="foto" name="foto[]" multiple accept="image/*"
               class="form-control @error('foto') is-invalid @enderror">

        @error('foto')
          <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
        @foreach ($errors->get('foto.*') as $pesanFoto)
          @foreach ($pesanFoto as $p)
            <div class="text-danger small mt-1">{{ $p }}</div>
          @endforeach
        @endforeach

        <small class="text-body-secondary">JPG, PNG, atau WEBP, maksimal 2 MB per foto.</small>
        <div id="preview" class="d-flex flex-wrap gap-2 mt-2"></div>
      </div>

      <button type="submit" class="btn btn-info">Simpan Perubahan</button>
    </form>
  </div>
</div>

<script>
  document.getElementById('foto').addEventListener('change', function () {
    var box = document.getElementById('preview');
    box.innerHTML = '';
    Array.from(this.files).forEach(function (f) {
      var img = document.createElement('img');
      img.src = URL.createObjectURL(f);
      img.style.cssText = 'width:90px;height:68px;object-fit:cover;border-radius:6px';
      box.appendChild(img);
    });
  });
</script>
@endsection
