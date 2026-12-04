<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>How Affiliate Payouts Work — Mythos Events</title>
<meta name="description" content="A plain-language explanation of how ticket-selling affiliates get paid for a Mythos Events show.">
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
    .split-row { flex-direction: column; }
  }
</style>
</head>
<body>

<nav>
  <a href="/" class="nav-logo">Mythos<span>✦</span>Events</a>
  <a href="/affiliates/" class="nav-back">← Back to Affiliates</a>
</nav>

<main>
  <div class="wrap">
    <div class="eyebrow">For Ticket-Selling Affiliates</div>
    <h1>How Affiliate Payouts Work</h1>
    <div class="updated">Plain-language summary — last updated December 2026 · <a href="/affiliates/contract.php">see the full contract →</a></div>

    <div class="summary-box">
      <p><strong>The short version:</strong> every ticket sold through your personal tracked link earns you 40% of what that ticket brought in, after processing fees. No cap, no minimum, paid out after the event. This is separate from the general member-referral link on your dashboard — this is specifically about selling tickets to a priced event.</p>
    </div>

    <h2>The Split</h2>
    <p>Once a ticket's money comes in and payment-processing fees are taken out, that ticket's <strong>Net Ticket Revenue</strong> splits three ways:</p>
    <div class="split-row">
      <div class="split-chip"><span class="pct">40%</span><span class="label">You, if it was your link</span></div>
      <div class="split-chip"><span class="pct">45%</span><span class="label">The talent on stage</span></div>
      <div class="split-chip"><span class="pct">15%</span><span class="label">The organizer</span></div>
    </div>
    <p>The 40% follows the ticket, not a person — it goes to whoever's tracked link or code the buyer actually used. If a ticket wasn't sold through anyone's specific link, that 40% goes to the Organizer instead, since no affiliate did the work of selling it.</p>

    <h2>Who Credit Goes To</h2>
    <p>If a buyer only ever used your link, you get full credit. If they clicked more than one affiliate's link before buying, the <strong>last link used before purchase</strong> gets the credit — the standard most ticketing platforms use. Talent members are also allowed to register as their own affiliate and earn this same 40% on tickets they sell themselves.</p>

    <h2>No Exclusivity</h2>
    <p>You're free to promote other events, other organizers, or nothing at all — there's no requirement to sell any minimum number of tickets, and no penalty for selling zero.</p>

    <h2>What's Expected of You</h2>
    <ul>
      <li>Promote honestly — no false claims about the event, no spam, and no altering the ticket price or running your own unauthorized discount without the organizer's sign-off.</li>
      <li>Use the tracked link/code you're given so sales are correctly attributed to you — sales made without it can't be credited after the fact.</li>
    </ul>

    <h2>When You Get Paid</h2>
    <p>Payouts go out within 14 days of the event, after refunds and chargebacks are settled, with a breakdown of which tickets were credited to you.</p>

    <div class="note-box">
      <p><strong>This page is a summary, not the agreement itself.</strong> The actual terms are in the <a href="/affiliates/contract.php">full Affiliate Agreement</a> — if the two ever conflict, the full contract controls.</p>
    </div>

    <div class="cta-row">
      <p>Questions about a specific event's split? Reach out at <a href="mailto:wadehawkins@mythosevents.com">wadehawkins@mythosevents.com</a>.</p>
    </div>
  </div>
</main>

<footer>
  <p>&copy; 2026 Mythos Events &nbsp;·&nbsp; <a href="mailto:wadehawkins@mythosevents.com">wadehawkins@mythosevents.com</a></p>
</footer>

</body>
</html>
