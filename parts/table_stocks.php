<?php 

function flex_btn () {
?>
<div class="d-flex mx-n3">
  <div class="px-3">
    <button class="btn btn-sm btn-success px-4 py-btn-sm">Buy</button>
  </div>
  <div class="px-3">
    <button class="btn btn-sm btn-danger px-4 py-btn-sm">Sell</button>
  </div>
</div>
<?php
}

function coin ($label, $svg) {
?>
<div class="d-flex mx-n2">
  <div class="px-2">
    <img src="/img/<?php echo $svg; ?>" class="wh-coin">
  </div>
  <div class="px-2">
    <span class="ml-2"><?php echo $label; ?></span>
  </div>
</div>
<?php
}

?>

<!-- price table: -->
<div class="p-3 p-sm-4 bg-white border rounded shadow table-responsive">
  <table class="table align-middle text-muted">
    <thead>
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Price</th>
        <th>
          <select>
            <option>MYR</option>
          </select>
        </th>
        <th>Change</th>
        <th>Chart</th>
        <th>Trade</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>1</td>
        <td><?php coin ('Bitcoin (BTC)', 'btc.svg'); ?></td>
        <td>180,087.03</td>
        <td></td>
        <td>+2.98%</td>
        <td></td>
        <td>
          <?php flex_btn (); ?>
        </td>
      </tr>
      <tr>
        <td>2</td>
        <td><?php coin ('Etherium (ETH)', 'eth.svg'); ?></td>
        <td>180,087.03</td>
        <td></td>
        <td>+2.98%</td>
        <td></td>
        <td>
          <?php flex_btn (); ?>
        </td>
      </tr>
      <tr>
        <td>3</td>
        <td><?php coin ('Teather (USDT)', 'usdt.svg'); ?></td>
        <td>180,087.03</td>
        <td></td>
        <td>+2.98%</td>
        <td></td>
        <td>
          <?php flex_btn (); ?>
        </td>
      </tr>
      <tr>
        <td>4</td>
        <td><?php coin ('Bitcoin Cash (BCH)', 'bch.svg'); ?></td>
        <td>180,087.03</td>
        <td></td>
        <td>+2.98%</td>
        <td></td>
        <td>
          <?php flex_btn (); ?>
        </td>
      </tr>
      <tr>
        <td>5</td>
        <td><?php coin ('Litecoin Cash (LTC)', 'ltc.svg'); ?></td>
        <td>180,087.03</td>
        <td></td>
        <td>+2.98%</td>
        <td></td>
        <td>
          <?php flex_btn (); ?>
        </td>
      </tr>
      <tr>
        <td>6</td>
        <td><?php coin ('Ripple (XRP)', 'xrp.svg'); ?></td>
        <td>180,087.03</td>
        <td></td>
        <td>+2.98%</td>
        <td></td>
        <td>
          <?php flex_btn (); ?>
        </td>
      </tr>
      <tr>
        <td>7</td>
        <td><?php coin ('Binance Coin (BNB)', 'bnb.svg'); ?></td>
        <td>180,087.03</td>
        <td></td>
        <td>+2.98%</td>
        <td></td>
        <td>
          <?php flex_btn (); ?>
        </td>
      </tr>
    </tbody>
  </table>
</div>
<!-- /price table -->