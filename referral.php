<?php include ('./parts/prep.php'); ?><!DOCTYPE html>
<html>
  <head>
<?php 
$title = "Referral - CoinFoxy"; 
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
        <div class="container py-5 pt-md-6 pb-md-7">

          <div class="d-md-flex align-items-center">

            <div class="flex-basis-md-050 flex-basis-lg-060 mb-5 mb-md-0 pr-md-4 pr-lg-5 text-center text-md-left">
              <!-- intro text -->
              <h2 class="size-h1-sm text-secondary">Refer Friends. Earn Crypto Together.</h2>
              <p class="text-muted size-h6">Earn up to 40% commission on every trade across Coinfoxy, Futures, and Pool.</p>
            </div>

            <div class="flex-basis-md-050 flex-basis-lg-040 mb-5 mb-md-0 pl-md-4 pl-lg-5">
              <!-- referral form: -->
              <form class="w-form mx-auto border rounded bg-white py-4 px-3 px-sm-4 text-muted">
                <div class="d-sm-flex align-items-center mb-4">
                  <div class="size-dec mb-3 mb-sm-0">
                    <span class="text-muted">Default referral</span>
                  </div>
                  <div class="flex-grow-1 px-2 d-none d-sm-block"><!-- spacer --></div>
                  <div class="size-dec mb-3 mb-sm-0">
                    <a>Change referral settings</a>
                  </div>
                </div>

                <div>
                  <div class="mb-4">
                    <?php $field = array (
                      'label' => "Referral ID",
                      'alignright' => true,
                      'value' => 123915891,
                      'icon' => $base . '/img/icon_copy.svg',
                    ); include ('./parts/input-group-flex.php'); ?>
                  </div>

                  <div class="mb-4">
                    <?php $field = array (
                      'label' => "Referral Link",
                      'alignright' => true,
                      'value' => "https://account.cryptrade.com/refer?id=123105",
                      'icon' => $base . '/img/icon_copy.svg',
                    ); include ('./parts/input-group-flex.php'); ?>
                  </div>

                  <div class="position-relative">
                    <button class="btn btn-block btn-lg btn-theme rounded-pill">Invite Friends</button>
                  </div>
                </div>

              </form>
              <!-- /referral form -->
            </div>

          </div>

        </div>
      </div>

      <div class="bg-white">
        <div class="container py-5 pt-md-6 pb-md-7">
          
          <div class="d-sm-flex mb-5 mb-md-6">
            <div class="flex-basis-sm-033 mb-5 mb-sm-0 px-sm-3 px-md-4 px-lg-5 text-center">
              <img class="wh-emblem-lg" src="<?php echo $base; ?>/img/3dicon_share.svg">
              <h5>Share</h5>
              <p class="text-muted">CoinFoxy provide the best and secure platform for you exchange your coin.</p>
            </div>
            <div class="flex-basis-sm-033 mb-5 mb-sm-0 px-sm-3 px-md-4 px-lg-5 text-center">
              <img class="wh-emblem-lg" src="<?php echo $base; ?>/img/3dicon_friendsignup.svg">
              <h5>Friend Signup</h5>
              <p class="text-muted">CoinFoxy provide the best and secure platform for you exchange your coin.</p>
            </div>
            <div class="flex-basis-sm-033 mb-5 mb-sm-0 px-sm-3 px-md-4 px-lg-5 text-center">
              <img class="wh-emblem-lg" src="<?php echo $base; ?>/img/3dicon_money.svg">
              <h5>Referral Trades</h5>
              <p class="text-muted">CoinFoxy provide the best and secure platform for you exchange your coin.</p>
            </div>
          </div>

          <h2 class="text-secondary text-center my-5">Invite Your Friends and Earn 40% Cashback in Rewards</h2>

          <div class="bg-lighttheme rounded p-4 p-sm-5">
            <p class="font-weight-medium mb-4">My referral progress</p>

            <form>
              <div class="row">
                <div class="col-xs-12 col-lg-10 col-lg-offset-1">
                  <div class="row">
                    <div class="col-xs-12 col-sm-6 px-md-4 mb-4 mb-sm-0">
                      <label for="refer-total" class="text-muted font-weight-normal mb-2">Total Invitees</label>
                      <input id="refer-total" type="text" class="form-control input-lg shadow-0 h-auto bg-muted" value="3215" disabled>
                    </div>
                    <div class="col-xs-12 col-sm-6 px-md-4 mb-4 mb-sm-0">
                      <label for="refer-code" class="text-muted font-weight-normal mb-2">Referral Code</label>
                      <?php $field = array (
                        'value' => 123915891,
                        'id' => "refer-code",
                        'bg' => "white",
                        'icon' => $base . '/img/icon_copy.svg',
                      ); include ('./parts/input-group-flex.php'); ?>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>

        </div>
      </div>

      <?php include ('parts/footer.php'); ?>

    </div>
    <!-- /area:page content -->

  </body>
</html>
