<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>How Getting Paid Works — Talent — Mythos Events</title>
<meta name="description" content="A plain-language explanation of how ticket revenue is split between talent, organizers, and affiliates at a Mythos Events show.">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;900&family=Cinzel+Decorative:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  :root {
    --midnight:   #0D0B1A;
    --card:       #201C32;
    --purple:     #6B3FA0;
    --purple-lt:  #9B6FD0;
    --purple-dim: rgba(107,63,160,0.25);
    --gold:       #E8C547;
    --lilac:      #C4A8E8;
    --white:      #FFFFFF;
    --muted:      rgba(196,168,232,0.6);
  }
  html { scroll-behavior: smooth; }
  body {
    background: var(--midnight); color: var(--lilac);
    font-family: 'Inter', sans-serif; font-size: 16px; line-height: 1.75;
    min-height: 100vh; display: flex; flex-direction: column; overflow-x: hidden;
  }
  nav {
    padding: 0 40px; height: 68px; display: flex; align-items: center; justify-content: space-between;
    background: rgba(13,11,26,0.95); border-bottom: 1px solid var(--purple-dim);
  }
  .nav-logo { font-family: 'Cinzel', serif; font-weight: 900; font-size: 20px; color: var(--white); letter-spacing: 0.05em; text-decoration: none; }
  .nav-logo span { color: var(--gold); }
  .nav-back { font-size: 13px; color: var(--muted); text-decoration: none; letter-spacing: 0.08em; }
  .nav-back:hover { color: var(--white); }

  main { flex: 1; }
  .wrap { max-width: 760px; margin: 0 auto; padding: 60px 24px 80px; }
  .eyebrow { font-family: 'Cinzel Decorative', serif; font-size: 10px; letter-spacing: 0.4em; color: var(--purple-lt); margin-bottom: 16px; }
  h1 {
    font-family: 'Cinzel', serif; font-weight: 900; font-size: clamp(30px, 5vw, 44px);
    color: var(--white); margin-bottom: 8px; text-shadow: 0 0 40px rgba(107,63,160,0.7);
  }
  .updated { font-size: 13px; color: var(--muted); margin-bottom: 44px; }
  h2 {
    font-family: 'Cinzel', serif; font-size: 20px; color: var(--white);
    margin-top: 40px; margin-bottom: 14px;
  }
  p, li { color: var(--lilac); margin-bottom: 14px; }
  ul, ol { padding-left: 22px; margin-bottom: 14px; }
  li { margin-bottom: 8px; }
  strong { color: var(--white); }
  a { color: var(--purple-lt); }
  .summary-box {
    background: var(--card); border: 1px solid var(--purple-dim); border-radius: 14px;
    padding: 26px 28px; margin-bottom: 8px;
  }
  .summary-box p:last-child { margin-bottom: 0; }
  .note-box {
    background: rgba(232,197,71,0.08); border: 1px solid rgba(232,197,71,0.3); border-radius: 14px;
    padding: 20px 24px; margin: 20px 0; font-size: 14px;
  }
  .note-box p:last-child { margin-bottom: 0; }
  table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 14px; }
  th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid var(--purple-dim); vertical-align: top; }
  th { color: var(--white); font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 0.05em; }
  td { color: var(--muted); }
  .split-row { display: flex; gap: 16px; margin-bottom: 20px; flex-wrap: wrap; }
  .split-chip {
    flex: 1; min-width: 140px; background: var(--card); border: 1px solid var(--purple-dim);
    border-radius: 12px; padding: 18px; text-align: center;
  }
  .split-chip .pct { font-family: 'Cinzel', serif; font-size: 28px; color: var(--gold); display: block; }
  .split-chip .label { font-size: 13px; color: var(--muted); margin-top: 4px; }
  .cta-row { margin-top: 48px; padding-top: 24px; border-top: 1px solid var(--purple-dim); }

  footer { position: relative; z-index: 1; text-align: center; padding: 24px; border-top: 1px solid var(--purple-dim); font-size: 12px; color: rgba(196,168,232,0.35); }
  footer a { color: var(--muted); text-decoration: none; }
  footer a:hover { color: var(--white); }

  @media (max-width: 600px) {
    nav { padding: 0 20px; }
    table, thead, tbody, th, td, tr { display: block; }
    th { border-bottom: none; padding-bottom: 2px; }
    td { border-bottom: none; padding-top: 2px; padding-bottom: 14px; }
    .split-row { flex-direction: column; }
  }
</style>
</head>
<body>

<nav>
  <a href="/" class="nav-logo">Mythos<span>✦</span>Events</a>
  <a href="/performers/" class="nav-back">← Back to Talent</a>
</nav>

<main>
  <div class="wrap">
    <div class="eyebrow">For Performers &amp; Talent</div>
    <h1>How Getting Paid Works</h1>
    <div class="updated">Plain-language summary — last updated December 2026 · <a href="/performers/contract.php">see the full contract →</a></div>

    <div class="summary-box">
      <p><strong>The short version:</strong> every ticket's money gets split three ways — a pool for all the talent on stage, a share for whoever organized the show, and a share for whoever sold that particular ticket. Your piece of the talent pool is based on how much of the show was yours. Sell tickets yourself and you earn extra on top of that.</p>
    </div>

    <h2>The Split</h2>
    <p>Once ticket revenue comes in and payment-processing fees are taken out, what's left (<strong>Net Ticket Revenue</strong>) is split three ways for every single ticket:</p>
    <div class="split-row">
      <div class="split-chip"><span class="pct">45%</span><span class="label">Talent Pool</span></div>
      <div class="split-chip"><span class="pct">15%</span><span class="label">Organizer</span></div>
      <div class="split-chip"><span class="pct">40%</span><span class="label">Whoever sold that ticket</span></div>
    </div>
    <p>That 40% isn't a fixed person — it follows the ticket. If an affiliate sold it, the affiliate gets it. If <strong>you</strong> sold it (using your own tracked link), <strong>you</strong> get it, on top of your normal talent-pool share.</p>

    <h2>How the Talent Pool Is Divided</h2>
    <p>If you're the only act, the whole 45% is yours. If there are multiple acts on the same bill, the 45% talent pool is split <strong>by stage time</strong> — the more of the show you held, the bigger your slice. Specifically: your share of the pool equals your minutes on stage divided by everyone's total minutes on stage.</p>
    <p>If a show needs a different split for some reason (a guest appearance that isn't about stage time, for example), that gets written into the event's Schedule A instead of relying on this default — but stage-time is the standard unless the contract says otherwise.</p>

    <h2>Sell Your Own Tickets, Earn More</h2>
    <p>You're always welcome — and encouraged — to sell tickets to your own audience using your own tracked link. For every ticket you personally sell this way, you get the full 40% seller's cut for that ticket, <strong>in addition to</strong> your normal talent-pool share. Your talent-pool share doesn't change based on who sold what; the 40% is simply extra on top.</p>

    <h2>Worked Example</h2>
    <p>Say a show sells $1,000 in tickets after fees (Net Ticket Revenue), with three acts: a 60-minute headliner (A), and two 30-minute acts (B and C) — 120 minutes of stage time total.</p>
    <table>
      <tr><th>Who</th><th>Stage time</th><th>Talent pool share</th><th>If they also sold tickets</th></tr>
      <tr><td>Act A</td><td>60 min (50%)</td><td>$225 (50% of $450)</td><td>+40% of whatever they personally sold</td></tr>
      <tr><td>Act B</td><td>30 min (25%)</td><td>$112.50 (25% of $450)</td><td>+40% of whatever they personally sold</td></tr>
      <tr><td>Act C</td><td>30 min (25%)</td><td>$112.50 (25% of $450)</td><td>+40% of whatever they personally sold</td></tr>
      <tr><td>Organizer</td><td>—</td><td>$150 flat (15%)</td><td>—</td></tr>
    </table>
    <p>So if Act B personally sold $200 of that $1,000 in tickets through their own link, Act B's total for the night is their normal $112.50 <em>plus</em> 40% of $200 ($80) — $192.50 total, without touching anyone else's share.</p>

    <h2>When You Get Paid</h2>
    <p>Payouts go out within 14 days of the event, once final ticket numbers and any refunds are settled. You'll get a simple breakdown showing your stage-time share and (if applicable) your seller's bonus.</p>

    <h2>What's Expected of You</h2>
    <ul>
      <li>Show up and perform the set length you agreed to — your pay is tied to that stage-time number, so changing your set length changes your share and needs to be agreed on ahead of time, not decided on the night.</li>
      <li>If you cancel without reasonable notice, you give up your talent-pool share for that show (see the full contract for specifics).</li>
      <li>Promoting the show yourself is optional, not required — but it's the one thing that directly earns you more.</li>
    </ul>

    <div class="note-box">
      <p><strong>This page is a summary, not the agreement itself.</strong> It's written to be easy to read, not to cover every situation. The actual terms you're agreeing to are in the <a href="/performers/contract.php">full Talent Performance &amp; Revenue-Share Agreement</a> — if the two ever conflict, the full contract controls.</p>
    </div>

    <div class="cta-row">
      <p>Questions about a specific show's split? Reach out at <a href="mailto:wadehawkins@mythosevents.com">wadehawkins@mythosevents.com</a>.</p>
    </div>
  </div>
</main>

<footer>
  <p>&copy; 2026 Mythos Events &nbsp;·&nbsp; <a href="mailto:wadehawkins@mythosevents.com">wadehawkins@mythosevents.com</a></p>
</footer>

</body>
</html>
