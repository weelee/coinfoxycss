<!--------- calculator: --------->
<div class="position-relative mb-5 mb-sm-7">
  <div class="container">
    <div class="d-sm-flex mx-n3 align-items-center">

      <div class="px-3 flex-basis-sm-050 text-center text-sm-left mb-5 mb-sm-0">
        <div class="mb-4 mb-sm-5">
          <h2 class="text-secondary">CoinFoxy Currency Calculator</h2>
          <p class="text-muted">CoinFoxy provides the best and secure platform to convert your crypto.</p>
        </div>

        <p><button class="btn btn-lg px-4 btn-theme rounded-pill">Trade Now</button></p>
      </div>

      <div class="px-3 flex-grow-1 mb-5 mb-sm-0">
        <div class="d-flex align-items-center ml-md-5 mx-n3">
          <div class="px-3 flex-grow-1">

            <div class="mb-5">
              <div><span class="text-muted">You have</span></div>
              <div class="d-flex align-items-end mx-n3">
                <div class="px-3 flex-grow-1">
                  <input class="input-border-bottom py-2 w-100 size-h6" value="10000">
                </div>
                <div class="px-3 flex-shrink-0 flex-basis-025">
                  <?php 
$cdata = [
  'label' => "MYR",
  'options' => [ "MYR", "USD", "SGD", "JPY", "AUD", "GBP", "HKD", ],
  'classname_label' => "size-h6",
];
include ('./parts/dropdown_underline.php');
                  ?>
              </div>
              </div>
            </div>

            <div class="mb-5">
              <div><span class="text-muted">You get</span></div>
              <div class="d-flex align-items-end mx-n3">
                <div class="px-3 flex-grow-1">
                  <input class="input-border-bottom py-2 w-100 size-h6" value="0.36">
                </div>
                <div class="px-3 flex-shrink-0 flex-basis-025">
                  <?php 
$cdata = [
  'label' => "BTC",
  'options' => [ "BTC", "ETH", "USDT", "BCH", "LTC", "XRP", "BNB", ],
  'classname_label' => "size-h6",
];
include ('./parts/dropdown_underline.php');
                  ?>
                </div>
              </div>
            </div>

          </div>

          <div class="px-3 flex-shrink-0">
            <button class="btn btn-outline-primary btn-lg px-1 fill-primary fill-hover-white">
              <svg class="d-block wh-icon-btn" id="exchange" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 36 36">
                <defs>
                  <clipPath id="clip-path">
                    <rect x="1.5" y="1.5" width="33" height="33" style="fill:none" />
                  </clipPath>
                </defs>
                <g style="clip-path:url(#clip-path)">
                  <g id="arrows">
                    <path d="M22.59,4.23A3.44,3.44,0,0,1,26,7.67v22.5l-4.5-4.53-1.62,1.62,6.5,6.5a1.14,1.14,0,0,0,1.61,0h0l6.5-6.5-1.62-1.62-4.54,4.53V7.67a5.76,5.76,0,0,0-5.75-5.74H18v2.3Z" />
                    <path d="M13.41,31.8A3.45,3.45,0,0,1,10,28.35V5.85l4.54,4.54,1.62-1.62-6.5-6.5a1.14,1.14,0,0,0-1.61,0L8,2.27,1.5,8.77l1.62,1.62L7.66,5.85v22.5a5.76,5.76,0,0,0,5.75,5.74H18V31.8Z" />
                  </g>
                </g>
              </svg>
            </button>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
<!--------- /calculator --------->
