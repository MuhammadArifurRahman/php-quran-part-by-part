<?php
require_once('config.php');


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
}

// Single MySQL call: fetch all sura IDs that have audio parts
$db_word = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
$split_suras = [];
if (!$db_word->connect_error) {
    $res = $db_word->query("SELECT DISTINCT sura_id FROM part_selection");
    while ($r = $res->fetch_assoc()) {
        $split_suras[$r['sura_id']] = true;
    }
    $db_word->close();
}

$ret = $db_sura->query("SELECT * from sura ");

?>
<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="dist/output.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="data:;base64,iVBORw0KGgo=">
    <style type="text/css">
        @font-face {
            font-family: "IndoPak";
            src: url("css/Naskh-Nastaleeq-IndoPak-QWBW.woff") format("woff");
        }

        .rtl {
            direction: rtl;
        }

        .arabic-bg {
            font-size: 6rem;
            font-family: "IndoPak";
            opacity: 0.06;
            position: absolute;
            right: -5px;
            top: 50%;
            transform: translateY(-50%);
            line-height: 1;
            pointer-events: none;
            user-select: none;
            white-space: nowrap;
        }

        .arabic-bg-active {
            opacity: 0.15;
            color: rgb(13, 148, 136);
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen">
    <div class="container mx-auto max-w-6xl px-4 py-10">

        <!-- Search Bar -->
        <div class="flex justify-center mb-10">
            <div class="relative w-full max-w-2xl">
                <div class="absolute inset-y-0 left-5 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" id="searchInput" placeholder="সুরা অনুসন্ধান করুন..."
                    class="w-full pl-14 pr-5 py-4 rounded-full bg-white shadow-lg text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-400 text-base">
            </div>
        </div>

        <!-- Surahs Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5" id="surahs-list">
            <?php while ($row = $ret->fetchArray(SQLITE3_ASSOC)) {
                $place = isset($row['place']) ? $row['place'] : '';
                $isMadani = ($place === 'মদীনা');
                $has_split = isset($split_suras[$row['id']]);
            ?>
                <a href="<?php echo "part-ayat-mysql.php?sura_id=" . $row['id'] . "&ayat_id=1"; ?>"
                    class="surah-card"
                    data-name="<?php echo htmlspecialchars(mb_strtolower($row['name'], 'UTF-8')); ?>"
                    data-meaning="<?php echo htmlspecialchars(mb_strtolower($row['meaning'], 'UTF-8')); ?>">
                    <div class="relative rounded-2xl p-5 shadow-sm hover:shadow-md transition-all duration-200 overflow-hidden cursor-pointer group border <?php echo $has_split ? 'bg-teal-50 border-teal-200' : 'bg-white border-gray-100'; ?>">

                        <!-- Arabic watermark background -->
                        <span class="arabic-bg <?php echo $has_split ? 'arabic-bg-active' : 'text-gray-900'; ?>"><?php echo $row['name_ar']; ?></span>

                        <!-- Number badge -->
                        <div class="relative z-10">
                            <span class="inline-flex items-center justify-center w-9 h-9 bg-gray-100 rounded-xl text-sm font-semibold text-gray-600"><?php echo $row['id']; ?></span>
                        </div>

                        <!-- Name & Meaning -->
                        <div class="relative z-10 mt-3 mb-4">
                            <h3 class="text-lg font-bold text-gray-900 group-hover:text-teal-700 transition-colors"><?php echo $row['name']; ?></h3>
                            <p class="text-sm text-teal-600 mt-0.5"><?php echo $row['meaning']; ?></p>
                        </div>

                        <!-- Footer: ayat count + place -->
                        <div class="relative z-10 flex items-center gap-2">
                            <span class="text-xs font-medium text-gray-500 border border-gray-200 rounded-full px-3 py-1"><?php echo $row['ayat_en']; ?> AYATS</span>
                            <?php if ($isMadani): ?>
                                <span class="text-xs font-semibold text-white bg-teal-500 rounded-full px-3 py-1"><?php echo $place; ?></span>
                            <?php elseif (!empty($place)): ?>
                                <span class="text-xs font-semibold text-teal-600 border border-teal-300 bg-teal-50 rounded-full px-3 py-1"><?php echo $place; ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            <?php } ?>
        </div>
    </div>

    <script>
        document.getElementById('searchInput').addEventListener('input', function() {
            var query = this.value.toLowerCase().trim();
            document.querySelectorAll('.surah-card').forEach(function(card) {
                var name = card.getAttribute('data-name') || '';
                var meaning = card.getAttribute('data-meaning') || '';
                card.style.display = (!query || name.includes(query) || meaning.includes(query)) ? '' : 'none';
            });
        });
    </script>
</body>

</html>