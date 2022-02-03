/**
 * Audio Play All
 */
var player = document.getElementById('audio-player');
var audios = [];
function playNote() {
    if (player) {
        const count = audios.length;
        const $elmAudioTitle = $('.audio-title');
        const nextIndex = Math.floor(Math.random() * count);
        if (nextIndex >= count || nextIndex < 0) {
            stop();
            return;
        }
        player.src = audios[nextIndex].file_path;
        player.play(); // when this ends, the 'ended' event will be fired and 'playNote' will be called
        if ($elmAudioTitle.length) $elmAudioTitle.text(audios[nextIndex].title);
    }
}
function stop () {
    if (player) {
        player.removeEventListener('ended', playNote); // the last note has been played, remove the event listener
    }
}
function playAudioRandom (paths) {
    if (typeof paths === 'object' && paths.length) {
        audios = paths;
        if (player) {
            player.addEventListener('ended', playNote); // whenever the sound ends, call 'playNote'
            playNote();
        }
    }
}
$(function() {
    playAudioRandom(audioPaths);
    $('#btn-play-preview, #btn-play-next').on("click", function (e) {
        e.preventDefault();
        playNote();
    });
});