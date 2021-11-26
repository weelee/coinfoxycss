<?php include ('./parts/prep.php'); ?><!DOCTYPE html>
<html>
  <head>
<?php 
$title = "Verify - CoinFoxy"; 
include ('./parts/head.php'); 
?>
  </head>
  <body>

    <!-- area:top nav bar -->
    <div class="position-fixed w-100 xy-0 z-1 bg-white shadow">
      <?php include ('parts/navbar_postlogin.php'); ?>
    </div>
    <!-- /area:top nav bar -->

    <!-- area:page content: -->
    <div class="position-relative pt-menu z-0 bg-content">

      <div class="bg-lighttheme">
        <div class="container py-3 pt-md-6 pt-lg-7">

          <div class="d-md-flex align-items-center">

            <div class="flex-basis-md-050 flex-basis-lg-040 mb-5 mb-md-0 pr-md-4 pr-lg-5 text-center text-md-left">
              <!-- intro text -->
              <h2 class="size-h1-sm text-secondary">Get Verified Instantly</h2>
              <p class="text-muted size-h6">Higher KYC level will bring more benefits to your account</p>
            </div>

            <div class="flex-basis-md-050 flex-basis-lg-060 mb-5 mb-md-0 px-sm-7 pr-md-0 pl-md-4 pl-lg-7">
              <img class="img-wh-auto" src="<?php echo $base ?>/img/image_verify.png">
            </div>

          </div>

        </div>
      </div>

      <div class="bg-white">
        <div class="container py-5 pt-md-6 pb-md-7">
          
          <div class="d-sm-flex mb-5 mb-md-6">
            <div class="flex-basis-sm-033 mb-5 mb-sm-0 px-sm-3 px-md-4 px-lg-5 text-center">
              <img class="wh-emblem-lg" src="<?php echo $base; ?>/img/3dicon_benefit.svg">
              <h5>More Benefit</h5>
              <p class="text-muted">CoinFoxy provide the best and secure platform for you exchange your coin.</p>
            </div>
            <div class="flex-basis-sm-033 mb-5 mb-sm-0 px-sm-3 px-md-4 px-lg-5 text-center">
              <img class="wh-emblem-lg" src="<?php echo $base; ?>/img/3dicon_security.svg">
              <h5>Security</h5>
              <p class="text-muted">CoinFoxy provide the best and secure platform for you exchange your coin.</p>
            </div>
            <div class="flex-basis-sm-033 mb-5 mb-sm-0 px-sm-3 px-md-4 px-lg-5 text-center">
              <img class="wh-emblem-lg" src="<?php echo $base; ?>/img/3dicon_features.svg">
              <h5>More Features</h5>
              <p class="text-muted">CoinFoxy provide the best and secure platform for you exchange your coin.</p>
            </div>
          </div>

          <h2 class="text-secondary text-center mt-5">Identity Document</h2>
          <p class="text-muted text-center mb-5">Please provide a picture of your National ID, Passport or Driving License</p>

          <div class="bg-lighttheme rounded p-4 p-sm-5">
            <p class="font-weight-medium">Verify My Account</p>
              
            <div class="px-md-3 px-lg-4">
              <form>

                <div class="row">
                  <div class="col-xs-12 col-lg-10 col-lg-offset-1">

                    <p class="size-sm text-dark">1<sup>st</sup> Document</p>

                    <!-- fieldset: -->
                    <div class="mb-3">
                      <div class="row mb-3">
                        <div class="col-xs-12 col-sm-3 text-sm-right">
                          <label for="doc-type-1" class="text-muted font-weight-normal my-2 size-dec">Document Type</label>
                        </div>
                        <div class="col-xs-12 col-sm-9">
                          <?php 
$cdata = [
  'id' => "doc-type-1",
  'label' => "Passport",
  'options' => [
    "Passport",
    "National ID",
    "Driving License",
  ],
];
include ('./parts/dropdown_white.php');
                          ?>
                        </div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-xs-12 col-sm-3 text-sm-right">
                          <label for="doc-file-1" class="text-muted font-weight-normal my-2 size-dec">Upload Document</label>
                        </div>
                        <div class="col-xs-12 col-sm-9">
                          <?php $field = array (
                            'id' => "doc-file-1",
                            'filename' => "wd_my_passport_ultra.jpg",
                            'inputclass' => "input-lg",
                          ); include ('./parts/input_file.php') ?>
                        </div>
                      </div>
                    </div>
                    <!-- /fieldset -->

                  </div>
                </div>

                <!-- horizontal rule: -->
                <div class="row">
                  <div class="col-xs-12 col-lg-10 col-lg-offset-1">
                    <hr class="my-4" />
                  </div>
                </div>
                <!-- /horizontal rule -->

                <div class="row">
                  <div class="col-xs-12 col-lg-10 col-lg-offset-1">

                    <p class="size-sm text-dark">2<sup>nd</sup> Document</p>

                    <!-- fieldset: -->
                    <div class="mb-3">
                      <div class="row mb-3">
                        <div class="col-xs-12 col-sm-3 text-sm-right">
                          <label for="doc-type-2" class="text-muted font-weight-normal my-2 size-dec">Document Type</label>
                        </div>
                        <div class="col-xs-12 col-sm-9">
                          <?php 
$cdata = [
  'id' => "doc-type-2",
  'label' => "National ID",
  'options' => [
    "Passport",
    "National ID",
    "Driving License",
  ],
];
include ('./parts/dropdown_white.php');
                          ?>
                        </div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-xs-12 col-sm-3 text-sm-right">
                          <label for="doc-file-2" class="text-muted font-weight-normal my-2 size-dec">Upload Front</label>
                        </div>
                        <div class="col-xs-12 col-sm-9">
                          <?php $field = array (
                            'id' => "doc-file-2",
                            'filename' => "nric_front.jpg",
                            'inputclass' => "input-lg",
                          ); include ('./parts/input_file.php') ?>
                        </div>
                      </div>

                      <div class="row mb-3">
                        <div class="col-xs-12 col-sm-3 text-sm-right">
                          <label for="doc-file-3" class="text-muted font-weight-normal my-2 size-dec">Upload Rear</label>
                        </div>
                        <div class="col-xs-12 col-sm-9">
                          <?php $field = array (
                            'id' => "doc-file-3",
                            'filename' => "nric_back.jpg",
                            'inputclass' => "input-lg",
                          ); include ('./parts/input_file.php') ?>
                        </div>
                      </div>
                    </div>
                    <!-- /fieldset -->

                  </div>
                </div>

                <div class="row mt-5">
                  <div class="col-xs-12 col-sm-6 col-sm-offset-3 col-lg-4 col-lg-offset-4">
                    <button class="btn btn-block btn-lg rounded-pill btn-theme">Submit</button>
                  </div>
                </div>

              </form>
            </div>
          </div>

        </div>
      </div>

      <?php include ('parts/footer.php'); ?>

    </div>
    <!-- /area:page content -->

  </body>
</html>
