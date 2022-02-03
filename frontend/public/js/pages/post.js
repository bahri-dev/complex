/**
 * Audio Play All
 */
 var player = document.getElementById('audio-player');
function playAudioRandom (audios) {
    if (typeof audios === 'object' && audios.length) {
        const count = audios.length;
        const $elmAudioTitle = $('.audio-title');
        if (player) {
            function playNote() {
                const nextIndex = Math.floor(Math.random() * count);
                if (nextIndex >= count || nextIndex < 0) {
                    stop();
                    return;
                }
                player.src = audios[nextIndex].file_path;
                player.play(); // when this ends, the 'ended' event will be fired and 'playNote' will be called
                if ($elmAudioTitle.length) $elmAudioTitle.text(audios[nextIndex].title);
            }
            
            function stop () {
                player.removeEventListener('ended', playNote); // the last note has been played, remove the event listener
            }
            
            player.addEventListener('ended', playNote); // whenever the sound ends, call 'playNote'
            playNote();
        }
    }
}
$(document).ready(function(){
    playAudioRandom(audioPaths);
 });