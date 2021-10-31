<!DOCTYPE html>
<html>
  <head>
<?php 
$title = "Building Blocks - CoinFoxy"; 
include ('./parts/head.php'); 
?>
  </head>
  <body>

    <?php include ('parts/navbar.php'); ?>

    <div class="position-relative z-0">
      <div class="container my-4">

        <div class="mb-4">
          <h6 class="text-secondary">Button</h6>
          <p>
            <a class="btn btn-theme rounded-pill">Button</a>
            <a class="btn btn-primary rounded-pill">Button</a>
            <a class="btn btn-outline-primary rounded-pill">Button</a>
          </p>
        </div>
        
        <div class="mb-4">
          <h6 class="text-primary">Input</h6>
          <p>
            <input type="text" class="form-control rounded border-input bg-input shadow-none" placeholder="placeholder">
          </p>
          <p>
            <input type="text" class="form-control rounded border-input bg-input highlight shadow-none" placeholder="bla bla">
          </p>
          <p>
            <input type="text" class="form-control rounded border-primary bg-input highlight shadow-none" placeholder="bla bla">
          </p>
          <p>
            <input type="text" class="form-control rounded border-primary bg-white highlight shadow-none" placeholder="bla bla">
          </p>
        </div>

      </div>
    </div>
  </body>
</html>
