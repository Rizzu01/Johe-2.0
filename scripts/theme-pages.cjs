// Run only on the disposable loopback installation described in TEST-REPORT.md.
const { chromium } = require("playwright");
const assert = require("node:assert/strict");
const fs = require("node:fs");
const path = require("node:path");
const base = new URL(process.env.JOHE_TEST_URL);
assert.equal(base.hostname, "127.0.0.1");
assert.equal(base.pathname, "/venture/");
const preview = "https://preview.invalid/";
const dist = path.resolve(__dirname, "../dist");
const widths = [1440, 820, 390, 320];

async function geometry(page, selectors) {
  return page.evaluate(selectors => selectors.flatMap(selector =>
    [...document.querySelectorAll(selector)].map(el => {
      const r = el.getBoundingClientRect();
      return [r.x, r.y, r.width, r.height].map(Math.round);
    })), selectors);
}

function compare(a, b, label) {
  assert.equal(a.length, b.length, label);
  assert(a.length > 0);
  a.forEach((box, i) => box.forEach((value, j) =>
    assert(Math.abs(value - b[i][j]) <= 1, label + " " + i + " " + box + " / " + b[i])));
}

(async () => {
  const browser = await chromium.launch({ channel: "chrome" });
  const context = await browser.newContext({ reducedMotion: "reduce" });
  const page = await context.newPage();
  const ref = await context.newPage();
  const errors = [];
  page.on("pageerror", e => errors.push(e.message));
  context.setDefaultTimeout(15000);
  await context.route("**/*", route => {
    const url = new URL(route.request().url());
    if (url.href.startsWith(preview)) {
      const file = path.join(dist, url.pathname);
      if (!file.startsWith(dist)) return route.abort();
      return route.fulfill({path: fs.existsSync(file) && fs.statSync(file).isFile() ? file : path.join(dist,"index.html")});
    }
    return url.href.startsWith(base.href) ? route.continue() : route.abort();
  });
  const go = async (slug, target = page) => {
    const url = new URL(slug, target === page ? base : preview);
    const response = await target.goto(url.href);
    assert.equal(response.status(), 200, slug);
    assert.equal(new URL(target.url()).pathname, url.pathname);
    if (target === ref && await ref.locator("#newsletter[open]").count()) await ref.click(".newsletter-close");
    await target.evaluate(() => document.fonts.ready);
    assert.doesNotMatch(await target.innerText("body"), /Warning:|Fatal error|Deprecated:|Legacy document for test/);
  };
  const size = async width => {
    for (const p of [page,ref]) {
      await p.setViewportSize({width,height:900});
      await p.evaluate(async () => { await document.fonts.ready; window.scrollTo({top:0, behavior:"instant"}); });
    }
    assert(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth), "Overflow at " + width);
  };
  try {
    await go("");
    await go("",ref);
    for (const target of [page,ref]) await target.click(".mega-toggle");
    const links = "#mega-menu a";
    assert.deepEqual(await page.locator(links).allTextContents().then(a => a.map(s => s.trim())),
                     await ref.locator(links).allTextContents().then(a => a.map(s => s.trim())));
    const urls = await page.locator(links).evaluateAll(nodes => nodes.map(n => n.href));
    assert.equal(urls.length,14);
    const expected = await ref.locator(links).evaluateAll(nodes => nodes.map(n =>
      n.search === "?category=brooches" ? "product-category/men/brooches-men/" : n.pathname.slice(1)));
    assert.deepEqual(urls, expected.map(slug => new URL(slug,base).href));
    const mega = ["#mega-menu", "#mega-menu > div", "#mega-menu h3", links];
    for (const width of widths) {
      await size(width);
      if (width > 760) compare(await geometry(page,mega),await geometry(ref,mega),"Store " + width);
      const cards = await page.evaluate(() => [...document.querySelectorAll(".johe-journal .journal-card")].map(card => {
        const rect = s => (s ? card.querySelector(s) : card).getBoundingClientRect();
        return { width:rect().width, height:rect().height, ratio:rect("img").width / rect("img").height,
          title:rect("h3").top, link:rect(".text-link").top, left:rect().left, bottom:rect().bottom };
      }));
      assert.equal(cards.length,3);
      for (const c of cards) {
        assert(Math.abs(c.ratio - (width > 760 ? 1.4 : 1)) < 0.01);
        if (width > 760) for (const key of ["height","width","title","link"]) assert(Math.abs(c[key]-cards[0][key]) < 1,key);
      }
      if (width > 760) for (let i=1; i<3; i++) assert(Math.abs(cards[i].left-cards[i-1].left-cards[i-1].width-24)<1);
      const cta = await page.locator(".journal-archive-link a").boundingBox();
      assert(Math.abs(cta.x + cta.width/2 - width/2) < 1 && cta.y > cards[2].bottom);
    }
    console.log("PASS category links, desktop Store geometry, Journal ratios, columns, aligned links and centered CTA");
    for (const p of [page, ref]) await p.click(".mobile-toggle");
    for (const sel of [".mobile-menu details:first-of-type a",".mobile-menu details:last-of-type a"]) {
      assert.deepEqual(await page.locator(sel).allTextContents(),await ref.locator(sel).allTextContents());
    }
    for (const p of [page, ref]) await p.keyboard.press("Escape");
    await size(1440);
    for (const p of [page,ref]) {
      await p.emulateMedia({reducedMotion:"no-preference"});
      await p.click(".mega-toggle");
      await p.locator("#mega-menu").waitFor();
    }
    const transition = p => p.locator("#mega-menu").evaluate(el => getComputedStyle(el).transition);
    assert.equal(await transition(page),await transition(ref));
    assert.match(await transition(page),/0\.48s/);
    await page.keyboard.press("Escape");
    await page.locator("#mega-menu").waitFor({state:"hidden"});
    console.log("PASS mobile navigation order, animated Store and Escape");
    for (const p of [page,ref]) {
      await p.emulateMedia({reducedMotion:"reduce"});
      await go("about-us/",p);
      await p.locator(".about-split img").evaluate(img=>img.decode());
    }
    const about = [".breadcrumbs",".page-title h1",".about-split img",".about-split h2",".about-split p",".about-split .text-link",".content-narrow"];
    assert.deepEqual((await page.innerText("#main")).split(/\s+/),(await ref.innerText("#main")).split(/\s+/));
    assert.equal(await page.locator(".about-split .text-link").getAttribute("href"),base.href+"shop/");
    for (const width of widths) {
      await size(width);
      compare(await geometry(page,about),await geometry(ref,about),"About " + width);
    }
    console.log("PASS About Us text and layout against reference at all four widths");
    for (const p of [page,ref]) await go("my-account/",p);
    const auth = [".breadcrumbs",".page-title h1",".auth-tabs"];
    for (const width of widths) {
      await size(width);
      compare(await geometry(page,auth),await geometry(ref,auth),"Account " + width);
    }
    await page.locator("form.login [name=woocommerce-login-nonce]").waitFor({state:"attached"});
    assert.equal(await page.locator(".auth-wrap .register").count(),0);
    await page.click(".auth-tabs a:last-child");
    await page.locator("form.register [name=woocommerce-register-nonce]").waitFor({state:"attached"});
    await page.click(".auth-tabs a:first-child");
    await page.click(".form-footer a");
    await page.locator("input#user_login").waitFor();
    assert(page.url().startsWith(base.href+"my-account/lost-password/"));
    console.log("PASS sign-in and registration tabs, native nonces and reset endpoint");
    if (process.env.JOHE_TEST_USER && process.env.JOHE_TEST_PASSWORD) {
      await go("my-account/");
      await page.fill("#username",process.env.JOHE_TEST_USER);
      await page.fill("#password",process.env.JOHE_TEST_PASSWORD);
      await page.click("button[name=login]");
      await page.locator(".dashboard-cards").waitFor();
      for (const [endpoint,selector] of [["orders",".woocommerce-orders-table"],["edit-address",".woocommerce-Address"],["edit-account","#account_display_name"]]) {
        await page.click('.account-nav a[href*="/'+endpoint+'/"]');
        await page.locator(selector).first().waitFor();
        for (const width of widths) await size(width);
      }
      await page.click('.account-nav a[href*="customer-logout"]');
      await page.waitForSelector("form.login");
      console.log("PASS login, dashboard, order history, addresses, account details and logout");
    }
    assert.deepEqual(errors,[]);
  } finally { await browser.close(); }
})();
