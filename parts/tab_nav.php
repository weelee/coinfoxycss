<!-- tab nav: -->
<div class="d-inline-flex flex-wrap mx-n3 mx-md-n4">
  <?php foreach ($datab as $key => $tab): ?>
  <div class="px-2 px-sm-3 px-md-4">
    <!-- <?php echo isset ($tab['active']) ? "active" : "inactive" ?> -->
    <div class="cursor-pointer mb-3 mb-sm-0 pb-1 <?php if (isset ($tab['classname'])) { echo $tab['classname']; } ?> <?php if (isset ($tab['active']) && $tab['active']) { echo "text-secondary border-bottom border-secondary border-width-md"; } else if (isset ($tab['classname'])) { echo $tab['classname']; } else { echo  "text-muted font-weight-normal"; } ?>"><?php echo $tab['label']; ?></div>
  </div>
  <?php endforeach; ?>
</div>
<!-- /tab nav -->
