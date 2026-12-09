define(['core/ajax', 'core/notification'], function(Ajax, Notification) {
    const init = function(cmid) {
        const player = document.getElementById('umi-video-player');
        const bar = document.getElementById('umi-video-progressbar');
        const label = document.getElementById('umi-video-progresslabel');
        if (!player || !bar || !label) {
            return;
        }
        let start = null, end = null, pending = 0, last = null, sending = false;
        const queue = [];
        const call = (name, args) => Ajax.call([{methodname: name, args: args}])[0];
        const render = result => {
            const percent = Math.max(0, Math.min(100, Number(result.watchedpercent) || 0));
            bar.value = percent;
            label.textContent = percent.toFixed(1) + '% visto' + (result.completed ? ' · Completada' : '');
        };
        const reset = position => {
            start = null; end = null; pending = 0; last = position;
        };
        const drain = () => {
            if (sending || !queue.length) {
                return;
            }
            sending = true;
            call('mod_umivideo_record_progress', queue.shift()).then(render).catch(Notification.exception)
                .finally(() => { sending = false; drain(); });
        };
        const flush = () => {
            if (start !== null && end !== null && end > start && Number.isFinite(player.duration)) {
                queue.push({
                    cmid: cmid, startseconds: start, endseconds: end,
                    resumeat: player.currentTime || 0, duration: player.duration
                });
                reset(player.currentTime || 0);
                drain();
            }
        };
        player.addEventListener('playing', () => { last = player.currentTime || 0; });
        player.addEventListener('timeupdate', () => {
            if (player.paused || player.seeking || !Number.isFinite(player.currentTime)) {
                return;
            }
            const now = player.currentTime || 0;
            if (last !== null) {
                const delta = now - last;
                if (delta > 0 && delta <= 2) {
                    if (start === null) {
                        start = last;
                    }
                    end = now;
                    pending += delta;
                    if (pending >= 10) {
                        flush();
                    }
                } else if (delta > 2 || delta < 0) {
                    flush();
                    reset(now);
                }
            }
            last = now;
        });
        player.addEventListener('seeking', () => { flush(); reset(player.currentTime || 0); });
        player.addEventListener('seeked', () => { reset(player.currentTime || 0); });
        player.addEventListener('pause', flush);
        player.addEventListener('ended', flush);
        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'hidden') {
                flush();
            }
        });
        call('mod_umivideo_get_progress', {cmid: cmid}).then(result => {
            player.src = result.video_url;
            render(result);
            player.addEventListener('loadedmetadata', () => {
                if (result.resumeat > 0 && result.resumeat < player.duration) {
                    player.currentTime = result.resumeat;
                }
            }, {once: true});
            player.load();
        }).catch(Notification.exception);
    };
    return {init: init};
});
