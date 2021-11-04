<div class="p-2 p-sm-3 p-md-4 p-md-5 bg-white rounded">

  <div class="table-responsive border-0">
    <table class="w-100 border-0">
      <tbody>

        <tr>
          <td width="1%" class="p-2 p-sm-3 p-md-4">
            <img class="wh-img-profile" src="<?php echo $base; ?>/img/user_id.svg">
          </td>
          <td class="p-2 p-sm-3 p-md-4">
            <div class="text-dark font-weight-medium size-sm">ID Verification</div>
            <div class="text-warning size-sm">Please verify your ID</div>
          </td>
          <td></td>
          <td width="1%" class="p-2 p-sm-3 p-md-4">
            <div class="text-center">
              <button class="btn btn-theme rounded-pill px-4">Verify Item</button>
            </div>
          </td>
        </tr>

        <tr>
          <td width="1%" class="p-2 p-sm-3 p-md-4">
            <img class="wh-img-profile" src="<?php echo $base; ?>/img/phone_verify.svg">
          </td>
          <td class="p-2 p-sm-3 p-md-4">
            <div class="text-dark font-weight-medium size-sm">Phone verification</div>
            <div class="text-muted size-sm">+60 12 345 6789</div>
          </td>
          <td></td>
          <td width="1%" class="p-2 p-sm-3 p-md-4">
            <div class="text-center">
              <img class="wh-img-profile mb-1" src="<?php echo $base; ?>/img/verified.svg">
              <div class="text-primary size-sm">Verified</div>
            </div>          
          </td>
        </tr>

        <tr>
          <td width="1%" class="p-2 p-sm-3 p-md-4">
            <img class="wh-img-profile" src="<?php echo $base; ?>/img/email_verify.svg">
          </td>
          <td class="p-2 p-sm-3 p-md-4">
            <div class="text-dark font-weight-medium size-sm">Email verification</div>
            <div class="text-muted size-sm">Carlos Rey Norris</div>
          </td>
          <td></td>
          <td width="1%" class="p-2 p-sm-3 p-md-4">
            <div class="text-center">
              <img class="wh-img-profile mb-1" src="<?php echo $base; ?>/img/verified.svg">
              <div class="text-primary size-sm">Verified</div>
            </div>          
          </td>
        </tr>

        <tr>
          <td width="1%" class="p-2 p-sm-3 p-md-4">
            <img class="wh-img-profile" src="<?php echo $base; ?>/img/qrc_verify.svg">
          </td>
          <td class="p-2 p-sm-3 p-md-4">
            <div class="text-dark font-weight-medium size-sm">QR Code</div>
          </td>
          <td></td>
          <td width="1%" class="p-2 p-sm-3 p-md-4">
            <div class="mb-2">
              <?php 
  $cdata = [
    'id' => "qrv-ali",
    'label' => "Ali Pay",
    'classname' => "bg-has-hover-active text-muted border-input size-dec",
  ];
  include ('./parts/checkbox.php');
              ?>
            </div>
            <div class="mb-2">
              <?php 
  $cdata = [
    'id' => "qrv-wch",
    'label' => "WeChat",
    'classname' => "bg-has-hover-active text-muted border-input size-dec",
  ];
  include ('./parts/checkbox.php');
              ?>
            </div>
          </td>
        </tr>

      </tbody>
    </table>
  </div>
</div>