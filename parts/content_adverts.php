<div class="p-2 p-sm-3 p-md-4 px-md-5 bg-white rounded mb-3">
  <div class="size-dec">
    <?php 
  $datab = [
    0 => [
      'label' => "Completed",
    ],
    1 => [
      'label' => "Pending",
    ],
    2 => [
      'label' => "Cancelled",
    ],
    3 => [
      'label' => "Advertisement",
      'active' => true,
    ],
  ];
include ('./parts/tab_nav.php');
    ?>
  </div>
</div>

<div class="p-2 p-sm-3 p-md-4 bg-white rounded mb-3">

  <h6 class="text-dark">Selling</h6>

  <div class="table-responsive border-0">
    <table class="w-100 border-0">
      <tbody>

        <tr>
          <td width="1%" class="p-2 p-sm-3">
            <img class="wh-coin" src="<?php echo $base; ?>/img/btc.svg">
          </td>
          <td class="p-2 p-sm-3">
            <div class="size-dec text-muted font-weight-medium">Bitcoin</div>
            <div class="size-sm text-muted">0.43512315 BTC</div>
          </td>
          <td class="p-2 p-sm-3">
            <div class="size-dec text-muted font-weight-medium">Maybank</div>
            <div class="size-sm text-muted">Method</div>
          </td>
          <td class="p-2 p-sm-3">
            <div class="size-dec text-muted font-weight-medium">33,066.15 MYR</div>
            <div class="size-sm text-muted">Price per BTC</div>
          </td>
          <td width="1%" class="p-2 p-sm-3">
            <div class="d-flex mx-n3">
              <div class="px-3 flex-basis-050">
                <button class="btn btn-block btn-sm btn-outline-danger">Pause</button>
              </div>
              <div class="px-3 flex-basis-050">
                <button class="btn btn-block btn-sm btn-outline-muted">Remove</button>
              </div>
            </div>
          </td>
        </tr>

        <tr>
          <td width="1%" class="p-2 p-sm-3">
            <img class="wh-coin" src="<?php echo $base; ?>/img/btc.svg">
          </td>
          <td class="p-2 p-sm-3">
            <div class="size-dec text-muted font-weight-medium">Bitcoin</div>
            <div class="size-sm text-muted">0.43512315 BTC</div>
          </td>
          <td class="p-2 p-sm-3">
            <div class="size-dec text-muted font-weight-medium">Maybank</div>
            <div class="size-sm text-muted">Method</div>
          </td>
          <td class="p-2 p-sm-3">
            <div class="size-dec text-muted font-weight-medium">33,066.15 MYR</div>
            <div class="size-sm text-muted">Price per BTC</div>
          </td>
          <td width="1%" class="p-2 p-sm-3">
            <div class="d-flex mx-n3">
              <div class="px-3 flex-basis-050">
                <button class="btn btn-block btn-sm btn-outline-success">Publish</button>
              </div>
              <div class="px-3 flex-basis-050">
                <button class="btn btn-block btn-sm btn-outline-muted">Remove</button>
              </div>
            </div>
          </td>
        </tr>

      </tbody>
    </table>
  </div>
</div>

<div class="p-2 p-sm-3 p-md-4 bg-white rounded mb-3">

  <h6 class="text-dark">Buying</h6>

  <div class="table-responsive border-0">
    <table class="w-100 border-0">
      <tbody>

        <tr>
          <td width="1%" class="p-2 p-sm-3">
            <img class="wh-coin" src="<?php echo $base; ?>/img/eth.svg">
          </td>
          <td class="p-2 p-sm-3">
            <div class="size-dec text-muted font-weight-medium">Etherium</div>
            <div class="size-sm text-muted">0.43512315 ETH</div>
          </td>
          <td class="p-2 p-sm-3">
            <div class="size-dec text-muted font-weight-medium">Maybank</div>
            <div class="size-sm text-muted">Method</div>
          </td>
          <td class="p-2 p-sm-3">
            <div class="size-dec text-muted font-weight-medium">33,066.15 MYR</div>
            <div class="size-sm text-muted">Price per BTC</div>
          </td>
          <td width="1%" class="p-2 p-sm-3">
            <div class="d-flex mx-n3">
              <div class="px-3 flex-basis-050">
                <button class="btn btn-block btn-sm btn-outline-danger">Pause</button>
              </div>
              <div class="px-3 flex-basis-050">
                <button class="btn btn-block btn-sm btn-outline-muted">Remove</button>
              </div>
            </div>
          </td>
        </tr>

        <tr>
          <td width="1%" class="p-2 p-sm-3">
            <img class="wh-coin" src="<?php echo $base; ?>/img/usdt.svg">
          </td>
          <td class="p-2 p-sm-3">
            <div class="size-dec text-muted font-weight-medium">Teather</div>
            <div class="size-sm text-muted">0.43512315 LTC</div>
          </td>
          <td class="p-2 p-sm-3">
            <div class="size-dec text-muted font-weight-medium">Maybank</div>
            <div class="size-sm text-muted">Method</div>
          </td>
          <td class="p-2 p-sm-3">
            <div class="size-dec text-muted font-weight-medium">33,066.15 MYR</div>
            <div class="size-sm text-muted">Price per BTC</div>
          </td>
          <td width="1%" class="p-2 p-sm-3">
            <div class="d-flex mx-n3">
              <div class="px-3 flex-basis-050">
                <button class="btn btn-block btn-sm btn-outline-success">Publish</button>
              </div>
              <div class="px-3 flex-basis-050">
                <button class="btn btn-block btn-sm btn-outline-muted">Remove</button>
              </div>
            </div>
          </td>
        </tr>

      </tbody>
    </table>
  </div>
</div>
