
<!-- custom dropdown underline: -->
<div class="position-relative d-inline-block<?php if (isset ($cdata['classname_label'])) echo " " . $cdata['classname_label']; ?>">
  <div class="position-absolute w-100 h-100 xy-0 z-0 input-border-bottom d-flex align-items-center">
    <?php if (isset($cdata['svg'])): ?>
    <div class="px-2">
      <img class="wh-coin" src="<?php echo $base; ?>/img/<?php echo $cdata['svg']; ?>">
    </div>
    <?php endif; ?>
    <div class="flex-grow-1 text-truncate">
      <span><!-- replace label with selected value --><?php echo $cdata['label']; ?></span>
    </div>
  </div>
  <select id="<?php echo (isset ($cdata['id'])) ? $cdata['id'] : ""; ?>" class="form-control px-4 opacity-0 position-relative z-1 cursor-pointer">
    <?php 
      foreach ($cdata['options'] as $option):
    ?>
      <option><?php echo $option ?></option>
    <?php endforeach; ?>
  </select>
</div>
<!-- /custom dropdown underline -->
