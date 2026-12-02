(function () {
  const VERT =
    "attribute vec2 aPos;" +
    "uniform vec2 uRes;uniform vec2 uSize;uniform float uX;uniform float uBend;uniform float uVel;uniform float uIntro;uniform float uLift;" +
    "varying vec2 vUv;varying float vX;" +
    "void main(){" +
    "vec2 p=vec2(uX+(aPos.x-.5)*uSize.x,(aPos.y-.5)*uSize.y);" +
    "p.y-=(1.-uIntro)*uSize.y*.75;" +
    "vec2 n=p/(uRes*.5);" +
    "float x=clamp(n.x,-1.4,1.4);" +
    "n.y*=1.+uBend*x*x;" +
    "n.y+=uVel*.05*sin(aPos.x*3.14159)*(aPos.y-.5);" +
    "n.x*=1.-.06*uBend*x*x;n.y+=uLift;" +
    "vUv=aPos;vX=x;" +
    "gl_Position=vec4(n,0.,1.);}";

  const FRAG =
    "precision highp float;" +
    "uniform sampler2D uTex;uniform vec2 uSize;uniform float uAspect;uniform float uVel;uniform float uIntro;uniform float uShift;uniform float uReady;uniform float uRadius;uniform float uCA;" +
    "varying vec2 vUv;varying float vX;" +
    "float box(vec2 q,vec2 b,float r){vec2 d=abs(q)-b+r;return length(max(d,0.))+min(max(d.x,d.y),0.)-r;}" +
    "void main(){" +
    "float a=uSize.x/uSize.y;vec2 uv=vUv-.5;" +
    "if(uAspect>a)uv.x*=a/uAspect;else uv.y*=uAspect/a;" +
    "uv=uv/1.12+.5;uv.x+=uShift;" +
    "float ca=uCA*(.0012+.0045*vX*vX)*(1.+abs(uVel)*1.2);" +
    "vec3 c=vec3(texture2D(uTex,uv+vec2(ca,0.)).r,texture2D(uTex,uv).g,texture2D(uTex,uv-vec2(ca,0.)).b);" +
    "c=mix(vec3(.11,.11,.12),c,uReady);" +
    "c*=1.-.38*min(1.,vX*vX);" +
    "float d=box((vUv-.5)*uSize,uSize*.5,uRadius);" +
    "float rim=smoothstep(-5.,0.,d);" +
    "c+=rim*.08;" +
    "c+=.06*smoothstep(.55,1.,vUv.y)*(1.-abs(vX));" +
    "float al=smoothstep(.75,-.75,d)*uIntro;" +
    "gl_FragColor=vec4(c*al,al);}";

  function wrap(i, n) {
    return n > 0 ? ((i % n) + n) % n : 0;
  }

  function offsetOf(i, pos, n) {
    if (n <= 0) return 0;
    return wrap(i - pos + n / 2, n) - n / 2;
  }

  function restFor(pos, velocity, max) {
    max = max || 3;
    const throwTo = pos + Math.max(-max, Math.min(max, velocity * 0.18));
    return Math.round(throwTo);
  }

  function springStep(pos, vel, target, dt, omega) {
    omega = omega || 11;
    const a = (target - pos) * omega * omega - vel * 2 * omega;
    const v = vel + a * dt;
    return [pos + v * dt, v];
  }

  function pad2(n) {
    return n < 10 ? "0" + n : String(n);
  }

  function createShader(gl, type, src) {
    const s = gl.createShader(type);
    gl.shaderSource(s, src);
    gl.compileShader(s);
    return s;
  }

  function buildGrid(segX, segY) {
    const out = [];
    for (let y = 0; y < segY; y++) {
      for (let x = 0; x < segX; x++) {
        const x0 = x / segX,
          x1 = (x + 1) / segX,
          y0 = y / segY,
          y1 = (y + 1) / segY;
        out.push(x0, y0, x1, y0, x0, y1, x0, y1, x1, y0, x1, y1);
      }
    }
    return new Float32Array(out);
  }

  function initCurvedLens(root) {
    if (!root || root.dataset.initialized === "1") return;
    root.dataset.initialized = "1";

    const config = JSON.parse(root.dataset.config || "{}");
    const slides = config.slides || [];
    const n = slides.length;
    if (!n) return;

    const canvas = root.querySelector(".lm-clc-canvas");
    const fallback = root.querySelector(".lm-clc-fallback");
    const prevBtn = root.querySelector(".lm-clc-prev");
    const nextBtn = root.querySelector(".lm-clc-next");
    const titleEl = root.querySelector(".lm-clc-title");
    const kickerEl = root.querySelector(".lm-clc-kicker");
    const curEl = root.querySelector(".lm-clc-cur");
    const barFill = root.querySelector(".lm-clc-bar-fill");

    const gl = canvas.getContext("webgl", {
      premultipliedAlpha: true,
      antialias: true,
      alpha: true,
    });

    if (!gl) {
      if (fallback) fallback.style.display = "block";
      return;
    }

    const reduced = window.matchMedia("(prefers-reduced-motion: reduce)");
    const prog = gl.createProgram();
    gl.attachShader(prog, createShader(gl, gl.VERTEX_SHADER, VERT));
    gl.attachShader(prog, createShader(gl, gl.FRAGMENT_SHADER, FRAG));
    gl.linkProgram(prog);

    if (!gl.getProgramParameter(prog, gl.LINK_STATUS)) {
      if (fallback) fallback.style.display = "block";
      return;
    }

    gl.useProgram(prog);
    const mesh = buildGrid(36, 12);
    const buf = gl.createBuffer();
    gl.bindBuffer(gl.ARRAY_BUFFER, buf);
    gl.bufferData(gl.ARRAY_BUFFER, mesh, gl.STATIC_DRAW);

    const loc = gl.getAttribLocation(prog, "aPos");
    gl.enableVertexAttribArray(loc);
    gl.vertexAttribPointer(loc, 2, gl.FLOAT, false, 0, 0);

    const u = {};
    [
      "uRes",
      "uSize",
      "uX",
      "uBend",
      "uVel",
      "uIntro",
      "uTex",
      "uAspect",
      "uShift",
      "uReady",
      "uLift",
      "uRadius",
      "uCA",
    ].forEach((k) => {
      u[k] = gl.getUniformLocation(prog, k);
    });

    gl.enable(gl.BLEND);
    gl.blendFunc(gl.ONE, gl.ONE_MINUS_SRC_ALPHA);
    gl.pixelStorei(gl.UNPACK_FLIP_Y_WEBGL, true);

    let disposed = false;
    const tex = slides.map((s) => {
      const t = gl.createTexture();
      gl.bindTexture(gl.TEXTURE_2D, t);
      gl.texImage2D(
        gl.TEXTURE_2D,
        0,
        gl.RGBA,
        1,
        1,
        0,
        gl.RGBA,
        gl.UNSIGNED_BYTE,
        new Uint8Array([28, 28, 30, 255])
      );
      [
        [gl.TEXTURE_MIN_FILTER, gl.LINEAR],
        [gl.TEXTURE_MAG_FILTER, gl.LINEAR],
        [gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE],
        [gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE],
      ].forEach(([p, v]) => gl.texParameteri(gl.TEXTURE_2D, p, v));

      const entry = { t, aspect: 0.8, ready: false };
      const img = new Image();
      if (!s.image.startsWith("data:")) img.crossOrigin = "anonymous";
      img.decoding = "async";
      img.onload = () => {
        if (disposed) return;
        gl.bindTexture(gl.TEXTURE_2D, t);
        gl.texImage2D(
          gl.TEXTURE_2D,
          0,
          gl.RGBA,
          gl.RGBA,
          gl.UNSIGNED_BYTE,
          img
        );
        entry.aspect = img.naturalWidth / Math.max(1, img.naturalHeight);
        entry.ready = true;
        kick();
      };
      img.src = s.image;
      return entry;
    });

    let W = 1,
      H = 1,
      dpr = 1,
      cw = 1,
      ch = 1,
      gap = 1;
    let pos = 0,
      vel = 0,
      target = 0;
    let intro = reduced.matches ? 1 : 0;
    let introStart = -1;
    let dragging = false,
      dragX = 0,
      dragY = 0,
      dragPos = 0,
      lastX = 0,
      lastT = 0,
      flick = 0,
      movedDistance = 0;
    let raf = 0,
      last = 0,
      visible = true,
      current = 0;

    const aspectRatio = config.aspectRatio || 1.25;
    const widthDesktop = config.widthDesktop || 0.32;
    const widthTablet = config.widthTablet || 0.42;
    const widthMobile = config.widthMobile || 0.56;
    const gapRatio = config.gap || 0.14;
    const bendDesktop = config.bendDesktop !== undefined ? config.bendDesktop : 0.55;
    const bendTablet = config.bendTablet !== undefined ? config.bendTablet : bendDesktop;
    const bendMobile = config.bendMobile !== undefined ? config.bendMobile : bendTablet;
    const radius = config.radius !== undefined ? config.radius : 14;
    const caEnabled = config.caEnabled !== undefined ? config.caEnabled : 1.0;

    function getActiveBend() {
      const vw = window.innerWidth;
      if (vw <= 767) return bendMobile;
      if (vw <= 1024) return bendTablet;
      return bendDesktop;
    }

    function updateUI(idx) {
      const s = slides[idx];
      if (!s) return;
      if (titleEl) titleEl.textContent = s.title || "";
      if (kickerEl) kickerEl.textContent = s.kicker || "";
      if (curEl) curEl.textContent = pad2(idx + 1);
      if (barFill) {
        barFill.style.transform = "scaleX(" + (idx + 1) / n + ")";
      }
    }

    function computeCardSize(w, h) {
      const vw = window.innerWidth;
      let ratio = widthDesktop;
      if (vw <= 767) ratio = widthMobile;
      else if (vw <= 1024) ratio = widthTablet;

      const maxWByHeight = (h * 0.72) / aspectRatio;
      const computedW = Math.min(w * ratio, maxWByHeight);
      return [Math.round(computedW), Math.round(computedW * aspectRatio)];
    }

    function resize(w, h) {
      W = Math.max(1, w);
      H = Math.max(1, h);
      dpr = Math.min(2, window.devicePixelRatio || 1);
      canvas.width = Math.round(W * dpr);
      canvas.height = Math.round(H * dpr);
      [cw, ch] = computeCardSize(W, H);
      gap = cw * gapRatio;
      gl.viewport(0, 0, canvas.width, canvas.height);
      kick();
    }

    function draw() {
      gl.clearColor(0, 0, 0, 0);
      gl.clear(gl.COLOR_BUFFER_BIT);
      gl.uniform2f(u.uRes, W, H);
      gl.uniform2f(u.uSize, cw, ch);
      gl.uniform1f(u.uBend, getActiveBend());
      gl.uniform1f(u.uRadius, radius);
      gl.uniform1f(u.uCA, caEnabled);
      gl.uniform1f(
        u.uVel,
        reduced.matches ? 0 : Math.max(-1, Math.min(1, vel * 0.12))
      );
      gl.uniform1f(u.uLift, config.showSlideText ? (window.innerWidth <= 767 ? 0.16 : 0.1) : 0.0);

      const step = cw + gap;
      for (let i = 0; i < n; i++) {
        const d = offsetOf(i, pos, n);
        const x = d * step;
        if (Math.abs(x) > W * 0.5 + step * 1.5) continue;
        const order = Math.abs(d);
        const t = Math.max(0, Math.min(1, (intro - order * 0.12) / 0.6));
        const e = 1 - Math.pow(1 - t, 3);
        gl.bindTexture(gl.TEXTURE_2D, tex[i].t);
        gl.uniform1f(u.uX, x);
        gl.uniform1f(u.uIntro, e);
        gl.uniform1f(u.uAspect, tex[i].aspect);
        gl.uniform1f(u.uReady, tex[i].ready ? 1 : 0);
        gl.uniform1f(u.uShift, Math.max(-0.05, Math.min(0.05, -d * 0.035)));
        gl.drawArrays(gl.TRIANGLES, 0, mesh.length / 2);
      }
    }

    function frame(now) {
      raf = 0;
      const dt = last ? Math.min(0.05, (now - last) / 1000) : 1 / 60;
      last = now;
      if (intro < 1) {
        if (introStart < 0) introStart = now;
        intro = Math.min(1.5, (now - introStart) / 900);
        if (intro >= 1.5) intro = 1;
      }
      if (!dragging) {
        if (reduced.matches) {
          pos = target;
          vel = 0;
        } else {
          [pos, vel] = springStep(pos, vel, target, dt);
        }
      }
      const idx = wrap(Math.round(pos), n);
      if (idx !== current) {
        current = idx;
        updateUI(idx);
      }
      draw();
      const settled =
        !dragging &&
        Math.abs(target - pos) < 0.0005 &&
        Math.abs(vel) < 0.001 &&
        (intro >= 1 || reduced.matches);
      if (settled) {
        pos = target;
        draw();
        last = 0;
      } else if (visible) {
        raf = requestAnimationFrame(frame);
      }
    }

    function kick() {
      if (!raf && visible && !disposed) raf = requestAnimationFrame(frame);
    }

    function go(dir) {
      target = Math.round(target) + dir;
      kick();
    }

    function handleCardClick(clientX) {
      if (config.linkMode === "none") return;

      const rect = root.getBoundingClientRect();
      const relX = clientX - rect.left - W / 2;
      const step = cw + gap;
      const clickedOffset = Math.round(relX / step);

      if (clickedOffset !== 0) {
        go(clickedOffset);
        return;
      }

      let targetUrl = "";
      let isExt = false;

      if (config.linkMode === "global_widget") {
        targetUrl = config.globalUrl;
        isExt = config.globalExt === "1";
      } else if (config.linkMode === "per_slide") {
        const activeSlide = slides[current];
        if (activeSlide) {
          targetUrl = activeSlide.url;
          isExt = activeSlide.external === "1";
        }
      }

      if (targetUrl) {
        if (isExt) {
          window.open(targetUrl, "_blank", "noopener,noreferrer");
        } else {
          window.location.href = targetUrl;
        }
      }
    }

    canvas.addEventListener("pointerdown", (e) => {
      if (e.pointerType === "mouse" && e.button !== 0) return;
      dragging = true;
      dragX = lastX = e.clientX;
      dragY = e.clientY;
      lastT = e.timeStamp;
      dragPos = pos;
      flick = 0;
      movedDistance = 0;
      canvas.setPointerCapture(e.pointerId);
      kick();
    });

    canvas.addEventListener("pointermove", (e) => {
      if (!dragging) return;
      const dx = e.clientX - dragX;
      const dy = e.clientY - dragY;
      movedDistance = Math.max(movedDistance, Math.hypot(dx, dy));

      const step = cw + gap;
      const p = dragPos - dx / step;
      const dts = Math.max(1, e.timeStamp - lastT) / 1000;
      flick = flick * 0.6 + (-(e.clientX - lastX) / step / dts) * 0.4;
      vel = flick;
      lastX = e.clientX;
      lastT = e.timeStamp;
      pos = p;
      kick();
    });

    const endDrag = (e) => {
      if (!dragging) return;
      dragging = false;
      if (movedDistance < 6) {
        target = Math.round(pos);
        handleCardClick(e.clientX);
      } else {
        target = restFor(pos, flick);
        vel = flick;
      }
      kick();
    };

    canvas.addEventListener("pointerup", endDrag);
    canvas.addEventListener("pointercancel", endDrag);

    root.addEventListener(
      "wheel",
      (e) => {
        if (Math.abs(e.deltaX) > Math.abs(e.deltaY) && Math.abs(e.deltaX) > 4) {
          e.preventDefault();
          const step = cw + gap;
          target += e.deltaX / step;
          kick();
        }
      },
      { passive: false }
    );

    if (prevBtn) prevBtn.addEventListener("click", () => go(-1));
    if (nextBtn) nextBtn.addEventListener("click", () => go(1));

    root.addEventListener("keydown", (e) => {
      if (e.key === "ArrowRight") {
        e.preventDefault();
        go(1);
      } else if (e.key === "ArrowLeft") {
        e.preventDefault();
        go(-1);
      }
    });

    if (config.autoplay && config.autoplay > 0) {
      setInterval(() => {
        if (visible && !dragging) go(1);
      }, config.autoplay * 1000);
    }

    const ro = new ResizeObserver((entries) => {
      const r = entries[0].contentRect;
      resize(r.width, r.height);
    });
    ro.observe(root);

    const io = new IntersectionObserver((entries) => {
      visible = entries[0].isIntersecting;
      if (visible) kick();
    });
    io.observe(root);
  }

  function bootAll() {
    document.querySelectorAll(".lm-clc-root").forEach(initCurvedLens);
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", bootAll);
  } else {
    bootAll();
  }

  window.addEventListener("elementor/frontend/init", function () {
    if (window.elementorFrontend && window.elementorFrontend.hooks) {
      window.elementorFrontend.hooks.addAction(
        "frontend/element_ready/lm_curved_lens_carousel.default",
        function ($scope) {
          const el = $scope[0].querySelector(".lm-clc-root");
          if (el) {
            el.dataset.initialized = "0";
            initCurvedLens(el);
          }
        }
      );
    }
  });
})();
