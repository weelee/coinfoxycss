
<!-- custom dropdown standard size: -->
<div class="position-relative d-block bg-has-hover-active">
  <div class="item-hover-active position-absolute w-100 h-100 xy-0 z-0 border border-input rounded d-flex align-items-center">
    <div class="px-2">
      <?php if (isset ($cdata['svg'])): ?><img class="wh-coin" src="<?php echo $base; ?>/img/<?php echo $cdata['svg']; ?>"><?php endif; ?>
    </div>
    <div class="flex-grow-1 size-input text-truncate text-dark">
      <span><!-- replace label with selected value --><?php echo $cdata['label']; ?></span>
    </div>
    <div class="px-2">
      <img class="wh-caret-dropdown" src="<?php echo $base; ?>/img/caret_dropdown.svg">
    </div>
  </div>
  <select <?php if (isset($cdata['disabled']) === true) { echo "disabled"; } ?> id="<?php echo (isset ($cdata['id'])) ? $cdata['id'] : ""; ?>" class="form-control input-lg px-4 opacity-0 position-relative z-1 cursor-pointer">
    <?php 
      foreach ($cdata['options'] as $option):
    ?>
      <option><?php echo $option ?></option>
    <?php endforeach; ?>
  </select>
</div>
<!-- /custom dropdown standard size -->
