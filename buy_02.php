<?php include ('./parts/prep.php'); ?><!DOCTYPE html>
<html>
  <head>
<?php 
$title = "Payment - CoinFoxy"; 
include ('./parts/head.php'); 
?>
  </head>
  <body>

    <!-- area:top nav bar -->
    <div class="position-fixed w-100 xy-0 z-1 bg-white">
      <?php include ('./parts/navbar.php'); ?>
    </div>
    <!-- /area:top nav bar -->

    <!-- area:page content: -->
    <div class="position-relative pt-menu z-0">

      <?php include ('./parts/content_buy02.php'); ?>

      <?php include ('./parts/footer.php'); ?>

    </div>
    <!-- /area:page content -->

    <!-- modal: -->
    <div id="modal-confirm" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modal-confirm">
      <div class="modal-dialog" role="document">
        <div class="modal-content">

          <div class="modal-body">
            <div class="p-3 p-md-4 text-center">

              <img class="wh-emblem my-4" src="<?php echo $base; ?>/img/icon_deal.svg">

              <h5 class="text-secondary my-4">Confirmation</h5>

              <p class="text-muted my-4">Have you paid the seller the exact required amount?</p>

              <p class="text-muted my-4">This is an <u>example long content</u> &mdash; Pellentesque ante est, pretium non vestibulum in, suscipit eu magna. Integer at molestie ligula, in eleifend est. Mauris nibh nibh, mattis eget purus nec, venenatis venenatis nisl. Maecenas nec felis dapibus, fringilla elit a, porttitor lectus. Aliquam mollis purus ultricies eros tincidunt tincidunt. Nunc blandit quam elit, nec iaculis magna congue sit amet. In hendrerit elementum ipsum et mollis. Sed at tellus sit amet eros pharetra dictum ac ut ipsum. Integer a magna eu nisl cursus ultricies vitae sit amet eros. Sed varius ullamcorper est. Aenean elementum nisi varius velit venenatis, et accumsan nunc maximus. Donec ut mauris non dolor viverra hendrerit non in diam. Etiam pulvinar aliquam tellus, quis porttitor urna sagittis at. Suspendisse hendrerit lectus a libero ultrices dictum.</p>

              <div class="d-sm-flex flex-wrap align-items-start mt-5 mb-3">
                <div class="px-3 px-sm-4 mb-4 mb-sm-0 flex-basis-sm-050 text-center text-sm-left order-sm-1">
                  <button type="button" class="btn btn-primary btn-lg px-4 rounded-pill btn-block" onclick="dismiss_modal_confirm ()">Yes</button>
                </div>
        
                <div class="px-3 px-sm-4 mb-4 mb-sm-0 flex-basis-sm-050 text-center text-sm-right">
                  <button type="button" class="btn btn-outline-primary px-4 btn-lg rounded-pill btn-block" onclick="dismiss_modal_confirm ()">No</button>
                </div>
              </div>

            </div>
          </div>

        </div><!-- /.modal-content -->
      </div><!-- /.modal-dialog -->
    </div>
    <!-- /modal -->

<!-- example JS snippet to open and dismiss modal: -->
<script>
function show_modal_confirm () {
  var body = document.body;
  body.classList.add ("modal-open");
  var modal = document.getElementById ('modal-confirm');
  modal.classList.add ("in");
}

function dismiss_modal_confirm () {
  var body = document.body;
  body.classList.remove ("modal-open");
  var modal = document.getElementById ('modal-confirm');
  modal.classList.remove ("in");
}
</script>
<!-- /example JS snippet to open and dismiss modal -->

  </body>
</html>
