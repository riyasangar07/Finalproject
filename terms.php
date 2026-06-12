<?php
require __DIR__ . '/includes/db.php';
$page       = 'legal';
$page_title = 'Terms of Use — TruthLens';
require __DIR__ . '/includes/header.php';
?>

  <section class="page-head">
    <span class="badge"><span class="dot"></span> Legal</span>
    <h1>Terms of Use</h1>
    <p class="lede">The plain-language agreement for using TruthLens. By using this site, you accept these terms.</p>
  </section>

  <section class="prose">
    <p class="legal-updated">Last updated: <?= date('F j, Y') ?></p>

    <h2>1. What TruthLens is</h2>
    <p>TruthLens is a free, educational media-literacy tool. It analyzes the <strong>language</strong> of a news story for manipulation patterns and returns a transparent credibility score. It is <strong>not</strong> a fact-checking service and does not verify whether any claim is factually true or false.</p>

    <h2>2. Acceptable use</h2>
    <p>You agree to use TruthLens for lawful, personal, educational purposes. You agree not to:</p>
    <ul class="about-list">
      <li>Use it to harass, defame, or mislead others, or to launder misinformation as "verified".</li>
      <li>Submit content you have no right to submit, or that is unlawful.</li>
      <li>Attempt to disrupt, overload, reverse-engineer for abuse, or gain unauthorized access to the site.</li>
      <li>Present a TruthLens score as definitive proof of truth or falsity to third parties.</li>
    </ul>

    <h2>3. No professional advice</h2>
    <p>Output is provided for general informational purposes only and is not legal, journalistic, medical, financial, or any other kind of professional advice. Always verify important claims with primary sources and qualified professionals.</p>

    <h2>4. "As is", no warranty</h2>
    <p>TruthLens is provided <strong>"as is" and "as available", without warranties of any kind</strong>, express or implied, including accuracy, reliability, fitness for a particular purpose, or uninterrupted availability. Scores are heuristic estimates and can be wrong in both directions — a calmly-worded falsehood may score high, and a clumsily-worded truth may score low.</p>

    <h2>5. Limitation of liability</h2>
    <p>To the fullest extent permitted by law, the operators of TruthLens are not liable for any direct, indirect, incidental, or consequential damages arising from your use of, or reliance on, the site or its output.</p>

    <h2>6. Third-party services</h2>
    <p>When you analyze a URL, the page text is retrieved through a free third-party reader service, and the site loads fonts from Google Fonts. Those providers have their own terms and privacy practices, which are outside our control. See the <a href="privacy.php">Privacy Policy</a> for details.</p>

    <h2>7. Changes</h2>
    <p>These terms may be updated from time to time. Continued use after a change means you accept the revised terms. Material changes will be reflected by the "last updated" date above.</p>

    <div class="prose-cta">
      <a class="btn btn-primary" href="privacy.php">Read the Privacy Policy</a>
      <a class="btn btn-ghost" href="disclaimer.php">See the Disclaimer</a>
    </div>
  </section>

<?php require __DIR__ . '/includes/footer.php'; ?>
