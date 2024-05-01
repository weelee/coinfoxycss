<?php 

function flex_btn () {
?>
<div class="d-inline-flex mx-n2 mx-md-n3">
  <div class="px-2 px-md-3">
    <button class="btn btn-sm btn-success px-md-4 py-btn-sm">Buy</button>
  </div>
  <div class="px-2 px-md-3">
    <button class="btn btn-sm btn-danger px-md-4 py-btn-sm">Sell</button>
  </div>
</div>
<?php
}

function coin ($label, $svg, $base) {
?>
<div class="d-flex mx-n2">
  <div class="px-2">
    <img src="<?php echo $base; ?>/img/<?php echo $svg; ?>" class="wh-coin">
  </div>
  <div class="px-2">
    <span class="ml-2"><?php echo $label; ?></span>
  </div>
</div>
<?php
}

function datarow ($data, $base) {
?>
<tr>
  <td>
    <span><?php echo $data['count']; ?></span>
  </td>
  <td>
    <span><?php coin ($data['crypto'], $data['svg'], $base); ?></span>
  </td>
  <td class="text-right">
    <span><?php echo $data['price']; ?></span>
  </td>
  <td></td>
  <td class="text-right">
    <span><?php echo $data['change']; ?></span>
    <?php if (isset($data['caret'])): ?><img class="wh-caret" src="<?php echo $base; ?>/img/<?php echo $data['caret']; ?>"><?php endif; ?>
    <?php if (!isset ($data['caret'])): ?><span>&nbsp;&nbsp;</span><?php endif; ?>
  </td>
  <td></td>
  <td>
    <div class="wh-chart chart-xs">
      <canvas id="chart-line-<?php echo $data['id']; ?>" class=""></canvas>
    </div>
    <script> exampleGenerateChartLine ('chart-line-<?php echo $data['id']; ?>'); </script>
  </td>
  <td>
    <?php flex_btn (); ?>
  </td>
</tr>
<?php
}

?>

<!--------- price table: --------->
<div class="container position-relative mb-7">
  <div class="p-3 p-md-4 bg-white border rounded shadow">
    <div class="table-responsive border-0">
      <table class="table align-middle text-muted text-nowrap">
        <thead class="text-header">
          <tr>
            <th>
              <span>#</span>
            </th>
            <th>
              <span>Name</span>
            </th>
            <th class="text-right">
              <span>Price</span>
            </th>
            <th>
              <?php 
$cdata = [
  'label' => "MYR",
  'options' => [
    "MYR",
    "USD",
    "GBP",
    "SGD",
    "AUD",
    "JPY",
    "HKD",
  ],
]; 
include ('./parts/dropdown_compact.php');
              ?>
            </th>
            <th class="text-right">
              <span>Change</span>
            </th>
            <th></th>
            <th>
              <span>Chart</span>
            </th>
            <th>
              <span>Trade</span>
            </th>
          </tr>
        </thead>

        <tbody>

          <?php datarow ([
            'id' => "btc",
            'count' => 1,
            'crypto' => "Bitcoin (BTC)",
            'svg' => 'btc.svg',
            'price' => "180,087.03",
            'change' => "+2.98%",
            'caret' => "caret_up.svg",
          ], $base); ?>

          <?php datarow ([
            'id' => "eth",
            'count' => 2,
            'crypto' => "Etherium (ETH)",
            'svg' => 'eth.svg',
            'price' => "12,426.05",
            'change' => "+5.27%",
            'caret' => "caret_up.svg",
          ], $base); ?>
          
          <?php datarow ([
            'id' => "usdt",
            'count' => 3,
            'crypto' => "Teather (USDT)",
            'svg' => 'usdt.svg',
            'price' => "4.17",
            'change' => "0.00",
          ], $base); ?>

          <?php datarow ([
            'id' => "bch",
            'count' => 4,
            'crypto' => "Bitcoin Cash (BCH)",
            'svg' => 'bch.svg',
            'price' => "2,055.34",
            'change' => "0.00",
          ], $base); ?>

          <?php datarow ([
            'id' => "ltc",
            'count' => 5,
            'crypto' => "Litecoin (LTC)",
            'svg' => 'eth.svg',
            'price' => "623.85",
            'change' => "-7.54%",
            'caret' => "caret_down.svg",
          ], $base); ?>

          <?php datarow ([
            'id' => "xrp",
            'count' => 6,
            'crypto' => "Ripple (XRP)",
            'svg' => 'xrp.svg',
            'price' => "3.89",
            'change' => "-5.49%",
            'caret' => "caret_down.svg",
          ], $base); ?>
          
          <?php datarow ([
            'id' => "bnb",
            'count' => 7,
            'crypto' => "Binance Coin (BNB)",
            'svg' => 'bnb.svg',
            'price' => "1,116.57",
            'change' => "0.00",
          ], $base); ?>

        </tbody>
      </table>
    </div>
  </div>
</div>
<!--------- /price table --------->
