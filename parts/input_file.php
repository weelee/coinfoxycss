<!-- custom file input field: -->
<div class="form-control shadow-0 py-2 pl-3 pr-1">
  <div class="position-relative">
    <div class="position-absolute z-0 w-100 h-100 d-flex align-items-center">
      <div class="text-truncate">
        <span><?php echo $field['filename']; ?></span>
      </div>
      <div class="flex-grow-1 px-1"></div>
      <div class="flex-shrink-0">
        <button type="button" class="btn size-sm px-sm-4 outline-0">Upload file</button>
      </div>
    </div>
    <input id="<?php echo $field['id']; ?>" type="file" class="w-100 opacity-0 position-relative z-1 cursor-pointer">
  </div>
</div>
<!-- /custom file input field -->