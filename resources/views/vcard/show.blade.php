{{-- resources/views/vcard/show.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SDA Global</title>

  <!-- Favicon/Logo - arahkan ke aset global yang ada -->
  <link rel="shortcut icon" href="{{ asset('vcard-assets/img/Simbol-SDA-Red.ico') }}" type="image/x-icon">

  <!-- BOOTSTRAP & FONTAWESOME via CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet"/>

  <!-- (opsional) font lokal kalau ada -->
  {{-- <link rel="stylesheet" href="{{ asset('vcard-assets/fonts/HelveticaNeue/HelveticaNeue.css') }}"> --}}

  <style>
    * { outline: 1px solid transparent; }
    html, body { height: 100%; }
    body {
      min-height: 100%;
      display: grid;
      grid-template-columns: 1fr;
      grid-template-rows: auto 1fr auto;
      text-align: center;
      background: #d1d2d2;
    }
    .container-fluid { padding: 0; }
    @media (min-width: 768px) { .container-fluid { max-width: 480px; } }
    .fs-sm { font-size: small !important; }
    .fs-lg { font-size: large !important; }
    .bg-primary { background: #842c2d !important; }
    a { color: inherit; }
    a:hover, a.active, a:focus { color: #842c2d; }
  </style>
</head>
<body>
  <header>
    <div class="container-fluid d-flex flex-column row-gap-4 pt-5 bg-primary text-white">
      <div>
        <img src="{{ asset("img/Logo_SDA_FPC_W.png") }}" class="w-50 h-auto" alt="SDA">
      </div>
      <div>
        <div class="img-wrapper ratio ratio-1x1 bg-light rounded-circle mx-auto overflow-hidden position-relative" style="width: 45%;">
          <img src="{{ $gambar }}" alt="">
        </div>
      </div>
      <div>
        <h5 class="text-capitalize fs-3">{{ $nama }}</h5>
        <p class="lh-sm">
          {{ $pt }}<br>{{ $title }}
        </p>
      </div>
      <div class="btn-group w-100">
        <a href="https://sda.co.id/" target="_blank"
           class="btn btn-outline-light btn-lg rounded-0 border-bottom-0 border-start-0 lh-sm py-3 w-100">
          <i class="fas fa-globe-asia fa-lg"></i><br>
          <small class="fs-sm">WEBSITE</small>
        </a>
        <a href="https://sda.co.id/media-center.php"
           class="btn btn-outline-light btn-lg rounded-0 border-bottom-0 border-start-0 lh-sm py-3 w-100">
          <i class="fas fa-book-open fa-lg"></i><br>
          <small class="fs-sm">E-Catalog</small>
        </a>
        <a href="{{ e($vcf_download) }}" class="btn btn-outline-light btn-lg rounded-0 border-bottom-0 border-end-0 lh-sm py-3 w-100" download>
          <i class="fas fa-user-circle fa-lg"></i><br>
          <small class="fs-sm">SAVE CONTACT</small>
        </a>
      </div>
    </div>
  </header>

  <main class="h-100">
    <div class="container-fluid bg-white h-100 p-5">
      <ul class="list-unstyled m-0 text-start d-grid row-gap-3">

        @if($mobile_disp)
          <li>
            <a href="{{ $mobile_href }}" target="_blank" class="text-decoration-none d-flex align-baseline column-gap-3">
              <div class="mt-2 opacity-50"><i class="fas fa-mobile fa-lg"></i></div>
              <div>
                <span class="fs-lg">{{ $mobile_disp }}</span>
                <br><small class="fs-sm opacity-50">Mobile</small>
              </div>
            </a>
          </li>
        @endif

        @foreach($office_items as $of)
          <li>
            <a href="{{ $of['href'] }}" target="_blank" class="text-decoration-none d-flex align-baseline column-gap-3">
              <div class="mt-2 opacity-50"><i class="fas fa-phone fa-lg"></i></div>
              <div>
                <span class="fs-lg">{{ $of['disp'] }}</span>
                <br><small class="fs-sm opacity-50">Office</small>
              </div>
            </a>
          </li>
        @endforeach

        @foreach($hotline_items as $hl)
          <li>
            <a href="{{ $hl['href'] }}" target="_blank" class="text-decoration-none d-flex align-baseline column-gap-3">
              <div class="mt-2 opacity-50"><i class="fas fa-brands fa-whatsapp fa-lg"></i></div>
              <div>
                <span class="fs-lg">{{ $hl['disp'] }}</span>
                <br><small class="fs-sm opacity-50">Hotline</small>
              </div>
            </a>
          </li>
        @endforeach

        @if(!empty($email))
          <li>
            <a href="mailto:{{ $email }}" target="_blank" class="text-decoration-none d-flex align-baseline column-gap-3">
              <div class="mt-2 opacity-50"><i class="fas fa-envelope fa-lg"></i></div>
              <div>
                <span class="fs-lg">{{ $email }}</span>
                <br><small class="fs-sm opacity-50">Email</small>
              </div>
            </a>
          </li>
        @endif

        @if(!empty($alamat) || !empty($maps_url))
          <li>
            <a href="{{ $maps_url ?: '#' }}" target="_blank" class="text-decoration-none d-flex align-baseline column-gap-3">
              <div class="mt-2 opacity-50"><i class="fas fa-location fa-lg"></i></div>
              <div>
                @if(!empty($alamat))
                  <span class="fs-lg">{!! nl2br(e($alamat)) !!}</span>
                @endif
                <br><small class="fs-sm opacity-50">Show on map</small>
              </div>
            </a>
          </li>
        @endif

        @if(!empty($web))
          <li>
            <a href="{{ $web }}" target="_blank" class="text-decoration-none d-flex align-baseline column-gap-3">
              <div class="mt-2 opacity-50"><i class="fas fa-globe-asia fa-lg"></i></div>
              <div>
                <span class="fs-lg">{{ preg_replace('~^https?://~i','',$web) }}</span>
                <br><small class="fs-sm opacity-50">Website</small>
              </div>
            </a>
          </li>
        @endif

      </ul>
    </div>
  </main>

  <footer>
    <div class="container-fluid bg-black text-white py-3">
      Copyright &copy; <script>document.write(new Date().getFullYear())</script> SDA. All Rights Reserved
    </div>
  </footer>
</body>
</html>
