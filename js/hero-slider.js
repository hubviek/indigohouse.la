/* Hero image slider — crossfades through the .hf-slide images and renders
   the .hf-dots pagination. Pauses on hover, tab-hidden and reduced-motion. */
(function () {
  function initHeroSlider() {
    var media = document.querySelector(".hf-media");
    if (!media) return;

    var slides = Array.prototype.slice.call(
      media.querySelectorAll(".hf-slide")
    );
    if (slides.length < 2) return;

    var dots = document.querySelector(".hf-dots");
    var reduce =
      window.matchMedia &&
      window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    var label = media.getAttribute("data-photo-label") || "Photo";

    var index = 0;
    var timer = null;
    var INTERVAL = 5500;

    function buildDots() {
      if (!dots) return;
      slides.forEach(function (_, i) {
        var b = document.createElement("button");
        b.type = "button";
        b.setAttribute("aria-label", label + " " + (i + 1));
        b.addEventListener("click", function () {
          go(i);
        });
        dots.appendChild(b);
      });
    }

    function render() {
      slides.forEach(function (s, i) {
        s.classList.toggle("is-active", i === index);
      });
      if (dots) {
        Array.prototype.forEach.call(dots.children, function (b, i) {
          var on = i === index;
          b.classList.toggle("is-active", on);
          if (on) b.setAttribute("aria-current", "true");
          else b.removeAttribute("aria-current");
        });
      }
    }

    function go(i) {
      index = ((i % slides.length) + slides.length) % slides.length;
      render();
      start();
    }

    function next() {
      index = (index + 1) % slides.length;
      render();
    }

    function stop() {
      if (timer) {
        clearInterval(timer);
        timer = null;
      }
    }

    function start() {
      if (reduce) return;
      stop();
      timer = setInterval(next, INTERVAL);
    }

    buildDots();
    render();
    start();

    var hero = media.closest(".hero-feature");
    if (hero) {
      hero.addEventListener("mouseenter", stop);
      hero.addEventListener("mouseleave", start);
    }
    document.addEventListener("visibilitychange", function () {
      if (document.hidden) stop();
      else start();
    });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initHeroSlider);
  } else {
    initHeroSlider();
  }
})();
