<!-- flex-based input group: -->
<div class="d-flex align-items-center border rounded <?php if (isset ($field['bg'])) { echo "bg-" . $field['bg']; } ?>">
  <?php if (isset ($field['label'])): ?><div class="pl-3 flex-shrink-0 size-dec">
    <span><?php echo $field['label']; ?></span>
  </div><?php endif; ?>
  <div class="flex-grow-1">
    <input 
      <?php if (isset ($field['id'])): ?>id="<?php echo $field['id']; ?>"<?php endif; ?>
      type="text" 
      class="form-control input-lg border-0 shadow-0 bg-transparent w-100 outline-0 <?php if (isset ($field['alignright']) === true): ?>text-right<?php endif; ?>" value="<?php echo $field['value']; ?>"
      <?php if (isset ($field['disabled']) == true): ?>disabled<?php endif; ?>
    >
  </div>
  <?php if (isset ($field['icon'])): ?><div class="pr-2 flex-shrink-0">
    <a class="cursor-pointer"><img class="wh-icon-activity" src="<?php echo $field['icon']; ?>"></a>
  </div><?php endif; ?>
</div>
<!-- /flex-based input group -->
