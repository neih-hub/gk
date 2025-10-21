<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Vietnam Tour</title>
  <!-- Font Awesome Free CDN -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <!-- bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../controller/tour.css">
</head>

<body>
  <?php require_once('header.php'); ?>
  <div class="tour-section">
    <section class="ticket-section py-5 pt-100">
      <div class="container text-center mb-4">
        <h2 class="section-title">Các Tour nổi bật</h2>
      </div>

      <div class="container">
        <div class="row g-4">

          <!--bà này hill -->
          <div class="col-md-4 mb-4">
            <div class="tour-card position-relative">
              <img src="../upload/image/banahill.jpg" alt="Tour Bà Nà" class="img-fluid rounded">
              <div class="tour-overlay d-flex justify-content-between align-items-end p-2">
                <span class="tour-icon text-white"><i class="bi bi-suitcase-fill"></i> Tour Bà Nà</span>
                <span class="tour-price text-white">1.250.000đ</span>
              </div>
            </div>
            <h5 class="tour-title mt-2 text-center text-orange">ĐÀ NẴNG – BÀ NÀ HILLS</h5>
          </div>


          <!-- biển sơn trà -->
          <div class="col-md-4 mb-4">
            <div class="tour-card position-relative">
              <img src="../upload/image/biensontra.webp" alt="Biển Sơn Trà" class="img-fluid rounded">
              <div class="tour-overlay d-flex justify-content-between align-items-end p-2">
                <span class="tour-icon text-white"><i class="bi bi-suitcase-fill"></i>Biển Sơn Trà</span>
                <span class="tour-price text-white">950.000đ</span>
              </div>
            </div>
            <h5 class="tour-title mt-2 text-center text-orange">Biển Sơn Trà - Đà Nẵng</h5>
          </div>

          <!-- mộc châu -->
          <div class="col-md-4 mb-4">
            <div class="tour-card position-relative">
              <img src="../upload/image/langchemochau.jpg" alt="Mộc Châu" class="img-fluid rounded">
              <div class="tour-overlay d-flex justify-content-between align-items-end p-2">
                <span class="tour-icon text-white"><i class="bi bi-suitcase-fill"></i>Làng Chè Mộc Châu</span>
                <span class="tour-price text-white">1.250.000đ</span>
              </div>
            </div>
            <h5 class="tour-title mt-2 text-center text-orange">Làng Chè Mộc Châu - Sơn La</h5>
          </div>
          <!-- mộc châu -->
          <div class="col-md-4 mb-4">
            <div class="tour-card position-relative">
              <img src="../upload/image/banahill.jpg" alt="Tour Bà Nà" class="img-fluid rounded">
              <div class="tour-overlay d-flex justify-content-between align-items-end p-2">
                <span class="tour-icon text-white"><i class="bi bi-suitcase-fill"></i> Tour Bà Nà</span>
                <span class="tour-price text-white">1.250.000đ</span>
              </div>
            </div>
            <h5 class="tour-title mt-2 text-center text-orange">ĐÀ NẴNG – BÀ NÀ HILLS</h5>
          </div>

          <!-- hạ long -->
          <div class="col-md-4 mb-4">
            <div class="tour-card position-relative">
              <img src="../upload/image/banahill.jpg" alt="Tour Bà Nà" class="img-fluid rounded">
              <div class="tour-overlay d-flex justify-content-between align-items-end p-2">
                <span class="tour-icon text-white"><i class="bi bi-suitcase-fill"></i> Tour Bà Nà</span>
                <span class="tour-price text-white">1.250.000đ</span>
              </div>
            </div>
            <h5 class="tour-title mt-2 text-center text-orange">ĐÀ NẴNG – BÀ NÀ HILLS</h5>
          </div>

          <!-- hội an -->
          <div class="col-md-4 mb-4">
            <div class="tour-card position-relative">
              <img src="../upload/image/banahill.jpg" alt="Tour Bà Nà" class="img-fluid rounded">
              <div class="tour-overlay d-flex justify-content-between align-items-end p-2">
                <span class="tour-icon text-white"><i class="bi bi-suitcase-fill"></i> Tour Bà Nà</span>
                <span class="tour-price text-white">1.250.000đ</span>
              </div>
            </div>
            <h5 class="tour-title mt-2 text-center text-orange">ĐÀ NẴNG – BÀ NÀ HILLS</h5>
          </div>
        </div>
      </div>
    </section>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>