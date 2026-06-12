<?php
require __DIR__ . '/includes/db.php';
$page       = 'legal';
$page_title = 'Privacy Policy — TruthLens';
require __DIR__ . '/includes/header.php';
?>

  <section class="page-head">
    <span class="badge"><span class="dot"></span> Legal</span>
    <h1>Privacy Policy</h1>
    <p class="lede">TruthLens is built to need as little of your data as possible. Here's exactly what happens to what you type.</p>
  </section>

  <section class="prose">
    <p class="legal-updated">Last updated: <?= date('F j, Y') ?></p>

    <h2>The short version</h2>
    <ul class="about-list">
      <li>No account, no login, no advertising, no tracking pixels.</li>
      <li>Analysis runs <strong>in your browser</strong> — your text is not sent anywhere to be scored.</li>
      <li>When you click <em>Analyze</em>, a copy of that story is saved to a database <strong>on this site</strong> so it appears in your History. You can delete it anytime.</li>
    </ul>

    <h2>What we store</h2>
    <p>When you run a full analysis, the following is written to a local SQLite database on the server hosting this site:</p>
    <ul class="about-list">
      <li>The submitted text (truncated), a short snippet, the credibility score and band, the verdict, and the list of detected signals.</li>
      <li>The source label (the domain you analyzed, or "Pasted text") and a timestamp.</li>
    </ul>
    <p>We do <strong>not</strong> store names, email addresses, IP-based profiles, or any account information, because there are no accounts. History is shared by anyone using this installation of the site, and any entry can be removed from the <a href="history.php">History</a> page (single delete or "Clear all").</p>

    <h2>What we don't do</h2>
    <p>No cookies are set for tracking. We do not sell, rent, or share submitted content with advertisers or data brokers. There is no behavioral profiling.</p>

    <h2>Third-party services</h2>
    <ul class="about-list">
      <li><strong>URL reader (optional):</strong> If you analyze a URL, the link is sent to a free third-party reader service to fetch the article text. Only do this with links you're comfortable sharing with that service.</li>
      <li><strong>Google Fonts:</strong> The site loads web fonts from Google's CDN, which may receive your IP address as part of a normal request. You can self-host the fonts to avoid this.</li>
    </ul>

    <h2>Data retention &amp; your control</h2>
    <p>Stored searches remain until deleted. You can remove any single entry, or wipe the entire history, from the History page at any time. Deleting an entry permanently removes it from the database.</p>

    <h2>Children's privacy</h2>
    <p>TruthLens is a general-audience educational tool and is not directed at children under 13. It does not knowingly collect personal information from anyone.</p>

    <h2>Contact</h2>
    <p>Questions about privacy? See the <a href="contact.php">Contact</a> page.</p>

    <div class="prose-cta">
      <a class="btn btn-primary" href="terms.php">Read the Terms of Use</a>
      <a class="btn btn-ghost" href="history.php">Manage your history</a>
    </div>
  </section>

<?php require __DIR__ . '/includes/footer.php'; ?>
