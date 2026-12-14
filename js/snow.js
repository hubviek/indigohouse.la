/* Seasonal snowfall — Christmas & New Year.
 * Runs only until the end of 10 Jan 2027 (visitor's local time), then does nothing.
 * Safe to leave in place after the season; remove the <script> tags when convenient.
 *
 * Realism: three depth layers (far / mid / near) with parallax speed, size, blur and
 * opacity; soft glowing flakes; occasional tumbling six-armed crystals; slow, shifting
 * wind gusts; time-based motion so speed is identical on 60 Hz and 120 Hz screens.
 */
(function () {
  'use strict';

  var END = new Date(2027, 0, 11, 0, 0, 0); // stops after 10 Jan 2027
  if (new Date() >= END) return;
  if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  var DPR = Math.min(window.devicePixelRatio || 1, 2);

  // Depth layers: speeds are in CSS px per second (slow, calm snowfall).
  var LAYERS = [
    { share: 0.45, size: [1.2, 2.2], speed: [10, 18], alpha: [0.35, 0.55], blur: 0.6, wind: 0.35, crystal: 0 },
    { share: 0.38, size: [2.2, 3.6], speed: [18, 30], alpha: [0.55, 0.8], blur: 0.35, wind: 0.65, crystal: 0.12 },
    { share: 0.17, size: [3.6, 6.5], speed: [30, 46], alpha: [0.7, 0.95], blur: 0.15, wind: 1, crystal: 0.3 }
  ];

  function rand(a, b) { return a + Math.random() * (b - a); }

  /* ---------- Pre-rendered sprites (fast drawing, soft edges) ---------- */

  // Soft round flake: bright core fading to transparent, with a faint dark rim
  // so it stays visible over white sections of the site.
  function makeSoftSprite(softness) {
    var s = 64, c = document.createElement('canvas');
    c.width = c.height = s;
    var g = c.getContext('2d'), m = s / 2;
    var rim = g.createRadialGradient(m, m, 0, m, m, m);
    rim.addColorStop(0, 'rgba(40,55,80,0.10)');
    rim.addColorStop(1, 'rgba(40,55,80,0)');
    g.fillStyle = rim;
    g.fillRect(0, 0, s, s);
    var core = g.createRadialGradient(m, m, 0, m, m, m * 0.8);
    core.addColorStop(0, 'rgba(255,255,255,1)');
    core.addColorStop(0.35 + (1 - softness) * 0.3, 'rgba(255,255,255,0.85)');
    core.addColorStop(1, 'rgba(255,255,255,0)');
    g.fillStyle = core;
    g.fillRect(0, 0, s, s);
    return c;
  }

  // Six-armed ice crystal with fine branches and a gentle glow.
  function makeCrystalSprite() {
    var s = 96, c = document.createElement('canvas');
    c.width = c.height = s;
    var g = c.getContext('2d'), m = s / 2, R = s * 0.42;
    g.translate(m, m);
    g.lineCap = 'round';
    g.shadowColor = 'rgba(200,225,255,0.9)';
    // Pass 0: faint dark outline (visible on white). Pass 1: bright glowing crystal.
    for (var pass = 0; pass < 2; pass++) {
      g.shadowBlur = pass === 0 ? 0 : 6;
      g.strokeStyle = pass === 0 ? 'rgba(40,55,80,0.18)' : 'rgba(255,255,255,0.95)';
      g.lineWidth = pass === 0 ? 5 : 2.6;
      g.beginPath();
      for (var i = 0; i < 6; i++) {
        g.moveTo(0, 0);
        g.lineTo(0, -R);
        [[0.38, 0.22], [0.62, 0.2], [0.82, 0.13]].forEach(function (b) {
          g.moveTo(0, -R * b[0]);
          g.lineTo(-R * b[1], -R * (b[0] + b[1] * 0.9));
          g.moveTo(0, -R * b[0]);
          g.lineTo(R * b[1], -R * (b[0] + b[1] * 0.9));
        });
        g.rotate(Math.PI / 3);
      }
      g.stroke();
    }
    g.beginPath();
    g.fillStyle = 'rgba(255,255,255,0.95)';
    g.arc(0, 0, 3.2, 0, Math.PI * 2);
    g.fill();
    return c;
  }

  function start() {
    var sprites = {
      soft: [makeSoftSprite(0.2), makeSoftSprite(0.55), makeSoftSprite(0.9)],
      crystal: makeCrystalSprite()
    };

    var canvas = document.createElement('canvas');
    canvas.setAttribute('aria-hidden', 'true');
    canvas.style.cssText =
      'position:fixed;inset:0;width:100%;height:100%;pointer-events:none;z-index:9999;' +
      'opacity:0;transition:opacity 2.5s ease;';
    document.body.appendChild(canvas);
    var ctx = canvas.getContext('2d');

    var W = 0, H = 0, flakes = [];

    function total() {
      // Gentle density; fewer on phones.
      return Math.round(Math.min(140, Math.max(45, (W * H) / 11000)));
    }

    function makeFlake(layerIndex, anywhere) {
      var L = LAYERS[layerIndex];
      var crystal = Math.random() < L.crystal;
      var r = rand(L.size[0], L.size[1]) * (crystal ? 1.9 : 1);
      return {
        layer: layerIndex,
        x: rand(-40, W + 40),
        y: anywhere ? rand(-20, H) : rand(-60, -10),
        r: r,
        crystal: crystal,
        sprite: crystal ? sprites.crystal : sprites.soft[Math.min(2, Math.floor(L.blur * 4))],
        vy: rand(L.speed[0], L.speed[1]),
        alpha: rand(L.alpha[0], L.alpha[1]),
        // Side-to-side flutter
        phase: Math.random() * Math.PI * 2,
        freq: rand(0.25, 0.7),
        amp: rand(6, 18) * (0.5 + L.wind * 0.5),
        // Tumbling (crystals turn in 3D and spin slowly)
        rot: Math.random() * Math.PI,
        spin: rand(-0.35, 0.35),
        tumble: Math.random() * Math.PI * 2,
        tumbleSpeed: rand(0.4, 1.1),
        baseX: 0
      };
    }

    function populate() {
      var n = total(), counts = LAYERS.map(function (L) { return Math.round(n * L.share); });
      var byLayer = [[], [], []];
      flakes.forEach(function (f) { byLayer[f.layer].push(f); });
      flakes = [];
      for (var l = 0; l < LAYERS.length; l++) {
        var arr = byLayer[l].slice(0, counts[l]);
        while (arr.length < counts[l]) arr.push(makeFlake(l, true));
        flakes = flakes.concat(arr);
      }
      // Draw far layer first so near flakes sit on top.
      flakes.sort(function (a, b) { return a.layer - b.layer; });
    }

    function resize() {
      W = window.innerWidth;
      H = window.innerHeight;
      canvas.width = Math.round(W * DPR);
      canvas.height = Math.round(H * DPR);
      ctx.setTransform(DPR, 0, 0, DPR, 0, 0);
      populate();
    }

    // Slow, organic wind: layered sine waves give calm periods and soft gusts.
    function windAt(t) {
      return (
        Math.sin(t * 0.07) * 9 +
        Math.sin(t * 0.19 + 1.3) * 5 +
        Math.sin(t * 0.43 + 4.1) * 2
      );
    }

    var last = 0, time = 0, raf = 0, running = true;

    function frame(now) {
      var dt = last ? Math.min((now - last) / 1000, 0.05) : 0.016;
      last = now;
      time += dt;

      var wind = windAt(time);
      ctx.clearRect(0, 0, W, H);

      for (var i = 0; i < flakes.length; i++) {
        var f = flakes[i], L = LAYERS[f.layer];

        f.phase += f.freq * dt;
        f.y += f.vy * dt;
        f.baseX += wind * L.wind * dt;
        f.rot += f.spin * dt;
        f.tumble += f.tumbleSpeed * dt;
        var x = f.x + f.baseX + Math.sin(f.phase) * f.amp;

        if (f.y - f.r * 3 > H || x < -80 || x > W + 80) {
          var nf = makeFlake(f.layer, false);
          // Re-enter on the upwind side when gusts push flakes off-screen.
          if (x > W + 80) nf.x = rand(-60, W * 0.3);
          else if (x < -80) nf.x = rand(W * 0.7, W + 60);
          flakes[i] = nf;
          continue;
        }

        // Soft fade in at the very top so flakes don't "pop" into view.
        var a = f.alpha * Math.min(1, (f.y + 20) / 80);
        if (a <= 0) continue;
        ctx.globalAlpha = a;

        var size = f.r * (f.crystal ? 2.8 : 3.2);
        if (f.crystal) {
          ctx.save();
          ctx.translate(x, f.y);
          ctx.rotate(f.rot);
          ctx.scale(0.55 + 0.45 * Math.abs(Math.cos(f.tumble)), 1); // 3D tumble
          ctx.drawImage(f.sprite, -size / 2, -size / 2, size, size);
          ctx.restore();
        } else {
          ctx.drawImage(f.sprite, x - size / 2, f.y - size / 2, size, size);
        }
      }
      ctx.globalAlpha = 1;

      if (running) raf = requestAnimationFrame(frame);
    }

    document.addEventListener('visibilitychange', function () {
      if (document.hidden) {
        running = false;
        cancelAnimationFrame(raf);
      } else if (!running) {
        running = true;
        last = 0;
        raf = requestAnimationFrame(frame);
      }
    });

    var t;
    window.addEventListener('resize', function () {
      clearTimeout(t);
      t = setTimeout(resize, 150);
    });

    resize();
    raf = requestAnimationFrame(frame);
    requestAnimationFrame(function () { canvas.style.opacity = '1'; }); // gentle fade-in
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', start);
  } else {
    start();
  }
})();
