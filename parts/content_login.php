<!--------- login content: --------->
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
            <h2 class="text-secondary">Login</h2>
            <p class="text-muted">CoinFoxy provides the best and secure login mechanism to manage your crypto.</p>
          </div>

          <div class="my-5">
            <!-- login form: -->
            <form method="post" action="dashboard.<?php echo (strlen ($base) > 0 ? "html" : "php"); ?>">

              <div class="mb-4">
                <input type="text" class="form-control input-lg shadow-0 size-h6 h-auto bg-hover-active" placeholder="Username">
              </div>

              <div class="mb-4">
                <input type="password" class="form-control input-lg shadow-0 size-h6 h-auto bg-hover-active" placeholder="Password">
              </div>

              <div class="my-4 text-center text-md-right">
                <a href="">Forgot password?</a>
              </div>

              <div class="mb-4 text-center text-md-right">
                <button type="submit" class="btn btn-lg px-5 btn-theme rounded-pill">Login</button>
              </div>

            </form>
            <!-- /login form -->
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
<!--------- /login content --------->
