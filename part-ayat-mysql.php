<?php
require_once('config.php');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// print_r($_POST);
define('DEBUG', false);
class Database
{
  private $user;
  private $host;
  private $pass;
  private $db;

  public function __construct()
  {
    $this->host = DB_HOST;
    $this->user = DB_USER;
    $this->pass = DB_PASSWORD;
    $this->db = DB_NAME;
  }
  public function connect()
  {
    $link = new mysqli($this->host, $this->user, $this->pass, $this->db);
    return $link;
  }
}
$dbconfig = new Database();

$db_word = $dbconfig->connect();


if (isset($_POST['action']) && $_POST['action'] == 'submit') {
  echo "Data received: " . json_encode($_POST);
  die();
}

if (!$db_word) {
  die('Could not connect: ' . $mysqli->error);
}
if (isset($_POST['correction'])) {
  //print_r($_GET);
  $sura_id = isset($_GET['sura_id']) ? $_GET['sura_id'] : 1;
  $ayat_id = isset($_GET['ayat_id']) ? $_GET['ayat_id'] : 1;

  $sql = "INSERT INTO `sura_correction` ( `sura_id`, `ayat_id`) VALUES (" . $sura_id . ", " . $ayat_id . ")";

  $retval = $db_word->query($sql);
  if (!$retval) {
    die('Could not insert data: ' . $db_word->error);
  }
  //sura_correction
}
if (isset($_POST['split_delete'])) {
  $sura_id = isset($_GET['sura_id']) ? $_GET['sura_id'] : 1;
  $ayat_id = isset($_GET['ayat_id']) ? $_GET['ayat_id'] : 1;
  //$sql = "INSERT INTO `split_delete` ( `sura_id`, `ayat_id`) VALUES (" . $sura_id . ", " . $ayat_id . ")";

  $sql = "delete from `part_selection` where sura_id=" . $sura_id . " and ayat_id=" . $ayat_id;

  $retval = $db_word->query($sql);
  if (!$retval) {
    die('Could not delete data: ' . $db_word->error);
  }
}
//savesplit
if (isset($_POST['savesplit'])) {
  $sura_id = isset($_GET['sura_id']) ? $_GET['sura_id'] : 1;
  $ayat_id = isset($_GET['ayat_id']) ? $_GET['ayat_id'] : 1;

  $word_id_start = isset($_POST['sura_id']) ? $_POST['word_id_start'] : 1;
  $word_id_start = isset($_POST['sura_id']) ? $_POST['word_id_start'] : 1;
  print_r($_POST);
}
//
/*
$sql = 'SELECT * FROM part_selection';

$retval = $db_word->query( $sql );

if(! $retval ) {
   die('Could not get data: ' . $db_word->error);
}
*/



class SuraDB extends SQLite3
{
  function __construct()
  {
    $this->open('db/quran_v8_upgrade_18-19.db');
  }
}
/*
class WordByWord extends SQLite3
{
  function __construct()
  {
    $this->open('db/wordbyword-pro-8.db');
  }
}

$db_word = new WordByWord();
if (!$db_word) {
  echo $db_word->lastErrorMsg();
} else {
  // echo "Opened database successfully\n";
}
*/

$db_sura = new SuraDB();
if (!$db_sura) {
  echo $db_sura->lastErrorMsg();
} else {
  // echo "Opened database successfully\n";
}

function ayat_data_all()
{


  $sura_id = isset($_GET['sura_id']) ? $_GET['sura_id'] : 1;
  $ayat_id = isset($_GET['ayat_id']) ? $_GET['ayat_id'] : 1;
  global $db_sura;
  $string = "";
  $rs = $db_sura->query("select *  from word_data WHERE word_surah=" .  $sura_id . " and word_ayah=" . $ayat_id . " ORDER BY word_number_in_ayah ASC");

  $last_id = 0;
  while ($row = $rs->fetchArray(SQLITE3_ASSOC)) {
    // echo"<pre>"; print_r(  $row ); echo"</pre>";

    $word_number_in_ayah = $row['word_surah'] . "-" . $row['word_ayah'] . "-" . $row['word_number_in_ayah'];


    // echo  $last_id . "-- "  . $row['word_number_in_ayah'] . "<br/>";
    //echo $row['word_number_in_ayah'] . "<br/>";;
    $no_id = (DEBUG == true) ? '<span class="ayat_sub">' . $row['word_number_in_ayah'] . '</span>' : '';

    $error_class_id = "";
    if (($row['word_number_in_ayah'] - 1) != $last_id)   $error_class_id = "error_class_id";
    $string .= "<span id=" . $word_number_in_ayah . " data-word_id='" . $row['word_id'] . "' class='ayat_split_part single-word " . $error_class_id . "'>" . $no_id . $row['word_arabic_indopak'] . "</span>";
    $last_id = $row['word_number_in_ayah'];
  }

  return $string;
}



function ayata_data($sura_id, $ayat_id, $part_start_id, $part_end_id)
{
  $part_end_id = $part_end_id - 1;
  global $db_sura;
  $string = "";
  if ($part_start_id > $part_end_id)
    $part_end_id = 100;
  $sql = "select *  from word_data WHERE word_number_in_ayah  BETWEEN " . $part_start_id . " AND " . $part_end_id . " and word_surah = " . $sura_id . " and word_ayah = " . $ayat_id . " ORDER BY word_number_in_ayah ";
  //echo $sql . "<br/>";
  $rs = $db_sura->query($sql);
  while ($row = $rs->fetchArray(SQLITE3_ASSOC)) {


    $string .= "<span  data-word_id='" . $row['word_id'] . "' class='ayat_split_part_single '>" . $row['word_arabic_indopak'] . "</span>";
  }

  return $string;
}
$sura_id = isset($_GET['sura_id']) ? $_GET['sura_id'] : 1;
$ayat_id = isset($_GET['ayat_id']) ? $_GET['ayat_id'] : 1;



$table_name = str_pad($sura_id, 3, "0", STR_PAD_LEFT);


$ret_audio_time = $db_word->query("select *  from part_selection where sura_id = " . $sura_id . " and ayat_id =" . $ayat_id . " ORDER BY   part_id");

$audio_buttons_time = array();
$increment = 0;

$splite_ayat_parts = array();
while ($row = $ret_audio_time->fetch_array(MYSQLI_ASSOC)) {

  $part_start_id = $row['part_start_id'];
  $part_end_id = $row['part_end_id'] + 1;

  //now we load the data
  //SELECT * FROM word_timestamps INNER JOIN word_data ON word_timestamps.word_number_in_ayah = word_data.word_number_in_ayah and word_timestamps.surah_id = word_data.word_surah and word_timestamps.ayat_id = word_data.word_ayah WHERE word_id = 25833
  $ret_audio_start_time = $db_sura->querySingle("SELECT w_time , word_data.word_number_in_ayah FROM word_timestamps INNER JOIN word_data ON word_timestamps.word_number_in_ayah = word_data.word_number_in_ayah and word_timestamps.surah_id = word_data.word_surah and word_timestamps.ayat_id = word_data.word_ayah WHERE word_id =" . $part_start_id, true);
  $ret_audio_end_time = $db_sura->querySingle("SELECT w_time ,word_data.word_number_in_ayah FROM word_timestamps INNER JOIN word_data ON word_timestamps.word_number_in_ayah = word_data.word_number_in_ayah and word_timestamps.surah_id = word_data.word_surah and word_timestamps.ayat_id = word_data.word_ayah WHERE word_id =" . $part_end_id, true);


  //,word_data.word_number_in_ayah
  $audio_buttons_time[$increment]['start'] = $ret_audio_start_time['w_time'];
  $audio_buttons_time[$increment]['end'] = $ret_audio_end_time['w_time'];
  $audio_buttons_time[$increment]['part_start_id'] = $part_start_id;
  $audio_buttons_time[$increment]['part_end_id'] = $part_end_id;

  $audio_buttons_time[$increment]['modify_start'] = $row['modify_start'];
  $audio_buttons_time[$increment]['modify_end'] = $row['modify_end'];

  $word_number_in_ayah_start = $ret_audio_start_time['word_number_in_ayah'];
  $word_number_in_ayah_end = $ret_audio_end_time['word_number_in_ayah'];
  //now get the word time from table word_timestamps


  //echo $part_start_id . " start <br/> ";
  //echo $part_end_id . "  end <br/> ";
  //die();
  $splite_ayat_parts[$increment] = ayata_data($sura_id, $ayat_id, $word_number_in_ayah_start, $word_number_in_ayah_end);

  $increment++;
}


$selectedAyat = "";
$maxLetterSerial = 0;
$suraList = [];
$ayatCountList = [];
$error = false;
$errorMsg = "";
$successMsg = "";



$ret_ayat_split = $db_word->query("SELECT sura_id,  ayat_id  from part_selection where sura_id = " . $sura_id . " group by sura_id , ayat_id order by part_id  ASC ");

while ($row = $ret_ayat_split->fetch_array(MYSQLI_ASSOC)) {

  // $suraList[]  = $row['id'];
  $selected_ayats[]  = $row['ayat_id'];
}



$ret = $db_sura->query("select id, ayat_en  from sura;");
while ($row = $ret->fetchArray(SQLITE3_ASSOC)) {
  $suraList[]  = $row['id'];
  $ayatCountList[]  = $row['ayat_en'];
}


$sura_ayat_no =  $ayatCountList[$sura_id - 1];
// print_r(implode(",", $suraList));
// print_r($ayatCountList);
// die();

$next_link = "";
$next_ayat_no = $ayat_id + 1;

if ($next_ayat_no <= $sura_ayat_no) {
  $next_link = "part-ayat-mysql.php?sura_id=" . ($sura_id) . "&ayat_id=" . ($next_ayat_no);
} else {
  $next_link = "";
}

$previous_link = "part-ayat-mysql.php?sura_id=" . ($sura_id) . "&ayat_id=" . ($ayat_id - 1);



if (isset($sura_id) && isset($ayat_id)) {
  $ret = $db_sura->query("SELECT arabic_indopak from quran_verses where sura_id=$sura_id and verse_id = $ayat_id;");
  while ($row = $ret->fetchArray(SQLITE3_ASSOC)) {
    $selectedAyat = $row['arabic_indopak'];
  }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Quran Memorization :: <?php echo $sura_id . ":" . $ayat_id; ?></title>

  <link href="dist/output.css" rel="stylesheet">
  <script src="js/part-audio.js"></script>
  <script src="https://cdn.tailwindcss.com"></script>
  <style type="text/css">
    @font-face {
      font-family: "IndoPak";
      src: url("css/Naskh-Nastaleeq-IndoPak-QWBW.woff") format("woff");
    }

    .rtl {
      direction: rtl;
    }

    .green {
      background-color: #86cc89;
    }

    .red {
      background-color: red;
    }

    .yellow {
      background-color: yellow;
    }

    .huge_wrong {
      background-image: linear-gradient(to right, #ff8a00, #da1b60);
      position: relative;
    }

    .wrong {
      background-color: red;
    }

    .arabic_font {
      text-align: right;
      font-size: 40px;
    }

    #displayAyat {
      cursor: pointer;
    }

    #displayAyat:hover {
      color: #04AA6D;
    }

    .ayat_arabic,
    #displayAyat {
      padding: 5px;
      direction: rtl;
      overflow: hidden;
      text-align: right;
      font-family: "noorehuda";
      line-height: 1.8em;
      font-size: 2.4em;
    }

    .even .ayat_split_part_single {
      background-color: #e5fbe6;
      margin-bottom: 5px;
    }

    .odd .ayat_split_part_single {
      background-color: #ff8a001a;
      margin-bottom: 5px;
    }

    .ayat_split_part,
    .ayat_split_part_single {
      float: right;
      padding: 3px;
    }

    .ayat_split_part_single {
      display: inline-block;
    }

    .ayat_continuous .ayat_split_part_single {
      float: none;
      display: inline;

    }

    .ayat_continuous .even,
    .ayat_continuous .odd {
      display: inline;
    }

    .single-word,
    .ayat_split_part_single {
      cursor: pointer;
    }

    .single-word:hover {
      color: #b1901f;
    }

    .hide {
      display: none;
    }

    #savesplit {
      background-color: #18bc9c;
      padding: 10px 20px;
      margin-bottom: 10px;
      font-size: 16px;
      color: #FFF;
      border: 0px;
      border-radius: 10px;
      cursor: pointer;
    }

    #savesplit:hover {
      background-color: #18bc9c57;
    }

    <?php if (DEBUG == true) { ?>.ayat_split_part {
      position: relative;
    }

    .single-word,
    .ayat_split_part_single {
      cursor: pointer;
      border: 1px solid;
    }

    .ayat_sub {
      position: absolute;
      top: -50px;
      left: 0px;
      font-size: 14px;
    }

    .error_class_id {
      color: red;
      background: #ff8a00;
    }

    <?php } ?>
  </style>
</head>

<body id="page-top" class="bg-gray-50 min-h-screen">

  <script>
    0
  </script>

  <!-- Top Navigation -->
  <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
      <a href="index.php" class="flex items-center gap-2 text-gray-800 font-bold text-base hover:text-teal-600 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Quran Memorization
      </a>
      <span class="text-sm font-semibold text-gray-500"><?php echo $sura_id . " : " . $ayat_id; ?></span>
    </div>
  </nav>

  <!-- Control Panel -->
  <div class="max-w-6xl mx-auto px-4 mt-6">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
      <form action="part-ayat-mysql.php" method="GET">
        <div class="flex flex-wrap items-end gap-4">

          <!-- Surah Selector -->
          <div class="flex flex-col gap-1">
            <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">সুরা (Surah)</label>
            <div class="relative">
              <select name="sura_id" id="select_sura_id"
                class="appearance-none bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 pr-8 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-teal-400 min-w-[160px]">
                <?php for ($x = 1; $x <= 114; $x++) { ?>
                  <option <?php if ($x == $sura_id) echo "selected='selected'"; ?> value="<?php echo $x; ?>"><?php echo $x; ?></option>
                <?php } ?>
              </select>
              <div class="absolute inset-y-0 right-2 flex items-center pointer-events-none">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </div>
            </div>
          </div>

          <!-- Ayat Selector (all ayats) -->
          <div class="flex flex-col gap-1">
            <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">আয়াত (Ayat)</label>
            <div class="relative">
              <select name="ayat_id" id="select_ayat_id"
                class="appearance-none bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 pr-8 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-teal-400 min-w-[120px]">
                <?php for ($x = 1; $x <= $ayatCountList[$sura_id - 1]; $x++) { ?>
                  <option <?php if ($x == $ayat_id) echo "selected='selected'"; ?> value="<?php echo $x; ?>"><?php echo $x; ?></option>
                <?php } ?>
              </select>
              <div class="absolute inset-y-0 right-2 flex items-center pointer-events-none">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </div>
            </div>
          </div>

          <!-- Ayat Selector (split ayats only) -->
          <div class="flex flex-col gap-1">
            <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">স্প্লিট আয়াত</label>
            <div class="relative">
              <select name="ayat_id" id="select_ayat_id"
                class="appearance-none bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 pr-8 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-teal-400 min-w-[120px]">
                <?php foreach (isset($selected_ayats) ? $selected_ayats : [] as $ayat) { ?>
                  <option <?php if ($ayat == $ayat_id) echo "selected='selected'"; ?> value="<?php echo $ayat; ?>"><?php echo $ayat; ?></option>
                <?php } ?>
              </select>
              <div class="absolute inset-y-0 right-2 flex items-center pointer-events-none">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </div>
            </div>
          </div>

          <!-- Word Search -->
          <div class="flex flex-col gap-1 flex-1 min-w-[180px]">
            <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">সার্চ (Search)</label>
            <input type="text" id="inputWord" placeholder="শব্দ খুঁজুন..."
              class="bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-teal-400">
          </div>

          <!-- Submit -->
          <div class="flex items-end gap-2">
            <button type="submit"
              class="bg-gray-900 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-gray-700 transition-colors">
              যাও
            </button>
          </div>

        </div>
      </form>
    </div>
  </div>

  <!-- Main Content -->
  <div class="max-w-6xl mx-auto px-4 mt-6 pb-12">

    <!-- Notifications -->
    <?php if ($error): ?>
      <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-4 text-red-700 text-center font-medium">
        <?php echo $errorMsg; ?>
      </div>
    <?php endif; ?>

    <?php if ($successMsg != ""): ?>
      <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-4 text-green-700 text-center font-medium">
        <?php echo $successMsg; ?>
      </div>
    <?php endif; ?>

    <!-- Full Ayat Display (click to play full audio) -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6">
      <div class="flex items-center gap-2 mb-2">
        <svg class="w-4 h-4 text-teal-500" fill="currentColor" viewBox="0 0 20 20">
          <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z" />
        </svg>
        <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Full Ayat &mdash; Click to Play</span>
      </div>
      <h2 id="displayAyat"></h2>
    </div>

    <!-- Navigation (top) -->
    <div class="flex items-center justify-between mb-5">
      <a href="<?php echo $previous_link; ?>"
        class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition-colors shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Previous
      </a>
      <?php if ($next_link != ""): ?>
        <a href="<?php echo $next_link; ?>"
          class="flex items-center gap-2 px-4 py-2 bg-teal-500 text-white rounded-xl text-sm font-semibold hover:bg-teal-600 transition-colors shadow-sm">
          Next
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </a>
      <?php endif; ?>
    </div>

    <div class="form-group col ayat_arabic">


      <?php
      $i = 0;
      $button_no = 1;
      if (count($splite_ayat_parts) > 0) {
        foreach ($splite_ayat_parts as $part) {
          $class = ($i % 2 == 0) ? 'even' : 'odd';
          $b_time_new = $audio_buttons_time[$i];
          if (!empty($b_time_new['modify_start']) && ($b_time_new['modify_start'] > 0))
            $b_time_new['start'] = $b_time_new['modify_start'];

          if (!empty($b_time_new['modify_end']) && ($b_time_new['modify_end'] > 0))
            $b_time_new['end'] = $b_time_new['modify_end'];
          //_r($b_time_new);
      ?>

          <div class="<?php echo $class; ?>"><span class="split_ayat" id='playayat<?php echo $i + 1; ?>' data-part_start="<?php echo $b_time_new['part_start_id']; ?>" data-part_end="<?php echo $b_time_new['part_end_id']; ?>" data-start="<?php echo $b_time_new['start']; ?>" data-end="<?php echo $b_time_new['end']; ?>"><?php echo $part; ?></span>
          </div>
        <?php
          $i++;
          $button_no++;
        }
      } else { //else
        ?>
        <div>
          <div class="ayat_block">
            <?php
            $data = ayat_data_all();
            echo   $data;
            ?>
          </div>
        </div>
      <?php

      }

      ?>
    </div>


    <script>
      <?php
      $sura_id = isset($_GET['sura_id']) ? $_GET['sura_id'] : 1;
      $ayat_id = isset($_GET['ayat_id']) ? $_GET['ayat_id'] : 1;

      $ayat_no = str_pad($sura_id, 3, "0", STR_PAD_LEFT)  . str_pad($ayat_id, 3, "0", STR_PAD_LEFT);
      ?>
      var audio = new Audio("https://www.everyayah.com/data/Alafasy_128kbps/<?php echo $ayat_no; ?>.mp3");
      // var audio = document.getElementById('audio');




      var elementPlayFull = document.getElementById('displayAyat');
      elementPlayFull.addEventListener("click", function() {
        audio.currentTime = 0;
        audio.play();
      });



      // playAudio and .split_ayat click handlers are provided by js/part-audio.js
    </script>

    <!-- Bottom Navigation + Actions -->
    <div class="flex flex-wrap items-center justify-between gap-3 mt-6">

      <div class="flex items-center gap-3">
        <a href="<?php echo $previous_link; ?>"
          class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition-colors shadow-sm">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
          </svg>
          Previous
        </a>
        <?php if ($next_link != ""): ?>
          <a href="<?php echo $next_link; ?>"
            class="flex items-center gap-2 px-4 py-2 bg-teal-500 text-white rounded-xl text-sm font-semibold hover:bg-teal-600 transition-colors shadow-sm">
            Next
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </a>
        <?php endif; ?>
      </div>

      <div class="flex items-center gap-3 flex-wrap">
        <?php
        $protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
        $CurPageURL = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        ?>
        <button id="savesplit" class="hide">Save Split</button>
        <form action="<?php echo $CurPageURL; ?>" method="POST" class="flex gap-2">
          <input type="hidden" id="word_id_start" name="word_id_start" value="">
          <input type="hidden" id="word_id_end" name="word_id_end" value="">
          <button type="submit" name="split_delete"
            class="px-4 py-2 bg-red-500 text-white rounded-xl text-sm font-semibold hover:bg-red-600 transition-colors">
            Delete Split
          </button>
          <button type="submit" name="correction"
            class="px-4 py-2 bg-yellow-400 text-white rounded-xl text-sm font-semibold hover:bg-yellow-500 transition-colors">
            Correction
          </button>
        </form>
      </div>

    </div>

    <div class="mainPlayButton"></div>
  </div>

  <!-- Bootstrap core JavaScript -->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>



  <script>
    var suraList = [<?php echo implode(",", $suraList); ?>];
    var ayatCountList = [<?php echo implode(",", $ayatCountList); ?>];
    var selectedAyat = "<?php print($selectedAyat); ?>";

    var ayat_split_list = [];

    function checkValidity() {

      var myAyat = selectedAyat.trim();
      var myWord = $("#inputWord").val().trim();
      var myLetter = $("#inputLetter").val().trim();
      if (myWord == null || myWord == "") {
        return;
      }
      var myDuplicateWordPosition = $("#inputDuplicateWordPosition").val();
      var sourceWord = myWord;
      var counter = 0;
      var lastPos = 0;
      var breakCounter = 8;

      var dummy = myAyat.split(myWord).join("#**#").split("#"); // now ** means our word
      var dummyWord = myWord.split(myLetter).join("#%%#").split("#"); // now %% represents our letter
      for (var i = 0; i < dummy.length; i++) {
        if (dummy[i] == "**") {
          counter++;
          var dummy2 = [...dummyWord];
          if (counter == parseInt(myDuplicateWordPosition)) {
            console.log("HIT");
            for (var j = 0; j < dummy2.length; j++) {
              if (dummy2[j] == "%%") {
                dummy2.splice(j, 1, "<span class='red'>" + myLetter + "</span>");
              }
            }
          } else {
            for (var j = 0; j < dummy2.length; j++) {
              if (dummy2[j] == "%%") {
                dummy2.splice(j, 1, "<span class='yellow'>" + myLetter + "</span>");
              }
            }
          }
          dummy2.unshift("<span class='green'>");
          dummy2.push("</span>");
          dummy.splice(i, 1, dummy2.join(""));
        }
      }
      myAyat = dummy.join("");
      $("#displayAyat")[0].innerHTML = myAyat;
    }
    $("#displayAyat")[0].innerHTML = selectedAyat;
    $("#inputLetter").on("change paste keyup focus", checkValidity);
    $("#inputWord").on("change paste keyup focus", checkValidity);
    $("#inputDuplicateWordPosition").on("change paste keyup focus", checkValidity);

    $("#select_sura_id").change(function() {
      for (var i = 0; i < (suraList.length); i++) {
        if (suraList[i] == $("#select_sura_id").val()) {
          $("#select_ayat_id").empty();
          for (var j = 0; j < ayatCountList[i]; j++) {
            $("#select_ayat_id").append("<option>" + (j + 1) + "</option>");
          }
          break;
        }
      }
    });

    $(document).ready(function() {
      // Initialize variables
      var start_word_id = 0;
      var end_word_id = 0;

      var colors = ['#E4F1FF', '#E4E4D0', '#FFCF9D', '#F5FCCD', '#78D6C6']; // Define your colors

      $(".ayat_split_part").click(function() {
        var word_id = $(this).data('word_id');

        if (start_word_id > 0) {
          end_word_id = word_id;
          console.log("end word id " + end_word_id);
          $('.highlighted').removeClass('highlighted');
          var randomColor = colors[ayat_split_list.length % colors.length]; // Get a color based on the number of highlighted blocks
          $(this).css("background-color", randomColor);
          $(this).addClass("highlighted");

          // Change background color for words between start_word_id and end_word_id
          var currentColor = colors[ayat_split_list.length % colors.length];
          $(".ayat_split_part").each(function() {
            var currentWordId = $(this).data('word_id');
            if (currentWordId >= start_word_id && currentWordId <= end_word_id) {
              $(this).css("background-color", currentColor);
              $(this).addClass("highlighted");
            }
          });

          ayat_split_list.push([start_word_id, end_word_id]);

          // Reset the start and end selection
          start_word_id = 0;
          end_word_id = 0;
          console.log(ayat_split_list);
        } else {
          start_word_id = word_id;
          console.log("start word id " + start_word_id);
          $(this).addClass("highlighted");
        }

        $("#word_id_start").val(start_word_id);
        $("#word_id_end").val(end_word_id);

        if (ayat_split_list.length > 0) {
          $("#savesplit").removeClass('hide');
        }
      });

    });

    //ajax-save-split.php

    $(document).on('click', '#savesplit', function(e) {
      e.preventDefault();

      var start_word_id = $("#word_id_start").val(); // this will set hidden field value
      var end_word_id = $("#word_id_end").val(); // this will set hidden field value
      var sura_id = $("#select_sura_id option:selected").val();
      var ayat_id = $("#select_ayat_id option:selected").val();

      $.ajax({
        type: "POST",
        url: "ajax-save-split.php",
        data: {
          action: "save",
          ayat_parts: ayat_split_list,
          sura_id: sura_id,
          ayat_id: ayat_id
        },
        success: function(result) {
          // console.log(result);

          // Wrap the result in a span element
          var $resultSpan = $("<span>").append(result);

          // Style the span element
          $resultSpan.css({
            'padding': '10px', // Set padding
            'background-color': '#04AA6D', // Set background color
            'font-size': '16px', // Set font size
            'border': '1px solid rgba(36, 241, 6, 0.46)', // Add border

            'color': '#FFF', // Set text color
            'transition': 'all 3s',

            'cursor': 'pointer', // Set cursor
            'display': 'block', // Set display to block
            'width': '300px', // Set width to 300px
            'text-align': 'center', // Set text-align to center
            'margin': '0 auto', // Set margin to center horizontally
            'margin-bottom': '10px' // Set margin-bottom to 10px
          });

          // Prepend the styled span to the .navigation element (adds it at the beginning)
          $(".navigation").prepend($resultSpan);
          // $( result ).insertAfter( ".split_correction" );
          // Trigger a reflow to apply the initial styles before adding a class
          $resultSpan[0].offsetHeight;

          // Add a class to start the animation
          $resultSpan.addClass('animate');

          // Remove the animated class after 3 seconds to stop the animation
          setTimeout(function() {
            $resultSpan.removeClass('animate');
          }, 3000);



          $(".savesplite").removeClass("hide");
        }
      });
    });
  </script>

</body>

</html>