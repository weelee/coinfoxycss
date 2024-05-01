
<!-- custom dropdown compact size: -->
<div class="position-relative d-inline-block">
  <div class="position-absolute w-100 h-100 xy-0 z-0 border border-input bg-input rounded d-flex align-items-center">
    <div class="px-1">
      <?php if (isset($cdata['svg'])): ?><img class="wh-coin" src="<?php echo $base; ?>/img/<?php echo $cdata['svg']; ?>"><?php endif; ?>
    </div>
    <div class="flex-grow-1 size-dec text-truncate">
      <span><!-- replace label with selected value --><?php echo $cdata['label']; ?></span>
    </div>
    <div class="px-1">
      <img class="wh-caret-dropdown" src="<?php echo $base; ?>/img/caret_dropdown.svg">
    </div>
  </div>
  <select id="<?php echo (isset ($cdata['id'])) ? $cdata['id'] : ""; ?>" class="opacity-0 px-2 position-relative w-auto z-1 cursor-pointer">
    <?php 
      foreach ($cdata['options'] as $option):
    ?>
      <option><?php echo $option ?></option>
    <?php endforeach; ?>
  </select>
</div>
<!-- /custom dropdown compact size -->
