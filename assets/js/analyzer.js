/* =======================================================================
   TruthLens analysis engine  (v2 — comprehensive, 100% free / no API key)
   - Client-side heuristics scoring LINGUISTIC manipulation patterns.
   - Optional source-domain reputation check (bundled, offline).
   - Returns a credibility score 0-100 plus the signals behind it.
   ======================================================================= */
(function (global) {
  "use strict";

  /* ---- Lexicons ---- */
  const LEX = {
    clickbait: [
      "you won't believe", "you wont believe", "what happens next", "will shock you",
      "shocking", "mind-blowing", "mind blowing", "jaw-dropping", "this one trick",
      "one weird trick", "doctors hate", "they don't want you to know",
      "they dont want you to know", "the truth about", "number will surprise you",
      "gone wrong", "must see", "must watch", "before it's deleted", "before its deleted",
      "what they found will", "the reason why will", "blow your mind"
    ],
    fear: [
      "dangerous", "deadly", "warning", "terrifying", "catastrophe", "disaster",
      "crisis", "threat", "epidemic", "destroy", "collapse", "panic", "killer",
      "lethal", "alarming", "horrifying", "doom", "apocalypse", "nightmare", "fatal"
    ],
    urgency: [
      "act now", "before it's too late", "before its too late", "urgent", "immediately",
      "right now", "don't wait", "dont wait", "last chance", "limited time",
      "share before", "deleted soon", "going viral", "breaking", "hurry", "spread the word"
    ],
    absolutes: [
      "always", "never", "everyone", "no one", "nobody", "all of them",
      "100%", "completely", "totally", "guaranteed", "undeniable", "proven fact",
      "without a doubt", "definitely", "cure", "miracle", "instantly", "overnight",
      "every single", "absolutely", "the only way"
    ],
    conspiracy: [
      "mainstream media won't", "mainstream media wont", "wake up", "sheeple",
      "they are hiding", "cover-up", "cover up", "the elite", "deep state",
      "globalist", "new world order", "what the government", "big pharma",
      "they don't want", "they dont want", "secret agenda", "hidden truth",
      "plandemic", "false flag", "do your own research", "open your eyes",
      "follow the money", "puppet masters", "controlled by"
    ],
    vagueSource: [
      "scientists say", "experts say", "experts claim", "studies show", "sources say",
      "doctors say", "research shows", "people are saying", "it is said",
      "reportedly", "rumor has it", "a friend told me", "some say", "many believe",
      "according to reports", "insiders reveal", "word on the street", "allegedly",
      "anonymous source", "a study found that"
    ],
    emotion: [
      "outrageous", "disgusting", "heartbreaking", "infuriating", "evil", "vile",
      "horrible", "tragic", "shameful", "disgraceful", "appalling", "sickening",
      "betrayed", "furious", "heroic", "unbelievable", "incredible", "stunning",
      "devastating", "explosive", "bombshell", "slammed", "destroyed", "obliterated",
      "humiliated", "epic", "savage", "brutal"
    ],
    divisive: [
      "us vs them", "them vs us", "real americans", "real patriots", "the enemy",
      "traitors", "corrupt politicians", "the establishment", "those people",
      "radical", "extremist", "libtard", "snowflake", "fascist", "communist",
      "brainwashed", "puppet", "lapdog", "shill", "fake news media", "enemy of the people"
    ],
    // markers that *raise* credibility
    credible: [
      "according to", "published in", "study found", "data shows", "percent",
      "researchers at", "university", "department of", "ministry of", "professor",
      "peer-reviewed", "peer reviewed", "official statement", "spokesperson",
      "reuters", "associated press", "the lancet", "nature", "journal",
      "court documents", "press release", "annual report", "census", "survey of",
      "said in a statement", "told reporters", "data from"
    ]
  };

  // Detector metadata (also renders the signals showcase section)
  const SIGNALS = [
    { key: "clickbait",  ico: "🎣", title: "Clickbait phrasing",     desc: "Curiosity-gap hooks engineered to make you click before you think." },
    { key: "caps",       ico: "🔊", title: "Shouting in CAPS",       desc: "Excessive capital letters used to fake urgency and intensity." },
    { key: "punct",      ico: "❗", title: "Punctuation spam",       desc: "Strings of !!! and ??? that manufacture emotional pressure." },
    { key: "fear",       ico: "😱", title: "Fear & threat language", desc: "Words designed to trigger alarm and shut down calm reasoning." },
    { key: "urgency",    ico: "⏳", title: "False urgency",          desc: "“Act now / share before it's deleted” pressure to bypass scrutiny." },
    { key: "absolutes",  ico: "💯", title: "Absolute claims",        desc: "“Always / never / 100% / miracle cure” — real reporting rarely is." },
    { key: "conspiracy", ico: "🕳️", title: "Conspiracy framing",     desc: "“They're hiding the truth” narratives that resist verification." },
    { key: "vagueSource",ico: "👻", title: "Vague sourcing",         desc: "“Experts say / studies show” with no nameable, checkable source." },
    { key: "emotion",    ico: "🎭", title: "Emotional loading",      desc: "Loaded adjectives (“bombshell”, “disgusting”) that bypass logic." },
    { key: "divisive",   ico: "⚔️", title: "Divisive us-vs-them",    desc: "Tribal framing that turns an issue into an enemy to be defeated." },
    { key: "credible",   ico: "✅", title: "Credibility markers",    desc: "Named sources, institutions and data that can be independently checked." },
    { key: "source",     ico: "🏷️", title: "Source reputation",      desc: "When you paste a URL, the domain is checked against known sources." }
  ];

  /* ---- Bundled source-reputation database (offline, no network) ----
     NOTE: lists are illustrative and not exhaustive. Absence ≠ a verdict. */
  const DOMAINS = {
    satire: {
      delta: -28, ico: "🃏", label: "Satire / parody site",
      desc: "This domain publishes satire or parody — its stories are not literal news.",
      list: ["theonion.com", "babylonbee.com", "clickhole.com", "thedailymash.co.uk",
             "thebeaverton.com", "waterfordwhispersnews.com", "newsthump.com", "thehardtimes.net",
             "reductress.com", "thespoof.com", "private-eye.co.uk"]
    },
    low: {
      delta: -30, ico: "🚫", label: "Known low-credibility source",
      desc: "Independent fact-checkers have repeatedly flagged this domain for false or misleading content.",
      list: ["infowars.com", "naturalnews.com", "yournewswire.com", "newspunch.com",
             "beforeitsnews.com", "worldnewsdailyreport.com", "react365.com", "empirenews.net",
             "nationalreport.net", "huzlers.com", "now8news.com"]
    },
    high: {
      delta: +20, ico: "🛡️", label: "Generally reliable source",
      desc: "An established outlet with editorial standards. Still read critically — reliable sources can err.",
      list: ["reuters.com", "apnews.com", "bbc.com", "bbc.co.uk", "npr.org", "pbs.org",
             "nature.com", "science.org", "thelancet.com", "nasa.gov", "who.int",
             "nytimes.com", "washingtonpost.com", "theguardian.com", "economist.com",
             "bloomberg.com", "wsj.com", "ft.com", "aljazeera.com", "cnn.com", "abc.net.au"]
    }
  };

  function lookupDomain(rawHost) {
    if (!rawHost) return null;
    let host = String(rawHost).toLowerCase().trim()
      .replace(/^https?:\/\//, "").replace(/^www\./, "").split("/")[0];
    for (const [tier, info] of Object.entries(DOMAINS)) {
      if (info.list.some(d => host === d || host.endsWith("." + d))) {
        return { tier, host, delta: info.delta, ico: info.ico, label: info.label, desc: info.desc };
      }
    }
    return { tier: "unknown", host, delta: 0, ico: "🌐", label: "Unrecognized source",
      desc: "Not in our reference list — judge it on the content signals below and verify independently." };
  }

  function countMatches(text, phrases) {
    const lower = text.toLowerCase();
    const hits = [];
    for (const p of phrases) {
      let idx = lower.indexOf(p);
      while (idx !== -1) { hits.push({ phrase: p, index: idx }); idx = lower.indexOf(p, idx + p.length); }
    }
    return hits;
  }

  /* ---- Flesch reading ease (rough) — extreme values can signal manipulation ---- */
  function readingEase(text, words, sentences) {
    if (!words || !sentences) return null;
    const syll = words.reduce((s, w) => s + Math.max(1, (w.toLowerCase().match(/[aeiouy]+/g) || []).length), 0);
    return Math.round(206.835 - 1.015 * (words.length / sentences) - 84.6 * (syll / words.length));
  }

  function analyze(rawText, opts) {
    opts = opts || {};
    const text = (rawText || "").trim();
    const words = text.split(/\s+/).filter(Boolean);
    const wordCount = words.length;
    const sentences = (text.match(/[.!?]+(\s|$)/g) || []).length || 1;

    const det = {};
    ["clickbait","fear","urgency","absolutes","conspiracy","vagueSource","emotion","divisive","credible"]
      .forEach(k => det[k] = countMatches(text, LEX[k]));

    const capsWords = words.filter(w => /^[A-Z]{4,}$/.test(w.replace(/[^A-Za-z]/g, "")));
    det.caps = capsWords.map(w => ({ phrase: w, index: text.indexOf(w) }));

    const punctMatches = (text.match(/[!?]{2,}/g) || []);
    det.punct = punctMatches.map(p => ({ phrase: p, index: text.indexOf(p) }));

    let score = 100;
    const found = [];
    const flaggedPhrases = new Set();

    const RULES = [
      { key: "conspiracy", base: 22, extra: 8, max: 40, sev: "bad" },
      { key: "clickbait",  base: 16, extra: 7, max: 32, sev: "bad" },
      { key: "divisive",   base: 14, extra: 6, max: 30, sev: "bad" },
      { key: "urgency",    base: 11, extra: 5, max: 26, sev: "bad" },
      { key: "vagueSource",base: 12, extra: 5, max: 26, sev: "warn" },
      { key: "emotion",    base: 7,  extra: 3, max: 24, sev: "warn" },
      { key: "absolutes",  base: 9,  extra: 4, max: 24, sev: "warn" },
      { key: "fear",       base: 8,  extra: 3, max: 22, sev: "warn" }
    ];

    for (const r of RULES) {
      const hits = det[r.key];
      if (hits.length) {
        const penalty = Math.min(r.max, r.base + (hits.length - 1) * r.extra);
        score -= penalty;
        hits.forEach(h => flaggedPhrases.add(h.phrase));
        const meta = SIGNALS.find(s => s.key === r.key);
        found.push({ sev: r.sev, ico: meta.ico, title: meta.title,
          detail: `${hits.length} match${hits.length > 1 ? "es" : ""} · −${penalty} credibility` });
      }
    }

    if (det.caps.length) {
      const ratio = wordCount ? det.caps.length / wordCount : 0;
      const penalty = Math.min(20, Math.round(6 + ratio * 80));
      score -= penalty;
      det.caps.forEach(h => flaggedPhrases.add(h.phrase));
      found.push({ sev: ratio > 0.08 ? "bad" : "warn", ico: "🔊", title: "Shouting in CAPS",
        detail: `${det.caps.length} all-caps word${det.caps.length > 1 ? "s" : ""} · −${penalty} credibility` });
    }

    if (det.punct.length) {
      const penalty = Math.min(16, 5 + (det.punct.length - 1) * 4);
      score -= penalty;
      found.push({ sev: "warn", ico: "❗", title: "Punctuation spam",
        detail: `${det.punct.length} burst${det.punct.length > 1 ? "s" : ""} of !!! / ??? · −${penalty} credibility` });
    }

    if (det.credible.length) {
      const bonus = Math.min(20, 5 + (det.credible.length - 1) * 4);
      score += bonus;
      const meta = SIGNALS.find(s => s.key === "credible");
      found.push({ sev: "good", ico: meta.ico, title: meta.title,
        detail: `${det.credible.length} marker${det.credible.length > 1 ? "s" : ""} · +${bonus} credibility` });
    }

    // ---- Optional source-domain reputation ----
    let domainInfo = null;
    if (opts.domain) {
      domainInfo = lookupDomain(opts.domain);
      if (domainInfo && domainInfo.delta !== 0) {
        score += domainInfo.delta;
        const sev = domainInfo.delta > 0 ? "good" : "bad";
        found.unshift({ sev, ico: domainInfo.ico, title: "Source: " + domainInfo.label,
          detail: `${domainInfo.host} · ${domainInfo.delta > 0 ? "+" : ""}${domainInfo.delta} credibility` });
      }
    }

    // Very short text → low confidence, pull toward 50
    let shortNote = null;
    if (wordCount < 8 && wordCount > 0) {
      score = Math.round(score * 0.7 + 50 * 0.3);
      shortNote = "Very little text to analyze — treat this read as low-confidence.";
    }

    score = Math.max(0, Math.min(100, Math.round(score)));
    const risk = 100 - score;

    if (found.length === 0 && wordCount > 0) {
      found.push({ sev: "good", ico: "🧭", title: "No manipulation patterns detected",
        detail: "Language reads as measured and non-sensational." });
    }

    let verdict;
    if (score >= 70) {
      verdict = { band: "good", tag: "Low manipulation", title: "Likely credible framing",
        desc: "The language is measured and largely free of manipulation tactics. Still verify the facts with primary sources." };
    } else if (score >= 45) {
      verdict = { band: "warn", tag: "Mixed signals", title: "Read with caution",
        desc: "This text mixes credible and manipulative elements. Be skeptical and cross-check before sharing." };
    } else {
      verdict = { band: "bad", tag: "High manipulation", title: "Likely fake / manipulative",
        desc: "Heavy use of manipulation tactics typical of misinformation and hoaxes. Do not trust or share without strong verification." };
    }

    // confidence label based on length
    let confidence = "high";
    if (wordCount < 8) confidence = "very low";
    else if (wordCount < 25) confidence = "low";
    else if (wordCount < 60) confidence = "moderate";

    return {
      score, risk, verdict, confidence,
      signals: found,
      flagged: Array.from(flaggedPhrases),
      wordCount, sentences,
      readability: readingEase(text, words, sentences),
      domainInfo, shortNote, text
    };
  }

  global.TruthLens = { analyze, lookupDomain, SIGNALS, DOMAINS };
})(window);
