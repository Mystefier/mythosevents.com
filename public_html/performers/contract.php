<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Talent Performance &amp; Revenue-Share Agreement — Mythos Events</title>
<meta name="description" content="Full contract template governing how talent get paid for a Mythos Events show.">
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
  h3 { font-family: 'Cinzel', serif; font-size: 15px; color: var(--white); margin-top: 20px; margin-bottom: 8px; }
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
  <a href="/performers/agreement.php" class="nav-back">← Back to Plain-Language Summary</a>
</nav>

<main>
  <div class="wrap">
    <div class="eyebrow">Contract Template</div>
    <h1>Talent Performance &amp; Revenue-Share Agreement</h1>
    <div class="updated">Template version — last updated December 2026</div>

    <div class="legal-box">
      <p><strong>This is a template, not legal advice.</strong> It was drafted to clearly express the deal described in the plain-language summary, but Mythos Events is not a law firm and this page does not substitute for review by a licensed attorney in the relevant state — rules on independent-contractor classification, entertainment contracts, and revenue-share disclosures vary by state and venue. Have each party's own counsel review this before signing, especially for events outside Arizona.</p>
    </div>

    <p>This Agreement is between the <strong>Organizer</strong> and <strong>Talent</strong> named in Schedule A below, for the Event described in Schedule A (the "Event").</p>

    <h2>1. Definitions</h2>
    <ul>
      <li><strong>Gross Ticket Revenue</strong> — the total amount collected from ticket sales for the Event, before any deduction.</li>
      <li><strong>Processing Fees</strong> — payment-processor and ticketing-platform fees actually charged against Gross Ticket Revenue.</li>
      <li><strong>Net Ticket Revenue</strong> — Gross Ticket Revenue minus Processing Fees. All percentages in this Agreement apply to Net Ticket Revenue, not Gross Ticket Revenue.</li>
      <li><strong>Talent Pool</strong> — forty-five percent (45%) of Net Ticket Revenue, allocated among all Talent performing at the Event under Section 3.</li>
      <li><strong>Organizer Share</strong> — fifteen percent (15%) of Net Ticket Revenue, payable to Organizer.</li>
      <li><strong>Seller's Share</strong> — forty percent (40%) of the Net Ticket Revenue attributable to a specific ticket, payable to whichever Affiliate's tracked link or code was used to sell that specific ticket.</li>
      <li><strong>Stage Minutes</strong> — the performance length, in minutes, allotted to a given Talent at the Event as stated in Schedule A.</li>
      <li><strong>Unattributed Ticket</strong> — a ticket sold with no tracked Affiliate link or code attached to it.</li>
    </ul>

    <h2>2. The Split</h2>
    <p>For every ticket sold to the Event, Net Ticket Revenue attributable to that ticket is divided: 45% to the Talent Pool, 15% to the Organizer Share, and 40% to the Seller's Share. These three percentages always total 100% of Net Ticket Revenue and do not change based on who sold a given ticket or how the Talent Pool is divided among multiple Talent.</p>

    <h2>3. Dividing the Talent Pool</h2>
    <p>Where more than one act performs at the Event, each Talent's share of the Talent Pool equals that Talent's Stage Minutes divided by the total Stage Minutes of all Talent at the Event, unless Schedule A states a different allocation for this Event. A Talent's share of the Talent Pool is unaffected by who sells any given ticket.</p>
    <p>If a Talent performs for materially more or less time than the Stage Minutes stated in Schedule A, Organizer and the affected Talent will adjust that Talent's Talent Pool share to reflect actual Stage Minutes performed, unless the shortfall was a cancellation governed by Section 6.</p>

    <h2>4. Selling Your Own Tickets</h2>
    <p>Any Talent may register as an Affiliate for the Event and receive a personal tracked link or code. For any ticket sold using that Talent's own tracked link or code, that Talent receives the Seller's Share (40%) for that ticket <strong>in addition to</strong> their ordinary Talent Pool share under Section 3, which is not reduced or otherwise affected by this.</p>

    <h2>5. Unattributed Tickets</h2>
    <p>For Unattributed Tickets, the Seller's Share (40%) that would otherwise go to an Affiliate is instead paid to the Organizer, unless Schedule A states a different default for this Event. The parties acknowledge this default and may change it in Schedule A if they prefer another arrangement (for example, folding it back into the Talent Pool).</p>

    <h2>6. Cancellation &amp; No-Shows</h2>
    <p>If Talent cancels without reasonable advance notice (or fails to appear) and does not perform their allotted Stage Minutes, Talent forfeits their Talent Pool share for the Event. Any Seller's Share already earned on tickets that Talent personally sold prior to cancellation is unaffected and remains payable. "Reasonable advance notice" and any makeup/rescheduling terms may be specified in Schedule A.</p>

    <h2>7. Payment</h2>
    <p>Organizer will pay all amounts due under this Agreement within fourteen (14) days after the Event, after final ticket counts, refunds, and chargebacks are settled, along with a statement showing how each amount was calculated.</p>

    <h2>8. Independent Contractor Status</h2>
    <p>Talent performs as an independent contractor, not as an employee, partner, or agent of Organizer or Mythos Events. Talent is solely responsible for their own taxes on amounts paid under this Agreement; no withholding will be made unless required by law.</p>

    <h2>9. Promotional Use</h2>
    <p>Talent grants Organizer and Mythos Events a non-exclusive license to use Talent's name, likeness, and performance footage/photos from the Event for promoting the Event and future Mythos Events shows, unless Talent opts out in writing before the Event.</p>

    <h2>10. Liability</h2>
    <p>Each party is responsible for their own acts and equipment. Neither party is liable to the other for indirect or consequential damages. Nothing in this Agreement limits liability that cannot be limited by law.</p>

    <h2>11. Disputes &amp; Governing Law</h2>
    <p>The parties will first attempt to resolve any dispute informally. Unless Schedule A states otherwise, this Agreement is governed by the laws of the State of Arizona. For events held outside Arizona, the parties should confirm with local counsel whether local law requires different terms.</p>

    <h2>12. Entire Agreement</h2>
    <p>This Agreement, together with Schedule A, is the entire understanding between the parties about payment for the Event and supersedes prior discussions on that subject. Changes must be in writing and signed by both parties.</p>

    <h2>Schedule A — Event Details</h2>
    <table>
      <tr><th>Field</th><th>Details</th></tr>
      <tr><td>Event name</td><td><span class="fillable">____________________</span></td></tr>
      <tr><td>Date &amp; venue</td><td><span class="fillable">____________________</span></td></tr>
      <tr><td>Organizer (name &amp; contact)</td><td><span class="fillable">____________________</span></td></tr>
      <tr><td>Talent (name/act &amp; contact)</td><td><span class="fillable">____________________</span></td></tr>
      <tr><td>Talent's allotted Stage Minutes</td><td><span class="fillable">____________________</span></td></tr>
      <tr><td>Other acts on the bill &amp; their Stage Minutes (if any)</td><td><span class="fillable">____________________</span></td></tr>
      <tr><td>Ticket price(s) / platform used</td><td><span class="fillable">____________________</span></td></tr>
      <tr><td>Overrides to the default splits above (if any)</td><td><span class="fillable">____________________</span></td></tr>
    </table>

    <h2>Signatures</h2>
    <div class="sig-block">
      <div>
        <div class="sig-line"></div>
        <div class="sig-label">Organizer — signature &amp; date</div>
      </div>
      <div>
        <div class="sig-line"></div>
        <div class="sig-label">Talent — signature &amp; date</div>
      </div>
    </div>
  </div>
</main>

<footer>
  <p>&copy; 2026 Mythos Events &nbsp;·&nbsp; <a href="mailto:wadehawkins@mythosevents.com">wadehawkins@mythosevents.com</a></p>
</footer>

</body>
</html>
