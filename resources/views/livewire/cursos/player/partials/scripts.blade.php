        @script
        <script>
            const coursePlayerRuntime = window.coursePlayerRuntime ??= {
                activeLessonId: null,
                activeVideoSrc: null,
                lastCompletedLessonId: null,
                bunnyScriptPromise: null,
                bunnyPlayer: null,
                plyrInstance: null,
            };

            const getCoursePlayerElements = () => {
                return {
                    shell: document.getElementById('course-player-video-shell'),
                    iframe: document.getElementById('course-player-video-iframe'), 
                    plyrContainer: document.getElementById('course-video-player'), 
                };
            };

            const getCurrentLessonId = () => {
                const { shell } = getCoursePlayerElements();
                return Number(shell?.dataset.lessonId || 0);
            };

            const markLessonAsCompletedFromPlayer = (lessonId) => {
                if (!lessonId || coursePlayerRuntime.lastCompletedLessonId === lessonId) {
                    return;
                }

                if (lessonId !== getCurrentLessonId()) {
                    return;
                }

                coursePlayerRuntime.lastCompletedLessonId = lessonId;
                $wire.call('markAsComplete', lessonId);
            };


            const loadBunnyPlayerScript = () => {
                if (window.playerjs) return Promise.resolve();
                if (coursePlayerRuntime.bunnyScriptPromise) return coursePlayerRuntime.bunnyScriptPromise;

                coursePlayerRuntime.bunnyScriptPromise = new Promise((resolve, reject) => {
                    const script = document.createElement('script');
                    script.src = 'https://assets.mediadelivery.net/playerjs/playerjs-latest.min.js';
                    script.async = true;
                    script.onload = resolve;
                    script.onerror = reject;
                    document.head.appendChild(script);
                });

                return coursePlayerRuntime.bunnyScriptPromise;
            };

            const registerBunnyEndedListener = async (iframe, lessonId) => {
                await loadBunnyPlayerScript();

                if (!window.playerjs) return;

                if (coursePlayerRuntime.bunnyPlayer?.off) {
                    coursePlayerRuntime.bunnyPlayer.off('ended');
                }

                coursePlayerRuntime.bunnyPlayer = new window.playerjs.Player(iframe);
                coursePlayerRuntime.bunnyPlayer.on('ended', () => {
                    markLessonAsCompletedFromPlayer(lessonId);
                });
            };


            const syncCoursePlayerListener = async () => {
                const { shell, iframe, plyrContainer } = getCoursePlayerElements();

                if (!shell || (!iframe && !plyrContainer)) {
                    return;
                }

                const lessonId = Number(shell.dataset.lessonId || 0);
                const lessonCompleted = shell.dataset.lessonCompleted === '1';
                const lessonLocked = shell.dataset.lessonLocked === '1';

                if (!lessonId || lessonCompleted || lessonLocked) {
                    return;
                }


                if (plyrContainer) {
                    if (coursePlayerRuntime.activeLessonId === lessonId && coursePlayerRuntime.activeVideoSrc === 'plyr') {
                        return; 
                    }
                    
                    if (typeof Plyr === 'undefined') {
                        setTimeout(syncCoursePlayerListener, 150);
                        return;
                    }
                    
                    if (coursePlayerRuntime.plyrInstance) {
                        try {
                            coursePlayerRuntime.plyrInstance.destroy();
                        } catch (e) {
                            console.error('Error destroying Plyr', e);
                        }
                        coursePlayerRuntime.plyrInstance = null;
                    }
                    
                    coursePlayerRuntime.plyrInstance = new Plyr('#course-video-player', {
                        controls: ['play-large', 'play', 'progress', 'current-time', 'mute', 'volume', 'fullscreen', 'settings'],
                        settings: ['quality', 'speed'],
                        hideControls: true,
                        quality: {
                            default: '{{ \App\Models\Setting::get("youtube_default_quality", "default") }}' === 'default' ? 1080 : Number('{{ \App\Models\Setting::get("youtube_default_quality", "default") }}'),
                            options: [4320, 2880, 2160, 1440, 1080, 720, 576, 480, 360, 240]
                        },
                        youtube: {
                            noCookie: false,
                            rel: 0,
                            showinfo: 0,
                            iv_load_policy: 3,
                            modestbranding: 1
                        }
                    });

                    coursePlayerRuntime.plyrInstance.on('ended', () => {
                        markLessonAsCompletedFromPlayer(lessonId);
                    });
                    
                    coursePlayerRuntime.activeVideoSrc = 'plyr';
                } else if (iframe) {

                    if (coursePlayerRuntime.activeLessonId === lessonId && coursePlayerRuntime.activeVideoSrc === iframe.src) {
                        return;
                    }
                    
                    const src = iframe.src || '';
                    if (src.includes('mediadelivery.net/embed')) {
                        await registerBunnyEndedListener(iframe, lessonId);
                    }
                    
                    coursePlayerRuntime.activeVideoSrc = iframe.src;
                }
                
                coursePlayerRuntime.activeLessonId = lessonId;
                coursePlayerRuntime.lastCompletedLessonId = null;
            };



            document.addEventListener('livewire:navigated', () => {
                syncCoursePlayerListener();
            });

            Livewire.hook('morph.updated', () => {
                syncCoursePlayerListener();
            });

            syncCoursePlayerListener();
        </script>
        @endscript
