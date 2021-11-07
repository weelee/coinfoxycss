<!-- volume card: -->
<div class="p-3 bg-white rounded">
  <div class="d-flex align-items-center mx-n3 my-2">
    <div class="px-3 flex-shrink-0">
      <img class="wh-icon-btn" src="<?php echo $base; ?>/img/<?php echo $cdata['svg']; ?>">
    </div>
    <div class="px-3 flex-grow-1">
      <div class="font-weight-medium size-dec"><?php echo $cdata['name']; ?></div>
    </div>
    <div class="px-3 flex-shrink-0 size-h6">
      <span class="text-muted size-sm bg-light p-1 rounded">24h</span>
    </div>
  </div>

  <div class="d-flex align-items-center mx-n2 my-2">
    <div class="px-2 flex-shrink-0">
      <span class="size-sm font-weight-medium"><?php echo $cdata['curr']; ?></span>
    </div>
    <div class="flex-grow-1"><!-- spacer --></div>
    <div class="px-2 flex-shrink-0">
      <span class="text-muted size-sm"><?php echo $cdata['change'] ?></span>
      <?php if (isset($cdata['caret'])) { ?><img class="wh-caret" src="<?php echo $base; ?>/img/<?php echo $cdata['caret']; ?>"><?php } ?>
    </div>
  </div>

  <div class="my-2">
    <div class="wh-chart chart-sm">
      <canvas id="chart-vol-<?php echo $cdata['id']; ?>"></canvas>
    </div>
    <script> exampleGenerateChartAreaSm ('chart-vol-<?php echo $cdata['id']; ?>', <?php if (isset ($cdata['border'])) { echo "'" . $cdata['border'] . "'"; } else { echo "undefined"; } ?>, <?php if (isset ($cdata['colour_start'])) { echo "'" . $cdata['colour_start'] . "'"; } else { echo "undefined"; } ?>, <?php if (isset ($cdata['colour_end'])) { echo "'" . $cdata['colour_end'] . "'"; } else { echo "undefined"; } ?> ); </script>
  </div>
</div>
<!-- /volume card -->
