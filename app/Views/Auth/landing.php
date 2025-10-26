<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Data Collection Confirmation</title>
  <meta name="description" content="Your data has been collected and saved successfully. Thank you." />
  <style>
    :root {
      --bg: #0b1020;
      --card: #141a32;
      --accent: #4caf50; /* green for success */
      --text: #e7eaf6;
      --muted: #aab4d0;
      --ring: rgba(76, 175, 80, 0.45);
    }

    * { box-sizing: border-box; }
    html, body {
      margin: 0;
      height: 100%;
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto;
      background: radial-gradient(circle at 20% -10%, rgba(76,175,80,0.15), transparent 40%),
                  radial-gradient(circle at 90% 10%, rgba(68,119,255,0.15), transparent 40%),
                  var(--bg);
      color: var(--text);
    }

    .page {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding:  obyte: 6vh;
    }

    .card {
      width: min(700px, 90%);
      background: linear-gradient(135deg, rgba(20,26,50,0.95), rgba(20,26,50,0.85));
      border: 1px solid rgba(255,255,255,0.08);
      border-radius: 16px;
      padding: 32px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.35);
      position: relative;
      overflow: hidden;
    }

    .halo {
      position: absolute;
      width: 210px;
      height: 210px;
      background: radial-gradient(circle, rgba(76,175,80,0.35), transparent 60%);
      filter: blur(2px);
      top: -60px;
      right: -60px;
      border-radius: 50%;
      pointer-events: none;
    }

    h1 {
      font-size: 2rem;
      margin: 0 0 8px;
      letter-spacing: .2px;
    }

    p {
      color: var(--muted);
      line-height: 1.6;
      margin: 0 0 20px;
    }

    .status {
      display: inline-flex;
      align-items: center;
      gap: 0.55em;
      padding: 8px 12px;
      border-radius: 999px;
      background: rgba(76,175,80,0.15);
      color: #d6f5d0;
      border: 1px solid rgba(76,175,80,0.4);
      font-weight: 600;
      font-size: 0.95rem;
    }

    .icon {
      display: inline-grid;
      place-items: center;
      width: 22px;
      height: 22px;
      border-radius: 50%;
      background: #2e8b57;
      color: white;
      font-weight: bold;
      font-size: 12px;
    }

    .cta {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 12px 16px;
      border-radius: 8px;
      border: 1px solid rgba(255,255,255,0.15);
      color: #fff;
      text-decoration: none;
      background: linear-gradient(135deg, #1f2a6a 0%, #0f1a4a 100%);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .cta.primary {
      background: linear-gradient(135deg, #2e9e57 0%, #1e7a40 100%);
      border: 1px solid rgba(46,158,87,0.8);
      box-shadow: 0 6px 18px rgba(46,158,87,0.5);
    }

    .cta:hover {
      transform: translateY(-1px);
      box-shadow: 0 6px 16px rgba(0,0,0,0.25);
    }

    .footer-note {
      margin-top: 20px;
      font-size: 0.9rem;
      color: var(--muted);
    }

    @media (max-width: 520px) {
      .card { padding: 22px; }
      h1 { font-size: 1.5rem; }
    }
  </style>
</head>
<body>
  <main class="page" aria-label="Data collection confirmation">
    <section class="card" role="region" aria-label="Confirmation card">
      <span class="halo" aria-hidden="true"></span>

      <div class="status" aria-live="polite">
        <span class="icon" aria-label="Success">✓</span>
        Data secured & saved
      </div>

      <h1>Thank you! Your data has been collected and saved successfully.</h1>
      <!-- <p>
        We appreciate your trust. Your information has been securely stored and is now available
        for processing within our system. If you have any questions about how your data is used
        or how to access it, please review our privacy policy or contact support.
      </p> -->

      <p class="footer-note">
        Tip: You can navigate to your dashboard to view your saved data and manage preferences.
      </p>

      <div style="margin-top: 16px;">
        <a href="https://www.chstjega.edu.ng" class="cta primary" role="button" aria-label="Go to dashboard">
          Go to our site
        </a>
        <a href="/privacy" class="cta" style="margin-left: 12px;" aria-label="View privacy policy">
          Privacy Policy
        </a>
      </div>
    </section>
  </main>
</body>
</html>