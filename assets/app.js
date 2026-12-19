/**
 * RELEASE.IT - SANCTUARY CLIENT ENGINE
 * Features:
 * - Web Audio API Ambient Sound Synthesizer (Rain, Ocean, Wind, Brown Noise)
 * - Tibetan Singing Bowl sound generator for breathing mindfulness
 * - Dynamic Chat with Rilis, typing bubble, copy-to-clipboard, audio cues
 * - Particle Dissolution for "Lepaskan Tulisan" with breeze sound effect
 * - Multi-mode Breathing Exercise (4-7-8, Box Breathing, Quick Calm) with Zen Mode
 * - Dinding Harapan live search, persisted hugs, and copy-to-clipboard
 * - Toast notifications, scroll progress, responsive mobile navigation
 */

/* ==========================================================
   1. GLOBAL HELPERS (TOAST & CLIPBOARD)
   ========================================================== */
function tampilToast(pesan, jenis = 'info') {
  let wadah = document.getElementById('toastContainer');
  if (!wadah) {
    wadah = document.createElement('div');
    wadah.id = 'toastContainer';
    wadah.className = 'toast-container';
    document.body.appendChild(wadah);
  }

  const toast = document.createElement('div');
  toast.className = `toast-item toast-${jenis}`;

  const simbol = {
    sukses: '✓',
    salah: '!',
    salin: '❐',
    info: '✦'
  }[jenis] || '✦';

  const ikonEl = document.createElement('span');
  ikonEl.className = 'toast-ikon';
  ikonEl.setAttribute('aria-hidden', 'true');
  ikonEl.textContent = simbol;

  const teksEl = document.createElement('span');
  teksEl.className = 'toast-pesan';
  teksEl.textContent = String(pesan);

  toast.append(ikonEl, teksEl);
  wadah.appendChild(toast);
  requestAnimationFrame(() => toast.classList.add('muncul'));

  setTimeout(() => {
    toast.classList.remove('muncul');
    toast.classList.add('hilang');
    setTimeout(() => toast.remove(), 300);
  }, 3200);
}
window.tampilToast = tampilToast;

function salinKeKlip(teks, pesanSukses) {
  const fallbackCopy = () => {
    const ta = document.createElement('textarea');
    ta.value = teks;
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    let ok = false;
    try { ok = document.execCommand('copy'); } catch (e) {}
    ta.remove();
    if (ok) tampilToast(pesanSukses, 'salin');
    else tampilToast('Gagal menyalin teks secara otomatis.', 'salah');
  };

  if (navigator.clipboard && window.isSecureContext) {
    navigator.clipboard.writeText(teks).then(
      () => tampilToast(pesanSukses, 'salin'),
      () => fallbackCopy()
    );
  } else {
    fallbackCopy();
  }
}

/* ==========================================================
   2. WEB AUDIO API - SUASANA TEDUH & MEDITATION CHIMES
   ========================================================== */
const ZenAudio = (() => {
  let audioCtx = null;
  let masterGain = null;
  let activeSource = null;
  let currentSound = 'rain';
  let isPlaying = false;
  let volume = 0.40;

  function initContext() {
    if (!audioCtx) {
      const AudioContextClass = window.AudioContext || window.webkitAudioContext;
      if (AudioContextClass) {
        audioCtx = new AudioContextClass();
        masterGain = audioCtx.createGain();
        masterGain.gain.setValueAtTime(volume, audioCtx.currentTime);
        masterGain.connect(audioCtx.destination);
      }
    }
    if (audioCtx && audioCtx.state === 'suspended') {
      audioCtx.resume();
    }
  }

  function buatNoiseBuffer(durasiDetik = 5) {
    initContext();
    if (!audioCtx) return null;
    const sampleRate = audioCtx.sampleRate;
    const bufferSize = sampleRate * durasiDetik;
    const buffer = audioCtx.createBuffer(1, bufferSize, sampleRate);
    const data = buffer.getChannelData(0);
    let lastOut = 0.0;
    for (let i = 0; i < bufferSize; i++) {
      const white = Math.random() * 2 - 1;
      data[i] = (lastOut + (0.02 * white)) / 1.02;
      lastOut = data[i];
      data[i] *= 3.5;
    }
    return buffer;
  }

  function stopCurrent() {
    if (activeSource) {
      try {
        if (activeSource.stop) activeSource.stop();
        if (activeSource.disconnect) activeSource.disconnect();
      } catch (e) {}
      activeSource = null;
    }
    isPlaying = false;
  }

  function playRain() {
    stopCurrent();
    initContext();
    const buffer = buatNoiseBuffer(6);
    if (!buffer) return;
    const noise = audioCtx.createBufferSource();
    noise.buffer = buffer;
    noise.loop = true;

    const filter = audioCtx.createBiquadFilter();
    filter.type = 'lowpass';
    filter.frequency.setValueAtTime(950, audioCtx.currentTime);

    noise.connect(filter);
    filter.connect(masterGain);
    noise.start();
    activeSource = noise;
    isPlaying = true;
  }

  function playWaves() {
    stopCurrent();
    initContext();
    const buffer = buatNoiseBuffer(6);
    if (!buffer) return;
    const noise = audioCtx.createBufferSource();
    noise.buffer = buffer;
    noise.loop = true;

    const filter = audioCtx.createBiquadFilter();
    filter.type = 'bandpass';
    filter.Q.value = 1.2;

    const lfo = audioCtx.createOscillator();
    const lfoGain = audioCtx.createGain();
    lfo.frequency.setValueAtTime(0.12, audioCtx.currentTime);
    lfoGain.gain.setValueAtTime(320, audioCtx.currentTime);

    filter.frequency.setValueAtTime(450, audioCtx.currentTime);
    lfo.connect(lfoGain);
    lfoGain.connect(filter.frequency);

    noise.connect(filter);
    filter.connect(masterGain);
    lfo.start();
    noise.start();

    activeSource = {
      stop: () => { noise.stop(); lfo.stop(); },
      disconnect: () => { noise.disconnect(); lfo.disconnect(); }
    };
    isPlaying = true;
  }

  function playWind() {
    stopCurrent();
    initContext();
    const buffer = buatNoiseBuffer(6);
    if (!buffer) return;
    const noise = audioCtx.createBufferSource();
    noise.buffer = buffer;
    noise.loop = true;

    const filter = audioCtx.createBiquadFilter();
    filter.type = 'lowpass';
    filter.frequency.setValueAtTime(500, audioCtx.currentTime);

    const lfo = audioCtx.createOscillator();
    const lfoGain = audioCtx.createGain();
    lfo.frequency.setValueAtTime(0.2, audioCtx.currentTime);
    lfoGain.gain.setValueAtTime(260, audioCtx.currentTime);

    lfo.connect(lfoGain);
    lfoGain.connect(filter.frequency);

    noise.connect(filter);
    filter.connect(masterGain);
    lfo.start();
    noise.start();

    activeSource = {
      stop: () => { noise.stop(); lfo.stop(); },
      disconnect: () => { noise.disconnect(); lfo.disconnect(); }
    };
    isPlaying = true;
  }

  function playBrown() {
    stopCurrent();
    initContext();
    const buffer = buatNoiseBuffer(6);
    if (!buffer) return;
    const noise = audioCtx.createBufferSource();
    noise.buffer = buffer;
    noise.loop = true;

    const filter = audioCtx.createBiquadFilter();
    filter.type = 'lowpass';
    filter.frequency.setValueAtTime(320, audioCtx.currentTime);

    noise.connect(filter);
    filter.connect(masterGain);
    noise.start();
    activeSource = noise;
    isPlaying = true;
  }

  function playSingingBowl() {
    try {
      initContext();
      if (!audioCtx) return;
      const now = audioCtx.currentTime;
      const freqs = [432, 864, 1296];
      const gains = [0.25, 0.08, 0.03];

      freqs.forEach((f, idx) => {
        const osc = audioCtx.createOscillator();
        const g = audioCtx.createGain();
        osc.type = 'sine';
        osc.frequency.setValueAtTime(f, now);

        g.gain.setValueAtTime(gains[idx] * volume, now);
        g.gain.exponentialRampToValueAtTime(0.0001, now + 3.2);

        osc.connect(g);
        g.connect(audioCtx.destination);
        osc.start(now);
        osc.stop(now + 3.3);
      });
    } catch (e) {}
  }

  function playBreeze() {
    try {
      initContext();
      if (!audioCtx) return;
      const now = audioCtx.currentTime;
      const buffer = buatNoiseBuffer(3);
      if (!buffer) return;
      const src = audioCtx.createBufferSource();
      src.buffer = buffer;

      const filter = audioCtx.createBiquadFilter();
      filter.type = 'bandpass';
      filter.frequency.setValueAtTime(400, now);
      filter.frequency.exponentialRampToValueAtTime(1400, now + 1.2);
      filter.frequency.exponentialRampToValueAtTime(200, now + 2.8);

      const g = audioCtx.createGain();
      g.gain.setValueAtTime(0.01, now);
      g.gain.linearRampToValueAtTime(0.25 * volume, now + 0.6);
      g.gain.exponentialRampToValueAtTime(0.001, now + 2.8);

      src.connect(filter);
      filter.connect(g);
      g.connect(audioCtx.destination);
      src.start(now);
      src.stop(now + 2.9);
    } catch (e) {}
  }

  function playSoftChime() {
    try {
      initContext();
      if (!audioCtx) return;
      const now = audioCtx.currentTime;
      const osc = audioCtx.createOscillator();
      const g = audioCtx.createGain();

      osc.type = 'sine';
      osc.frequency.setValueAtTime(587.33, now);
      osc.frequency.exponentialRampToValueAtTime(880, now + 0.18);

      g.gain.setValueAtTime(0.12 * volume, now);
      g.gain.exponentialRampToValueAtTime(0.001, now + 0.45);

      osc.connect(g);
      g.connect(audioCtx.destination);
      osc.start(now);
      osc.stop(now + 0.46);
    } catch (e) {}
  }

  function setVolume(v) {
    volume = Math.max(0, Math.min(1, v));
    if (masterGain && audioCtx) {
      masterGain.gain.setValueAtTime(volume, audioCtx.currentTime);
    }
  }

  function setSound(type) {
    if (type) currentSound = type;
  }

  function start(type) {
    if (type) currentSound = type;
    if (currentSound === 'rain') playRain();
    else if (currentSound === 'waves') playWaves();
    else if (currentSound === 'wind') playWind();
    else if (currentSound === 'brown') playBrown();
  }

  function toggle(type) {
    if (isPlaying) {
      stopCurrent();
      return false;
    }
    start(type);
    return isPlaying;
  }

  return {
    start,
    stop: stopCurrent,
    toggle,
    setSound,
    setVolume,
    playSingingBowl,
    playBreeze,
    playSoftChime,
    getIsPlaying: () => isPlaying,
    getCurrentSound: () => currentSound
  };
})();

/* ==========================================================
   3. HEADER, MOBILE MENU, AMBIENCE MODAL & SCROLL PROGRESS
   ========================================================== */
document.addEventListener('DOMContentLoaded', () => {
  const videoLatar = document.querySelector('.background-bintang-jatuh');
  if (videoLatar) {
    const sumberVideo = videoLatar.querySelector('source[data-src]');
    const hematGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const hematData = navigator.connection && navigator.connection.saveData;

    if (sumberVideo && !hematGerak && !hematData) {
      sumberVideo.src = sumberVideo.dataset.src;
      videoLatar.load();
      const mulaiVideo = () => {
        videoLatar.play().catch(error => {
          if (error.name !== 'AbortError') {
            console.warn('Pemutaran video latar gagal; halaman tetap memakai latar statis.', error);
          }
        });
      };
      mulaiVideo();

      document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
          videoLatar.pause();
        } else if (videoLatar.currentSrc && !document.body.classList.contains('vp-player-terbuka')) {
          mulaiVideo();
        }
      });
    }
  }

  const scrollBar = document.getElementById('scrollProgress');
  if (scrollBar) {
    window.addEventListener('scroll', () => {
      const winScroll = document.documentElement.scrollTop || document.body.scrollTop;
      const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
      const scrolled = height > 0 ? (winScroll / height) * 100 : 0;
      scrollBar.style.width = scrolled + '%';
    }, { passive: true });
  }

  const btnMenuToggle = document.getElementById('btnMenuToggle');
  const navUtama = document.getElementById('navUtama');
  if (btnMenuToggle && navUtama) {
    btnMenuToggle.addEventListener('click', () => {
      const open = navUtama.classList.toggle('nav-terbuka');
      btnMenuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      btnMenuToggle.classList.toggle('aktif', open);
    });
  }

  // Modal Suasana Teduh
  const btnAmbience = document.getElementById('btnAmbience');
  const modalAmbience = document.getElementById('ambienceModal');
  const btnTutupAmbience = document.getElementById('btnTutupAmbience');
  const btnPlayAmbience = document.getElementById('btnPlayAmbience');
  const volumeSlider = document.getElementById('volumeAmbience');
  const volumeAngka = document.getElementById('volumeAngka');
  const playIcon = document.getElementById('playIcon');
  const playText = document.getElementById('playText');
  const ambienceDot = document.getElementById('ambienceDot');
  const soundChips = document.querySelectorAll('.ambience-chip');

  if (btnAmbience && modalAmbience) {
    const tutupAmbience = () => {
      modalAmbience.hidden = true;
      btnAmbience.focus();
    };

    btnAmbience.addEventListener('click', () => {
      modalAmbience.hidden = !modalAmbience.hidden;
      if (!modalAmbience.hidden && btnTutupAmbience) btnTutupAmbience.focus();
    });

    if (btnTutupAmbience) btnTutupAmbience.addEventListener('click', tutupAmbience);

    modalAmbience.addEventListener('click', (e) => {
      if (e.target === modalAmbience) tutupAmbience();
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !modalAmbience.hidden) tutupAmbience();
    });

    soundChips.forEach(chip => {
      chip.addEventListener('click', () => {
        soundChips.forEach(c => c.classList.remove('aktif'));
        chip.classList.add('aktif');
        const jenis = chip.dataset.sound;
        ZenAudio.setSound(jenis);
        if (ZenAudio.getIsPlaying()) {
          ZenAudio.start(jenis);
          tampilToast(`Suasana diubah ke: ${chip.querySelector('.chip-text').textContent}`, 'info');
        }
      });
    });

    if (volumeSlider) {
      volumeSlider.addEventListener('input', (e) => {
        const val = parseInt(e.target.value, 10);
        if (volumeAngka) volumeAngka.textContent = val + '%';
        ZenAudio.setVolume(val / 100);
      });
    }

    if (btnPlayAmbience) {
      btnPlayAmbience.addEventListener('click', () => {
        const aktifChip = document.querySelector('.ambience-chip.aktif');
        const jenis = aktifChip ? aktifChip.dataset.sound : 'rain';
        const jalan = ZenAudio.toggle(jenis);

        if (jalan) {
          if (playIcon) playIcon.textContent = '⏸';
          if (playText) playText.textContent = 'Hentikan Suasana';
          btnAmbience.classList.add('aktif-memutar');
          if (ambienceDot) ambienceDot.classList.add('memutar');
          tampilToast('Suara relaksasi mulai diputar', 'sukses');
        } else {
          if (playIcon) playIcon.textContent = '▶';
          if (playText) playText.textContent = 'Putar Suasana';
          btnAmbience.classList.remove('aktif-memutar');
          if (ambienceDot) ambienceDot.classList.remove('memutar');
          tampilToast('Suara relaksasi dihentikan', 'info');
        }
      });
    }
  }

  // Two-click confirmation helper for destructive buttons (e.g. Pesanku delete)
  document.querySelectorAll('button[data-confirm]').forEach(btn => {
    let armed = false;
    let resetTimer = null;
    const origHtml = btn.innerHTML;
    btn.addEventListener('click', (e) => {
      if (!armed) {
        e.preventDefault();
        armed = true;
        btn.textContent = btn.dataset.confirm;
        resetTimer = setTimeout(() => {
          armed = false;
          btn.innerHTML = origHtml;
        }, 4000);
      } else {
        clearTimeout(resetTimer);
      }
    });
  });
});

/* ==========================================================
   4. CHAT DENGAN RILIS & PARTIKEL TULISAN MELAYANG
   ========================================================== */
const kataRisiko = [
  'bunuh diri','mengakhiri hidup','mati aja','ingin mati','pengen mati','log out dari bumi',
  'logout dari bumi','nggak mau hidup','gak mau hidup','tidak mau hidup','menyerah','lelah hidup','capek hidup','menyakiti diri'
];

const chat = document.getElementById('chat');
if (chat) {
  const csrf = document.querySelector('meta[name=csrf]') ? document.querySelector('meta[name=csrf]').content : '';
  const input = document.getElementById('curhat');
  const bantuan = document.getElementById('bantuan');
  const hitungKarakter = document.getElementById('hitungKarakter');
  const sapaanWaktu = document.getElementById('sapaanWaktu');
  const btnHapusChat = document.getElementById('btnHapusChat');
  const btnSuaraChat = document.getElementById('btnSuaraChat');
  const labelSuaraChat = document.getElementById('labelSuaraChat');

  let sibuk = false;
  let suaraChatAktif = localStorage.getItem('rilis_suara') !== 'mati';
  const riwayat = [];

  if (labelSuaraChat) {
    labelSuaraChat.textContent = suaraChatAktif ? 'Aktif' : 'Mati';
  }

  if (btnSuaraChat) {
    btnSuaraChat.addEventListener('click', () => {
      suaraChatAktif = !suaraChatAktif;
      localStorage.setItem('rilis_suara', suaraChatAktif ? 'aktif' : 'mati');
      if (labelSuaraChat) labelSuaraChat.textContent = suaraChatAktif ? 'Aktif' : 'Mati';
      tampilToast(`Suara interaksi obrolan: ${suaraChatAktif ? 'Aktif' : 'Mati'}`, 'info');
    });
  }

  if (sapaanWaktu) {
    const jam = new Date().getHours();
    let salam = 'Halo';
    if (jam >= 4 && jam < 11) salam = 'Selamat pagi';
    else if (jam >= 11 && jam < 15) salam = 'Selamat siang';
    else if (jam >= 15 && jam < 18) salam = 'Selamat sore';
    else salam = 'Selamat malam';
    sapaanWaktu.textContent = `${salam}. Rilis siap mendengarkan tanpa menghakimi`;
  }

  if (input) {
    input.addEventListener('input', () => {
      const len = input.value.length;
      if (hitungKarakter) {
        hitungKarakter.textContent = `${len} / 1000 karakter`;
        hitungKarakter.classList.toggle('mendekati-batas', len > 900);
      }
      input.style.height = 'auto';
      input.style.height = Math.min(input.scrollHeight, 180) + 'px';
    });
  }

  function getFormatWaktu() {
    const now = new Date();
    return now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
  }

  function tambah(teks, dari, lampiran, saran) {
    const d = document.createElement('div');
    d.className = 'pesan ' + dari;

    const p = document.createElement('p');
    p.textContent = teks;
    d.appendChild(p);

    if (lampiran) {
      const x = document.createElement('div');
      x.className = 'lampiran';
      x.innerHTML = lampiran;
      d.appendChild(x);
    }

    if (Array.isArray(saran) && saran.length) {
      const grup = document.createElement('div');
      grup.className = 'saran-chat';
      const label = document.createElement('span');
      label.textContent = 'Langkah berikutnya:';
      grup.appendChild(label);
      saran.forEach(item => {
        const tombolSaran = item.tautan ? document.createElement('a') : document.createElement('button');
        if (item.tautan) {
          tombolSaran.href = item.tautan;
        } else {
          tombolSaran.type = 'button';
          tombolSaran.addEventListener('click', () => kirim(item.teks));
        }
        tombolSaran.className = 'chip';
        tombolSaran.textContent = item.teks;
        grup.appendChild(tombolSaran);
      });
      d.appendChild(grup);
    }

    const footerPesan = document.createElement('div');
    footerPesan.className = 'pesan-meta';
    const waktuSpan = document.createElement('span');
    waktuSpan.className = 'pesan-waktu';
    waktuSpan.textContent = getFormatWaktu();
    footerPesan.appendChild(waktuSpan);

    if (dari.includes('bot') && !dari.includes('ketik')) {
      const btnSalin = document.createElement('button');
      btnSalin.type = 'button';
      btnSalin.className = 'btn-salin-pesan';
      btnSalin.title = 'Salin kata penenang ini';
      btnSalin.textContent = 'Salin';
      btnSalin.addEventListener('click', () => {
        salinKeKlip(teks, 'Tanggapan Rilis berhasil disalin ke papan klip');
        btnSalin.textContent = 'Tersalin';
        setTimeout(() => { btnSalin.textContent = 'Salin'; }, 1800);
      });
      footerPesan.appendChild(btnSalin);
    }

    d.appendChild(footerPesan);
    chat.appendChild(d);
    chat.scrollTo({ top: chat.scrollHeight, behavior: 'smooth' });
    return d;
  }

  function tambahIndikatorKetik() {
    const d = document.createElement('div');
    d.className = 'pesan bot ketik';
    d.innerHTML = `
      <div class="bubble-ketik" aria-label="Rilis sedang merangkai kata...">
        <span class="titik-ketik"></span>
        <span class="titik-ketik"></span>
        <span class="titik-ketik"></span>
      </div>
    `;
    chat.appendChild(d);
    chat.scrollTo({ top: chat.scrollHeight, behavior: 'smooth' });
    return d;
  }

  function cekRisiko(t) {
    if (kataRisiko.some(k => t.toLowerCase().includes(k))) {
      bantuan.hidden = false;
      bantuan.scrollIntoView({ behavior: 'smooth' });
    }
  }

  async function kirim(teks) {
    if (sibuk) return;
    sibuk = true;
    tambah(teks, 'saya');
    cekRisiko(teks);

    if (suaraChatAktif) ZenAudio.playSoftChime();

    const ketik = tambahIndikatorKetik();
    try {
      const r = await fetch('pesan_ai.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF': csrf },
        body: JSON.stringify({ pesan: teks, riwayat: riwayat.slice(-10) })
      });
      const d = await r.json();
      await new Promise(s => setTimeout(s, 550));
      ketik.remove();

      const teksBalasan = (d && d.balasan) ? d.balasan : 'Aku di sini mendengarkanmu.';
      tambah(teksBalasan, 'bot', d ? d.konten : '', d ? d.saran : []);

      if (r.ok && d && d.balasan) {
        riwayat.push({ role: 'user', text: teks }, { role: 'assistant', text: d.balasan });
      }
      if (d && d.krisis) {
        bantuan.hidden = false;
        bantuan.scrollIntoView({ behavior: 'smooth' });
      }
      if (d && d.popup && window.tampilPopupVideo) {
        setTimeout(() => window.tampilPopupVideo(d.popup), 1100);
      }
      if (suaraChatAktif) ZenAudio.playSoftChime();
    } catch (e) {
      ketik.remove();
      tambah('Maaf, ada kendala koneksi sebentar. Coba kirim ulang ya.', 'bot');
    }
    sibuk = false;
  }

  const formChat = document.getElementById('formChat');
  if (formChat) {
    formChat.addEventListener('submit', ev => {
      ev.preventDefault();
      const t = input.value.trim();
      if (!t) return;
      input.value = '';
      input.style.height = 'auto';
      if (hitungKarakter) {
        hitungKarakter.textContent = '0 / 1000 karakter';
        hitungKarakter.classList.remove('mendekati-batas');
      }
      kirim(t);
    });
  }

  if (input && formChat) {
    input.addEventListener('keydown', ev => {
      if (ev.key === 'Enter' && !ev.shiftKey) {
        ev.preventDefault();
        formChat.requestSubmit();
      }
    });
  }

  document.querySelectorAll('#cepat .chip').forEach(b => {
    b.addEventListener('click', () => {
      kirim(b.dataset.teks);
      const hero = document.querySelector('.hero.langit');
      if (hero) {
        hero.classList.add('aura-perubahan');
        setTimeout(() => hero.classList.remove('aura-perubahan'), 900);
      }
    });
  });

  if (btnHapusChat) {
    let resetArmed = false;
    let resetTimer = null;
    const labelSpan = btnHapusChat.querySelector('span');
    const defaultLabel = labelSpan ? labelSpan.textContent : 'Mulai Ulang';

    btnHapusChat.addEventListener('click', async () => {
      if (!resetArmed) {
        resetArmed = true;
        if (labelSpan) labelSpan.textContent = 'Klik lagi untuk ulang';
        resetTimer = setTimeout(() => {
          resetArmed = false;
          if (labelSpan) labelSpan.textContent = defaultLabel;
        }, 3500);
        return;
      }
      clearTimeout(resetTimer);
      resetArmed = false;
      if (labelSpan) labelSpan.textContent = defaultLabel;

      try {
        const response = await fetch('pesan_ai.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-CSRF': csrf },
          body: JSON.stringify({ reset_popup: true })
        });
        if (!response.ok) throw new Error('Reset gagal.');
        const hasil = await response.json();
        if (!hasil.reset) throw new Error('Respons reset tidak valid.');
        chat.innerHTML = '';
        riwayat.length = 0;
        bantuan.hidden = true;
        tambah('Hai, aku Rilis. Di sini kamu boleh cerita apa saja tanpa dinilai. Hari ini rasanya bagaimana?', 'bot');
        tampilToast('Sesi curhat berhasil disegarkan', 'sukses');
      } catch (e) {
        tampilToast('Sesi belum berhasil dimulai ulang. Coba lagi sebentar ya.', 'salah');
      }
    });
  }

  const btnLepas = document.getElementById('btnLepas');
  if (btnLepas) {
    btnLepas.addEventListener('click', () => {
      const teks = input.value.trim();
      if (!teks) {
        input.focus();
        tampilToast('Tuliskan beban atau pikiranmu di kotak curhat terlebih dahulu.', 'info');
        return;
      }
      cekRisiko(teks);
      ZenAudio.playBreeze();

      const wadah = document.getElementById('melayang');
      const kotak = input.getBoundingClientRect();
      const kataList = teks.split(/\s+/).slice(0, 50);

      kataList.forEach((kata, i) => {
        const s = document.createElement('span');
        s.className = 'kata';
        s.textContent = kata;
        s.style.left = Math.random() * Math.max(kotak.width - 70, 15) + 'px';
        s.style.top = Math.random() * Math.max(kotak.height - 35, 10) + 'px';
        s.style.setProperty('--dx', (Math.random() * 200 - 100) + 'px');
        s.style.setProperty('--r', (Math.random() * 60 - 30) + 'deg');
        s.style.animationDelay = (i * 0.035) + 's';
        wadah.appendChild(s);
        setTimeout(() => s.remove(), 4500);
      });

      for (let k = 0; k < 18; k++) {
        const bintang = document.createElement('span');
        bintang.className = 'partikel-bintang';
        bintang.textContent = ['✦', '✧', '⋆', '•'][Math.floor(Math.random() * 4)];
        bintang.style.left = Math.random() * kotak.width + 'px';
        bintang.style.top = Math.random() * kotak.height + 'px';
        bintang.style.setProperty('--dx', (Math.random() * 140 - 70) + 'px');
        bintang.style.animationDelay = (k * 0.05) + 's';
        wadah.appendChild(bintang);
        setTimeout(() => bintang.remove(), 3500);
      }

      input.value = '';
      input.style.height = 'auto';
      if (hitungKarakter) {
        hitungKarakter.textContent = '0 / 1000 karakter';
        hitungKarakter.classList.remove('mendekati-batas');
      }

      tampilToast('Beban pikiranmu telah dilepaskan dan tidak tersimpan di mana pun.', 'sukses');

      setTimeout(() => {
        tambah('Tulisanmu sudah kamu lepaskan. Menuliskan apa yang mengganjal adalah langkah berani untuk meringankan dada. Mau cerita lagi, atau butuh waktu istirahat?', 'bot');
      }, 1400);
    });
  }

  tambah('Hai, aku Rilis. Di sini kamu boleh cerita apa saja tanpa dinilai. Hari ini rasanya bagaimana?', 'bot');
}

/* ==========================================================
   5. RUANG TENANG - MULTI-METODE PERNAPASAN & MODE ZEN
   ========================================================== */
const lingkaran = document.getElementById('lingkaran');
if (lingkaran) {
  const aba = document.getElementById('aba');
  const subAba = document.getElementById('subAba');
  const btn = document.getElementById('btnNapas');
  const hitungDetik = document.getElementById('hitungDetik');
  const infoPutaran = document.getElementById('infoPutaran');
  const angkaPutaran = document.getElementById('angkaPutaran');
  const faseNapasBar = document.getElementById('faseNapasBar');
  const deskripsiTeknik = document.getElementById('deskripsiTeknik');
  const btnSuaraNapas = document.getElementById('btnSuaraNapas');
  const labelSuaraNapas = document.getElementById('labelSuaraNapas');
  const btnModeZen = document.getElementById('btnModeZen');
  const labelModeZen = document.getElementById('labelModeZen');
  const areaNapas = document.getElementById('areaNapas');
  const auraNapas = document.getElementById('auraNapas');
  const metodeButtons = document.querySelectorAll('.btn-metode-napas');

  let jalan = false;
  let timerFase = null;
  let timerDetik = null;
  let hitunganPutaran = 0;
  let loncengAktif = localStorage.getItem('napas_lonceng') !== 'mati';
  let modeZenAktif = false;
  let metodeAktif = '478';

  const konfigurasiMetode = {
    '478': {
      nama: 'Metode 4-7-8',
      fase: [
        { nama: 'Tarik Napas', sub: 'Perlahan lewat hidung', detik: 4, skala: 1.15, warna: 'rgba(140, 179, 151, 0.42)' },
        { nama: 'Tahan Napas', sub: 'Pertahankan dengan tenang', detik: 7, skala: 1.15, warna: 'rgba(212, 169, 111, 0.38)' },
        { nama: 'Hembuskan', sub: 'Lepaskan perlahan lewat mulut', detik: 8, skala: 0.58, warna: 'rgba(113, 148, 128, 0.35)' }
      ],
      deskripsi: '<strong>Teknik 4-7-8</strong>: Tarik napas lembut lewat hidung (4 detik), tahan di dada dengan santai (7 detik), lalu hembuskan perlahan lewat mulut (8 detik). Sangat ampuh untuk meredakan gelisah dan membantu tidur lelap.'
    },
    'box': {
      nama: 'Box Breathing (4-4-4-4)',
      fase: [
        { nama: 'Tarik Napas', sub: 'Isi paru-paru penuh', detik: 4, skala: 1.15, warna: 'rgba(140, 179, 151, 0.42)' },
        { nama: 'Tahan', sub: 'Jaga ketenangan tubuh', detik: 4, skala: 1.15, warna: 'rgba(212, 169, 111, 0.38)' },
        { nama: 'Hembuskan', sub: 'Keluarkan secara stabil', detik: 4, skala: 0.58, warna: 'rgba(113, 148, 128, 0.35)' },
        { nama: 'Tahan Kosong', sub: 'Biarkan tubuh rileks', detik: 4, skala: 0.58, warna: 'rgba(182, 168, 134, 0.32)' }
      ],
      deskripsi: '<strong>Box Breathing</strong>: Tarik (4s) - Tahan (4s) - Hembus (4s) - Tahan Kosong (4s). Teknik kendali stres untuk menstabilkan detak jantung dan memulihkan fokus mental dengan cepat.'
    },
    'quick': {
      nama: 'Napas Cepat (4-2-4)',
      fase: [
        { nama: 'Tarik Napas', sub: 'Ambil udara segar', detik: 4, skala: 1.15, warna: 'rgba(140, 179, 151, 0.42)' },
        { nama: 'Tahan Sejenak', sub: 'Tenangkan pikiran', detik: 2, skala: 1.15, warna: 'rgba(212, 169, 111, 0.38)' },
        { nama: 'Hembuskan', sub: 'Buang rasa sesak', detik: 4, skala: 0.58, warna: 'rgba(113, 148, 128, 0.35)' }
      ],
      deskripsi: '<strong>Napas Cepat 4-2-4</strong>: Tarik (4s) - Tahan (2s) - Hembuskan (4s). Cocok saat kamu tiba-tiba merasa panik, gugup menjelang presentasi, atau dada terasa sesak.'
    }
  };

  if (labelSuaraNapas) {
    labelSuaraNapas.textContent = loncengAktif ? 'Aktif' : 'Mati';
  }

  function renderTahapanBar() {
    if (!faseNapasBar) return;
    const cfg = konfigurasiMetode[metodeAktif];
    faseNapasBar.innerHTML = '';
    cfg.fase.forEach((f, idx) => {
      const item = document.createElement('div');
      item.className = 'tahap-item';
      item.id = `tahapItem-${idx}`;
      item.innerHTML = `
        <span class="tahap-nomor">${idx + 1}</span>
        <span class="tahap-label">${f.nama} (${f.detik}s)</span>
      `;
      faseNapasBar.appendChild(item);
    });
  }
  renderTahapanBar();

  metodeButtons.forEach(btnTab => {
    btnTab.addEventListener('click', () => {
      if (jalan) {
        hentikanLatihan();
      }
      metodeButtons.forEach(b => {
        b.classList.remove('aktif');
        b.setAttribute('aria-selected', 'false');
      });
      btnTab.classList.add('aktif');
      btnTab.setAttribute('aria-selected', 'true');
      metodeAktif = btnTab.dataset.metode;
      renderTahapanBar();
      if (deskripsiTeknik) {
        deskripsiTeknik.innerHTML = konfigurasiMetode[metodeAktif].deskripsi;
      }
      tampilToast(`Teknik pernapasan: ${konfigurasiMetode[metodeAktif].nama}`, 'info');
    });
  });

  if (btnSuaraNapas) {
    btnSuaraNapas.addEventListener('click', () => {
      loncengAktif = !loncengAktif;
      localStorage.setItem('napas_lonceng', loncengAktif ? 'aktif' : 'mati');
      if (labelSuaraNapas) labelSuaraNapas.textContent = loncengAktif ? 'Aktif' : 'Mati';
      tampilToast(`Lonceng mangkuk meditasi: ${loncengAktif ? 'Aktif' : 'Mati'}`, 'info');
      if (loncengAktif) ZenAudio.playSingingBowl();
    });
  }

  function setModeZen(aktif) {
    modeZenAktif = aktif;
    document.body.classList.toggle('mode-zen-aktif', modeZenAktif);
    if (areaNapas) areaNapas.classList.toggle('zen-fokus', modeZenAktif);
    if (btnModeZen) btnModeZen.classList.toggle('aktif', modeZenAktif);
    if (labelModeZen) labelModeZen.textContent = modeZenAktif ? 'Keluar Mode Zen' : 'Mode Zen';
  }

  if (btnModeZen && areaNapas) {
    btnModeZen.addEventListener('click', () => {
      setModeZen(!modeZenAktif);
      tampilToast(modeZenAktif ? 'Mode Zen aktif. Tekan Esc untuk keluar.' : 'Kembali ke tampilan normal.', 'info');
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && modeZenAktif) {
        setModeZen(false);
        tampilToast('Kembali ke tampilan normal.', 'info');
      }
    });
  }

  function setTahapAktif(index) {
    const items = faseNapasBar ? faseNapasBar.querySelectorAll('.tahap-item') : [];
    items.forEach((el, idx) => {
      el.classList.toggle('aktif', idx === index);
    });
  }

  function mulaiCountdown(detikAwal) {
    clearInterval(timerDetik);
    let sisa = detikAwal;
    if (hitungDetik) hitungDetik.textContent = sisa;
    timerDetik = setInterval(() => {
      sisa--;
      if (sisa > 0) {
        if (hitungDetik) hitungDetik.textContent = sisa;
      } else {
        clearInterval(timerDetik);
      }
    }, 1000);
  }

  function putar(i = 0) {
    if (!jalan) return;
    const cfg = konfigurasiMetode[metodeAktif];
    const totalFase = cfg.fase.length;
    const indexFase = i % totalFase;
    const current = cfg.fase[indexFase];

    if (indexFase === 0 && i > 0) {
      hitunganPutaran++;
      if (angkaPutaran) angkaPutaran.textContent = hitunganPutaran;
      if (hitunganPutaran % 4 === 0) {
        tampilToast(`Hebat! Kamu telah menyelesaikan ${hitunganPutaran} siklus pernapasan`, 'sukses');
      }
    }

    if (loncengAktif) {
      ZenAudio.playSingingBowl();
    }

    aba.textContent = current.nama;
    if (subAba) subAba.textContent = current.sub;
    setTahapAktif(indexFase);
    mulaiCountdown(current.detik);

    lingkaran.style.transitionDuration = current.detik + 's';
    lingkaran.style.transform = 'scale(' + current.skala + ')';

    if (auraNapas) {
      auraNapas.style.background = current.warna;
      auraNapas.style.transition = `background ${current.detik}s ease-in-out`;
    }

    timerFase = setTimeout(() => putar(i + 1), current.detik * 1000);
  }

  function hentikanLatihan() {
    jalan = false;
    const teksTombol = btn.querySelector('.teks-tombol-napas');
    if (teksTombol) teksTombol.textContent = 'Mulai Latihan Napas';
    btn.classList.remove('aktif');
    if (areaNapas) areaNapas.classList.remove('sedang-latihan');
    clearTimeout(timerFase);
    clearInterval(timerDetik);
    aba.textContent = 'Siap?';
    if (subAba) subAba.textContent = 'Tekan mulai di bawah';
    if (hitungDetik) hitungDetik.textContent = '';
    if (infoPutaran) infoPutaran.hidden = true;
    setTahapAktif(-1);
    lingkaran.style.transitionDuration = '1s';
    lingkaran.style.transform = 'scale(0.58)';
    if (auraNapas) auraNapas.style.background = 'transparent';
  }

  btn.addEventListener('click', () => {
    jalan = !jalan;
    if (jalan) {
      const teksTombol = btn.querySelector('.teks-tombol-napas');
      if (teksTombol) teksTombol.textContent = 'Selesaikan Latihan';
      btn.classList.add('aktif');
      if (areaNapas) areaNapas.classList.add('sedang-latihan');
      hitunganPutaran = 0;
      if (angkaPutaran) angkaPutaran.textContent = '0';
      if (infoPutaran) infoPutaran.hidden = false;
      putar(0);
    } else {
      hentikanLatihan();
      tampilToast('Latihan napas selesai. Semoga dadamu terasa lebih lega', 'sukses');
    }
  });
}

/* ==========================================================
   6. DINDING HARAPAN & PESANKU - COUNTER, SEARCH, PELUK & SALIN
   ========================================================== */
document.addEventListener('DOMContentLoaded', () => {
  const textareaDinding = document.getElementById('isi');
  const counterDinding = document.getElementById('counterDinding');
  if (textareaDinding && counterDinding) {
    const updateCounter = () => {
      const len = textareaDinding.value.length;
      counterDinding.textContent = len;
      counterDinding.classList.toggle('mendekati-batas', len > 270);
    };
    textareaDinding.addEventListener('input', updateCounter);
    updateCounter();
  }

  const btnSalinKode = document.getElementById('btnSalinKode');
  if (btnSalinKode) {
    btnSalinKode.addEventListener('click', () => {
      const kode = btnSalinKode.dataset.kode || '';
      salinKeKlip(kode, `Kode edit "${kode}" berhasil disalin! Simpan baik-baik ya.`);
    });
  }

  const cariHarapan = document.getElementById('cariHarapan');
  const kartuHarapanList = document.querySelectorAll('.kartu-harapan');
  const pesanTidakDitemukan = document.getElementById('pesanTidakDitemukan');

  if (cariHarapan && kartuHarapanList.length > 0) {
    cariHarapan.addEventListener('input', () => {
      const query = cariHarapan.value.trim().toLowerCase();
      let ditemukan = 0;

      kartuHarapanList.forEach(kartu => {
        const isi = kartu.dataset.isi || '';
        const mood = kartu.dataset.mood || '';
        const match = isi.includes(query) || mood.includes(query);

        kartu.style.display = match ? '' : 'none';
        if (match) ditemukan++;
      });

      if (pesanTidakDitemukan) {
        pesanTidakDitemukan.hidden = (ditemukan > 0);
      }
    });
  }

  const csrfMeta = document.querySelector('meta[name="csrf"]');
  const csrfToken = csrfMeta ? csrfMeta.content : '';

  document.querySelectorAll('.btn-peluk-harapan').forEach(btnP => {
    const id = btnP.dataset.id;
    const angkaEl = btnP.querySelector('.angka-peluk');

    btnP.addEventListener('click', async (e) => {
      e.stopPropagation();
      const formData = new FormData();
      formData.append('aksi', 'peluk');
      formData.append('id_pesan', id);
      formData.append('csrf', csrfToken);

      try {
        const resp = await fetch('dinding.php', {
          method: 'POST',
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
          body: formData
        });
        const res = await resp.json();
        if (res.sukses) {
          if (angkaEl) angkaEl.textContent = res.peluk;
          const ditambah = res.status === 'ditambah';
          btnP.classList.toggle('sudah-dipeluk', ditambah);
          btnP.setAttribute('aria-pressed', ditambah ? 'true' : 'false');

          if (ditambah) {
            const rect = btnP.getBoundingClientRect();
            for (let h = 0; h < 5; h++) {
              const heart = document.createElement('span');
              heart.className = 'partikel-peluk';
              heart.textContent = ['♥', '✦', '❀'][Math.floor(Math.random() * 3)];
              heart.style.left = (rect.left + rect.width / 2 + (Math.random() * 26 - 13)) + 'px';
              heart.style.top = (rect.top + (Math.random() * 14 - 7)) + 'px';
              heart.style.setProperty('--dx', (Math.random() * 70 - 35) + 'px');
              document.body.appendChild(heart);
              setTimeout(() => heart.remove(), 1500);
            }
            tampilToast('Kamu mengirimkan pelukan hangat untuk pesan ini', 'sukses');
          }
        }
      } catch (err) {
        tampilToast('Kendala koneksi saat mengirim reaksi.', 'salah');
      }
    });
  });

  document.querySelectorAll('.btn-salin-harapan').forEach(btnS => {
    btnS.addEventListener('click', (e) => {
      e.stopPropagation();
      const isi = btnS.dataset.isi || '';
      salinKeKlip(isi, 'Kalimat penyemangat disalin ke papan klip');
    });
  });
});
