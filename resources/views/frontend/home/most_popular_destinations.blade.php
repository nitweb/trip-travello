@if ($hotelsByCity->isNotEmpty())
    <section class="mpd-area section-padding section-bg">
        <div class="container">
            <div class="section-heading text-center">
                <h2 class="sec__title line-height-55">Most Popular Destinations</h2>
            </div>

            <div class="mpd-slider">
                <div class="mpd-stage">
                    @foreach ($hotelsByCity as $city)
                        <a href="{{ route('frontend.hotels.available', ['city' => $city->city]) }}" class="mpd-card">
                            <img src="{{ $city->hotel_image ? asset($city->hotel_image) : asset('/frontend/images/bread-bg.jpg') }}"
                                alt="{{ $city->city }}" draggable="false">
                            <span class="mpd-badge">{{ $city->hotel_count }}
                                {{ \Illuminate\Support\Str::plural('Property', $city->hotel_count) }}</span>
                            <span class="mpd-ghost" aria-hidden="true">{{ $city->city }}</span>
                            <h3 class="mpd-name">{{ $city->city }}</h3>
                        </a>
                    @endforeach
                </div>

                <div class="mpd-controls">
                    <button type="button" class="mpd-btn mpd-prev" aria-label="Previous destination">
                        <i class="la la-angle-left"></i>
                    </button>
                    <button type="button" class="mpd-btn mpd-next" aria-label="Next destination">
                        <i class="la la-angle-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <style>
        .mpd-area {
            overflow: hidden;
        }

        .mpd-slider {
            --mpd-w: 260px;
            --mpd-h: 360px;
            padding-top: 40px;
        }

        .mpd-stage {
            position: relative;
            height: calc(var(--mpd-h) + 50px);
            touch-action: pan-y;
        }

        .mpd-card {
            position: absolute;
            top: 50%;
            left: 50%;
            width: var(--mpd-w);
            height: var(--mpd-h);
            overflow: hidden;
            border-radius: 18px;
            background: #0d233e;
            box-shadow: 0 15px 35px rgba(13, 35, 62, .25);
            transform: translate(-50%, -50%);
            transition: transform .6s ease, opacity .6s ease, filter .6s ease;
        }

        .mpd-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .mpd-card::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(40, 125, 250, .15) 35%, rgba(13, 35, 62, .9));
        }

        /* Glossy shine sweep on center card hover */
        .mpd-card::before {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            left: -75%;
            z-index: 2;
            width: 55%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .28), transparent);
            transform: skewX(-20deg);
            transition: left .8s ease;
            pointer-events: none;
        }

        .mpd-card.is-active:hover::before {
            left: 130%;
        }

        .mpd-badge,
        .mpd-name,
        .mpd-ghost {
            position: absolute;
            z-index: 1;
        }

        .mpd-badge {
            top: 14px;
            right: 14px;
            padding: 3px 12px;
            line-height: 1.6;
            border: 1px solid rgba(255, 255, 255, .35);
            border-radius: 20px;
            background: rgba(255, 255, 255, .2);
            backdrop-filter: blur(6px);
            color: #fff;
            font-size: 12px;
            font-weight: 600;
        }

        .mpd-name,
        .mpd-ghost {
            left: 14px;
            right: 14px;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
            text-transform: uppercase;
        }

        .mpd-name {
            bottom: 18px;
            margin: 0;
            color: #fff;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .mpd-ghost {
            bottom: 36px;
            color: rgba(255, 255, 255, .18);
            font-size: 34px;
            font-weight: 900;
        }

        .mpd-controls {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }

        .mpd-btn {
            width: 46px;
            height: 46px;
            border: 0;
            border-radius: 50%;
            background: #fff;
            color: #0d233e;
            font-size: 18px;
            box-shadow: 0 8px 20px rgba(13, 35, 62, .12);
            transition: background .3s, color .3s;
        }

        .mpd-btn:hover {
            background: #287dfa;
            color: #fff;
        }

        @media (max-width: 575px) {
            .mpd-slider {
                --mpd-w: 210px;
                --mpd-h: 300px;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slider = document.querySelector('.mpd-slider');
            const stage = slider.querySelector('.mpd-stage');
            const originals = Array.from(stage.children);

            // Repeat cards so the loop stays seamless even with few cities
            while (stage.children.length < 9) {
                originals.forEach(card => stage.appendChild(card.cloneNode(true)));
            }

            const cards = Array.from(stage.children);
            const total = cards.length;
            const shift = [0, 78, 132, 190, 230]; // % of card width
            const scale = [1, .85, .73, .62, .5];
            const opacity = [1, .85, .7, .5, 0];
            let active = 0;
            let timer;
            let startX = null;
            let swiped = false;

            function offset(index) {
                const diff = (index - active + total) % total;
                return diff > total / 2 ? diff - total : diff;
            }

            function render() {
                cards.forEach((card, index) => {
                    const diff = offset(index);
                    const pos = Math.min(Math.abs(diff), 4);
                    const x = Math.sign(diff) * shift[pos];

                    card.style.transform = `translate(${x - 50}%, -50%) scale(${scale[pos]})`;
                    card.style.opacity = opacity[pos];
                    card.style.filter = pos ? 'saturate(.6)' : 'none';
                    card.style.zIndex = 10 - pos;
                    card.style.pointerEvents = pos === 4 ? 'none' : '';
                    card.tabIndex = pos ? -1 : 0;
                    card.classList.toggle('is-active', pos === 0);
                });
            }

            function play() {
                clearInterval(timer);
                timer = setInterval(() => go(1), 3000);
            }

            function go(step) {
                active = (active + step + total) % total;
                render();
            }

            function move(step) {
                go(step);
                play();
            }

            slider.querySelector('.mpd-prev').addEventListener('click', () => move(-1));
            slider.querySelector('.mpd-next').addEventListener('click', () => move(1));

            // Side card click brings it to center; center card click opens the city
            cards.forEach((card, index) => {
                card.addEventListener('click', event => {
                    const diff = offset(index);

                    if (swiped || diff !== 0) {
                        event.preventDefault();
                        if (!swiped) move(diff);
                    }
                });
            });

            stage.addEventListener('pointerdown', event => {
                startX = event.clientX;
                swiped = false;
            });

            stage.addEventListener('pointerup', event => {
                if (startX === null) return;

                const distance = event.clientX - startX;
                startX = null;

                if (Math.abs(distance) > 40) {
                    swiped = true;
                    move(distance < 0 ? 1 : -1);
                }
            });

            stage.addEventListener('pointercancel', () => startX = null);
            stage.addEventListener('dragstart', event => event.preventDefault());

            render();
            play();
        });
    </script>
@endif
