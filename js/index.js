// --- HERO SLIDER ---
const slides = document.querySelectorAll(".hero-slide");
const dotsContainer = document.getElementById("heroDots");
const prevBtn = document.getElementById("heroPrev");
const nextBtn = document.getElementById("heroNext");

if (slides.length > 0) {
  let current = 0;
  const intervalTime = 6500;

  // Buat dots otomatis sesuai jumlah slide
  slides.forEach((_, idx) => {
    const dot = document.createElement("button");
    dot.type = "button";
    dot.className = "hero-dot" + (idx === 0 ? " active" : "");
    dot.ariaLabel = `Slide ${idx + 1}`;
    dot.addEventListener("click", () => {
      goToSlide(idx);
      resetTimer();
    });
    dotsContainer.appendChild(dot);
  });

  const dots = document.querySelectorAll(".hero-dot");

  function syncVideo(slide, shouldPlay) {
    const video = slide.querySelector("video");
    if (!video) return;
    if (shouldPlay) {
      video.currentTime = 0;
      video.play().catch(() => {});
    } else {
      video.pause();
    }
  }

  function goToSlide(index) {
    slides[current].classList.remove("active");
    dots[current].classList.remove("active");
    syncVideo(slides[current], false);

    current = (index + slides.length) % slides.length;

    slides[current].classList.add("active");
    dots[current].classList.add("active");
    syncVideo(slides[current], true);
  }

  // Pastikan hanya video di slide pertama yang jalan saat halaman dibuka
  slides.forEach((slide, idx) => syncVideo(slide, idx === 0));

  let timer =
    slides.length > 1
      ? setInterval(() => goToSlide(current + 1), intervalTime)
      : null;

  function resetTimer() {
    if (slides.length <= 1) return;
    clearInterval(timer);
    timer = setInterval(() => goToSlide(current + 1), intervalTime);
  }

  if (prevBtn && nextBtn) {
    prevBtn.addEventListener("click", () => {
      goToSlide(current - 1);
      resetTimer();
    });
    nextBtn.addEventListener("click", () => {
      goToSlide(current + 1);
      resetTimer();
    });
  }

  // Sembunyikan panah & dots kalau cuma 1 slide
  if (slides.length <= 1) {
    if (prevBtn) prevBtn.style.display = "none";
    if (nextBtn) nextBtn.style.display = "none";
    if (dotsContainer) dotsContainer.style.display = "none";
  }
}
