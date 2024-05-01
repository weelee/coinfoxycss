
<!-- custom dropdown standard size: -->
<div class="position-relative d-inline-block bg-has-hover-active">
  <div class="item-hover-active position-absolute w-100 h-100 xy-0 z-0 border border-input rounded d-flex align-items-center<?php if (isset ($cdata['classname_label'])) { echo " " . $cdata['classname_label']; } ?>">
    <div class="px-2">
      <?php if (isset($cdata['svg'])): ?><img class="wh-coin" src="<?php echo $base; ?>/img/<?php echo $cdata['svg']; ?>"><?php endif; ?>
    </div>
    <div class="flex-grow-1 size-h6 text-truncate">
      <span><!-- replace label with selected value --><?php echo $cdata['label']; ?></span>
    </div>
    <div class="px-2">
      <img class="wh-caret-dropdown" src="<?php echo $base; ?>/img/caret_dropdown.svg">
    </div>
  </div>
  <select id="<?php echo (isset ($cdata['id'])) ? $cdata['id'] : ""; ?>" class="form-control opacity-0 position-relative z-1 cursor-pointer<?php if (isset ($cdata['classname_select'])) { echo " " . $cdata['classname_select']; } ?>">
    <?php 
      foreach ($cdata['options'] as $option):
    ?>
      <option><?php echo $option ?></option>
    <?php endforeach; ?>
  </select>
</div>
<!-- /custom dropdown standard size -->
