<div class="p-2 p-sm-3 p-md-4 px-md-5 bg-white rounded mb-3">
  <div class="size-dec">
    <?php 
  $datab = [
    0 => [
      'label' => "Completed",
    ],
    1 => [
      'label' => "Pending",
      'active' => true,
    ],
    2 => [
      'label' => "Cancelled",
    ],
    3 => [
      'label' => "Advertisement",
    ],
  ];
include ('./parts/tab_nav.php');
    ?>
  </div>
</div>

<div class="p-2 p-sm-3 p-md-4 bg-white rounded mb-3">
  <div class="table-responsive border-0">
    <table class="w-100 border-0">
      <tbody>

        <tr>
          <td width="1%" class="p-2 p-sm-3">
            <img class="wh-icon-activity" src="<?php echo $base; ?>/img/icon_activity.svg">
          </td>
          <td class="p-2 p-sm-3">
            <div class="size-sm text-muted font-weight-medium">Le Anh Tai</div>
            <div class="size-xs text-muted">Maybank 5619821858112</div>
          </td>
          <td class="p-2 p-sm-3">
            <div class="size-sm text-primary">Bought Etherium</div>
            <div>
              <div class="d-inline-block wh-orb rounded-circle bg-success"></div> <div class="d-inline-block size-sm text-muted">Success</div>
            </div>
          </td>
          <td class="p-2 p-sm-3 text-right">
            <div class="text-primary size-sm">+0,00004591 ETH</div>
            <div class="text-muted size-sm">MYR 1,567.89</div>
          </td>
        </tr>

        <tr>
          <td width="1%" class="p-2 p-sm-3">
            <img class="wh-icon-activity" src="<?php echo $base; ?>/img/icon_activity.svg">
          </td>
          <td class="p-2 p-sm-3">
            <div class="size-sm text-muted font-weight-medium">Le Anh Tai</div>
            <div class="size-xs text-muted">Maybank 5619821858112</div>
          </td>
          <td class="p-2 p-sm-3">
            <div class="size-sm text-primary">Bought Etherium</div>
            <div>
              <div class="d-inline-block wh-orb rounded-circle bg-success"></div> <div class="d-inline-block size-sm text-muted">Success</div>
            </div>
          </td>
          <td class="p-2 p-sm-3 text-right">
            <div class="text-primary size-sm">+0,00004591 ETH</div>
            <div class="text-muted size-sm">MYR 1,567.89</div>
          </td>
        </tr>

        <tr>
          <td width="1%" class="p-2 p-sm-3">
            <img class="wh-icon-activity" src="<?php echo $base; ?>/img/icon_activity.svg">
          </td>
          <td class="p-2 p-sm-3">
            <div class="size-sm text-muted font-weight-medium">Le Anh Tai</div>
            <div class="size-xs text-muted">Maybank 5619821858112</div>
          </td>
          <td class="p-2 p-sm-3">
            <div class="size-sm text-primary">Bought Etherium</div>
            <div>
              <div class="d-inline-block wh-orb rounded-circle bg-danger"></div> <div class="d-inline-block size-sm text-muted">Error</div>
            </div>
          </td>
          <td class="p-2 p-sm-3 text-right">
            <div class="text-primary size-sm">+0,00004591 ETH</div>
            <div class="text-muted size-sm">MYR 1,567.89</div>
          </td>
        </tr>

        <tr>
          <td width="1%" class="p-2 p-sm-3">
            <img class="wh-icon-activity" src="<?php echo $base; ?>/img/icon_activity.svg">
          </td>
          <td class="p-2 p-sm-3">
            <div class="size-sm text-muted font-weight-medium">Le Anh Tai</div>
            <div class="size-xs text-muted">Maybank 5619821858112</div>
          </td>
          <td class="p-2 p-sm-3">
            <div class="size-sm text-primary">Bought Etherium</div>
            <div>
              <div class="d-inline-block wh-orb rounded-circle bg-warning"></div> <div class="d-inline-block size-sm text-muted">Pending</div>
            </div>
          </td>
          <td class="p-2 p-sm-3 text-right">
            <div class="text-primary size-sm">+0,00004591 ETH</div>
            <div class="text-muted size-sm">MYR 1,567.89</div>
          </td>
        </tr>

        <tr>
          <td width="1%" class="p-2 p-sm-3">
            <img class="wh-icon-activity" src="<?php echo $base; ?>/img/icon_activity.svg">
          </td>
          <td class="p-2 p-sm-3">
            <div class="size-sm text-muted font-weight-medium">Le Anh Tai</div>
            <div class="size-xs text-muted">Maybank 5619821858112</div>
          </td>
          <td class="p-2 p-sm-3">
            <div class="size-sm text-primary">Bought Etherium</div>
            <div>
              <div class="d-inline-block wh-orb rounded-circle bg-info"></div> <div class="d-inline-block size-sm text-muted">Cancelled</div>
            </div>
          </td>
          <td class="p-2 p-sm-3 text-right">
            <div class="text-primary size-sm">+0,00004591 ETH</div>
            <div class="text-muted size-sm">MYR 1,567.89</div>
          </td>
        </tr>

      </tbody>
    </table>
  </div>
</div>