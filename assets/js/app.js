/**
 * Dar Al-Mazad - Real-Time Auction & 5-Slide Filmstrip Controller
 */
(function () {
  "use strict";

  const toastEl = document.getElementById("toastNotification");
  let toastTimer;

  function showToast(msg) {
    if (!toastEl) return;
    toastEl.textContent = msg;
    toastEl.classList.add("show");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toastEl.classList.remove("show"), 2600);
  }

  function escapeHtml(str) {
    return String(str).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
  }

  // 1. Synchronized 5-Image Filmstrip + Split Hero Carousel
  const sliderSection = document.getElementById("intro-slider");
  const slides = Array.from(document.querySelectorAll(".carousel-slide"));
  const thumbs = Array.from(document.querySelectorAll(".thumb-item"));
  const prevSlideBtn = document.getElementById("prevSlideBtn");
  const nextSlideBtn = document.getElementById("nextSlideBtn");

  let currentSlideIdx = 0;
  let sliderTimer = null;
  const intervalMs = sliderSection ? parseInt(sliderSection.dataset.interval || "4000", 10) : 4000;

  function goToSlide(index) {
    if (slides.length === 0) return;
    currentSlideIdx = (index + slides.length) % slides.length;
    slides.forEach((s, i) => s.classList.toggle("active", i === currentSlideIdx));
    thumbs.forEach((t, i) => t.classList.toggle("active", i === currentSlideIdx));

    const activeThumb = thumbs[currentSlideIdx];
    if (activeThumb) {
      const titleEl = document.getElementById("heroSlideTitle");
      const subEl = document.getElementById("heroSlideSubtitle");
      const btnEl = document.getElementById("heroSlideBtn");
      if (titleEl) titleEl.textContent = activeThumb.dataset.title || "";
      if (subEl) subEl.textContent = activeThumb.dataset.subtitle || "";
      if (btnEl) {
        btnEl.textContent = activeThumb.dataset.btnText || "تصفح المزادات";
        btnEl.href = activeThumb.dataset.btnLink || "auctions.php";
      }
    }
  }

  function startAutoSlide() {
    if (slides.length <= 1) return;
    stopAutoSlide();
    sliderTimer = setInterval(() => goToSlide(currentSlideIdx + 1), intervalMs);
  }

  function stopAutoSlide() {
    if (sliderTimer) {
      clearInterval(sliderTimer);
      sliderTimer = null;
    }
  }

  if (slides.length > 0) {
    startAutoSlide();
    if (prevSlideBtn) prevSlideBtn.addEventListener("click", () => { goToSlide(currentSlideIdx - 1); startAutoSlide(); });
    if (nextSlideBtn) nextSlideBtn.addEventListener("click", () => { goToSlide(currentSlideIdx + 1); startAutoSlide(); });
    thumbs.forEach((thumb) => {
      thumb.addEventListener("click", () => {
        goToSlide(parseInt(thumb.dataset.slide, 10));
        startAutoSlide();
      });
    });
    const visualFrame = document.getElementById("heroCarousel");
    if (visualFrame) {
      visualFrame.addEventListener("mouseenter", stopAutoSlide);
      visualFrame.addEventListener("mouseleave", startAutoSlide);
    }
  }

  // 2. Live Countdown Timers across all cards & lot rooms
  function updateCountdowns() {
    const now = Date.now();
    document.querySelectorAll("[data-ends-at]").forEach((el) => {
      const endTs = new Date(el.dataset.endsAt.replace(" ", "T")).getTime();
      const diff = endTs - now;
      if (isNaN(endTs) || diff <= 0) {
        el.textContent = "انتهى المزاد";
        return;
      }
      const hrs = Math.floor(diff / 3600000);
      const mins = Math.floor((diff % 3600000) / 60000);
      const secs = Math.floor((diff % 60000) / 1000);
      el.textContent = `متبقي: ${hrs}س ${mins}د ${secs}ث`;
    });
  }
  updateCountdowns();
  setInterval(updateCountdowns, 1000);

  // 3. Real-Time Lot Room Bidding & Polling (lot.php)
  const lotRoom = document.getElementById("liveLotRoom");
  const placeBidForm = document.getElementById("placeBidForm");

  if (lotRoom) {
    const auctionId = lotRoom.dataset.auctionId;

    async function refreshLiveLot() {
      try {
        const res = await fetch(`api/auctions.php?action=poll&id=${encodeURIComponent(auctionId)}`);
        const data = await res.json();
        if (data.success && data.auction) {
          const priceFormatted = Number(data.auction.current_price).toLocaleString("en-US");
          document.getElementById("liveCurrentPrice").innerHTML = `${priceFormatted} <span>ر.س</span>`;
          document.getElementById("liveLeaderName").textContent = data.auction.highest_bidder_name;
          document.getElementById("liveBidsCount").textContent = data.auction.bids_count;
          document.getElementById("minNextLabel").textContent = Number(data.min_next).toLocaleString("en-US");

          const amountInput = document.getElementById("bidAmountInput");
          if (amountInput && Number(amountInput.value) < data.min_next) {
            amountInput.value = data.min_next;
            amountInput.min = data.min_next;
          }

          const feed = document.getElementById("liveBidsFeed");
          if (feed && data.bids.length > 0) {
            feed.innerHTML = data.bids
              .map(
                (b, i) => `
              <div class="bid-feed-row ${i === 0 ? "top" : ""}">
                <div>
                  <strong>${escapeHtml(b.bidder_name)}</strong>
                  <small class="text-muted" style="display:block;font-size:0.76rem;">${escapeHtml(b.created_at)}</small>
                </div>
                <span class="bid-amt">${Number(b.amount).toLocaleString("en-US")} ر.س</span>
              </div>
            `
              )
              .join("");
          }
        }
      } catch (e) {}
    }

    // Poll every 4 seconds for real-time updates
    setInterval(refreshLiveLot, 4000);

    if (placeBidForm) {
      placeBidForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        const res = await fetch("api/auctions.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({
            action: "bid",
            auction_id: auctionId,
            bidder_name: document.getElementById("bidderNameInput").value.trim(),
            amount: document.getElementById("bidAmountInput").value
          })
        });
        const data = await res.json();
        if (data.success) {
          showToast("تم تسجيل مزايدتك بنجاح! أنت المتصدر الآن.");
          refreshLiveLot();
        } else {
          showToast(data.message || "تعذر تسجيل المزايدة.");
        }
      });
    }
  }

  // 4. Create Auction Form (create-auction.php)
  const createForm = document.getElementById("createAuctionForm");
  if (createForm) {
    createForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const fd = new FormData(createForm);
      const res = await fetch("api/auctions.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          action: "create",
          title: fd.get("title"),
          category: fd.get("category"),
          duration_hours: fd.get("duration_hours"),
          starting_price: fd.get("starting_price"),
          min_increment: fd.get("min_increment"),
          image_url: fd.get("image_url"),
          description: fd.get("description")
        })
      });
      const data = await res.json();
      if (data.success) {
        location.href = "lot.php?id=" + data.id;
      } else {
        showToast(data.message || "تعذر إنشاء المزاد.");
      }
    });
  }

  // 5. Auth Forms (login.php)
  const userLoginForm = document.getElementById("userLoginForm");
  const userRegisterForm = document.getElementById("userRegisterForm");

  document.querySelectorAll("[data-auth-tab]").forEach((tab) => {
    tab.addEventListener("click", () => {
      document.querySelectorAll("[data-auth-tab]").forEach((t) => t.classList.remove("active"));
      tab.classList.add("active");
      const mode = tab.dataset.authTab;
      if (userLoginForm) userLoginForm.hidden = mode !== "login";
      if (userRegisterForm) userRegisterForm.hidden = mode !== "register";
    });
  });

  if (userLoginForm) {
    userLoginForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const fd = new FormData(userLoginForm);
      const res = await fetch("api/auth.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ action: "login", email: fd.get("email"), password: fd.get("password") })
      });
      const data = await res.json();
      if (data.success) location.href = "auctions.php";
      else showToast(data.message);
    });
  }

  if (userRegisterForm) {
    userRegisterForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const fd = new FormData(userRegisterForm);
      const res = await fetch("api/auth.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ action: "register", full_name: fd.get("full_name"), email: fd.get("email"), password: fd.get("password") })
      });
      const data = await res.json();
      if (data.success) location.href = "auctions.php";
      else showToast(data.message);
    });
  }

  // Mobile Menu
  const mobileMenuBtn = document.getElementById("mobileMenuBtn");
  const mainNav = document.getElementById("mainNav");
  if (mobileMenuBtn && mainNav) {
    mobileMenuBtn.addEventListener("click", () => mainNav.classList.toggle("open"));
  }
})();
