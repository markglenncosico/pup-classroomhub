<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PUP Calauan Campus</title>
    <style>
        :root {
            --maroon: #800000;
            --maroon-dark: #5c0000;
            --gold: #f2b705;
            --ink: #1f1a1a;
            --muted: #6b6464;
            --bg: #fbf8f6;
            --card: #ffffff;
            --line: #ece5e1;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            color: var(--ink);
            background: var(--bg);
            line-height: 1.6;
        }
        a { color: inherit; text-decoration: none; }
        .container { width: min(1120px, 92%); margin: 0 auto; }

        /* Navbar */
        header.nav {
            position: sticky; top: 0; z-index: 10;
            background: rgba(255,255,255,.92);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--line);
        }
        .nav-inner { display: flex; align-items: center; justify-content: space-between; height: 68px; }
        .brand { display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 1.15rem; }
        .brand-mark {
            width: 36px; height: 36px; border-radius: 10px;
            background: var(--maroon); color: var(--gold);
            display: grid; place-items: center; font-weight: 800; font-size: .95rem;
        }
        .brand span em { color: var(--maroon); font-style: normal; }
        nav.links { display: flex; align-items: center; gap: 28px; }
        nav.links a.link { color: var(--muted); font-size: .95rem; font-weight: 500; }
        nav.links a.link:hover { color: var(--maroon); }

        .btn {
            display: inline-block; padding: 10px 20px; border-radius: 10px;
            font-weight: 600; font-size: .95rem; border: 1.5px solid transparent;
            transition: .15s ease; cursor: pointer;
        }
        .btn-primary { background: var(--maroon); color: #fff; }
        .btn-primary:hover { background: var(--maroon-dark); }
        .btn-outline { border-color: var(--maroon); color: var(--maroon); background: transparent; }
        .btn-outline:hover { background: var(--maroon); color: #fff; }
        .btn-gold { background: var(--gold); color: var(--ink); }
        .btn-gold:hover { filter: brightness(.95); }
        .btn-lg { padding: 14px 28px; font-size: 1rem; }

        /* Hero */
        .hero {
            background: linear-gradient(135deg, var(--maroon) 0%, var(--maroon-dark) 100%);
            color: #fff; padding: 96px 0 110px; position: relative; overflow: hidden;
        }
        .hero::after {
            content: ""; position: absolute; right: -120px; top: -120px;
            width: 420px; height: 420px; border-radius: 50%;
            background: radial-gradient(circle, rgba(242,183,5,.28), transparent 70%);
        }
        .hero-grid { display: grid; grid-template-columns: 1.15fr .85fr; gap: 48px; align-items: center; position: relative; z-index: 1; }
        .eyebrow {
            display: inline-block; background: rgba(255,255,255,.12); color: var(--gold);
            padding: 6px 14px; border-radius: 999px; font-size: .82rem; font-weight: 600;
            letter-spacing: .04em; margin-bottom: 20px;
        }
        .hero h1 { font-size: clamp(2.2rem, 5vw, 3.4rem); line-height: 1.12; margin-bottom: 18px; }
        .hero h1 em { color: var(--gold); font-style: normal; }
        .hero p.lead { font-size: 1.1rem; color: rgba(255,255,255,.85); max-width: 520px; margin-bottom: 32px; }
        .hero-actions { display: flex; gap: 14px; flex-wrap: wrap; }
        .hero .btn-outline { border-color: rgba(255,255,255,.6); color: #fff; }
        .hero .btn-outline:hover { background: #fff; color: var(--maroon); }

        .panel {
            background: #fff; color: var(--ink); border-radius: 18px; padding: 24px;
            box-shadow: 0 24px 60px rgba(0,0,0,.28);
        }
        .panel h3 { font-size: 1rem; margin-bottom: 14px; }
        .room {
            display: flex; justify-content: space-between; align-items: center;
            padding: 12px 0; border-bottom: 1px solid var(--line); font-size: .95rem;
        }
        .room:last-child { border-bottom: 0; }
        .room small { display: block; color: var(--muted); font-size: .8rem; }
        .tag { padding: 4px 12px; border-radius: 999px; font-size: .78rem; font-weight: 600; }
        .tag.open { background: #e6f6ec; color: #17803d; }
        .tag.busy { background: #fdeaea; color: #b42318; }

        /* Sections */
        section { padding: 84px 0; }
        .section-head { text-align: center; max-width: 620px; margin: 0 auto 48px; }
        .section-head h2 { font-size: 2rem; margin-bottom: 10px; }
        .section-head p { color: var(--muted); }

        .features { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
        .card {
            background: var(--card); border: 1px solid var(--line); border-radius: 16px; padding: 28px;
            transition: .2s ease;
        }
        .card:hover { transform: translateY(-4px); box-shadow: 0 14px 30px rgba(128,0,0,.08); }
        .icon {
            width: 48px; height: 48px; border-radius: 12px; background: #fdf1d3;
            display: grid; place-items: center; font-size: 1.4rem; margin-bottom: 16px;
        }
        .card h3 { margin-bottom: 8px; font-size: 1.1rem; }
        .card p { color: var(--muted); font-size: .95rem; }

        .steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; counter-reset: s; }
        .step { text-align: center; padding: 10px 20px; }
        .step::before {
            counter-increment: s; content: counter(s);
            display: grid; place-items: center; width: 52px; height: 52px; margin: 0 auto 16px;
            border-radius: 50%; background: var(--maroon); color: var(--gold); font-weight: 800; font-size: 1.2rem;
        }
        .step h3 { margin-bottom: 6px; }
        .step p { color: var(--muted); font-size: .95rem; }

        .cta {
            background: var(--maroon); color: #fff; border-radius: 22px; padding: 54px 30px; text-align: center;
        }
        .cta h2 { font-size: 1.9rem; margin-bottom: 10px; }
        .cta p { color: rgba(255,255,255,.85); margin-bottom: 26px; }

        footer { border-top: 1px solid var(--line); padding: 28px 0; color: var(--muted); font-size: .9rem; background: #fff; }
        .foot { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px; }

        @media (max-width: 860px) {
            .hero-grid, .features, .steps { grid-template-columns: 1fr; }
            nav.links a.link { display: none; }
            .hero { padding: 64px 0 76px; }
        }

        .brand {
    display: flex;
    align-items: center;
    gap: 14px;
    font-weight: 800;
    font-size: 1.15rem;
}

.brand-logo {
    width: 55px;
    height: 55px;
    object-fit: contain;
}
    </style>
</head>
<body>

    <header class="nav">
        <div class="container nav-inner">
            <a href="{{ url('/') }}" class="brand">
    <img src="{{ asset('images/pup-logo.webp.png') }}"
         alt="PUP Official Logo"
         class="brand-logo">

    <span>PUP CALAUAN CAMPUS</span>
</a>
            <nav class="links">
                <a href="#features" class="link">Features</a>
                <a href="#how" class="link">How it works</a>
                <a href="#contact" class="link">Contact</a>
                <a href="{{ route('login') }}" class="btn btn-primary">Log in</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="hero">
            <div class="container hero-grid">
                <div>
                    <span class="eyebrow">POLYTECHNIC UNIVERSITY OF THE PHILIPPINES</span>
                    <h1>Find and reserve your <em>classroom</em> in a few clicks.</h1>
                    <p class="lead">
                        Check classroom availability, view schedules, and
submit room reservation requests with ease.
                    </p>
                    <div class="hero-actions">
                        <a href="{{ route('login') }}" class="btn btn-gold btn-lg">Log in to get started</a>
                        <a href="#features" class="btn btn-outline btn-lg">Learn more</a>
                    </div>
                </div>

                <div class="panel">
                    <h3>Sample view: room availability</h3>
                    <div class="room"><div>Room 101<small>Main Building · 40 seats</small></div><span class="tag open">Available</span></div>
                    <div class="room"><div>Room 204<small>Main Building · 35 seats</small></div><span class="tag busy">Occupied</span></div>
                    <div class="room"><div>Computer Lab 1<small>IT Building · 30 seats</small></div><span class="tag open">Available</span></div>
                    <div class="room"><div>AVR<small>Annex · 120 seats</small></div><span class="tag busy">Reserved</span></div>
                </div>
            </div>
        </div>

        <section id="features">
            <div class="container">
                <div class="section-head">
                    <h2>---- Manage Classrooms Easily ----</h2>
                    <p>Everything you need to check room availability and manage classroom schedules.</p>
                </div>
                <div class="features">
                    <div class="card">
                        <div class="icon">🏫</div>
                        <h3>Room Directory</h3>
                        <p>Browse all classrooms and labs with capacity, building, and equipment details.</p>
                    </div>
                    <div class="card">
                        <div class="icon">📅</div>
                        <h3>Class Schedules</h3>
                        <p>See which rooms are in use and when, so there are no overlapping classes.</p>
                    </div>
                    <div class="card">
                        <div class="icon">✅</div>
                        <h3>Easy Reservations</h3>
                        <p>Request a room for events, makeup classes, or meetings and track approval status.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="how" style="background:#fff;">
            <div class="container">
                <div class="section-head">
                    <h2>How it works</h2>
                    <p>Three simple steps from search to confirmed booking.</p>
                </div>
                <div class="steps">
                    <div class="step"><h3>Search</h3><p>Pick a date and time to see which rooms are open.</p></div>
                    <div class="step"><h3>Reserve</h3><p>Choose a room and submit your reservation request.</p></div>
                    <div class="step"><h3>Confirm</h3><p>Get approval and your schedule is updated automatically.</p></div>
                </div>
            </div>
        </section>

        <section id="contact">
            <div class="container">
                <div class="cta">
                    <h2>Ready to find your room?</h2>
                    <p>Accounts are issued by the ClassroomHub developers. Log in to check rooms and request to borrow one.</p>
                    <a href="{{ route('login') }}" class="btn btn-gold btn-lg">Log in</a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container foot">
            <span>© {{ date('Y') }} PUP CALAUAN CAMPUS. All rights reserved.</span>
            <span>Polytechnic University of the Philippines</span>
        </div>
    </footer>

</body>
</html>
