@extends('layout')

@section('title', 'Dentech - Digital Dental Booking')

@section('content')
    <style>
        .services-carousel-track {
            scroll-behavior: smooth;
            scrollbar-width: none;
            scroll-snap-type: x mandatory;
            overscroll-behavior-x: contain;
            -webkit-overflow-scrolling: touch;
            touch-action: pan-x;
            cursor: grab;
        }

        .services-carousel-track::-webkit-scrollbar {
            display: none;
        }

        .services-carousel-track.dragging {
            cursor: grabbing;
            scroll-behavior: auto;
        }

        .services-slide-card {
            scroll-snap-align: center;
            transition: transform 260ms ease, opacity 220ms ease, box-shadow 260ms ease;
            transform: scale(0.92);
            opacity: 0.72;
            box-shadow: 0 10px 26px rgba(20, 42, 61, 0.14);
        }

        .services-slide-card.is-active {
            transform: scale(1);
            opacity: 1;
            box-shadow: 0 16px 38px rgba(14, 44, 63, 0.24);
        }

        .service-image-shell {
            position: relative;
        }

        .service-image-shell::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(8, 25, 38, 0.08) 0%, rgba(8, 25, 38, 0.45) 100%);
            pointer-events: none;
        }

        .service-image-label {
            position: absolute;
            left: 0.8rem;
            top: 0.8rem;
            z-index: 2;
            background: rgba(255, 255, 255, 0.88);
            color: #0f3457;
            border: 1px solid rgba(171, 197, 215, 0.9);
            border-radius: 999px;
            padding: 0.2rem 0.55rem;
            font-size: 0.66rem;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .carousel-btn {
            width: 3rem;
            height: 3rem;
            border-radius: 999px;
            border: 1px solid #cfd8dc;
            background: #f5f7f8;
            color: #1f3f56;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 180ms ease;
        }

        .carousel-btn:hover {
            background: #e8f2ef;
            border-color: #b7d7cd;
            transform: translateY(-1px);
        }

        .carousel-dot {
            width: 0.6rem;
            height: 0.6rem;
            border-radius: 999px;
            background: #bfd0d8;
            border: 0;
            transition: all 160ms ease;
        }

        .carousel-dot.active {
            width: 1.6rem;
            background: #1f6f69;
        }

        .star-input {
            display: inline-flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 0.25rem;
        }

        .star-input input {
            display: none;
        }

        .star-input label {
            cursor: pointer;
            font-size: 1.6rem;
            color: #c7d2d9;
            line-height: 1;
            transition: color 160ms ease;
        }

        .star-input label:hover,
        .star-input label:hover ~ label,
        .star-input input:checked ~ label {
            color: #f5b739;
        }
    </style>

    <div class="max-w-6xl mx-auto space-y-5">
        @if(session('success'))
            <div class="flash-success p-4 rounded-xl fade-up">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="flash-error p-4 rounded-xl fade-up">{{ session('error') }}</div>
        @endif

        <div class="admin-hero p-6 md:p-8 fade-up-soft">
            <div class="grid lg:grid-cols-3 gap-6 items-center">
                <div class="lg:col-span-2">
                    <p class="uppercase tracking-[0.2em] text-xs font-bold text-emerald-700 mb-2">Welcome to Dentech Davao</p>
                    <h2 class="text-4xl md:text-5xl font-bold text-emerald-900 mb-3">Healthy smiles with easy online booking</h2>
                    <p class="text-slate-600 leading-relaxed max-w-3xl">Dentech brings modern dental care and digital convenience together for families and professionals in Davao City. Explore our clinic, see featured services, and reserve your visit in minutes.</p>
                    <p class="text-slate-600 leading-relaxed max-w-3xl mt-2">Whether you are a first-time guest or returning patient, our booking flow is built for speed, clarity, and comfort.</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <a href="/treatments" class="btn btn-primary btn-cta">Continue as Guest</a>
                        @if(session('role') === 'patient')
                            <a href="/patient/dashboard" class="btn btn-secondary">Go to My Dashboard</a>
                        @else
                            <a href="/auth/login" class="btn btn-secondary">Login</a>
                            <a href="/auth/register" class="btn btn-secondary">Register</a>
                        @endif
                    </div>
                </div>
                <div class="admin-card p-4">
                    <p class="text-xs uppercase tracking-[0.12em] font-bold text-slate-600">Clinic Snapshot</p>
                    <div class="mt-2 space-y-2 text-sm text-slate-700">
                        <p><span class="font-semibold text-emerald-800">Location:</span> Davao City</p>
                        <p><span class="font-semibold text-emerald-800">Hours:</span> 8:00 AM - 8:00 PM</p>
                        <p><span class="font-semibold text-emerald-800">Booking:</span> Walk-in and online</p>
                        <p><span class="font-semibold text-emerald-800">Payments:</span> Online or cashier</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid gap-3 md:grid-cols-4">
            <a href="/treatments" class="block admin-card p-4 hover:-translate-y-1 transition fade-up-fast stagger-1">
                <p class="text-xs uppercase tracking-[0.12em] text-slate-500">Quick Action</p>
                <h3 class="font-semibold text-lg text-emerald-800 mt-1">Book Now</h3>
                <p class="text-sm text-slate-600 mt-1">Pick treatment and slot</p>
            </a>
            <a href="/appointments/track" class="block admin-card p-4 hover:-translate-y-1 transition fade-up-fast stagger-2">
                <p class="text-xs uppercase tracking-[0.12em] text-slate-500">Quick Action</p>
                <h3 class="font-semibold text-lg text-emerald-800 mt-1">Track Booking</h3>
                <p class="text-sm text-slate-600 mt-1">Use reference code</p>
            </a>
            <a href="/members" class="block admin-card p-4 hover:-translate-y-1 transition fade-up-fast stagger-3">
                <p class="text-xs uppercase tracking-[0.12em] text-slate-500">Clinic</p>
                <h3 class="font-semibold text-lg text-emerald-800 mt-1">Our Members</h3>
                <p class="text-sm text-slate-600 mt-1">Meet the care team</p>
            </a>
            <a href="#contact" class="block admin-card p-4 hover:-translate-y-1 transition fade-up-fast stagger-4">
                <p class="text-xs uppercase tracking-[0.12em] text-slate-500">Clinic</p>
                <h3 class="font-semibold text-lg text-emerald-800 mt-1">Contact Us</h3>
                <p class="text-sm text-slate-600 mt-1">Get in touch quickly</p>
            </a>
        </div>

        <section class="admin-card p-5 md:p-6 fade-up-fast bg-slate-50/80">
            <div class="text-center">
                <h3 class="text-4xl font-bold text-[#0f3457]">Featured Dental Service</h3>
                <p class="text-lg text-slate-600 mt-1">Unlock the confidence of a lifetime with Dentech Dental</p>
                <p class="text-slate-600 mt-1">Discover our comprehensive range of services that will help your smile shine brighter.</p>
            </div>

            <div class="mt-4 grid grid-cols-[auto_1fr_auto] items-center gap-3">
                <button type="button" id="carouselPrev" class="carousel-btn" aria-label="Previous featured services">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </button>

                <div id="servicesCarousel" class="services-carousel-track overflow-x-auto px-2 py-2">
                    <div class="flex gap-4 min-w-max py-1" id="servicesCarouselInner">
                        @foreach($carouselServices as $index => $service)
                            <article class="services-slide-card w-[305px] sm:w-[340px] bg-white border border-slate-200 rounded-none overflow-hidden shadow-sm" data-slide-index="{{ $index }}">
                                <div class="service-image-shell">
                                    <span class="service-image-label">Featured</span>
                                    <img src="{{ $service['image'] }}" alt="{{ $service['name'] }}" class="w-full h-52 object-cover">
                                </div>
                                <div class="p-4 border-t-0 border-b-4 border-cyan-400">
                                    <h4 class="text-2xl font-bold text-[#0d2f53]">{{ $service['name'] }}</h4>
                                    <p class="text-slate-600 text-base mt-3 min-h-[64px]">{{ $service['summary'] }}</p>
                                    <a href="{{ $service['link'] }}" class="inline-flex items-center gap-2 mt-4 text-[#0d2f53] font-extrabold uppercase tracking-wide">
                                        Learn More
                                        <span class="text-cyan-500">➜</span>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>

                <button type="button" id="carouselNext" class="carousel-btn" aria-label="Next featured services">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>

            <div id="carouselDots" class="mt-4 flex justify-center gap-2" aria-label="Carousel pagination"></div>
        </section>

        <section id="about" class="admin-card p-5 md:p-6 fade-up-fast">
            <div class="grid lg:grid-cols-3 gap-5">
                <div class="lg:col-span-2">
                    <p class="uppercase tracking-[0.15em] text-xs font-bold text-emerald-700">About Us</p>
                    <h3 class="text-3xl font-bold text-slate-900 mt-1">Modern dental care with a warm local approach</h3>
                    <p class="text-slate-600 mt-3 leading-relaxed">Dentech serves families, students, and professionals in Davao City with preventive, restorative, and cosmetic dental services. Our goal is simple: clear treatment plans, realistic pricing, and easier appointment access through our online platform.</p>
                    <p class="text-slate-600 mt-2 leading-relaxed">From routine cleaning to more advanced treatment, we focus on comfort, transparent communication, and practical schedules that fit your day.</p>
                    <p class="text-slate-600 mt-2 leading-relaxed">Our clinic workflow is built around transparency: what to expect, how long treatment takes, and what payment options are available before your visit.</p>
                </div>
                <div class="rounded-xl border border-emerald-100 bg-emerald-50/60 p-4">
                    <p class="text-xs uppercase tracking-[0.12em] font-bold text-emerald-700">Why Patients Choose Us</p>
                    <ul class="mt-2 space-y-1.5 text-sm text-slate-700">
                        <li>Licensed and experienced dental team</li>
                        <li>Simple online booking and tracking</li>
                        <li>Flexible payment options</li>
                        <li>Patient-first care experience</li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="admin-card p-5 md:p-6 fade-up-fast">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-2xl font-bold text-slate-900">Available Services</h3>
                <a href="/treatments" class="btn btn-secondary text-xs">View Full Booking Page</a>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @forelse($featuredTreatments as $treatment)
                    <div class="border border-slate-200 rounded-xl p-3 bg-white">
                        <p class="text-sm font-semibold text-slate-800 break-anywhere">{{ $treatment->name }}</p>
                        <p class="text-xs text-slate-500 mt-1">{{ $treatment->duration }} mins</p>
                        <p class="text-emerald-700 font-bold mt-2">PHP {{ number_format($treatment->price, 2) }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Services will appear here once added by admin.</p>
                @endforelse
            </div>
        </section>

        <section id="reviews" class="admin-card p-5 md:p-6 fade-up-fast">
            <div class="grid lg:grid-cols-2 gap-5">
                <div>
                    <p class="uppercase tracking-[0.15em] text-xs font-bold text-emerald-700">Clinic Ratings</p>
                    <h3 class="text-3xl font-bold text-slate-900 mt-1">Rate your Dentech experience</h3>
                    <p class="text-slate-600 mt-2">Help new patients by sharing your actual experience with our service, staff, and booking process.</p>

                    <div class="mt-3 p-4 rounded-xl border border-emerald-100 bg-emerald-50/60">
                        <p class="text-sm text-slate-600">Current Average</p>
                        <p class="text-3xl font-bold text-emerald-800">
                            {{ number_format((float) ($ratingAverage ?? 0), 1) }}
                            <span class="text-base font-semibold text-slate-600">/ 5.0</span>
                        </p>
                        <p class="text-sm text-slate-600 mt-1">Based on {{ $ratingCount ?? 0 }} review{{ ($ratingCount ?? 0) === 1 ? '' : 's' }}</p>
                    </div>

                    <form action="/reviews" method="POST" class="mt-4 space-y-3">
                        @csrf
                        @if(!session('user_id'))
                            <div>
                                <label for="reviewer_name" class="block text-sm font-medium text-slate-700">Your Name</label>
                                <input type="text" id="reviewer_name" name="reviewer_name" class="mt-1 block w-full input-polished" value="{{ old('reviewer_name') }}" placeholder="Guest name">
                            </div>
                        @endif

                        <div>
                            <p class="block text-sm font-medium text-slate-700 mb-1">Your Rating</p>
                            <div class="star-input">
                                <input type="radio" id="star5" name="rating" value="5" {{ old('rating', 5) == 5 ? 'checked' : '' }}>
                                <label for="star5" title="5 stars">★</label>
                                <input type="radio" id="star4" name="rating" value="4" {{ old('rating') == 4 ? 'checked' : '' }}>
                                <label for="star4" title="4 stars">★</label>
                                <input type="radio" id="star3" name="rating" value="3" {{ old('rating') == 3 ? 'checked' : '' }}>
                                <label for="star3" title="3 stars">★</label>
                                <input type="radio" id="star2" name="rating" value="2" {{ old('rating') == 2 ? 'checked' : '' }}>
                                <label for="star2" title="2 stars">★</label>
                                <input type="radio" id="star1" name="rating" value="1" {{ old('rating') == 1 ? 'checked' : '' }}>
                                <label for="star1" title="1 star">★</label>
                            </div>
                        </div>

                        <div>
                            <label for="comment" class="block text-sm font-medium text-slate-700">Comment</label>
                            <textarea id="comment" name="comment" rows="4" class="mt-1 block w-full input-polished" placeholder="Share your feedback about your clinic experience...">{{ old('comment') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-cta">Submit Rating</button>
                    </form>
                </div>

                <div class="space-y-2">
                    <h4 class="text-lg font-semibold text-slate-800">Recent Patient Comments</h4>
                    @forelse($reviews as $review)
                        <article class="border border-slate-200 rounded-xl p-3 bg-white">
                            <div class="flex justify-between items-center gap-2">
                                <p class="font-semibold text-slate-800 break-anywhere">{{ $review->reviewer_name }}</p>
                                <p class="text-amber-500 text-sm">{{ str_repeat('★', (int) $review->rating) }}<span class="text-slate-300">{{ str_repeat('★', 5 - (int) $review->rating) }}</span></p>
                            </div>
                            <p class="text-sm text-slate-600 mt-1">{{ $review->comment }}</p>
                            <p class="text-xs text-slate-400 mt-1">{{ $review->created_at->format('M d, Y') }}</p>
                        </article>
                    @empty
                        <div class="empty-state">
                            <p class="font-semibold">No ratings yet</p>
                            <p class="text-sm mt-1">Be the first to rate your experience with Dentech.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <section id="contact" class="admin-card p-5 md:p-6 fade-up-fast">
            <div class="grid lg:grid-cols-2 gap-5">
                <div>
                    <p class="uppercase tracking-[0.15em] text-xs font-bold text-emerald-700">Contact Us</p>
                    <h3 class="text-3xl font-bold text-slate-900 mt-1">We are ready to help with your booking</h3>
                    <div class="space-y-1.5 mt-3 text-slate-700 text-sm">
                        <p><span class="font-semibold">Clinic Address:</span> Davao City, Philippines</p>
                        <p><span class="font-semibold">Phone:</span> +63 900 000 0000</p>
                        <p><span class="font-semibold">Email:</span> hello@dentech.test</p>
                        <p><span class="font-semibold">Hours:</span> Monday to Saturday, 8:00 AM - 8:00 PM</p>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <a href="https://www.facebook.com" target="_blank" rel="noopener noreferrer" class="btn btn-secondary text-xs">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 21v-7h2.3l.4-3h-2.7V9.1c0-.9.3-1.6 1.6-1.6h1.2V4.8c-.2 0-1-.1-2-.1-2 0-3.3 1.2-3.3 3.5V11H8.8v3H11v7h2.5z"/></svg>
                            Facebook
                        </a>
                        <a href="https://www.instagram.com" target="_blank" rel="noopener noreferrer" class="btn btn-secondary text-xs">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5zm9.5 2A1.5 1.5 0 1 0 18 5.5 1.5 1.5 0 0 0 16.5 4zM12 7a5 5 0 1 0 5 5 5 5 0 0 0-5-5zm0 2a3 3 0 1 1-3 3 3 3 0 0 1 3-3z"/></svg>
                            Instagram
                        </a>
                        <a href="https://www.x.com" target="_blank" rel="noopener noreferrer" class="btn btn-secondary text-xs">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.9 2H22l-6.8 7.8L23 22h-6.2l-4.8-6.3L6.6 22H3.5l7.2-8.2L1 2h6.3l4.3 5.8L18.9 2zm-1.1 18h1.7L6.4 3.9H4.6L17.8 20z"/></svg>
                            X
                        </a>
                        <a href="https://www.tiktok.com" target="_blank" rel="noopener noreferrer" class="btn btn-secondary text-xs">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.5 2h2.7c.2 1.8 1.2 3.5 2.8 4.4v2.8c-1.6-.1-3.2-.7-4.5-1.6v7.3c0 3.9-3.1 7-7 7s-7-3.1-7-7 3.1-7 7-7c.3 0 .6 0 .9.1v2.8c-.3-.1-.6-.1-.9-.1-2.3 0-4.2 1.9-4.2 4.2S8.2 19 10.5 19s4.2-1.9 4.2-4.2V2z"/></svg>
                            TikTok
                        </a>
                    </div>
                </div>
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-semibold text-slate-800">Need immediate booking?</p>
                    <p class="text-sm text-slate-600 mt-2">Continue as guest if you are in a hurry, then track your appointment with your reference code.</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <a href="/treatments" class="btn btn-primary btn-cta text-xs">Book as Guest</a>
                        <a href="/auth/login" class="btn btn-secondary text-xs">Login for Full Dashboard</a>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        (() => {
            const track = document.getElementById('servicesCarousel');
            const prevBtn = document.getElementById('carouselPrev');
            const nextBtn = document.getElementById('carouselNext');
            const dotsWrap = document.getElementById('carouselDots');

            if (!track || !prevBtn || !nextBtn || !dotsWrap) {
                return;
            }

            const cards = Array.from(track.querySelectorAll('[data-slide-index]'));
            let activeIndex = 0;
            let autoplayId = null;
            let snapTimeout = null;
            let pointerDown = false;
            let pointerId = null;
            let dragStartX = 0;
            let dragStartScroll = 0;
            let velocity = 0;
            let lastX = 0;
            let lastTime = 0;

            const slideBy = () => Math.max(320, Math.round(track.clientWidth * 0.72));

            const cardCenter = (card) => card.offsetLeft + card.offsetWidth / 2;

            const findNearestIndex = () => {
                const viewportCenter = track.scrollLeft + track.clientWidth / 2;

                return cards.reduce((acc, card, idx) => {
                    const dist = Math.abs(cardCenter(card) - viewportCenter);
                    if (dist < acc.dist) {
                        return { dist, idx };
                    }
                    return acc;
                }, { dist: Number.MAX_SAFE_INTEGER, idx: activeIndex }).idx;
            };

            const applyActiveCardState = () => {
                cards.forEach((card, idx) => {
                    card.classList.toggle('is-active', idx === activeIndex);
                });
            };

            const scrollToIndex = (index) => {
                if (!cards[index]) {
                    return;
                }

                activeIndex = index;
                const target = cards[index].offsetLeft - (track.clientWidth - cards[index].offsetWidth) / 2;
                track.scrollTo({ left: Math.max(0, target), behavior: 'smooth' });
                updateDots();
                applyActiveCardState();
            };

            const updateDots = () => {
                const dots = dotsWrap.querySelectorAll('[data-dot-index]');
                dots.forEach((dot) => {
                    dot.classList.toggle('active', Number(dot.getAttribute('data-dot-index')) === activeIndex);
                });
            };

            cards.forEach((_, index) => {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'carousel-dot' + (index === 0 ? ' active' : '');
                dot.setAttribute('data-dot-index', String(index));
                dot.setAttribute('aria-label', 'Go to service ' + (index + 1));
                dot.addEventListener('click', () => {
                    scrollToIndex(index);
                });
                dotsWrap.appendChild(dot);
            });

            const moveByStep = (direction) => {
                activeIndex = Math.min(cards.length - 1, Math.max(0, activeIndex + direction));
                scrollToIndex(activeIndex);
            };

            const startAutoplay = () => {
                stopAutoplay();
                autoplayId = window.setInterval(() => {
                    activeIndex = (activeIndex + 1) % cards.length;
                    scrollToIndex(activeIndex);
                }, 3800);
            };

            const stopAutoplay = () => {
                if (autoplayId) {
                    window.clearInterval(autoplayId);
                    autoplayId = null;
                }
            };

            prevBtn.addEventListener('click', () => {
                moveByStep(-1);
            });

            nextBtn.addEventListener('click', () => {
                moveByStep(1);
            });

            track.addEventListener('mouseenter', stopAutoplay);
            track.addEventListener('mouseleave', startAutoplay);
            track.addEventListener('focusin', stopAutoplay);
            track.addEventListener('focusout', startAutoplay);

            track.addEventListener('scroll', () => {
                if (snapTimeout) {
                    window.clearTimeout(snapTimeout);
                }

                snapTimeout = window.setTimeout(() => {
                    activeIndex = findNearestIndex();
                    updateDots();
                    applyActiveCardState();
                }, 90);
            });

            const onPointerMove = (event) => {
                if (!pointerDown) {
                    return;
                }

                const x = event.clientX;
                const now = performance.now();
                const dx = x - dragStartX;
                track.scrollLeft = dragStartScroll - dx;

                const dt = Math.max(1, now - lastTime);
                velocity = (x - lastX) / dt;
                lastX = x;
                lastTime = now;
            };

            const onPointerUp = () => {
                if (!pointerDown) {
                    return;
                }

                pointerDown = false;
                track.classList.remove('dragging');
                if (pointerId !== null) {
                    track.releasePointerCapture?.(pointerId);
                    pointerId = null;
                }

                const momentum = -velocity * 280;
                track.scrollBy({ left: momentum, behavior: 'smooth' });

                window.setTimeout(() => {
                    activeIndex = findNearestIndex();
                    scrollToIndex(activeIndex);
                    startAutoplay();
                }, 220);
            };

            track.addEventListener('pointerdown', (event) => {
                pointerDown = true;
                pointerId = event.pointerId;
                dragStartX = event.clientX;
                dragStartScroll = track.scrollLeft;
                lastX = event.clientX;
                lastTime = performance.now();
                velocity = 0;
                track.classList.add('dragging');
                track.setPointerCapture?.(event.pointerId);
                stopAutoplay();
            });

            track.addEventListener('pointermove', onPointerMove);
            track.addEventListener('pointerup', onPointerUp);
            track.addEventListener('pointercancel', onPointerUp);

            activeIndex = findNearestIndex();
            updateDots();
            applyActiveCardState();
            scrollToIndex(activeIndex);

            startAutoplay();
        })();
    </script>
@stop