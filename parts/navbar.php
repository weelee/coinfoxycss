<!--------- navbar: --------->
<div class="shadow">
  <div class="container">
    <div class="d-grid align-items-center grid-navbar py-2 py-sm-3 py-md-4 mx-n2">
      
      <div class="area-brand px-2">
        <?php include ('./parts/nav_brand.php'); ?>
      </div>

      <div class="area-toggle px-2 d-md-none">
        <?php include ('./parts/menu_toggle.php'); ?>
      </div>

      <div class="area-menu mx-n1 position-relative">
        <div id="navmenu" class="toggle-md-open wh-nav-menu overflow-auto overflow-md-visible scrollbar-0 position-absolute w-100 xy-0 mt-2 mt-sm-3 mt-md-0 position-md-relative px-3 px-md-2 bg-white shadow shadow-md-none">
          <div class="d-md-flex align-items-center mx-n3 mx-md-n2 py-4 py-md-0">

            <div class="px-4 px-md-2">
              <?php include ('./parts/nav_menu_group_trade.php'); ?>
            </div>

            <div class="flex-grow-1">&nbsp;</div>

            <div class="px-4 px-md-2">
              <div class="d-md-flex align-items-center justify-content-between mx-n3 mx-md-n4">
                <div class="px-3 px-md-4 my-3 my-md-0">
                  <a href="login.<?php echo (strlen ($base) > 0 ? "html" : "php"); ?>">login</a>
                </div>
                <div class="px-3 px-md-4 my-3 my-md-0">
                  <a class="btn btn-theme rounded-pill px-4" href="signup.<?php echo (strlen ($base) > 0 ? "html" : "php"); ?>">Sign Up</a>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>

    </div>
  </div>
</div>
<!--------- /navbar --------->
