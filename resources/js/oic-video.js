/**
 * Lecteur vidéo aux couleurs de l'OIC (x-oic.video).
 *
 * Remplace les commandes natives (conservées sans JavaScript) par des commandes stylées
 * avec les variables de tokens.css. Une seule vidéo joue à la fois sur la page ; pendant
 * la lecture, les commandes s'effacent après quelques secondes sans mouvement de souris.
 */
const IDLE_DELAY = 2500;
const SEEK_STEP = 5;

export default () => {
    let idleTimer = null;

    return {
        ready: false,
        playing: false,
        muted: false,
        idle: false,
        captionsOn: false,
        isFullscreen: false,
        current: 0,
        total: 0,
        progress: 0,

        init() {
            const video = this.$refs.video;

            video.controls = false;
            this.ready = true;
            this.muted = video.muted;
            this.captionsOn = video.textTracks[0]?.mode === 'showing';

            const sync = () => {
                this.current = video.currentTime;
                this.total = Number.isFinite(video.duration) ? video.duration : 0;
                this.progress = this.total ? Math.round((this.current / this.total) * 1000) : 0;
            };

            video.addEventListener('loadedmetadata', sync);
            video.addEventListener('timeupdate', sync);
            video.addEventListener('volumechange', () => { this.muted = video.muted; });
            video.addEventListener('play', () => {
                this.playing = true;
                this.wake();
                window.dispatchEvent(new CustomEvent('oic-video-play', { detail: video }));
            });
            video.addEventListener('pause', () => {
                this.playing = false;
                this.idle = false;
            });
            video.addEventListener('ended', () => {
                this.playing = false;
                this.idle = false;
            });

            // Une seule vidéo à la fois.
            window.addEventListener('oic-video-play', ({ detail }) => {
                if (detail !== video && ! video.paused) {
                    video.pause();
                }
            });

            document.addEventListener('fullscreenchange', () => {
                this.isFullscreen = document.fullscreenElement === this.$refs.frame;
            });

            sync();
        },

        toggle() {
            const video = this.$refs.video;

            video.paused || video.ended ? video.play() : video.pause();
        },

        seek(value) {
            const video = this.$refs.video;

            if (this.total) {
                video.currentTime = (value / 1000) * this.total;
            }
        },

        skip(seconds) {
            const video = this.$refs.video;

            video.currentTime = Math.min(Math.max(video.currentTime + seconds, 0), this.total || video.currentTime);
            this.wake();
        },

        toggleMute() {
            this.$refs.video.muted = ! this.$refs.video.muted;
        },

        toggleCaptions() {
            const track = this.$refs.video.textTracks[0];

            if (track) {
                track.mode = track.mode === 'showing' ? 'hidden' : 'showing';
                this.captionsOn = track.mode === 'showing';
            }
        },

        fullscreen() {
            const frame = this.$refs.frame;
            const video = this.$refs.video;

            if (document.fullscreenElement) {
                document.exitFullscreen();
            } else if (frame.requestFullscreen) {
                frame.requestFullscreen();
            } else if (video.webkitEnterFullscreen) {
                // iPhone : seul le plein écran natif de la vidéo est disponible.
                video.webkitEnterFullscreen();
            }
        },

        /**
         * Réaffiche les commandes, puis les efface après un délai si la vidéo joue.
         */
        wake() {
            this.idle = false;
            clearTimeout(idleTimer);

            if (this.playing) {
                idleTimer = setTimeout(() => { this.idle = this.playing; }, IDLE_DELAY);
            }
        },

        shortcut(event) {
            const onControl = ['BUTTON', 'INPUT'].includes(event.target.tagName);
            const key = event.key.toLowerCase();

            if ((key === ' ' && ! onControl) || key === 'k') {
                event.preventDefault();
                this.toggle();
            } else if (key === 'arrowleft' && event.target.type !== 'range') {
                event.preventDefault();
                this.skip(-SEEK_STEP);
            } else if (key === 'arrowright' && event.target.type !== 'range') {
                event.preventDefault();
                this.skip(SEEK_STEP);
            } else if (key === 'm') {
                this.toggleMute();
            } else if (key === 'f') {
                this.fullscreen();
            }
        },

        format(seconds) {
            const total = Math.floor(seconds || 0);
            const minutes = Math.floor(total / 60);

            return `${minutes}:${String(total % 60).padStart(2, '0')}`;
        },
    };
};
