<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Affiliate Ticket-Sales Agreement — Mythos Events</title>
<meta name="description" content="Full contract template governing how ticket-selling affiliates get paid for a Mythos Events show.">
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
    font-family: 'Cinzel', serif; font-weight: 900; font-size: clamp(26px, 5vw, 38px);
    color: var(--white); margin-bottom: 8px; text-shadow: 0 0 40px rgba(107,63,160,0.7);
  }
  .updated { font-size: 13px; color: var(--muted); margin-bottom: 30px; }
  h2 {
    font-family: 'Cinzel', serif; font-size: 18px; color: var(--white);
    margin-top: 36px; margin-bottom: 12px;
  }
  p, li { color: var(--lilac); margin-bottom: 14px; }
  ul, ol { padding-left: 22px; margin-bottom: 14px; }
  li { margin-bottom: 8px; }
  strong { color: var(--white); }
  a { color: var(--purple-lt); }
  .legal-box {
    background: rgba(232,197,71,0.08); border: 1px solid rgba(232,197,71,0.3); border-radius: 14px;
    padding: 24px 26px; margin-bottom: 30px; font-size: 14px;
  }
  .legal-box p:last-child { margin-bottom: 0; }
  .fillable { color: var(--gold); border-bottom: 1px dashed var(--gold); padding: 0 2px; }
  table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 14px; }
  th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid var(--purple-dim); vertical-align: top; }
  th { color: var(--white); font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 0.05em; }
  td { color: var(--muted); }
  .sig-block { display: flex; gap: 40px; margin-top: 16px; flex-wrap: wrap; }
  .sig-block div { flex: 1; min-width: 220px; }
  .sig-line { border-bottom: 1px solid var(--purple-dim); height: 40px; margin-bottom: 6px; }
  .sig-label { font-size: 12px; color: var(--muted); }

  footer { position: relative; z-index: 1; text-align: center; padding: 24px; border-top: 1px solid var(--purple-dim); font-size: 12px; color: rgba(196,168,232,0.35); }
  footer a { color: var(--muted); text-decoration: none; }
  footer a:hover { color: var(--white); }

  @media (max-width: 600px) {
    nav { padding: 0 20px; }
    table, thead, tbody, th, td, tr { display: block; }
    th { border-bottom: none; padding-bottom: 2px; }
    td { border-bottom: none; padding-top: 2px; padding-bottom: 14px; }
    .sig-block { flex-direction: column; }
  }
</style>
</head>
<body>

<nav>
  <a href="/" class="nav-logo">Mythos<span>✦</span>Events</a>
  <a href="/affiliates/agreement.php" class="nav-back">← Back to Plain-Language Summary</a>
</nav>

<main>
  <div class="wrap">
    <div class="eyebrow">Contract Template</div>
    <h1>Affiliate Ticket-Sales Agreement</h1>
    <div class="updated">Template version — last updated December 2026</div>

    <div class="legal-box">
      <p><strong>This is a template, not legal advice.</strong> Mythos Events is not a law firm; have each party's own counsel review this before signing, especially for events outside Arizona, where advertising, sales-tax, and contractor rules may differ.</p>
    </div>

    <p>This Agreement is between the <strong>Organizer</strong> and <strong>Affiliate</strong> named in Schedule A below, for the Event described in Schedule A (the "Event"). This Agreement covers ticket-sales commissions only and is separate from any general Mythos Events member-referral program.</p>

    <h2>1. Definitions</h2>
    <ul>
      <li><strong>Gross Ticket Revenue</strong> — the total amount collected from ticket sales for the Event, before any deduction.</li>
      <li><strong>Processing Fees</strong> — payment-processor and ticketing-platform fees actually charged against Gross Ticket Revenue.</li>
      <li><strong>Net Ticket Revenue</strong> — Gross Ticket Revenue minus Processing Fees.</li>
      <li><strong>Tracked Link/Code</strong> — the unique affiliate link or discount/tracking code issued to Affiliate for the Event.</li>
      <li><strong>Attributed Ticket</strong> — a ticket whose purchase used Affiliate's Tracked Link/Code as the last one used before purchase.</li>
    </ul>

    <h2>2. Commission</h2>
    <p>For each Attributed Ticket, Affiliate earns forty percent (40%) of that ticket's Net Ticket Revenue. There is no cap on the number of tickets or total commission, and no minimum sales requirement.</p>

    <h2>3. Attribution</h2>
    <p>Credit for a sale is determined by the last Tracked Link/Code used before purchase. A sale made without any Tracked Link/Code, or where the record of which link was used is lost or unavailable, cannot be credited to Affiliate after the fact.</p>

    <h2>4. No Exclusivity</h2>
    <p>Affiliate may promote other events or organizers and is under no obligation to sell any minimum number of tickets. This Agreement does not restrict Affiliate's other activities.</p>

    <h2>5. Conduct</h2>
    <p>Affiliate will represent the Event accurately and will not alter the ticket price, issue unauthorized discounts, or use spam, misleading claims, or prohibited advertising methods to promote the Event. Organizer may revoke a Tracked Link/Code for a violation of this section, without affecting commissions already earned on sales made before revocation.</p>

    <h2>6. Payment</h2>
    <p>Organizer will pay all commissions due within fourteen (14) days after the Event, after final ticket counts, refunds, and chargebacks are settled, along with a statement showing which tickets were credited to Affiliate. Commission is not owed on a ticket that is later refunded or charged back.</p>

    <h2>7. Independent Contractor Status</h2>
    <p>Affiliate acts as an independent contractor, not as an employee, partner, or agent of Organizer or Mythos Events. Affiliate is solely responsible for their own taxes on amounts paid under this Agreement; no withholding will be made unless required by law.</p>

    <h2>8. Liability</h2>
    <p>Each party is responsible for their own acts. Neither party is liable to the other for indirect or consequential damages. Nothing in this Agreement limits liability that cannot be limited by law.</p>

    <h2>9. Disputes &amp; Governing Law</h2>
    <p>The parties will first attempt to resolve any dispute informally. Unless Schedule A states otherwise, this Agreement is governed by the laws of the State of Arizona. For events held outside Arizona, the parties should confirm with local counsel whether local law requires different terms.</p>

    <h2>10. Entire Agreement</h2>
    <p>This Agreement, together with Schedule A, is the entire understanding between the parties about ticket-sales commissions for the Event and supersedes prior discussions on that subject. Changes must be in writing and signed by both parties.</p>

    <h2>Schedule A — Event Details</h2>
    <table>
      <tr><th>Field</th><th>Details</th></tr>
      <tr><td>Event name</td><td><span class="fillable">____________________</span></td></tr>
      <tr><td>Date &amp; venue</td><td><span class="fillable">____________________</span></td></tr>
      <tr><td>Organizer (name &amp; contact)</td><td><span class="fillable">____________________</span></td></tr>
      <tr><td>Affiliate (name &amp; contact)</td><td><span class="fillable">____________________</span></td></tr>
      <tr><td>Tracked Link/Code issued</td><td><span class="fillable">____________________</span></td></tr>
      <tr><td>Ticket price(s) / platform used</td><td><span class="fillable">____________________</span></td></tr>
      <tr><td>Overrides to the default commission above (if any)</td><td><span class="fillable">____________________</span></td></tr>
    </table>

    <h2>Signatures</h2>
    <div class="sig-block">
      <div>
        <div class="sig-line"></div>
        <div class="sig-label">Organizer — signature &amp; date</div>
      </div>
      <div>
        <div class="sig-line"></div>
        <div class="sig-label">Affiliate — signature &amp; date</div>
      </div>
    </div>
  </div>
</main>

<footer>
  <p>&copy; 2026 Mythos Events &nbsp;·&nbsp; <a href="mailto:wadehawkins@mythosevents.com">wadehawkins@mythosevents.com</a></p>
</footer>

</body>
</html>
