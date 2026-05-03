(function () {
    var _current = null;
    var _cache = {};

    function playAudio(elementPlay) {
        var ayatId   = elementPlay.getAttribute('data-ayatid');
        var startTime = parseFloat(elementPlay.getAttribute('data-start'));
        var endTime   = parseFloat(elementPlay.getAttribute('data-end'));

        var audioObj;
        if (ayatId) {
            // multi-ayat mode: cache one Audio object per ayat number
            if (!_cache[ayatId]) {
                _cache[ayatId] = new Audio(
                    'https://www.everyayah.com/data/Alafasy_128kbps/' + ayatId + '.mp3'
                );
            }
            audioObj = _cache[ayatId];
        } else {
            // single-ayat mode (part-ayat-mysql.php): use the page-level `audio` global
            audioObj = window.audio;
        }

        if (_current && _current !== audioObj) {
            _current.pause();
        }

        function doPlay() {
            if (endTime < 1 && endTime < startTime) {
                endTime = audioObj.duration;
            }
            audioObj.currentTime = startTime;
            audioObj.play();
            _current = audioObj;
            setTimeout(function () { audioObj.pause(); }, (endTime - startTime) * 1000);
        }

        if (audioObj.readyState >= 1) {
            doPlay();
        } else {
            audioObj.addEventListener('loadedmetadata', doPlay, { once: true });
            audioObj.load();
        }
    }

    // Expose for any inline handlers that still call playAudio(el) directly
    window.playAudio = playAudio;

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.split_ayat').forEach(function (el) {
            el.addEventListener('click', function () { playAudio(el); });
        });
    });
}());
