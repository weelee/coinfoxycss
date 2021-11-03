<!-- transaction card: -->
<div class="py-4 px-3 bg-white rounded">
  <div class="d-flex align-items-center mx-n2">
    <div class="px-2 flex-shrink-0">
      <img class="wh-icon-btn" src="<?php echo $base; ?>/img/<?php echo $cdata['svg']; ?>">
    </div>
    <div class="px-2 flex-grow-1 size-xs">
      <div><b><?php echo $cdata['title']; ?></b></div>
      <div class="text-muted"><?php echo $cdata['desc']; ?></div>
    </div>
    <div class="px-2 flex-shrink-0 size-h6">
      <b class="text-success"><?php echo $cdata['num']; ?></b>
    </div>
  </div>
</div>
<!-- /transaction card -->
