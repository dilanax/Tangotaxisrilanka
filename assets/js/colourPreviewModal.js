/**
 * Aurelia Salon — Modular Hair-Colour Preview & 5-Step Process Modal
 * Reads brand names, developer ratios, and processing minutes from JSON config.
 */
(function () {
  const STEPS = [
    { key: 'tube', label: '1. Tube & Brand' },
    { key: 'squeeze', label: '2. Half Squeeze' },
    { key: 'mix', label: '3. Mix Formula' },
    { key: 'apply', label: '4. Application' },
    { key: 'process', label: '5. Processing & Result' },
  ];

  class HairColourPreviewModal {
    constructor() {
      this.config = { defaultShade: 'Espresso Brown', shades: [] };
      this.currentShade = null;
      this.currentStep = 0;
      this.remainingSec = 1800;
      this.timerId = null;
      this.isRunning = false;
      this.onBookShade = null;

      this.modal = document.getElementById('colour-process-modal');
      if (!this.modal) return;

      this.loadConfig();
      this.bindEvents();
    }

    async loadConfig() {
      try {
        const res = await fetch('/assets/data/hair_colour_formulas.json');
        this.config = await res.json();
        const def = this.config.shades.find((s) => s.name === this.config.defaultShade) || this.config.shades[0];
        if (def) this.selectShade(def.name, false);
      } catch (err) {
        console.error('Could not load hair colour formulas JSON:', err);
      }
    }

    bindEvents() {
      this.modal.querySelectorAll('[data-close-colour-modal]').forEach((b) =>
        b.addEventListener('click', () => this.close())
      );

      document.getElementById('cp-timer-toggle')?.addEventListener('click', () => this.toggleTimer());
      document.getElementById('cp-timer-reset')?.addEventListener('click', () => this.resetTimer());

      document.getElementById('cp-book-btn')?.addEventListener('click', () => {
        if (this.currentShade && typeof this.onBookShade === 'function') {
          this.onBookShade(this.currentShade);
        }
        this.close();
      });
    }

    open(shadeName = null) {
      const target = shadeName || this.config.defaultShade || 'Espresso Brown';
      this.selectShade(target, true);
      this.modal.classList.add('open');
    }

    close() {
      this.stopTimer();
      this.modal.classList.remove('open');
    }

    selectShade(name, resetStep = true) {
      const shade = this.config.shades.find((s) => s.name === name)
        || this.config.shades.find((s) => s.name === this.config.defaultShade)
        || this.config.shades[0];
      if (!shade) return;

      this.currentShade = shade;
      if (resetStep) this.currentStep = 0;
      this.resetTimer();
      this.render();
    }

    resetTimer() {
      this.stopTimer();
      this.remainingSec = (this.currentShade?.processingMinutes || 30) * 60;
      this.updateTimerDisplay();
    }

    stopTimer() {
      if (this.timerId) {
        clearInterval(this.timerId);
        this.timerId = null;
      }
      this.isRunning = false;
      const btn = document.getElementById('cp-timer-toggle');
      if (btn) btn.textContent = 'Start Timer';
    }

    toggleTimer() {
      if (this.isRunning) {
        this.stopTimer();
        return;
      }
      this.isRunning = true;
      const btn = document.getElementById('cp-timer-toggle');
      if (btn) btn.textContent = 'Pause Timer';
      this.timerId = setInterval(() => {
        if (this.remainingSec > 0) {
          this.remainingSec -= 1;
          this.updateTimerDisplay();
        } else {
          this.stopTimer();
        }
      }, 1000);
    }

    updateTimerDisplay() {
      const el = document.getElementById('cp-timer-display');
      if (!el) return;
      const mins = Math.floor(this.remainingSec / 60);
      const secs = this.remainingSec % 60;
      el.textContent = `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
    }

    getStepContent(stepIdx) {
      const s = this.currentShade;
      if (!s) return '';
      switch (stepIdx) {
        case 0:
          return `<strong>Tube &amp; Brand:</strong> ${s.brand}<br><span style="color:var(--text-muted);">Shade Code: ${s.shadeCode}</span>`;
        case 1:
          return `<strong>Half Squeeze Measure:</strong> ${s.halfSqueeze}<br><span style="color:var(--text-muted);">Measured cleanly on salon digital scale before mixing.</span>`;
        case 2:
          return `<strong>Mix Formula:</strong> Developer Ratio ${s.developerRatio}<br><span style="color:var(--text-muted);">Whisked into a smooth, uniform emulsion.</span>`;
        case 3:
          return `<strong>Application Method:</strong> ${s.applicationNote}`;
        case 4:
          return `<strong>Processing &amp; Result:</strong> Develop for <strong>${s.processingMinutes} minutes</strong>, then rinse and seal with keratin gloss.`;
        default:
          return '';
      }
    }

    render() {
      const s = this.currentShade;
      if (!s) return;

      const titleEl = document.getElementById('cp-shade-title');
      const orbEl = document.getElementById('cp-shade-orb');
      const metaEl = document.getElementById('cp-shade-meta');
      const stepBarEl = document.getElementById('cp-step-bar');
      const stepDetailEl = document.getElementById('cp-step-detail');
      const resultImgEl = document.getElementById('cp-result-img');
      const shadeSwitcherEl = document.getElementById('cp-shade-switcher');

      if (titleEl) titleEl.textContent = s.name;
      if (orbEl) orbEl.style.background = s.hex;
      if (metaEl) metaEl.textContent = `${s.brand} · ${s.developerRatio} · ${s.processingMinutes} mins`;
      if (resultImgEl) resultImgEl.src = s.sampleImage;

      if (shadeSwitcherEl) {
        shadeSwitcherEl.innerHTML = this.config.shades.map((item) => `
          <button type="button" class="swatch-btn ${item.name === s.name ? 'active' : ''}" style="background:${item.hex};" title="${item.name}" data-cp-pick="${item.name}"></button>
        `).join('');
        shadeSwitcherEl.querySelectorAll('[data-cp-pick]').forEach((b) =>
          b.addEventListener('click', () => this.selectShade(b.getAttribute('data-cp-pick'), false))
        );
      }

      if (stepBarEl) {
        stepBarEl.innerHTML = STEPS.map((st, idx) => `
          <button type="button" class="wizard-step-pill ${idx === this.currentStep ? 'active' : (idx < this.currentStep ? 'done' : '')}" style="border:none;cursor:pointer;" data-cp-step="${idx}">
            ${st.label}
          </button>
        `).join('');
        stepBarEl.querySelectorAll('[data-cp-step]').forEach((b) =>
          b.addEventListener('click', () => {
            this.currentStep = Number(b.getAttribute('data-cp-step'));
            this.render();
          })
        );
      }

      if (stepDetailEl) {
        stepDetailEl.innerHTML = this.getStepContent(this.currentStep);
      }

      this.updateTimerDisplay();
    }
  }

  window.AureliaColourPreview = new HairColourPreviewModal();
})();
