<!DOCTYPE html>
<html>
  <head>
<?php 
$title = "Building Blocks - CoinFoxy"; 
include ('./parts/head.php'); 
?>
  </head>
  <body>

    <!-- area:top nav bar -->
    <div class="position-fixed w-100 xy-0 z-1 bg-white">
      <?php include ('parts/navbar.php'); ?>
    </div>
    <!-- /area:top nav bar -->

    <!-- area:page content: -->
    <div class="position-relative pt-menu z-0">

      <?php include ('parts/hero_banner.php'); ?>

      <?php include ('parts/table_stocks.php'); ?>
      
      <?php include ('parts/market_trend.php'); ?>

      <?php include ('parts/list_ads.php'); ?>

      <div class="container position-relative">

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

        <div class="mb-4">
          <h6 class="text-primary">Typography</h6>
          <h1 class="text-success">Heading 1</h1>
          <h2 class="text-secondary">Heading 2</h2>
          <h3 class="text-info">Heading 3</h3>
          <h4 class="text-inactive">Heading 4</h4>
          <h5 class="text-warning">Heading 5</h5>
          <h6 class="text-danger">Heading 6</h6>
          <p>Donec molestie et magna nec sagittis. Pellentesque vitae dignissim elit, molestie malesuada quam.</p>
          <p class="text-muted">Donec et arcu leo. Ut interdum erat sit amet nulla lacinia eleifend. In hac habitasse platea dictumst. Nullam non dapibus erat.</p>

          <div class="d-flex mx-n3">
            <div class="px-3">
              <h5 class="text-secondary border-bottom border-secondary border-width-md">Item Active</h5>
            </div>
            <div class="px-3">
              <h5 class="text-inactive">Item Inactive</h5>
            </div>
          </div>
        </div>

        <div class="mb-4">
          <div class="bg-white py-2 px-3 py-sm-3 px-sm-4 border rounded shadow">
            <h6 class="text-primary">Boxed Content</h6>
            <p>Proin in elit consectetur, euismod justo sit amet, pretium lorem. Curabitur a neque efficitur, consectetur justo non, sollicitudin risus. In ultricies libero leo, sed rhoncus erat aliquam vel.</p>
          </div>
        </div>

        <div class="mb-4">
          <div class="bg-active active py-2 px-3 py-sm-3 px-sm-4 rounded shadow">
            <h6 class="text-primary">Active Background Content</h6>
            <p>Morbi finibus dui ut velit consectetur, in maximus mauris vehicula. Sed nisl velit, sodales vehicula dapibus vitae, vehicula ut ipsum. In hac habitasse platea dictumst. Aenean pretium diam lectus, nec malesuada quam hendrerit id.</p>
          </div>
        </div>

      </div>
    </div>
    <!-- /area:page content -->

  </body>
</html>
