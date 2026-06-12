/* =======================================================================
   TruthLens — UI controller (v3)
   Live detection · URL fetching · source reputation · DB-backed history
   ======================================================================= */
(function () {
  "use strict";

  const $ = (sel) => document.querySelector(sel);

  /* ===================================================================
     MOBILE MENU (every page)
     =================================================================== */
  (function mobileMenu() {
    const toggle = $("#navToggle");
    const menu = $("#mobileMenu");
    const close = $("#navClose");
    if (!toggle || !menu) return;

    const open = () => {
      menu.classList.add("open");
      toggle.classList.add("active");
      toggle.setAttribute("aria-expanded", "true");
      document.body.classList.add("menu-open");
    };
    const shut = () => {
      menu.classList.remove("open");
      toggle.classList.remove("active");
      toggle.setAttribute("aria-expanded", "false");
      document.body.classList.remove("menu-open");
    };

    toggle.addEventListener("click", () => (menu.classList.contains("open") ? shut() : open()));
    if (close) close.addEventListener("click", shut);
    menu.addEventListener("click", (e) => {
      if (e.target.closest("[data-close]") || e.target.closest(".mobile-links a") || e.target.closest(".mobile-cta") || e.target.closest(".mobile-legal a")) {
        shut();
      }
    });
    document.addEventListener("keydown", (e) => { if (e.key === "Escape") shut(); });
  })();

  /* ---------------- shared: tiny toast ---------------- */
  function toast(msg, kind) {
    let t = $("#tl-toast");
    if (!t) {
      t = document.createElement("div");
      t.id = "tl-toast";
      t.className = "tl-toast";
      document.body.appendChild(t);
    }
    t.textContent = msg;
    t.className = "tl-toast show" + (kind ? " " + kind : "");
    clearTimeout(t._t);
    t._t = setTimeout(() => (t.className = "tl-toast"), 2400);
  }

  /* ===================================================================
     HISTORY PAGE actions (delete one / clear all)
     =================================================================== */
  (function historyPage() {
    const list = $("#histList");
    const clearAll = $("#clearAllBtn");
    if (!list && !clearAll) return;

    async function post(body) {
      const r = await fetch("api/clear.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(body)
      });
      return r.json();
    }

    if (list) {
      list.addEventListener("click", async (e) => {
        const del = e.target.closest(".hist-del");
        if (!del) return;
        const li = del.closest(".hist-item");
        const id = li && li.dataset.id;
        if (!id) return;
        del.disabled = true;
        try {
          const res = await post({ id: Number(id) });
          if (res.ok) {
            li.style.opacity = "0";
            li.style.transform = "translateX(12px)";
            setTimeout(() => { li.remove(); if (!list.children.length) location.reload(); }, 220);
            toast("Removed from history");
          }
        } catch (_) { del.disabled = false; }
      });
    }

    if (clearAll) {
      clearAll.addEventListener("click", async () => {
        if (!confirm("Delete the entire search history? This cannot be undone.")) return;
        try {
          const res = await post({ all: true });
          if (res.ok) location.reload();
        } catch (_) {}
      });
    }
  })();

  /* ===================================================================
     ANALYZER (only on the home page)
     =================================================================== */
  const input = $("#newsInput");
  if (input) {
    const urlInput    = $("#urlInput");
    const urlText     = $("#urlText");
    const urlNote     = $("#urlNote");
    const fetchBtn    = $("#fetchBtn");
    const charCount   = $("#charCount");
    const analyzeBtn  = $("#analyzeBtn");
    const clearBtn    = $("#clearBtn");
    const liveToggle  = $("#liveToggle");
    const resultEmpty = $("#resultEmpty");
    const resultBody  = $("#resultBody");

    const GAUGE_CIRC = 2 * Math.PI * 52;
    let activeTab = "text";
    let currentDomain = null;
    let lastSaved = "";

    const EXAMPLES = {
      fake: "SHOCKING!!! Doctors HATE this one weird trick that CURES everything overnight! The government and big pharma are HIDING the truth from you. Wake up sheeple — share this before it's DELETED! Scientists say it works 100% of the time, guaranteed. They don't want you to know!",
      real: "The Ministry of Health reported on Tuesday that flu cases rose 12 percent over the past month, according to data published in its weekly bulletin. Researchers at the National University said the increase was within seasonal expectations. A department spokesperson advised residents to follow standard precautions.",
      mixed: "Warning: experts say a common spice may be a miracle remedy, and studies show guaranteed results, some say. Researchers at a university found it promising, though more data is needed before any firm conclusions."
    };

    const activeText = () => (activeTab === "url" ? urlText.value : input.value).trim();
    const updateCount = () => {
      const n = activeText().length;
      charCount.textContent = `${n.toLocaleString()} character${n === 1 ? "" : "s"}`;
    };
    const debounce = (fn, ms) => { let t; return (...a) => { clearTimeout(t); t = setTimeout(() => fn(...a), ms); }; };

    /* tabs */
    document.querySelectorAll(".tab").forEach((tab) => {
      tab.addEventListener("click", () => {
        activeTab = tab.dataset.tab;
        document.querySelectorAll(".tab").forEach(t => t.classList.toggle("active", t === tab));
        $("#pane-text").hidden = activeTab !== "text";
        $("#pane-url").hidden = activeTab !== "url";
        if (activeTab !== "url") currentDomain = null;
        updateCount();
      });
    });

    /* live detection */
    const liveRun = debounce(() => { if (liveToggle.checked) run(true, false); }, 380);
    input.addEventListener("input", () => { updateCount(); liveRun(); });
    urlText.addEventListener("input", () => { updateCount(); liveRun(); });

    /* examples */
    document.querySelectorAll(".chip").forEach((chip) => {
      chip.addEventListener("click", () => {
        if (activeTab !== "text") document.querySelector('.tab[data-tab="text"]').click();
        input.value = EXAMPLES[chip.dataset.example] || "";
        currentDomain = null;
        updateCount();
        input.focus();
        run(false, false);
      });
    });

    /* clear */
    clearBtn.addEventListener("click", () => {
      input.value = ""; urlText.value = ""; urlInput.value = "";
      currentDomain = null;
      updateCount();
      resultBody.hidden = true;
      resultEmpty.style.display = "";
      (activeTab === "url" ? urlInput : input).focus();
    });

    /* analyze */
    analyzeBtn.addEventListener("click", () => run(false, true));
    input.addEventListener("keydown", (e) => { if ((e.ctrlKey || e.metaKey) && e.key === "Enter") run(false, true); });

    function run(isLive, doSave) {
      const text = activeText();
      if (!text) {
        if (!isLive) {
          const el = activeTab === "url" ? urlText : input;
          el.style.borderColor = "var(--bad)";
          setTimeout(() => (el.style.borderColor = ""), 800);
        }
        return;
      }
      if (isLive) {
        render(TruthLens.analyze(text, { domain: currentDomain }));
        return;
      }
      analyzeBtn.classList.add("loading");
      setTimeout(() => {
        const result = TruthLens.analyze(text, { domain: currentDomain });
        render(result);
        analyzeBtn.classList.remove("loading");
        if (doSave) saveSearch(result, text);
      }, 380);
    }

    /* ---- persist to the database ---- */
    async function saveSearch(r, text) {
      if (text.length < 15 || text === lastSaved) return;
      lastSaved = text;
      try {
        const res = await fetch("api/save.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({
            text,
            score: r.score,
            band: r.verdict.band,
            verdict: r.verdict.title,
            signals: r.signals.map(s => s.title),
            source: activeTab === "url" ? (currentDomain || "Fetched URL") : "Pasted text",
            mode: activeTab
          })
        });
        const data = await res.json();
        if (data.ok && !data.duplicate) toast("Saved to history ✓", "good");
      } catch (_) { /* offline / DB unavailable — fail quietly */ }
    }

    /* ---- URL fetching (free, keyless) ---- */
    fetchBtn.addEventListener("click", fetchUrl);
    urlInput.addEventListener("keydown", (e) => { if (e.key === "Enter") fetchUrl(); });

    async function fetchUrl() {
      let raw = urlInput.value.trim();
      if (!raw) { urlInput.focus(); return; }
      if (!/^https?:\/\//i.test(raw)) raw = "https://" + raw;

      let host = "";
      try { host = new URL(raw).hostname; } catch (_) { setNote("That doesn't look like a valid URL.", "bad"); return; }

      fetchBtn.classList.add("loading");
      setNote(`Fetching ${host}…`, "");
      urlText.value = "";

      const article = await tryReaders(raw);
      fetchBtn.classList.remove("loading");

      if (!article) {
        setNote("Couldn't fetch that page (the site may block readers, or you're offline). Try copying the text into the “Paste text” tab.", "bad");
        return;
      }
      currentDomain = host;
      urlText.value = article;
      updateCount();
      setNote(`Fetched ${article.length.toLocaleString()} characters from ${host}.`, "good");
      run(false, true);
    }

    async function tryReaders(url) {
      try {
        const r = await fetch("https://r.jina.ai/" + url, { headers: { "X-Return-Format": "text" } });
        if (r.ok) { const c = stripBoilerplate(await r.text()); if (c.length > 120) return c; }
      } catch (_) {}
      try {
        const r = await fetch("https://api.allorigins.win/raw?url=" + encodeURIComponent(url));
        if (r.ok) { const c = htmlToText(await r.text()); if (c.length > 120) return c; }
      } catch (_) {}
      return null;
    }

    function stripBoilerplate(t) {
      const marker = t.indexOf("Markdown Content:");
      let body = marker !== -1 ? t.slice(marker + "Markdown Content:".length) : t;
      return body
        .replace(/!\[[^\]]*\]\([^)]*\)/g, " ")
        .replace(/\[([^\]]+)\]\([^)]*\)/g, "$1")
        .replace(/[#>*_`]+/g, " ")
        .replace(/\n{2,}/g, "\n\n")
        .replace(/[ \t]{2,}/g, " ")
        .trim().slice(0, 8000);
    }

    function htmlToText(html) {
      const doc = new DOMParser().parseFromString(html, "text/html");
      doc.querySelectorAll("script,style,nav,header,footer,aside,form,noscript").forEach(n => n.remove());
      const main = doc.querySelector("article") || doc.querySelector("main") || doc.body;
      return (main ? main.textContent : "").replace(/\s+/g, " ").trim().slice(0, 8000);
    }

    function setNote(msg, kind) {
      urlNote.textContent = msg;
      urlNote.className = "url-note" + (kind ? " note-" + kind : "");
    }

    /* ---- render report ---- */
    function render(r) {
      resultEmpty.style.display = "none";
      resultBody.hidden = false;

      const band = r.verdict.band;
      resultBody.classList.remove("v-good", "v-warn", "v-bad");
      resultBody.classList.add("v-" + band);

      const fill = $("#gaugeFill");
      fill.style.strokeDashoffset = GAUGE_CIRC * (1 - r.score / 100);
      fill.style.stroke = band === "good" ? "var(--good)" : band === "warn" ? "var(--warn)" : "var(--bad)";
      animateNumber($("#gaugeScore"), r.score);

      $("#verdictTag").textContent = r.verdict.tag;
      $("#verdictTitle").textContent = r.verdict.title;
      $("#verdictDesc").textContent = (r.shortNote ? r.verdict.desc + " " + r.shortNote : r.verdict.desc)
        + `  (confidence: ${r.confidence}).`;

      const badge = $("#sourceBadge");
      if (r.domainInfo) {
        badge.hidden = false;
        badge.className = "source-badge tier-" + r.domainInfo.tier;
        $("#sourceIco").textContent = r.domainInfo.ico;
        $("#sourceName").textContent = r.domainInfo.label + " — " + r.domainInfo.host;
        $("#sourceDesc").textContent = r.domainInfo.desc;
      } else {
        badge.hidden = true;
      }

      $("#riskBar").style.width = r.risk + "%";
      $("#riskVal").textContent = r.risk + "%";

      const list = $("#signalList");
      list.innerHTML = "";
      r.signals.forEach((s, i) => {
        const li = document.createElement("li");
        li.className = "signal-item sev-" + s.sev;
        li.style.animationDelay = i * 50 + "ms";
        li.innerHTML = `<span class="signal-ico">${s.ico}</span>
          <span class="signal-copy"><strong>${escapeHtml(s.title)}</strong><span>${escapeHtml(s.detail)}</span></span>`;
        list.appendChild(li);
      });

      const wrap = $("#highlightWrap");
      if (r.flagged.length) {
        wrap.hidden = false;
        $("#highlightText").innerHTML = highlight(r.text, r.flagged);
      } else {
        wrap.hidden = true;
      }
    }

    function animateNumber(el, target) {
      let cur = parseInt(el.textContent, 10) || 0;
      const dir = target > cur ? 1 : -1;
      const step = Math.max(1, Math.round(Math.abs(target - cur) / 18));
      clearInterval(el._t);
      el._t = setInterval(() => {
        cur += dir * step;
        if ((dir === 1 && cur >= target) || (dir === -1 && cur <= target)) { cur = target; clearInterval(el._t); }
        el.textContent = cur;
      }, 22);
    }

    function escapeHtml(str) {
      return String(str).replace(/[&<>"']/g, (c) => (
        { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]
      ));
    }
    function highlight(text, phrases) {
      let safe = escapeHtml(text);
      const sorted = [...new Set(phrases)].sort((a, b) => b.length - a.length);
      for (const p of sorted) {
        if (!p) continue;
        const escaped = escapeHtml(p).replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
        safe = safe.replace(new RegExp("(" + escaped + ")", "gi"), '<span class="mark">$1</span>');
      }
      return safe;
    }

    /* ---- init: count + optional preloaded story from history ---- */
    updateCount();
    if (window.__TL_PRELOAD && input.value.trim().length > 0) {
      run(false, false);
      document.getElementById("analyze").scrollIntoView({ behavior: "smooth", block: "start" });
    }
  }

  /* ---- build the signals showcase grid if a JS container exists (legacy) ---- */
  (function buildSignalGrid() {
    const grid = $("#signalGrid");
    if (!grid || !window.TruthLens) return;
    grid.innerHTML = TruthLens.SIGNALS.map((s) => `
      <div class="signal-card"><div class="ico">${s.ico}</div>
        <h3>${s.title}</h3><p>${s.desc}</p></div>`).join("");
  })();
})();
