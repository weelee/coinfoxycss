<!-- tab nav: -->
<div class="d-inline-flex mx-n3 mx-md-n4">
  <?php foreach ($datab as $key => $tab): ?>
  <div class="px-3 px-md-4">
    <!-- <?php echo isset ($tab['active']) ? "active" : "inactive" ?> -->
    <span class="cursor-pointer my-0 pb-1 <?php if (isset ($tab['classname'])) { echo $tab['classname']; } ?> <?php if (isset ($tab['active']) && $tab['active']) { echo "text-secondary border-bottom border-secondary border-width-md"; } else if (isset ($tab['classname'])) { echo $tab['classname']; } else { echo  "text-muted font-weight-normal"; } ?>"><?php echo $tab['label']; ?></span>
  </div>
  <?php endforeach; ?>
</div>
<!-- /tab nav -->
