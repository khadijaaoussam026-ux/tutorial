<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORGE — Ideas into impact</title>

    <style>
        :root {
            --dark: #542338;
            --rose: #963F5B;
            --blush: #E9B7C5;
            --bg: #FFF7F4;
            --white: #FFFFFF;
            --text: #38232C;
            --muted: #816F76;
            --line: #EEDDE2;
            --soft: #F8E8ED;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 8%;
            border-bottom: 1px solid var(--line);
            position: sticky;
            top: 0;
            background: var(--bg);
            z-index: 10;
        }

        .logo {
            font-size: 28px;
            font-weight: 800;
            color: var(--dark);
        }

        nav {
            display: flex;
            gap: 25px;
        }

        nav a {
            color: var(--text);
            text-decoration: none;
            font-size: 14px;
        }

        nav a:hover {
            color: var(--rose);
        }

        button {
            cursor: pointer;
            font-family: inherit;
            font-size: 14px;
            font-weight: bold;
            transition: 0.25s;
        }

        .btn {
            background: var(--dark);
            color: white;
            border: 1px solid var(--dark);
            padding: 13px 20px;
            border-radius: 8px;
        }

        .btn:hover {
            background: var(--rose);
            border-color: var(--rose);
        }

        .btn-outline {
            background: transparent;
            color: var(--dark);
            border: 1px solid #D7BAC4;
            padding: 13px 20px;
            border-radius: 8px;
        }

        .hero {
            padding: 85px 8%;
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 50px;
            align-items: center;
        }

        .hero h1 {
            color: var(--dark);
            font-size: clamp(42px, 6vw, 70px);
            line-height: 1.08;
        }

        .hero h1 span {
            color: var(--rose);
        }

        .hero-buttons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .hero-card {
            background: var(--dark);
            color: white;
            padding: 30px;
            border-radius: 20px;
        }

        .hero-card .small {
            color: var(--blush);
            font-size: 12px;
        }

        .hero-card h2 {
            font-size: 27px;
            margin: 15px 0;
        }

        .featured-idea {
            background: #69344B;
            padding: 18px;
            border-radius: 12px;
            margin-top: 20px;
        }

        .featured-idea span {
            color: var(--blush);
            font-size: 11px;
            font-weight: bold;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            border-top: 1px solid #795367;
            padding-top: 20px;
            margin-top: 25px;
        }

        .stats strong {
            display: block;
            font-size: 24px;
        }

        .stats small {
            color: var(--blush);
            font-size: 11px;
        }

        section {
            padding: 65px 8%;
            scroll-margin-top: 85px;
        }

        .tag {
            display: inline-block;
            background: var(--soft);
            color: var(--rose);
            padding: 7px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .section-heading {
            margin-bottom: 30px;
        }

        .section-heading h2 {
            color: var(--dark);
            font-size: 34px;
        }

        .section-heading p {
            color: var(--muted);
            margin-top: 8px;
        }

        .categories {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .category {
            background: white;
            padding: 27px;
            border: 1px solid var(--line);
            border-radius: 15px;
        }

        .category h3 {
            margin: 15px 0 8px;
            color: var(--dark);
        }

        .category p {
            color: var(--muted);
            font-size: 14px;
        }

        .category button {
            background: transparent;
            border: none;
            color: var(--rose);
            margin-top: 18px;
        }

        .emoji {
            font-size: 28px;
        }

        .workspace {
            background: #F8EDEB;
        }

        .layout {
            display: grid;
            grid-template-columns: 0.85fr 1.15fr;
            gap: 30px;
            align-items: start;
        }

        .panel {
            background: white;
            padding: 26px;
            border: 1px solid var(--line);
            border-radius: 15px;
        }

        .panel h3 {
            font-size: 23px;
            color: var(--dark);
        }

        .muted {
            color: var(--muted);
            font-size: 13px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: var(--dark);
            margin: 18px 0 7px;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #E4D4DA;
            border-radius: 8px;
            background: white;
            color: var(--text);
            font: inherit;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
            min-height: 115px;
        }

        .full {
            width: 100%;
            margin-top: 20px;
        }

        .idea-toolbar {
            display: flex;
            gap: 10px;
            margin: 18px 0;
        }

        .idea-toolbar input {
            flex: 1;
        }

        .idea-toolbar select {
            width: 135px;
        }

        .idea-list {
            display: grid;
            gap: 15px;
        }

        .idea-card {
            background: white;
            padding: 22px;
            border: 1px solid var(--line);
            border-radius: 13px;
        }

        .idea-type {
            display: inline-block;
            background: var(--soft);
            color: var(--rose);
            padding: 5px 9px;
            font-size: 10px;
            font-weight: bold;
            border-radius: 20px;
            margin-bottom: 10px;
        }

        .idea-card h4 {
            color: var(--dark);
            font-size: 18px;
            margin-bottom: 7px;
        }

        .idea-card p {
            color: var(--muted);
            font-size: 14px;
        }

        .idea-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 16px;
            padding-top: 13px;
            border-top: 1px solid var(--line);
            font-size: 12px;
        }

        .vote {
            padding: 8px 12px;
            border: 1px solid var(--line);
            border-radius: 7px;
            background: var(--bg);
            color: var(--dark);
        }

        footer {
            padding: 28px 8%;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            color: var(--muted);
            font-size: 13px;
        }

        footer strong {
            color: var(--dark);
        }

        @media (max-width: 850px) {
            .hero,
            .layout {
                grid-template-columns: 1fr;
            }

            .categories {
                grid-template-columns: 1fr;
            }

            header {
                padding: 18px 5%;
            }

            section {
                padding: 50px 5%;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">FORGE</div>

    <nav>
        <a href="#home">Home</a>
        <a href="#explore">Explore</a>
        <a href="#share">Share an idea</a>
    </nav>
</header>

<main>

    <section class="hero" id="home">

        <div>
            <h1>
                Your ideas can change
                <span>everything.</span>
            </h1>

            <div class="hero-buttons">
                <a href="#share">
                    <button class="btn">Share your idea ↗</button>
                </a>

                <a href="#explore">
                    <button class="btn-outline">Explore ideas</button>
                </a>
            </div>
        </div>

        <div class="hero-card">

            <span class="small">✦ THE IDEA OF THE DAY</span>

            <h2>Small ideas.<br>Big possibilities.</h2>

            <div class="featured-idea">
                <span>PRODUCT IDEA</span>

                <p>
                    Make reusable water bottles smarter with
                    a simple hydration reminder.
                </p>
            </div>

            <div class="stats">

                <div>
                    <strong><?= $totalIdeas ?></strong>
                    <small>Ideas</small>
                </div>

                <div>
                    <strong><?= $totalVotes ?></strong>
                    <small>Votes</small>
                </div>

                <div>
                    <strong>∞</strong>
                    <small>Possibilities</small>
                </div>

            </div>
        </div>

    </section>

    <section id="explore">

        <div class="section-heading">
            <span class="tag">DISCOVER</span>
            <h2>Every idea has a place.</h2>
            <p>Choose your space and start creating change.</p>
        </div>

        <div class="categories">

            <article class="category">
                <div class="emoji">📦</div>
                <h3>Product ideas</h3>
                <p>
                    Suggest features, improvements or new ways
                    to make products better.
                </p>
                <a href="#share">Share a product idea ↗</a>
            </article>

            <article class="category">
                <div class="emoji">💡</div>
                <h3>General ideas</h3>
                <p>
                    Talk about technology, education, everyday
                    life or anything worth improving.
                </p>
                <a href="#share">Share a general idea ↗</a>
            </article>

            <article class="category">
                <div class="emoji">✦</div>
                <h3>FORGE AI</h3>
                <p>
                    Discover common themes and help organizations
                    understand community feedback.
                </p>
            </article>

        </div>

    </section>

    <section class="workspace" id="share">

        <div class="section-heading">
            <span class="tag">YOUR VOICE MATTERS</span>
            <h2>Put your idea out there.</h2>
            <p>Every improvement begins with a suggestion.</p>
        </div>

        <div class="layout">

            <div class="panel">
                <h3>Submit an idea ✦</h3>
                <p class="muted">Tell the community what you think.</p>

                <form>
                    <label>Idea type</label>
                    <select>
                        <option>Product idea</option>
                        <option>General idea</option>
                    </select>

                    <label>Idea title</label>
                    <input type="text" placeholder="e.g. A smarter school bag">

                    <label>Product name</label>
                    <input type="text" placeholder="e.g. Smart water bottle">

                    <label>Category</label>
                    <select>
                        <option>Technology</option>
                        <option>Education</option>
                        <option>Environment</option>
                        <option>Daily life</option>
                        <option>Health & wellbeing</option>
                        <option>Other</option>
                    </select>

                    <label>Describe your idea</label>
                    <textarea placeholder="What is the problem? How could your idea help?"></textarea>

                    <button class="btn full" type="button">
                        Publish my idea ↗
                    </button>
                </form>
            </div>

            <div>

                <div class="section-heading">
                    <h2 style="font-size:27px">Community ideas</h2>
                    <p>Discover ideas and support the ones you love.</p>
                </div>

                <div class="idea-list">

                    <?php foreach ($ideas as $idea): ?>

                        <article class="idea-card">

                            <span class="idea-type">

                                <?php if ($idea['type'] === 'product'): ?>

                                    PRODUCT IDEA

                                <?php else: ?>

                                    GENERAL IDEA

                                <?php endif; ?>

                            </span>

                            <h4>
                                <?= htmlspecialchars($idea['title']) ?>
                            </h4>

                            <p>
                                <?= htmlspecialchars($idea['description']) ?>
                            </p>

                            <p style="margin-top:8px">

                                <?= htmlspecialchars($idea['category']) ?>

                                <?php if ($idea['product'] !== ''): ?>

                                    · <?= htmlspecialchars($idea['product']) ?>

                                <?php endif; ?>

                            </p>

                            <div class="idea-footer">
                                <span>Community suggestion</span>

                                <button class="vote" type="button">
                                    ▲ <?= (int) $idea['votes'] ?> · Vote
                                </button>
                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </div>

        </div>

    </section>

</main>

<footer>
    <div><strong>FORGE.</strong> Ideas into impact.</div>
    <div>Built for curious minds and better solutions.</div>
    <div>© 2026 FORGE</div>
</footer>

</body>
</html>
