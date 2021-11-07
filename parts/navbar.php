<!--------- navbar: --------->
<div class="container">
  <div class="d-grid align-items-center grid-navbar py-2 py-sm-3 py-md-4 mx-n2">
    
    <div class="area-brand px-2">
      <?php include ('./parts/nav_brand.php'); ?>
    </div>

    <div class="area-toggle px-2 d-md-none">
      <button data-toggle="classname" data-target="#navmenu" data-classname="open" class="border-0 p-0 bg-transparent">
        <svg class="wh-toggle bars" id="bars" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 64 64">
          <defs>
            <linearGradient id="linear-gradient" x1="22.97" y1="45.78" x2="44.3" y2="13.24"
              gradientTransform="matrix(1, 0, 0, -1, 0, 64)" gradientUnits="userSpaceOnUse">
              <stop offset="0" stop-color="#18dd96" />
              <stop offset="0.55" stop-color="#0fa3a3" />
              <stop offset="1" stop-color="#23caca" />
            </linearGradient>
            <linearGradient id="linear-gradient-2" x1="22.97" y1="27.77" x2="44.3" y2="-4.76" xlink:href="#linear-gradient" />
            <linearGradient id="linear-gradient-3" x1="22.97" y1="63.78" x2="44.3" y2="31.24" xlink:href="#linear-gradient" />
          </defs>
          <path class="bar mid" id="mid" d="M12,27H52a5,5,0,0,1,5,5h0a5,5,0,0,1-5,5H12a5,5,0,0,1-5-5H7A5,5,0,0,1,12,27Z" style="fill:url(#linear-gradient)" />
          <path class="bar bottom" id="bottom" d="M12,45H52a5,5,0,0,1,5,5h0a5,5,0,0,1-5,5H12a5,5,0,0,1-5-5H7A5,5,0,0,1,12,45Z" style="fill:url(#linear-gradient-2)" />
          <path class="bar top" id="top" d="M12,9H52a5,5,0,0,1,5,5h0a5,5,0,0,1-5,5H12a5,5,0,0,1-5-5H7A5,5,0,0,1,12,9Z" style="fill:url(#linear-gradient-3)" />
        </svg>
      </button>
    </div>

    <div class="area-menu mx-n1 position-relative">
      <div id="navmenu" class="toggle-md-open position-absolute w-100 xy-0 mt-2 mt-sm-3 mt-md-0 position-md-relative px-3 px-md-2 bg-white shadow shadow-md-none">
        <div class="d-md-flex align-items-center mx-n3 mx-md-n2 py-4 py-md-0">

          <div class="px-4 px-md-2">
            <div class="d-md-flex align-items-center justify-content-between mx-n3 mx-md-n4">

              <!-- nav menu item with dropdown on hover -->
              <div class="mx-2 px-2 px-md-3 py-2 my-md-0 has-hover-dropdown">
                <!--a href="/some-url">Buy & Sell Crypto</a-->
                <span class="text-primary cursor-pointer">Buy & Sell Crypto<span>

                <div class="item-dropdown py-2 py-md-3 bg-white border rounded shadow">
                  <div class="px-3 py-2">
                    <a href="">Buy Crypto</a>
                  </div>
                  <div class="px-3 py-2">
                    <a href="">Sell Crypto</a>
                  </div>
                  <div class="px-3 py-2">
                    <a href="">Trade Crypto</a>
                  </div>
                </div>
              </div>

              <!-- nav menu item with standard link: -->
              <div class="mx-2 px-2 px-md-3 py-2 my-md-0">
                <a href="">Market</a>
              </div>
              <!-- /nav menu item with standard link -->

              <!-- nav menu item with standard link: -->
              <div class="mx-2 px-2 px-md-3 py-2 my-md-0">
                <a href="">Trade</a>
              </div>
              <!-- /nav menu item with standard link -->

            </div>
          </div>

          <div class="flex-grow-1">&nbsp;</div>

          <div class="px-4 px-md-2">
            <div class="d-md-flex align-items-center justify-content-between mx-n3 mx-md-n4">
              <div class="px-3 px-md-4 my-2 my-md-0">
                <a href="login.<?php echo (strlen ($base) > 0 ? "html" : "php"); ?>">login</a>
              </div>
              <div class="px-3 px-md-4 my-2 my-md-0">
                <a class="btn btn-theme rounded-pill px-4" href="signup.<?php echo (strlen ($base) > 0 ? "html" : "php"); ?>">Sign Up</a>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>

  </div>
</div>
<!--------- /navbar --------->
