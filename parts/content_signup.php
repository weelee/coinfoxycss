<!--------- signup content: --------->
<div class="position-relative mb-7">
  <div class="d-grid grid-improve">

    <div class="area-content">
      <div class="px-3 mx-auto ml-md-0 w-container-half">

        <div class="max-w-xs mx-auto ml-md-0">
          <div class="d-flex align-items-center mx-n2 my-5">
            <div class="px-2">
              <img class="wh-logo lg" src="<?php echo $base; ?>/img/logo.svg" >
            </div>
            <div class="px-2">
              <img class="wh-brandname lg ml-4" src="<?php echo $base; ?>/img/brandname.svg" >
            </div>
          </div>

          <div class="mb-4">
            <h2 class="text-secondary">Sign Up</h2>
            <p class="text-muted">We will send you an email to log you in after you register.</p>
          </div>

          <div class="my-5">
            <!-- signup form: -->
            <form method="post" action="">

              <div class="mb-4">
                <input type="text" class="form-control input-lg shadow-0 size-h6 h-auto bg-hover-active" placeholder="Username">
              </div>

              <div class="mb-4">
                <input type="email" class="form-control input-lg shadow-0 size-h6 h-auto bg-hover-active" placeholder="Email">
              </div>

              <div class="mb-4">
                <div class="d-flex mx-n1">
                  <div class="px-1 flex-shrink-0">
                    <?php 
$cdata = [
  'label' => "+60",
  'options' => [
    "+60",
    "+65",
    "+1",
    "+68",
    "+88",
  ],
  'classname_label' => "bg-hover-active text-input text-right",
  'classname_select' => "input-lg px-4",
];
include ('./parts/dropdown_lg.php');
                    ?>
                  </div>
                  <div class="px-1 flex-grow-1">
                    <input type="number" class="form-control spinner-none input-lg shadow-0 size-h6 h-auto bg-hover-active" placeholder="Phone Number">
                  </div>
                </div>
              </div>

              <div class="mb-4">
                <input type="password" class="form-control input-lg shadow-0 size-h6 h-auto bg-hover-active" placeholder="Password">
              </div>

              <div class="mb-4">
                <input type="password" class="form-control input-lg shadow-0 size-h6 h-auto bg-hover-active" placeholder="Confirm Password">
              </div>

              <div class="mb-4">
                <div class="d-flex align-items-start mx-n1">
                  <div class="px-1 flex-shrink-0">
                    <?php 
$cdata = [
  'id' => "check-signup",
  'label' => "",
  'classname' => "bg-has-hover-active text-muted border-input",
];
include ('./parts/checkbox.php');
                    ?>
                  </div>
                  <div class="px-1 flex-grow-1">
                    <span class="size-dec text-muted">By signing up, I hereby agree to the <a href="">Terms &amp; Conditions</a></span>
                  </div>
                </div>
              </div>

              <div class="mb-4 text-center text-md-right">
                <!-- disable/enable the submit button accordingly -->
                <button type="submit" disabled class="btn btn-lg px-5 btn-theme rounded-pill">Sign Up</button>
              </div>

            </form>
            <!-- /signup form -->
          </div>

        </div>

      </div>
    </div>

    <div class="area-image align-self-center">
      <div class="text-right overflow-hidden">
        <img class="img-wh-auto" src="<?php echo $base; ?>/img/image02.png">
      </div>
    </div>

  </div>
</div>
<!--------- /signup content --------->
