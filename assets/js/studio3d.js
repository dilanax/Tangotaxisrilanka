/**
 * Kaveesha Saloon — 100% Realistic Same-Face Photographic Hair Try-On Engine
 * Uses exact-same-person hair-only edited portraits (zero drawn cartoon lines).
 * Supports Before/After split slider, hair-region colour grading, and fine alignment.
 */
(function () {
  const PRESET_PORTRAITS = {
    'buzz-cut': '/assets/images/model-male.jpg',
    'low-taper-fade': '/assets/images/tryon-male-taper.jpg',
    'mid-fade': '/assets/images/tryon-male-taper.jpg',
    'textured-crop': '/assets/images/tryon-male-crop.jpg',
    'french-crop': '/assets/images/tryon-male-crop.jpg',
    'curly-fade': '/assets/images/tryon-male-curly.jpg',
    'modern-pompadour': '/assets/images/tryon-male-pompadour.jpg',
    'classic-side-part': '/assets/images/tryon-male-pompadour.jpg',
    'bob-cut': '/assets/images/tryon-female-bob.jpg',
    'wolf-cut': '/assets/images/tryon-female-wolf.jpg',
    'curtain-bangs': '/assets/images/tryon-female-wolf.jpg',
    'butterfly-cut': '/assets/images/style-butterfly.jpg',
    'layered-haircut': '/assets/images/style-butterfly.jpg',
    'long-layers': '/assets/images/style-butterfly.jpg',
  };

  class KaveeshaStudio3D {
    constructor(canvasId) {
      this.canvas = document.getElementById(canvasId);
      if (!this.canvas) return;
      this.ctx = this.canvas.getContext('2d');

      this.state = {
        gender: 'men',
        preset: 'low-taper-fade',
        customPhotoUrl: null,
        hairColor: '#171717',
        skinTone: '#D0996E',
        faceShape: 'oval',
        compareSplit: 0,
        scaleAdj: 1,
        offsetY: 0,
        angleDeg: 0,
        yaw: 0,
        pitch: 0,
        autoRotate: false,
      };

      this.targetYaw = 0;
      this.targetPitch = 0;
      this.isDragging = false;
      this.lastX = 0;
      this.lastY = 0;
      this.cache = new Map();

      // Preload base and try-on portraits
      ['/assets/images/model-male.jpg', '/assets/images/model-female.jpg', ...Object.values(PRESET_PORTRAITS)]
        .forEach((src) => this.loadImage(src));

      this.bindEvents();
      this.resize();
      this.animate();
    }

    loadImage(src) {
      if (!src) return null;
      if (this.cache.has(src)) return this.cache.get(src);
      const img = new Image();
      img.src = src;
      this.cache.set(src, img);
      return img;
    }

    bindEvents() {
      window.addEventListener('resize', () => this.resize());

      const start = (x, y) => {
        this.isDragging = true;
        this.state.autoRotate = false;
        this.lastX = x;
        this.lastY = y;
      };
      const move = (x, y) => {
        if (!this.isDragging) return;
        const dx = x - this.lastX;
        const dy = y - this.lastY;
        this.lastX = x;
        this.lastY = y;
        this.targetYaw = Math.max(-0.18, Math.min(0.18, this.targetYaw + dx * 0.002));
        this.targetPitch = Math.max(-0.08, Math.min(0.08, this.targetPitch + dy * 0.0015));
      };
      const end = () => { this.isDragging = false; };

      this.canvas.addEventListener('mousedown', (e) => start(e.clientX, e.clientY));
      window.addEventListener('mousemove', (e) => move(e.clientX, e.clientY));
      window.addEventListener('mouseup', end);

      this.canvas.addEventListener('touchstart', (e) => {
        if (e.touches[0]) start(e.touches[0].clientX, e.touches[0].clientY);
      }, { passive: true });
      window.addEventListener('touchmove', (e) => {
        if (this.isDragging && e.touches[0]) move(e.touches[0].clientX, e.touches[0].clientY);
      }, { passive: true });
      window.addEventListener('touchend', end);
    }

    resize() {
      if (!this.canvas) return;
      const rect = this.canvas.getBoundingClientRect();
      const dpr = Math.min(window.devicePixelRatio || 1, 2);
      this.canvas.width = Math.max(320, rect.width * dpr);
      this.canvas.height = Math.max(400, rect.height * dpr);
      this.ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      this.width = rect.width;
      this.height = rect.height;
    }

    setState(partial) {
      Object.assign(this.state, partial);
      if (partial.customPhotoUrl) this.loadImage(partial.customPhotoUrl);
    }

    setView(view) {
      this.state.autoRotate = false;
      if (view === 'front') { this.targetYaw = 0; this.targetPitch = 0; }
      if (view === 'left') { this.targetYaw = -0.15; this.targetPitch = 0.01; }
      if (view === 'right') { this.targetYaw = 0.15; this.targetPitch = 0.01; }
    }

    drawPortrait(img, applyColor, clipX, clipW) {
      if (!img || !img.complete || img.naturalWidth === 0) return;
      const ctx = this.ctx;
      const cx = this.width / 2;
      const cy = this.height / 2;

      const baseH = this.height * 0.94 * this.state.scaleAdj;
      const aspect = img.naturalWidth / img.naturalHeight;
      const baseW = baseH * aspect;

      ctx.save();
      ctx.beginPath();
      ctx.rect(clipX, 0, clipW, this.height);
      ctx.clip();

      ctx.translate(cx + Math.sin(this.state.yaw) * 10, cy + this.state.offsetY + this.state.pitch * 8);
      ctx.rotate((this.state.angleDeg * Math.PI) / 180);

      ctx.beginPath();
      ctx.roundRect(-baseW / 2, -baseH / 2, baseW, baseH, 22);
      ctx.clip();

      // Lift studio lighting slightly for a brighter, airy presentation
      ctx.save();
      ctx.filter = 'brightness(1.1) contrast(1.03) saturate(1.04)';
      ctx.drawImage(img, -baseW / 2, -baseH / 2, baseW, baseH);
      ctx.restore();

      // Soft warm-ivory feathered frame edge so dark backdrop blends attractively into the light studio
      const edgeGrad = ctx.createRadialGradient(0, -baseH * 0.04, baseW * 0.34, 0, -baseH * 0.04, baseW * 0.68);
      edgeGrad.addColorStop(0, 'rgba(250, 247, 242, 0)');
      edgeGrad.addColorStop(0.78, 'rgba(250, 247, 242, 0.18)');
      edgeGrad.addColorStop(1, 'rgba(250, 247, 242, 0.72)');
      ctx.fillStyle = edgeGrad;
      ctx.fillRect(-baseW / 2, -baseH / 2, baseW, baseH);

      // Subtle photographic hair-crown tinting ONLY when a non-black hair shade is chosen
      if (applyColor && this.state.hairColor && this.state.hairColor.toLowerCase() !== '#171717') {
        const crownY = -baseH * 0.30;
        const rad = baseW * 0.34;
        const grad = ctx.createRadialGradient(0, crownY, rad * 0.1, 0, crownY, rad * 1.15);
        grad.addColorStop(0, this.state.hairColor);
        grad.addColorStop(0.6, this.state.hairColor);
        grad.addColorStop(1, 'rgba(0,0,0,0)');

        ctx.save();
        ctx.globalCompositeOperation = 'color';
        ctx.globalAlpha = 0.58;
        ctx.fillStyle = grad;
        ctx.fillRect(-baseW / 2, -baseH / 2, baseW, baseH * 0.36);

        ctx.globalCompositeOperation = 'soft-light';
        ctx.globalAlpha = 0.32;
        ctx.fillStyle = grad;
        ctx.fillRect(-baseW / 2, -baseH / 2, baseW, baseH * 0.36);
        ctx.restore();
      }

      ctx.restore();
    }

    draw() {
      const ctx = this.ctx;
      ctx.clearRect(0, 0, this.width, this.height);

      const baseModelUrl = this.state.customPhotoUrl
        || (this.state.gender === 'women' ? '/assets/images/model-female.jpg' : '/assets/images/model-male.jpg');
      const styledUrl = this.state.customPhotoUrl
        || PRESET_PORTRAITS[this.state.preset]
        || baseModelUrl;

      const baseImg = this.loadImage(baseModelUrl);
      const styledImg = this.loadImage(styledUrl);

      const splitRatio = Math.max(0, Math.min(1, this.state.compareSplit / 100));
      const splitX = this.width * splitRatio;

      if (splitRatio > 0.01) {
        this.drawPortrait(baseImg, false, 0, splitX);
      }
      this.drawPortrait(styledImg, true, splitX, this.width - splitX);

      if (splitRatio > 0.02 && splitRatio < 0.98) {
        ctx.save();
        ctx.strokeStyle = '#C9A66B';
        ctx.lineWidth = 2;
        ctx.beginPath();
        ctx.moveTo(splitX, 16);
        ctx.lineTo(splitX, this.height - 16);
        ctx.stroke();

        ctx.fillStyle = 'rgba(17,17,17,0.82)';
        ctx.fillRect(18, 20, 76, 24);
        ctx.fillRect(this.width - 94, 20, 76, 24);
        ctx.fillStyle = '#FAF7F2';
        ctx.font = '600 11px sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText('ORIGINAL', 56, 36);
        ctx.fillStyle = '#C9A66B';
        ctx.fillText('TRY-ON', this.width - 56, 36);
        ctx.restore();
      }
    }

    animate() {
      if (this.state.autoRotate && !this.isDragging) {
        this.targetYaw = Math.sin(Date.now() * 0.0014) * 0.12;
      }
      this.state.yaw += (this.targetYaw - this.state.yaw) * 0.12;
      this.state.pitch += (this.targetPitch - this.state.pitch) * 0.12;
      this.draw();
      requestAnimationFrame(() => this.animate());
    }
  }

  window.KaveeshaStudio3D = KaveeshaStudio3D;
})();
