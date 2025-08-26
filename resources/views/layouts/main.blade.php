<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title }} | Suara Peradaban</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">

  @include('partials.navbar')

  <div class="container mt-4">
      @yield('container')
  </div>


    <!-- Features -->
    <section class="py-5">
      <div class="container">
        <div class="row text-center">
          <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 p-3">
              <h3 class="fw-bold">Mudah</h3>
              <p class="text-muted">Voting cukup dari perangkat Anda tanpa ribet.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 p-3">
              <h3 class="fw-bold">Aman</h3>
              <p class="text-muted">Data suara terjamin kerahasiaannya.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 p-3">
              <h3 class="fw-bold">Cepat</h3>
              <p class="text-muted">Hasil perhitungan langsung dapat dilihat real-time.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

