<!-- wizard steps: -->
<div class="d-flex flex-wrap align-items-start mx-auto w-step">
  <?php  foreach ($steps as $index => $step): ?>
  <div class="flex-basis-0 flex-grow-1 px-1 px-sm-3<?php if (!isset ($step['active']) || (isset ($step['active']) && $step['active'] !== true)) echo " opacity-033"; ?>">
    <div class="h-step rounded-pill bg-primary mb-2"></div>
    <div class="text-center size-xs text-primary">
      <span><?php echo $step['label']; ?></span>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<!-- /wizard steps -->
