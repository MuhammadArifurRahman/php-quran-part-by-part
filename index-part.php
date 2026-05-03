<?php
require_once('config.php');



$debug = isset($_GET['debug_id']) ? $_GET['debug_id'] : 0;
if ($debug == 1) {
    define('DEBUG', true);
} else {
    define('DEBUG', false);
}

$sura_id = isset($_GET['sura_id']) ? $_GET['sura_id'] : 1;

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
if (!$db_word) {
    die('Could not connect: ' . $mysqli->error);
}

function ayata_data($sura_id, $ayat_id, $part_start_id, $part_end_id)
{
    $part_end_id = $part_end_id - 1;
    global $db_sura;
    $string = "";
    if ($part_start_id > $part_end_id)
        $part_end_id = 1000;

    $sql = "select *  from word_data WHERE word_number_in_ayah  BETWEEN " . $part_start_id . " AND " . $part_end_id . " and word_surah = " . $sura_id . " and word_ayah = " . $ayat_id . " ORDER BY word_number_in_ayah ";
    //echo $sql . "<br/>";
    $rs = $db_sura->query($sql);
    while ($row = $rs->fetchArray(SQLITE3_ASSOC)) {


        $string .= "<span  data-word_id='" . $row['word_id'] . "' class='ayat_split_part_single '>" . $row['word_arabic_indopak'] . "</span>";
    }

    return $string;
}

$ayats_part_wise = $db_word->query("SELECT DISTINCT ayat_id FROM part_selection WHERE sura_id = " . $sura_id . " ORDER BY ayat_id");
$pats_ayats = [];
while ($row = $ayats_part_wise->fetch_array(MYSQLI_ASSOC)) {
    $pats_ayats[] = (int)$row['ayat_id'];
}

class SuraDB extends SQLite3
{
    function __construct()
    {
        $this->open('db/quran_v8_upgrade_18-19.db');
    }
}
$db_sura = new SuraDB();
if (!$db_sura) {
    echo $db_sura->lastErrorMsg();
} else {
    // echo "Opened database successfully\n";
}

$audioFiles = [];
$audioBaseUrl = 'https://www.everyayah.com/data/Alafasy_128kbps/';

?>
<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="dist/output.css" rel="stylesheet">
    <link rel="icon" href="data:;base64,iVBORw0KGgo=">
    <script src="js/part-audio.js"></script>
    <style>
        .ayat_arabic {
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

        .split_ayat {
            cursor: pointer;
        }
    </style>

</head>

<body>
    <div class="container mx-auto max-w-4xl px-4 p-4">
        <div class="flex justify-center gap-4">
            <a href="index-sura.php" class="w-8 h-8 rounded-full bg-gray-500 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>

            </a>
            <button class="w-8 h-8 rounded-full bg-blue-500 focus:outline-none" id="playBtn"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.91 11.672a.375.375 0 010 .656l-5.603 3.113a.375.375 0 01-.557-.328V8.887c0-.286.307-.466.557-.327l5.603 3.112z"></path>
                </svg></button>
            <div id="audioPlayer" class="hidden">
                <audio id="myAudio" controls></audio>
            </div>
            <button id="stopButton" class="w-8 h-8 rounded-full bg-yellow-500 focus:outline-none"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="w-6 h-6">
                    <path strokeLinecap="round" strokeLinejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    <path strokeLinecap="round" strokeLinejoin="round" d="M9 9.563C9 9.252 9.252 9 9.563 9h4.874c.311 0 .563.252.563.563v4.874c0 .311-.252.563-.563.563H9.564A.562.562 0 019 14.437V9.564z" />
                </svg>
            </button>
        </div>
        <div class="heading py-4">
            <form id="myForm" method="GET" action="index-part.php" class="justify-between px-4 py-3 text-gray-700 border border-gray-200 rounded-lg sm:flex sm:px-5 bg-gray-50 dark:bg-gray-800 dark:border-gray-700">
                <label class="col-sm-2 col-form-label">Debug</label>
                <select name="debug_id" id="debug_id" class="form-control">

                    <option value="0" <?php if ($debug == 0) echo "selected='selected'"; ?>>0</option>
                    <option value="1" <?php if ($debug == 1) echo "selected='selected'"; ?>>1</option>

                </select>

                <label class="col-sm-2 col-form-label">Sura</label>
                <select name="sura_id" id="select_sura_id" class="form-control">

                    <?php for ($x = 1; $x <= 114; $x++) { ?>
                        <option <?php if ($x == $sura_id) echo "selected='selected'"; ?> value="<?php echo $x; ?>"><?php echo $x; ?></option>
                    <?php } ?>
                </select>

            </form>
        </div>
        <div class="sura">
            <ul id="audioList">
                <?php

                $in_clause = !empty($pats_ayats) ? implode(',', $pats_ayats) : '0';
                $ret = $db_sura->query("SELECT * FROM quran_verses WHERE sura_id=$sura_id AND verse_id IN ($in_clause) ORDER BY verse_id");
                $counter = 0;
                while ($row = $ret->fetchArray(SQLITE3_ASSOC)) {
                    $counter++;
                    $sura_id = $row['sura_id'];
                    $ayat_id = $row['verse_id'];
                    $ayat_no = str_pad($sura_id, 3, "0", STR_PAD_LEFT) . str_pad($ayat_id, 3, "0", STR_PAD_LEFT);
                    $audioFiles[] = $audioBaseUrl . $ayat_no . '.mp3';

                    // Fetch split parts — use $prow to avoid shadowing outer $row
                    $splite_ayat_parts = [];
                    $audio_buttons_time = [];
                    $increment = 0;
                    $ret_audio_time = $db_word->query("SELECT * FROM part_selection WHERE sura_id=" . $sura_id . " AND ayat_id=" . $ayat_id . " ORDER BY part_id");
                    while ($prow = $ret_audio_time->fetch_array(MYSQLI_ASSOC)) {
                        $part_start_id = $prow['part_start_id'];
                        $part_end_id   = $prow['part_end_id'] + 1;
                        $t_start = $db_sura->querySingle("SELECT w_time , word_data.word_number_in_ayah FROM word_timestamps INNER JOIN word_data ON word_timestamps.word_number_in_ayah = word_data.word_number_in_ayah and word_timestamps.surah_id = word_data.word_surah and word_timestamps.ayat_id = word_data.word_ayah WHERE word_id =" . $part_start_id, true);
                        $t_end   = $db_sura->querySingle("SELECT w_time ,word_data.word_number_in_ayah FROM word_timestamps INNER JOIN word_data ON word_timestamps.word_number_in_ayah = word_data.word_number_in_ayah and word_timestamps.surah_id = word_data.word_surah and word_timestamps.ayat_id = word_data.word_ayah WHERE word_id =" . $part_end_id, true);
                        $b_start = (!empty($prow['modify_start']) && $prow['modify_start'] > 0) ? $prow['modify_start'] : $t_start['w_time'];
                        $b_end   = (!empty($prow['modify_end'])   && $prow['modify_end']   > 0) ? $prow['modify_end']   : $t_end['w_time'];
                        $audio_buttons_time[$increment] = ['start' => $b_start, 'end' => $b_end];
                        $splite_ayat_parts[$increment]  = ayata_data($sura_id, $ayat_id, $t_start['word_number_in_ayah'], $t_end['word_number_in_ayah']);
                        $increment++;
                    }
                ?>
                    <li class="ayat_li <?php echo ($counter % 2 === 1) ? 'border-t border-b bg-gray-100' : 'border-t border-b bg-white'; ?>">

                        <?php if (!empty($splite_ayat_parts)): ?>
                            <div class="ayat_arabic">
                                <?php foreach ($splite_ayat_parts as $i => $part): $bt = $audio_buttons_time[$i]; ?>
                                    <div class="<?php echo ($i % 2 === 0) ? 'even' : 'odd'; ?>">
                                        <span class="split_ayat"
                                            data-ayatid="<?php echo $ayat_no; ?>"
                                            data-start="<?php echo $bt['start']; ?>"
                                            data-end="<?php echo $bt['end']; ?>">
                                            <?php echo $part; ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </li>
                <?php } ?>
            </ul>
        </div>

    </div>

    <script>
        var currentAudio = null;

        // Click arabic text to play the full ayat audio
        document.querySelectorAll('span.ayat_arabic').forEach(function(el) {
            el.addEventListener('click', function() {
                if (currentAudio) {
                    currentAudio.pause();
                    currentAudio.currentTime = 0;
                }
                var audio = new Audio('https://www.everyayah.com/data/Alafasy_128kbps/' + this.getAttribute('data-id') + '.mp3');
                audio.play();
                currentAudio = audio;
            });
        });

        const dropdown = document.getElementById('select_sura_id');
        const debug_id = document.getElementById('debug_id');
        const form = document.getElementById('myForm');
        dropdown.addEventListener('change', function() {
            form.submit();
        });
        debug_id.addEventListener('change', function() {
            form.submit();
        });
    </script>

    <script>
        <?php
        $jsonArray = json_encode($audioFiles);
        ?>
        const audioFiles = JSON.parse('<?php echo $jsonArray; ?>');

        const audioElement = document.getElementById("myAudio");
        const playButton = document.getElementById("playBtn");

        const audioList = document.getElementById("audioList");
        const audioItems = audioList.getElementsByTagName("li");

        let currentAudioIndex = 0;
        let playbackPosition = 0;


        function playSequentialAudio() {
            audioElement.src = audioFiles[currentAudioIndex];
            audioElement.currentTime = playbackPosition;
            audioElement.play();
            highlightAudioItem(currentAudioIndex);
            audioPlayer.style.display = "none";
        }

        function pauseAudio() {
            audioElement.pause();
            playbackPosition = audioElement.currentTime; // Store the playback position
        }

        function highlightAudioItem(index) {
            for (let i = 0; i < audioItems.length; i++) {
                if (i === index) {
                    audioItems[i].classList.add("highlight");
                } else {
                    audioItems[i].classList.remove("highlight");
                }
            }
        }

        function playNextAudio() {
            currentAudioIndex++;
            if (currentAudioIndex < audioFiles.length) {
                playSequentialAudio();

            } else {
                // All audio files have been played
                currentAudioIndex = 0;
                audioPlayer.style.display = "none";
                playButton.textContent = "Play"; // Update button text
                highlightAudioItem(-1); // Remove highlight from all audio items

            }
        }
        audioElement.addEventListener("canplaythrough", function() {
            if (!audioElement.paused) {
                audioElement.play();
            }
        });

        audioElement.addEventListener("ended", playNextAudio);
        playButton.addEventListener("click", function() {
            if (audioElement.paused) {
                playSequentialAudio();
                playButton.textContent = "Pause";
            } else {
                pauseAudio();
                playButton.textContent = "Play";
            }
        });
        const stopButton = document.getElementById("stopButton");

        stopButton.addEventListener("click", stopAudio);

        function stopAudio() {
            audioElement.pause();
            audioElement.currentTime = 0;
            playbackPosition = 0;
            playButton.textContent = "Play";
            highlightAudioItem(-1); // Remove highlight from all audio items
        }
    </script>
</body>

</html>