<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kalkulator BMI 123240107</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <?php
     $nama = "";
     $bmi=null;
     $kategori="";
     if (isset ($_POST['bb']))
     {
     $nama=$_POST ['nama'];
     $bb=$_POST['bb'];
     $tb=$_POST['tb'];
     $tb=$tb/100;
     $hasil=$bb/$tb;
     $bmi= number_format($hasil,1);
     }
     
     if ($bmi<18.5) {
      $kategori = "Kurus";
     }else if ($bmi>=18.5&&$bmi<=24.9) {
      $kategori = "Normal";
     }else if ($bmi >=25 && $bmi<= 29.9) {
      $kategori = "Gemuk";
     }else if ($bmi >=30)
     { $kategori = "Obesitas"; 
       echo "<script>alert('Data berhasil dikirim! Hasil BMI Anda sudah ditampilkan.');</script>";
    }
    ?>
    <link rel="stylesheet" href="latkuis.css">
  </head>
  <body>
    <nav class="navbar navbar-expand-lg bg-primary fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand" style="margin-left: 3%; color: white;" href="latkuis.php">BMI Calculator</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav ms-auto" style="margin-right: 20px;">
        <a class="nav-link text-white" aria-current="page" href="#hero">Home</a>
        <a class="nav-link text-white" href="#formbmi">Calculator</a>
        <a class="nav-link text-white" href="#Info">Info</a>
      </div>
    </div>
  </div>
</nav>
    <!-- Hero  -->
<section id="hero" class="hero d-flex align-items-center" style="background-image: linear-gradient( rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),url(hero.jpg);background-size: cover; background-position: center;height: 100vh;">
  <div class="container-fluid">
    <div class="container">
      <div class="text-white text-center">
            <h1>Kalkulator BMI</h1>
      </div>
      <div class="text-white text-center">
        <p>Hitung Index Massa Tubuh Anda</p>
      </div>
      <div class="d-flex justify-content-center">
          <a href="#formbmi"><button type="button" class="btn btn-light al">Mulai Hitung</button></a>
        </div>
  </div>
</section>
    <!-- form -->
     <section class="bg-light pb-5" id="formbmi">

         <div class="card mx-auto" style="max-width: 30rem;">
             <div class="card-header bg-primary text-center">
                 <h3>Form BMI Calculator</h3>
             </div>
             <form action="latkuis.php" method="POST">
    
    <div class="mb-3">
        <label for="nama" class="form-label">Nama Lengkap</label>
        <input type="text" class="form-control" id="nama" name="nama" required>
    </div>
    
    <div class="mb-3">
        <label for="bb" class="form-label">Berat Badan (kg)</label>
        <input type="number" class="form-control" id="bb" name="bb" min="0"required>
    </div>
    
    <div class="mb-3">
        <label for="tb" class="form-label">Tinggi Badan (cm)</label> 
        <input type="number" class="form-control" id="tb" name="tb" min="0" required>
    </div>
    <div class="d-grid text-center" style="margin-left: 3%; margin-right: 3%;">
         <button type="submit" class="btn btn-success">Hitung BMI</button>
    </div>
                 </form>
    <div class="card text-bg-info mb-3 mx-auto mt-5" style="max-width: 30rem; border-radius: 10px;">
    <div class="card-body">
    <?php if ($bmi!==null):?>
    <h5 class="card-title">Hasil BMI Untuk <?php echo htmlspecialchars($nama);?></h5>
    <p class="card-text"><strong>BMI : </strong><?php echo $bmi;?></p>
     <p class="card-text"><strong>Kategori : </strong><?php echo $kategori;?></p>
     <?php else : ?>
      <h5 class="card-title">Hasil BMI</h5>
      <p class="card-text">Isi form di atas untuk menghitung BMI kamu.</p>
    <?php endif; ?>
    </div>
           </div>
           
         </div>
     </section>
      <!-- Section Info  -->
       <section class="mt-5" id="Info">
      <div class="container">
        <div class="row align-items-start">
          <div class = "col-md-6">
            <h2>Apa Itu BMI ?</h2>
            <p>Body Mass Index (BMI) adalah pengukuran yang menggunakan tinggi dan berat badan untuk mengetahui apakah berat badan Anda sehat.</p>
          </div>
          <div class="col-md-6">
            <div>
              <h3>Kategori BMI</h3>
                <table class="table">
  <thead>
    <tr>
      <th scope="col">Kategori</th>
      <th scope="col">BMI</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>Kurus</td>
      <td>&lt; 18.5</td>
    </tr>
    <tr>
      <td>Normal</td>
      <td>18.5 - 24.9</td>
      
    </tr>
    <tr>
      <td>Gemuk</td>
      <td>25-29.9</td>
    </tr>
     <tr>
      <td>Obesitas</td>
      <td>&ge; 30</td>
    </tr>
  </tbody>
</table>
            </div>
          </div>
        </div>
      </div>
     </section>
     
     <footer class="py-3 my-4 bg-dark mb-0" id = "footer">
    <p class="text-center text-white">© Kalkulator BMI - 123240107</p>
    </footer>

     <script>
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener("click", function(e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute("href"));
    if (target) {
      window.scrollTo({
        top: target.offsetTop - 70, // 70px buat offset navbar
        behavior: "smooth"
      });
    }
  });
});
</script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>
</html>