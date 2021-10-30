<!DOCTYPE html>
<html>
  <head>
<?php 
$title = "Home - CoinFoxy"; 
include ('./parts/head.php'); 
?>
  </head>
  <body>
    <div class="container my-4">

      <div class="mb-4">
        <p class="text-secondary">Button</p>
        <p>
          <a class="btn btn-theme rounded-pill">Button</a>
          <a class="btn btn-primary rounded-pill">Button</a>
          <a class="btn btn-outline-primary rounded-pill">Button</a>
        </p>
      </div>
      
      <div class="mb-4">
        <p class="text-primary">Input</p>
        <p>
          <input type="text" class="form-control rounded border-input bg-input shadow-none" placeholder="bla bla">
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
  </body>
</html>
