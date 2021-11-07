<?php 

function item_trend ($data, $base) {
?>
<div class="px-3 flex-shrink-0">
  <div class="d-grid grid-trend w-item-trend p-3 bg-white border rounded shadow-sm">
    <div class="area-name small">
      <span><?php echo $data['name']; ?></span>
    </div>
    <div class="area-change small">
      <span class="text-muted"><?php echo $data['change']; ?></span> 
      <?php if (isset ($data['caret'])): ?><img class="wh-caret" src="<?php echo $base; ?>/img/<?php echo $data['caret']; ?>"><?php endif; ?>
    </div>
    <div class="area-value font-weight-medium">
      <span><?php echo $data['value']; ?></span>
    </div>
    <div class="area-chart">
      <div class="wh-chart chart-xs">
        <canvas id="trend-chart-<?php echo $data['id']; ?>"></canvas>
      </div>
      <script> exampleGenerateChartLine ('trend-chart-<?php echo $data['id']; ?>'); </script>
    </div>
    <div class="area-curr small">
      <span class="<?php echo $data['currclass']; ?>"><?php echo $data['curr']; ?></span>
    </div>
  </div>
</div>
<?php
}

?>

<!--------- market trend: --------->
<div class="position-relative mb-7">
  <div class="container">
    <h2 class="text-secondary">Market Trend</h2>
  </div>

  <div class="overflow-auto scrollbar-0 mt-4">
    <div class="container mb-3">
      <div class="d-flex mx-n3 flex-nowrap">

        <?php item_trend ([
          'id' => "01",
          'name' => "ADA/BUSD",
          'change' => "+0.56%",
          'caret' => "caret_up.svg",
          'value' => "375.46",
          'curr' => "382,12 MYR",
          'currclass' => "text-success",
        ], $base); ?>

        <?php item_trend ([
          'id' => "02",
          'name' => "ADA/BUSD",
          'change' => "-0.62%",
          'caret' => "caret_down.svg",
          'value' => "821.92",
          'curr' => "214,55 MYR",
          'currclass' => "text-danger",
        ], $base); ?>

        <?php item_trend ([
          'id' => "03",
          'name' => "ADA/BUSD",
          'change' => "0.00%",
          'value' => "123.45",
          'curr' => "678,90 MYR",
          'currclass' => "text-muted",
        ], $base); ?>

        <?php item_trend ([
          'id' => "04",
          'name' => "ADA/BUSD",
          'change' => "+0.56%",
          'caret' => "caret_up.svg",
          'value' => "375.46",
          'curr' => "382,12 MYR",
          'currclass' => "text-success",
        ], $base); ?>

        <?php item_trend ([
          'id' => "05",
          'name' => "ADA/BUSD",
          'change' => "-0.62%",
          'caret' => "caret_down.svg",
          'value' => "821.92",
          'curr' => "214,55 MYR",
          'currclass' => "text-danger",
        ], $base); ?>

        <?php item_trend ([
          'id' => "06",
          'name' => "ADA/BUSD",
          'change' => "0.00%",
          'value' => "123.45",
          'curr' => "678,90 MYR",
          'currclass' => "text-muted",
        ], $base); ?>

        <?php item_trend ([
          'id' => "07",
          'name' => "ADA/BUSD",
          'change' => "+0.56%",
          'caret' => "caret_up.svg",
          'value' => "375.46",
          'curr' => "382,12 MYR",
          'currclass' => "text-success",
        ], $base); ?>

        <?php item_trend ([
          'id' => "08",
          'name' => "ADA/BUSD",
          'change' => "-0.62%",
          'caret' => "caret_down.svg",
          'value' => "821.92",
          'curr' => "214,55 MYR",
          'currclass' => "text-danger",
        ], $base); ?>

        <?php item_trend ([
          'id' => "09",
          'name' => "ADA/BUSD",
          'change' => "0.00%",
          'value' => "123.45",
          'curr' => "678,90 MYR",
          'currclass' => "text-muted",
        ], $base); ?>

        <?php item_trend ([
          'id' => "10",
          'name' => "ADA/BUSD",
          'change' => "-3.21%",
          'caret' => "caret_down.svg",
          'value' => "987.65",
          'curr' => "432,10 MYR",
          'currclass' => "text-danger",
        ], $base); ?>

      </div>
    </div>
  </div>
</div>
<!--------- /market trend --------->
