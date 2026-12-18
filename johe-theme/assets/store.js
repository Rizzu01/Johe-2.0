(() => {
"use strict";
const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
const drawer = $("#drawer");
const panel = $("#drawer-body");
const layout = $("#catalog-layout");
const pageBag = $("#johe-cart");
let active, opener, request = 0, timer, toastTimer;

async function send(op, fields = {}) {
  const body = new URLSearchParams({ ...fields, action: "johe_shop", nonce: joheShop.nonce, op });
  const response = await fetch(joheShop.url, {
    method: "POST", credentials: "same-origin", body, headers: { "X-Johe": "1" }
  });
  const result = await response.json();
  if (!result.success) throw new Error(result.data || "Please refresh the page and try again.");
  return result.data;
}

function message(error) {
  const toast = $("#toast");
  (drawer.open ? drawer : document.body).append(toast);
  toast.hidden = false;
  toast.textContent = error.message || error;
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => { toast.hidden = true; }, 5000);
}

function open(kind, html) {
  if (!drawer.open) opener = document.activeElement;
  active = kind;
  ++request;
  $("#drawer-title").textContent = {
    menu: "Explore JOHE", search: "Find your silver", bag: "Your Bag",
    filters: "Filters", quick: "Choose your options", size: "Size guidance"
  }[kind];
  drawer.classList.toggle("mobile-filter", kind === "filters");
  panel.innerHTML = html ?? $("#" + kind + "-template").innerHTML;
  if (!drawer.open) drawer.showModal();
  drawer.scrollTop = 0;
  ($("#search-input") || $("[data-close]", drawer)).focus();
}

drawer.addEventListener("close", () => {
  ++request;
  active = "";
  panel.replaceChildren();
  if (opener?.isConnected) opener.focus({ preventScroll: true });
});
async function search() {
  const token = ++request;
  const html = await send("search", { term: $("#search-input").value });
  if (token === request) $("#search-results").innerHTML = html;
}

// Serialize writes so a gift edit and a cart change cannot overwrite each other.
let queue = Promise.resolve();
let pendingGift;
function bag(op = "bag", fields = {}, reveal = false) {
  const task = queue.then(async () => {
    const data = await send(op, fields);
    $("#bag-count").textContent = data.count;
    $('[data-open="bag"]').setAttribute("aria-label", "Shopping bag, " + data.count + " items");
    if (reveal) open("bag", data.html);
    for (const root of [pageBag, active === "bag" ? panel : null].filter(Boolean)) {
      if (root === pageBag) root.className = data.count ? "bag-layout" : "page-section";
      const focused = document.activeElement;
      const preserve = root.contains(focused) && focused.matches("[data-gift-message]");
      const pos = preserve && focused.selectionStart;
      const text = preserve && focused.value;
      const row = focused.closest("[data-key]")?.dataset.key;
      const delta = focused.dataset.delta;
      const expanded = $(".gift-options", root)?.open;
      root.innerHTML = data.html;
      const gift = $(".gift-options", root);
      if (expanded && gift) gift.open = true;
      if (preserve && gift) {
        const input = $("textarea", gift);
        input.value = text;
        input.focus({ preventScroll: true });
        input.setSelectionRange(pos, pos);
      } else if (row && delta) {
        $('[data-key="' + row + '"] [data-delta="' + delta + '"]', root)?.focus({ preventScroll: true });
      }
      if (focused.matches("[data-gift-packaging]") && gift) $("[data-gift-packaging]", root).focus({ preventScroll: true });
      if (op === "gift" && gift) $("[data-gift-status]", gift).textContent = "Gift details saved.";
    }
    if (op !== "bag" && window.jQuery) {
      window.jQuery(document.body).trigger("update_checkout");
      window.wp?.data?.dispatch("wc/store/cart")?.invalidateResolutionForStore?.();
    }
  });
  queue = task.catch(message);
  return task;
}

function giftFields(root) {
  return { message: $("[data-gift-message]", root).value, wrap: $("[data-gift-packaging]", root).checked ? "1" : "0" };
}
function saveGift(root) {
  clearTimeout(timer);
  const fields = giftFields(root);
  pendingGift = bag("gift", fields);
  pendingGift.then(() => {
    if ($("[data-gift-message]", root)?.value === fields.message) pendingGift = null;
  }, () => {});
}

function setPhoto(image, url) {
  if (!image || !url) return;
  image.removeAttribute("srcset");
  image.src = url;
  if (image.closest("[data-zoom]")) image.closest("[data-zoom]").dataset.full = url;
}

const originalPhotos = new WeakMap();
function showVariationPhoto(image, url) {
  if (!image) return;
  const zoom = image.closest("[data-zoom]");
  if (!originalPhotos.has(image)) {
    originalPhotos.set(image, { src: image.getAttribute("src"), srcset: image.getAttribute("srcset"), full: zoom?.dataset.full });
  }
  if (url) {
    setPhoto(image, url);
    return;
  }
  const original = originalPhotos.get(image);
  if (original.srcset !== null) image.setAttribute("srcset", original.srcset);
  image.setAttribute("src", original.src);
  if (zoom) zoom.dataset.full = original.full || "";
}

function selection(form) {
  const radios = $$('input[type="radio"]', form);
  if (!radios.length) return;
  const variants = JSON.parse(form.dataset.options);
  const selected = radios.filter(input => input.checked);
  const match = (v, input) => v.attrs[input.name] === "" || v.attrs[input.name] === input.value;
  for (const input of radios) {
    input.disabled = !variants.some(v => match(v, input) && selected.every(other => other.name === input.name || match(v, other)));
  }
  const complete = selected.length === $$("fieldset", form).length;
  const choice = complete && variants.find(v => selected.every(input => match(v, input)));
  const quick = form.matches("#quick-form");
  const price = $(quick ? "#quick-price" : "#detail-price");
  const image = $(quick ? ".quick-preview img" : ".gallery-main img");
  price.dataset.base ||= price.innerHTML;
  price.innerHTML = choice?.price || price.dataset.base;
  showVariationPhoto(image, choice?.image);
  form.elements.variation.value = choice?.id || "0";
  const submit = $('button[type="submit"]', form);
  submit.disabled = !choice;
  const missing = $$("fieldset", form).find(field => !$(":checked", field));
  const prompt = missing?.querySelector("legend")?.firstChild.textContent.trim();
  if (!quick) {
    submit.firstChild.textContent = choice ? "Add to Bag " : prompt ? "Select Your " + prompt + " " : "Unavailable ";
    const mobileLabel = $("[data-mobile-add]")?.firstChild;
    if (mobileLabel) mobileLabel.textContent = submit.firstChild.textContent;
    $("#mobile-price").innerHTML = price.innerHTML;
    $("#mobile-selection").textContent = selected.map(input => input.parentElement.textContent.trim()).join(" / ") || "Select your options";
    const sku = $("#johe-sku");
    if (!sku.hasAttribute("data-base")) sku.dataset.base = sku.textContent;
    sku.textContent = choice?.sku || sku.dataset.base;
    const qty = form.elements.qty;
    qty.dataset.max = choice?.max ?? -1;
    if (+qty.dataset.max > 0 && +qty.value > +qty.dataset.max) qty.value = qty.dataset.max;
    $("output", form).textContent = qty.value;
  }
  $("[data-status]", form).innerHTML = choice ? choice.stock || "In stock" : variants.length ? "Choose your options to see availability." : "Currently unavailable";
}

function filterUrl(root, clear = false) {
  const url = new URL(layout.dataset.base);
  for (const key of ["category", "gender", "j_size", "j_colour", "j_finish", "j_availability", "j_price"]) {
    if (!clear && !$('[name="' + key + '"]', root)) continue;
    const values = clear ? [] : $$('[name="' + key + '"]:checked', root).map(i => i.value);
    const range = $('input[type="range"]', root);
    if (!clear && key === "j_price" && range.value !== range.max) values.push(range.value);
    if (values.length) url.searchParams.set(key, values.join(","));
    else url.searchParams.delete(key);
  }
  location.assign(url);
}

document.addEventListener("click", async event => {
  const button = event.target.closest("a,button");
  const mega = $(".mega-toggle");
  if (!event.target.closest(".mega") || button === mega) {
    const expanded = button === mega && $("#mega-menu").hidden;
    $("#mega-menu").hidden = !expanded;
    mega.setAttribute("aria-expanded", String(expanded));
  }
  if (!button) return;
  const d = button.dataset;
  try {
    if (d.open === "bag") await bag("bag", {}, true);
    else if (d.open) {
      open(d.open);
      if (d.open === "search") await search();
    } else if ("close" in d) drawer.close();
    else if (d.quickAdd) {
      if (button.disabled) return;
      button.disabled = true;
      try {
        if (d.type === "variable") {
          open("quick", '<p role="status">Loading options…</p>');
          const token = request;
          const html = await send("options", { id: d.quickAdd });
          if (token !== request) return;
          panel.innerHTML = html;
          selection($("#quick-form"));
        } else await bag("add", { id: d.quickAdd }, true);
      } finally { button.disabled = false; }
    } else if (d.delta || "remove" in d) {
      await bag("quantity", { key: button.closest("[data-key]").dataset.key, delta: d.delta || "remove" });
    } else if (d.unapply) await bag("unapply", { coupon: d.unapply });
    else if ("checkout" in d) {
      event.preventDefault();
      const root = button.closest(".order-summary");
      if (root.dataset.dirty) saveGift(root);
      await pendingGift;
      await queue;
      location.assign(button.href);
    } else if ("toggleFilters" in d) {
      const filters = $(".filters", layout);
      if (matchMedia("(max-width:760px)").matches) {
        const copy = filters.cloneNode(true);
        copy.hidden = false;
        open("filters", copy.outerHTML);
      } else {
        filters.hidden = !filters.hidden;
        layout.classList.toggle("no-sidebar", filters.hidden);
        button.setAttribute("aria-expanded", String(!filters.hidden));
      }
    } else if ("applyFilters" in d) filterUrl(panel);
    else if ("clearFilters" in d) filterUrl(layout, true);
    else if ("loadMore" in d) {
      event.preventDefault();
      if (button.ariaBusy === "true") return;
      button.ariaBusy = "true";
      const response = await fetch(button.href);
      const next = new DOMParser().parseFromString(await response.text(), "text/html");
      const cards = $$("#catalog-results .product-card", next);
      if (!cards.length) return location.assign(button.href);
      $("#catalog-results .product-grid").append(...cards);
      $(".load-more").replaceWith($(".load-more", next));
      $(".product-title", cards[0]).focus({ preventScroll: true });
      syncHearts();
    } else if (d.gallery) {
      setPhoto($(".gallery-main img"), d.gallery);
      $$("[data-gallery]").forEach(b => b.classList.toggle("active", b === button));
    } else if ("zoom" in d) {
      const image = $("img", button);
      $("#zoom-image").src = d.full || image.src;
      $("#zoom-image").alt = image.alt;
      $("#lightbox").showModal();
    } else if ("closeZoom" in d) $("#lightbox").close();
    else if (d.step) {
      const qty = button.form.elements.qty;
      qty.value = Math.min(+qty.dataset.max > 0 ? +qty.dataset.max : 9999, Math.max(1, +qty.value + Number(d.step)));
      $("output", button.form).textContent = qty.value;
    } else if ("mobileAdd" in d) {
      const form = $("#product-form");
      if ($('button[type="submit"]', form).disabled) form.scrollIntoView({block: "center"});
      else form.requestSubmit();
    }
  } catch (error) { message(error); }
});

document.addEventListener("keydown", event => {
  if (event.key === "Escape" && !$("#mega-menu").hidden) {
    $("#mega-menu").hidden = true;
    $(".mega-toggle").setAttribute("aria-expanded", "false");
    $(".mega-toggle").focus();
  }
});
document.addEventListener("reset", event => {
  if (event.target.matches("[data-purchase]")) setTimeout(() => selection(event.target));
});
let searchTimer;
document.addEventListener("input", ({target}) => {
  if (target.id === "search-input") {
    clearTimeout(searchTimer);
    ++request;
    searchTimer = setTimeout(() => { if (active === "search") search().catch(message); }, 240);
  }
  if (target.name === "j_price") $("output", target.closest("details")).textContent = "₹" + Number(target.value).toLocaleString("en-IN");
  if (target.matches("[data-gift-message]")) {
    clearTimeout(timer);
    const root = target.closest(".order-summary");
    root.dataset.dirty = "1";
    $("[data-gift-status]", root).textContent = "Saving…";
    timer = setTimeout(() => saveGift(root), 550);
  }
});
document.addEventListener("change", ({target}) => {
  if (target.closest("[data-purchase]")) selection(target.form);
  if (target.matches("[data-gift-packaging]")) saveGift(target.closest(".order-summary"));
  if (target.id === "sort-products") {
    const url = new URL(layout.dataset.base);
    url.searchParams.set("orderby", target.value);
    location.assign(url);
  }
  if (target.closest("#catalog-layout .filters")) {
    try { sessionStorage.setItem("johe-filter-open", "1"); } catch {}
    filterUrl(layout);
  }
});
document.addEventListener("submit", async event => {
  const form = event.target;
  if (!form.matches("[data-purchase], [data-coupon-form], #delivery-form, #newsletter-form")) return;
  event.preventDefault();
  const data = Object.fromEntries(new FormData(form));
  const submit = $('button[type="submit"],button:not([type])', form);
  if (submit.disabled) return;
  submit.disabled = true;
  try {
    if (form.matches("[data-purchase]")) await bag("add", data, true);
    else if (form.matches("[data-coupon-form]")) await bag("coupon", data);
    else if (form.id === "delivery-form") $("#delivery-status").textContent = await send("delivery", data);
    else {
      $("#newsletter-code").textContent = await send("subscribe", data);
      form.reset();
      form.hidden = true;
      $("#newsletter-offer").hidden = true;
      $("#newsletter-note").hidden = true;
      $("#newsletter-title").textContent = "Your 5% Off Code";
      $("#newsletter-reward").hidden = false;
      $("#newsletter-title").focus();
    }
  } catch (error) {
    if (form.id === "newsletter-form") $("#newsletter-note").textContent = error.message;
    else message(error);
  } finally { submit.disabled = false; }
});

function syncHearts() {
  $$(".icon-button.woosw-btn").forEach(b => b.setAttribute("aria-pressed", String(b.classList.contains("woosw-added"))));
}
const watch = new MutationObserver(syncHearts);
$$(".icon-button.woosw-btn").forEach(b => watch.observe(b, { attributes: true, attributeFilter: ["class"] }));
if (window.jQuery) window.jQuery(document.body).on("woosw_change_count woosw_load_count", (_, n) => {
  $$("[data-wish-count]").forEach(el => {
    el.textContent = n;
    if (el.classList.contains("count")) el.hidden = Number(n) === 0;
  });
  syncHearts();
});
syncHearts();
try {
  if (layout && sessionStorage.getItem("johe-filter-open")) {
    sessionStorage.removeItem("johe-filter-open");
    if (!matchMedia("(max-width:760px)").matches) $("[data-toggle-filters]").click();
  }
} catch {}
const popup = $("#newsletter");
if (popup) {
  $(".newsletter-close").onclick = $("[data-newsletter-finish]").onclick = () => popup.close();
  try {
    if (!sessionStorage.getItem("johe-newsletter-shown")) popup.showModal();
    sessionStorage.setItem("johe-newsletter-shown", "1");
  } catch { if (!popup.open) popup.showModal(); }
}
if ($("#product-form")) {
  document.body.classList.add("has-mobile-purchase");
  selection($("#product-form"));
}
let stopCategorySlider;
function startCategorySlider() {
  stopCategorySlider?.();
  const slider = $("#category-carousel");
  if (!slider) return;
  const originals = [...slider.children];
  for (const card of originals) {
    const copy = card.cloneNode(true);
    copy.dataset.carouselCopy = "true";
    copy.setAttribute("aria-hidden", "true");
    copy.tabIndex = -1;
    slider.append(copy);
  }
  const motion = window.matchMedia("(prefers-reduced-motion: reduce)");
  let frame;
  let previousTime;
  let remainder = 0;
  let hovered = false;
  let touching = false;
  slider.addEventListener("mouseenter", () => {
    hovered = true;
  });
  slider.addEventListener("mouseleave", () => {
    hovered = false;
  });
  slider.addEventListener("pointerdown", () => {
    touching = true;
  });
  const releaseTouch = () => {
    touching = false;
  };
  window.addEventListener("pointerup", releaseTouch);
  window.addEventListener("pointercancel", releaseTouch);
  function advance(time) {
    const elapsed = previousTime === undefined ? 0 : Math.min(time - previousTime, 64);
    previousTime = time;
    const focused = slider.contains(document.activeElement);
    if (!motion.matches && !hovered && !touching && !focused && !document.hidden) {
      const loopWidth = slider.children[originals.length].offsetLeft - originals[0].offsetLeft;
      if (loopWidth > 0) {
        const distance = elapsed * 0.03 + remainder;
        const pixels = Math.floor(distance);
        remainder = distance - pixels;
        slider.scrollLeft = (slider.scrollLeft + pixels) % loopWidth;
      }
    }
    frame = requestAnimationFrame(advance);
  }
  frame = requestAnimationFrame(advance);
  stopCategorySlider = () => {
    cancelAnimationFrame(frame);
    window.removeEventListener("pointerup", releaseTouch);
    window.removeEventListener("pointercancel", releaseTouch);
  };
}
let stopHeroRotation;
function startHeroRotation() {
  stopHeroRotation?.();
  stopHeroRotation = undefined;
  const slides = $$(".hero .hero-photo");
  if (slides.length < 2) return;
  const motion = window.matchMedia("(prefers-reduced-motion: reduce)");
  let current = 0;

  function advance() {
    if (document.hidden || motion.matches || $(".hero:focus-within") || $("dialog[open]")) return;
    for (let offset = 1; offset < slides.length; offset++) {
      const next = (current + offset) % slides.length;
      const slide = slides[next];
      if (!slide.complete || !slide.naturalWidth) continue;
      slides[current].classList.remove("is-active");
      slides[current].setAttribute("aria-hidden", "true");
      slide.classList.add("is-active");
      slide.removeAttribute("aria-hidden");
      current = next;
      return;
    }
  }

  const timer = setInterval(advance, 5000);
  stopHeroRotation = () => clearInterval(timer);
}
startHeroRotation();
startCategorySlider();
window.addEventListener("scroll", () => $("#header").classList.toggle("is-compact", window.scrollY > 60), { passive: true });
})();
