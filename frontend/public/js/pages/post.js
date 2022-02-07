/**
 * Audio Play All
 */
var player = document.getElementById('audio-player');
var audios = [];
var currentInex = 0;
var isRandom = true;
function playNote() {
    if (player) {
        const count = audios.length;
        const $elmAudioTitle = $('.audio-title');
        const nextIndex = isRandom ? Math.floor(Math.random() * count) : ((currentInex + 1) % count);
        if (nextIndex >= count || nextIndex < 0) {
            stop();
            return;
        }
        currentInex = nextIndex;
        player.src = audios[currentInex].file_path;
        player.play(); // when this ends, the 'ended' event will be fired and 'playNote' will be called
        if ($elmAudioTitle.length) $elmAudioTitle.text(audios[currentInex].title);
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
            checkRandom();
        }
    }
}
function checkRandom() {
    $elmRandom = $('#btn-random-play');
    if ($elmRandom.length && isRandom && audios.length) $elmRandom.removeClass("disabled");
    else $elmRandom.addClass("disabled");
    $elmOrder = $('#btn-order-play');
    if ($elmOrder.length && !isRandom && audios.length) $elmOrder.removeClass("disabled");
    else $elmOrder.addClass("disabled");
}
$(function() {
    // audio
    if (typeof audioPaths !== "undefined") {
        playAudioRandom(audioPaths);
        $('#btn-play-preview, #btn-play-next').on("click", function (e) {
            e.preventDefault();
            playNote();
        });
        $('#btn-random-play, #btn-order-play').on("click", function (e) {
            e.preventDefault();
            isRandom = !isRandom;
            checkRandom();
        });
    }
    // ckeditor
    if (typeof ClassicEditor !== "undefined") {
        ClassicEditor
            .create(document.querySelector('#ck-editor'))
            .then(editor => {
                editor.editing.view.change(writer => {
                    writer.setStyle('min-height', '300px', editor.editing.view.document.getRoot());
                });
            })
            .catch(error => {
                console.error( error );
            });
    }
});