<!-- transaction card: -->
<div class="py-4 px-3 bg-white rounded">
  <div class="d-flex align-items-center mx-n2">
    <div class="px-2 flex-shrink-0">
      <img class="wh-icon-btn" src="<?php echo $base; ?>/img/<?php echo $cdata['svg']; ?>">
    </div>
    <div class="px-2 flex-grow-1">
      <div class="font-weight-medium size-sm"><?php echo $cdata['title']; ?></div>
      <div class="text-muted size-xs"><?php echo $cdata['desc']; ?></div>
    </div>
    <div class="px-2 flex-shrink-0 size-h6">
      <span class="font-weight-medium text-success"><?php echo $cdata['num']; ?></span>
    </div>
  </div>
</div>
<!-- /transaction card -->
