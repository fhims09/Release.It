(function () {
  let terbuka = false;

  function elemen(tag, kelas, teks) {
    const node = document.createElement(tag);
    if (kelas) node.className = kelas;
    if (teks) node.textContent = teks;
    return node;
  }

  function dimatikan() {
    try { return localStorage.getItem('ri_popup_off') === '1'; }
    catch (e) { return false; }
  }

  window.tampilPopupVideo = function (data) {
    if (terbuka || dimatikan() || !data || !Array.isArray(data.video)) return;
    const video = data.video
      .filter(v => v && /^[\w-]{11}$/.test(v.id))
      .filter((v, i, semua) => semua.findIndex(item => item.id === v.id) === i)
      .slice(0, 4);
    if (video.length < 2) return;
    const posisi = video.length === 2 ? ['kiri', 'kanan'] : ['atas', 'kiri', 'kanan', 'bawah'];

    terbuka = true;
    const pemicu = document.activeElement;
    const lapis = elemen('div', 'vp-lapis');
    lapis.setAttribute('role', 'dialog');
    lapis.setAttribute('aria-modal', 'true');
    lapis.setAttribute('aria-labelledby', 'vpJudul');
    const grid = elemen('div', 'vp-grid');
    const konteks = elemen('div', 'vp-konteks');
    const ikon = elemen('div', 'vp-ikon', data.ikon || '\u2728');
    ikon.setAttribute('aria-hidden', 'true');
    const judul = elemen('h2', 'vp-judul', data.judul || 'Video untukmu');
    judul.id = 'vpJudul';
    const sapaan = elemen('p', 'vp-sapaan', data.sapaan || '');
    konteks.append(ikon, judul, sapaan);

    const tutup = elemen('button', 'vp-tutup', '\u2715');
    tutup.type = 'button';
    tutup.setAttribute('aria-label', 'Tutup');
    const tambah = elemen('div', 'vp-plus');
    tambah.setAttribute('aria-hidden', 'true');
    let pemutarLapis = null;
    let pemicuPemutar = null;
    let videoLatarPemutar = null;
    let videoLatarSebelumnyaDiputar = false;

    function tutupPemutar(kembalikanFokus) {
      if (!pemutarLapis) return;
      const lapisPemutar = pemutarLapis;
      pemutarLapis = null;
      lapisPemutar.querySelectorAll('iframe').forEach(frame => frame.remove());
      lapisPemutar.classList.remove('tampil');
      setTimeout(() => lapisPemutar.remove(), 220);
      lapis.removeAttribute('aria-hidden');
      document.body.classList.remove('vp-player-terbuka');
      if (videoLatarPemutar && videoLatarSebelumnyaDiputar) {
        videoLatarPemutar.play().catch(error => {
          if (error.name !== 'AbortError') {
            console.warn('Pemutaran video latar gagal dilanjutkan setelah video rekomendasi ditutup.', error);
          }
        });
      }
      videoLatarPemutar = null;
      videoLatarSebelumnyaDiputar = false;
      if (kembalikanFokus !== false && pemicuPemutar && pemicuPemutar.isConnected) {
        pemicuPemutar.focus();
      }
      pemicuPemutar = null;
    }

    function putarVideo(v, tombol) {
      if (pemutarLapis) return;
      pemicuPemutar = tombol;
      pemutarLapis = elemen('div', 'vp-player-lapis');
      pemutarLapis.setAttribute('role', 'dialog');
      pemutarLapis.setAttribute('aria-modal', 'true');
      pemutarLapis.setAttribute('aria-labelledby', 'vpPlayerJudul');

      const kotak = elemen('div', 'vp-player-kotak');
      const headerPemutar = elemen('div', 'vp-player-header');
      const judulPemutar = elemen('h3', 'vp-player-judul', v.judul);
      judulPemutar.id = 'vpPlayerJudul';
      const tutupPemutarButton = elemen('button', 'vp-player-tutup', '\u2715');
      tutupPemutarButton.type = 'button';
      tutupPemutarButton.setAttribute('aria-label', 'Tutup video');
      headerPemutar.append(judulPemutar, tutupPemutarButton);

      const areaVideo = elemen('div', 'vp-player-frame');
      const frame = document.createElement('iframe');
      frame.src = 'https://www.youtube-nocookie.com/embed/' + v.id + '?autoplay=1&rel=0';
      frame.title = v.judul;
      frame.allow = 'autoplay; encrypted-media; picture-in-picture';
      frame.allowFullscreen = true;
      videoLatarPemutar = document.querySelector('.background-bintang-jatuh');
      videoLatarSebelumnyaDiputar = Boolean(videoLatarPemutar && !videoLatarPemutar.paused && !videoLatarPemutar.ended);
      if (videoLatarSebelumnyaDiputar) videoLatarPemutar.pause();
      document.body.classList.add('vp-player-terbuka');
      areaVideo.appendChild(frame);
      kotak.append(headerPemutar, areaVideo);
      pemutarLapis.appendChild(kotak);
      pemutarLapis.addEventListener('click', ev => {
        if (ev.target === pemutarLapis) tutupPemutar();
      });
      tutupPemutarButton.addEventListener('click', () => tutupPemutar());

      document.body.appendChild(pemutarLapis);
      requestAnimationFrame(() => {
        if (!pemutarLapis) return;
        pemutarLapis.classList.add('tampil');
        requestAnimationFrame(() => {
          if (!pemutarLapis) return;
          tutupPemutarButton.focus();
          lapis.setAttribute('aria-hidden', 'true');
        });
      });
    }

    const kartu = [];
    video.forEach((v, i) => {
      const tombol = elemen('button', 'vp-kartu');
      tombol.type = 'button';
      tombol.dataset.pos = posisi[i];
      tombol.setAttribute('aria-label', 'Putar video: ' + v.judul);
      const gambar = elemen('img');
      gambar.src = 'https://i.ytimg.com/vi/' + v.id + '/hqdefault.jpg';
      gambar.alt = '';
      gambar.loading = 'lazy';
      const putar = elemen('span', 'vp-putar', '\u25B6');
      putar.setAttribute('aria-hidden', 'true');
      const teks = elemen('span', 'vp-judul-kartu', v.judul);
      tombol.append(gambar, putar, teks);
      tombol.addEventListener('click', () => {
        kartu.forEach(item => item.classList.remove('aktif'));
        tombol.classList.add('aktif');
        putarVideo(v, tombol);
      });
      kartu.push(tombol);
    });

    grid.append(konteks, tutup, ...kartu, tambah);
    lapis.appendChild(grid);
    document.body.appendChild(lapis);
    document.body.classList.add('vp-terbuka');
    requestAnimationFrame(() => requestAnimationFrame(() => {
      lapis.classList.add('tampil');
      tutup.focus();
    }));

    function tutupPopup() {
      if (!terbuka) return;
      terbuka = false;
      tutupPemutar(false);
      document.removeEventListener('keydown', tombolKeyboard);
      lapis.classList.remove('tampil');
      document.body.classList.remove('vp-terbuka');
      setTimeout(() => lapis.remove(), 500);
      if (pemicu && pemicu.focus) {
        try { pemicu.focus(); } catch (e) {}
      }
    }

    function tombolKeyboard(ev) {
      if (pemutarLapis) {
        if (ev.key === 'Escape') {
          ev.preventDefault();
          tutupPemutar();
          return;
        }
        if (ev.key === 'Tab') {
          const fokus = pemutarLapis.querySelectorAll('button, iframe');
          const awal = fokus[0];
          const akhir = fokus[fokus.length - 1];
          if (ev.shiftKey && document.activeElement === awal) {
            ev.preventDefault();
            akhir.focus();
          } else if (!ev.shiftKey && document.activeElement === akhir) {
            ev.preventDefault();
            awal.focus();
          }
        }
        return;
      }
      if (ev.key === 'Escape') {
        tutupPopup();
        return;
      }
      if (ev.key !== 'Tab') return;
      const fokus = lapis.querySelectorAll('button');
      if (!fokus.length) return;
      const awal = fokus[0];
      const akhir = fokus[fokus.length - 1];
      if (ev.shiftKey && document.activeElement === awal) {
        ev.preventDefault();
        akhir.focus();
      } else if (!ev.shiftKey && document.activeElement === akhir) {
        ev.preventDefault();
        awal.focus();
      }
    }

    document.addEventListener('keydown', tombolKeyboard);
    lapis.addEventListener('click', ev => {
      if (ev.target === lapis) tutupPopup();
    });
    tutup.addEventListener('click', tutupPopup);
  };
})();
