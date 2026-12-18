// Disposable loopback store only. See TEST-REPORT.md for the fixture contract.
const assert = require("node:assert/strict");
const { chromium } = require("playwright");
const base = new URL(process.env.JOHE_TEST_URL);
assert.equal(base.hostname, "127.0.0.1");
assert(base.pathname.endsWith("/venture/"));

(async () => {
  const browser = await chromium.launch({ channel: "chrome", headless: true });
  const page = await browser.newPage({ reducedMotion: "reduce" });
  const errors = [];
  page.setDefaultTimeout(15000);
  page.on("pageerror", error => errors.push(error.stack));
  await page.route("**/*", route => route.request().url().startsWith(base.href) ? route.continue() : route.abort());
  const go = async path => {
    const response = await page.goto(new URL(path, base).href);
    assert.equal(response.status(), 200, path);
    assert.doesNotMatch(await page.locator("body").innerText(), /Fatal error|Warning:|Deprecated:/);
  };
  const click = selector => page.locator(selector).first().click();
  const visible = selector => page.locator(selector).first().waitFor();
  const count = n => page.waitForFunction(n => Number(document.querySelector("#bag-count").textContent) === n, n);
  const api = fields => page.evaluate(async fields => {
    const r = await fetch(joheShop.url, { method: "POST", headers: { "X-Johe": "1" },
      body: new URLSearchParams({ action: "johe_shop", nonce: joheShop.nonce, ...fields }) });
    return (await r.json()).success;
  }, fields);
  try {
    await go("");
    for (const width of [390, 820, 1440]) {
      await page.setViewportSize({ width, height: 900 });
      await page.waitForFunction(width => {
        const box = document.querySelector(".header .wordmark").getBoundingClientRect();
        return document.body.scrollWidth <= width && Math.abs(box.x + box.width / 2 - width / 2) < 2;
      }, width);
    }
    assert.equal(await page.locator(".hero-photo").count(), 3);
    await click(".mega-toggle");
    await visible("#mega-menu");
    await page.keyboard.press("Escape");
    await click(".header-search");
    await page.fill("#search-input", "Silver Ring");
    await visible(".search-item");
    await page.keyboard.press("Escape");
    console.log("PASS header, carousel markup, live search and Escape");
    for (const [filter, n] of Object.entries({
      "gift=under-2000": 3, "gift=under-4000": 5, "gift=luxury": 2,
      "j_size=s&j_colour=pink&j_availability=in-stock": 0,
      "j_size=m&j_colour=pink&j_availability=in-stock": 1,
      "category=rings&orderby=price": 7
    })) {
      await go("shop/?" + filter);
      assert.equal(await page.locator(".product-card").count(), n, filter);
    }
    assert.equal(await page.locator(".product-title").first().innerText(), "Silver 849");
    console.log("PASS price order, inclusive gift filters and same-variation filters");
    const item = name => page.locator(".product-card").filter({hasText:name}).first().locator("[data-quick-add]");
    const simple = await item("Silver 850").getAttribute("data-quick-add");
    const variable = await item("Silver Ring").getAttribute("data-quick-add");
    assert.equal(await api({op:"add",id:simple,nonce:"bad"}),false);
    assert.equal(await api({op:"add",id:simple,qty:3}),false);
    assert.equal(await api({op:"add",id:variable}),false);
    await item("Silver 850").click();
    await count(1);
    await visible(".bag-line");
    await click('[data-delta="1"]');
    await count(2);
    await click('[data-delta="-1"]');
    await count(1);
    await page.fill("[name=coupon]", "local5");
    await click("[data-coupon-form] button");
    await visible("[data-unapply]");
    await click("[data-unapply]");
    await page.locator("[data-unapply]").waitFor({state:"detached"});
    assert.equal(await api({op:"gift",message:"x".repeat(101)}),false);
    await click(".gift-options summary");
    await page.fill("[data-gift-message]", "Happy birthday");
    await click("[data-gift-packaging]");
    await visible('[data-order-total]:has-text("949")');
    await go("cart/");
    assert.equal(await page.inputValue("[data-gift-message]"),"Happy birthday");
    assert(await page.isChecked("[data-gift-packaging]"));
    await click("[data-remove]");
    await count(0);
    console.log("PASS nonce, stock, simple cart, quantity, coupon, gift fee, length, persistence and remove");
    await go("shop/");
    await item("Silver Ring").click();
    await visible("#quick-form");
    await click('#quick-form .option:has([value="S"])');
    assert(await page.isDisabled('#quick-form [value="Pink"]'));
    await click('#quick-form .option:has([value="Blue"])');
    assert.match(await page.innerText("#quick-price"), /2,100/);
    const id = await page.inputValue("#quick-form [name=variation]");
    assert.equal(await api({op:"add",id:variable,variation:id,attribute_size:"M",attribute_colour:"Pink"}),false);
    await click('#quick-form button[type="submit"]');
    await count(1);
    await visible(".bag-line");
    await go("product/silver-ring/");
    await click('#product-form .option:has([value="M"])');
    await click('#product-form .option:has([value="Pink"])');
    assert.match(await page.innerText("#detail-price"), /3,300/);
    await click('#product-form button[type="submit"]');
    await count(2);
    assert.equal(await page.inputValue("[data-gift-message]"), "");
    assert.equal(await page.isChecked("[data-gift-packaging]"), false);
    console.log("PASS variation validation, quick selection, product form and price");
    await click("[data-checkout]");
    await page.waitForURL("**/checkout/");
    await visible("form.checkout, .wc-block-checkout");
    console.log("PASS checkout reached");
    await go("my-account/");
    await visible("form.login");
    await go("blog/");
    await visible(".journal-card");
    await go("shipping-policy/");
    await visible(".prose");
    assert.deepEqual(errors, []);
    console.log("PASS account, Journal, policy and browser runtime");
  } catch (error) {
    console.error(errors, page.url(), (await page.innerText("body")).slice(-550));
    throw error;
  } finally { await browser.close(); }
})();
