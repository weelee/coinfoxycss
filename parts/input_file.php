<!-- custom file input field: -->
<div class="position-relative bg-white">
  <div class="position-absolute z-0 w-100 h-100 border border-input rounded d-flex align-items-center">
    <div class="text-truncate px-3 size-input">
      <span><?php echo $field['filename']; ?></span>
    </div>
    <div class="flex-grow-1"></div>
    <div class="flex-shrink-0 px-1">
      <button type="button" class="btn size-sm px-sm-4 outline-0">Upload file</button>
    </div>
  </div>
  <input id="<?php echo $field['id']; ?>" type="file" class="form-control input-lg opacity-0 position-relative z-1 cursor-pointer <?php if (isset ($field['inputclass'])) { echo $field['inputclass']; } ?>">
</div>
<!-- /custom file input field -->