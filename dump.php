<?php 
/* output product ID number _ language, and the PHP argument for the BaSH script to ingest and process */
// include ('./series/content_structured.php');
include ('./series/content_skinutrition.php');
foreach ($contents as $key => $data) {
  foreach ($data['name'] as $lang => $name) {
    echo $key . "_" . $lang . "|" . str_replace ('?prod=', '', $data['href'] . $key . "_" . $lang) . PHP_EOL;
  }
}
