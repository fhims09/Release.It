/**
 * RELEASE.IT - KOMUNITAS INTERACTION ENGINE
 * Handles compose drawer, anonymous alias generator, modals (auth, edit, report, delete),
 * reactions, and AJAX replies with inline validation and toast notifications.
 */

function escapeHtml(str) {
  return String(str).replace(/[&<>"']/g, function (m) {
    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
  });
}

function formatTextWithBreaks(str) {
  return escapeHtml(str).replace(/\r?\n/g, '<br>');
}

function bukaFormTulis() {
  const box = document.getElementById('kotakTulisPost');
  const btn = document.getElementById('btnBukaTulis');
  if (box) {
    box.hidden = false;
    if (btn) btn.setAttribute('aria-expanded', 'true');
    box.scrollIntoView({ behavior: 'smooth', block: 'start' });
    const judul = document.getElementById('post_judul');
    if (judul) judul.focus();
  }
}

function tutupFormTulis() {
  const box = document.getElementById('kotakTulisPost');
  const btn = document.getElementById('btnBukaTulis');
  if (box) {
    box.hidden = true;
    if (btn) btn.setAttribute('aria-expanded', 'false');
  }
}

function pindahTabAuth(tab) {
  const fMasuk = document.getElementById('formMasuk');
  const fDaftar = document.getElementById('formDaftar');
  const bMasuk = document.getElementById('tabMasukBtn');
  const bDaftar = document.getElementById('tabDaftarBtn');
  const errBox = document.getElementById('authErrorBox');
  if (errBox) { errBox.hidden = true; errBox.textContent = ''; }
  if (!fMasuk || !fDaftar) return;

  if (tab === 'daftar') {
    fMasuk.hidden = true;
    fDaftar.hidden = false;
    bMasuk.classList.remove('aktif');
    bMasuk.setAttribute('aria-selected', 'false');
    bDaftar.classList.add('aktif');
    bDaftar.setAttribute('aria-selected', 'true');
    const first = fDaftar.querySelector('input:not([type=hidden])');
    if (first) first.focus();
  } else {
    fMasuk.hidden = false;
    fDaftar.hidden = true;
    bMasuk.classList.add('aktif');
    bMasuk.setAttribute('aria-selected', 'true');
    bDaftar.classList.remove('aktif');
    bDaftar.setAttribute('aria-selected', 'false');
    const first = fMasuk.querySelector('input:not([type=hidden])');
    if (first) first.focus();
  }
}

function bukaModalAuth(tab = 'masuk') {
  const modal = document.getElementById('modalAuth');
  if (modal) {
    modal.hidden = false;
    pindahTabAuth(tab);
  }
}

function tutupModalAuth() {
  const modal = document.getElementById('modalAuth');
  if (modal) modal.hidden = true;
}

function toggleAliasBox(show) {
  const box = document.getElementById('kotakAliasAnonim');
  if (box) {
    box.classList.toggle('alias-tersembunyi', !show);
  }
}

function toggleBalasan(id, btnEl) {
  const box = document.getElementById('balasan-box-' + id);
  if (box) {
    const wasHidden = box.hidden;
    box.hidden = !wasHidden;
    if (btnEl) btnEl.setAttribute('aria-expanded', wasHidden ? 'true' : 'false');
    if (wasHidden) {
      const textarea = box.querySelector('textarea[name="isi"]');
      if (textarea) textarea.focus();
    }
  }
}

async function kirimBalasanAjax(e, postId) {
  e.preventDefault();
  const form = e.target;
  const textarea = form.querySelector('textarea[name="isi"]');
  const tombolKirim = form.querySelector('button[type="submit"]');
  const isiTeks = textarea ? textarea.value.trim() : '';

  if (isiTeks.length < 2) {
    if (window.tampilToast) tampilToast('Balasan minimal 2 karakter.', 'salah');
    return;
  }

  tombolKirim.disabled = true;
  tombolKirim.textContent = 'Mengirim...';

  const formData = new FormData(form);

  try {
    const resp = await fetch('komunitas_aksi.php', {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      body: formData
    });
    const res = await resp.json();
    if (res.sukses && res.balasan) {
      const wadahDaftar = document.getElementById('daftar-balasan-' + postId);
      const pesanKosong = wadahDaftar.querySelector('.pesan-belum-ada-balasan');
      if (pesanKosong) pesanKosong.remove();

      const itemB = document.createElement('div');
      itemB.className = 'item-balasan';
      const lencanaClass = res.balasan.is_anonim ? 'mini-lencana anon' : 'mini-lencana anggota';
      const lencanaTeks = res.balasan.is_anonim ? 'Anonim' : 'Anggota';

      itemB.innerHTML = `
        <div class="header-balasan">
          <span class="penulis-balasan">
            <strong>${escapeHtml(res.balasan.nama)}</strong>
            <span class="${lencanaClass}">${lencanaTeks}</span>
          </span>
          <time class="waktu-balasan">${escapeHtml(res.balasan.waktu)}</time>
        </div>
        <div class="isi-balasan">${formatTextWithBreaks(res.balasan.isi)}</div>
      `;
      wadahDaftar.appendChild(itemB);

      textarea.value = '';
      const hitungBalasan = document.getElementById('hitung-balasan-' + postId);
      if (hitungBalasan) {
        hitungBalasan.textContent = (parseInt(hitungBalasan.textContent || '0', 10) + 1);
      }
      if (window.tampilToast) tampilToast('Pesan dukunganmu sudah terkirim.', 'sukses');
    } else {
      if (window.tampilToast) tampilToast(res.pesan || 'Gagal mengirim balasan.', 'salah');
    }
  } catch (err) {
    if (window.tampilToast) tampilToast('Terjadi kendala koneksi.', 'salah');
  } finally {
    tombolKirim.disabled = false;
    tombolKirim.textContent = 'Kirim Dukungan';
  }
}

document.addEventListener('DOMContentLoaded', () => {
  const csrfMeta = document.querySelector('meta[name="csrf"]');
  const csrfToken = csrfMeta ? csrfMeta.content : '';

  // Counter isi cerita baru
  const postIsi = document.getElementById('post_isi');
  const counterPostIsi = document.getElementById('counterPostIsi');
  if (postIsi && counterPostIsi) {
    postIsi.addEventListener('input', () => {
      counterPostIsi.textContent = postIsi.value.length;
    });
  }

  // Toggle form tulis cerita
  const btnBuka = document.getElementById('btnBukaTulis');
  if (btnBuka) btnBuka.addEventListener('click', bukaFormTulis);
  const btnTutup = document.getElementById('btnTutupTulis');
  if (btnTutup) btnTutup.addEventListener('click', tutupFormTulis);
  const btnBatal = document.getElementById('btnBatalTulis');
  if (btnBatal) btnBatal.addEventListener('click', tutupFormTulis);

  // Acak alias anonim
  const daftarKataDepan = ['Sobat', 'Teman', 'Jiwa', 'Pengelana', 'Bintang', 'Pohon', 'Awan', 'Ranting', 'Kembara', 'Hening'];
  const daftarKataSifat = ['Teduh', 'Tenang', 'Hangat', 'Sabar', 'Bening', 'Lembut', 'Tegar', 'Damai', 'Malam', 'Hujan'];
  const btnAcak = document.getElementById('btnAcakAlias');
  if (btnAcak) {
    btnAcak.addEventListener('click', () => {
      const d = daftarKataDepan[Math.floor(Math.random() * daftarKataDepan.length)];
      const s = daftarKataSifat[Math.floor(Math.random() * daftarKataSifat.length)];
      const k = Math.floor(Math.random() * 899 + 100);
      const aliasInput = document.getElementById('alias_anonim');
      if (aliasInput) aliasInput.value = d + ' ' + s + ' #' + k;
    });
  }

  // Modal Auth
  const btnBukaAuth = document.getElementById('btnBukaModalAuth');
  if (btnBukaAuth) btnBukaAuth.addEventListener('click', () => bukaModalAuth('masuk'));
  const btnTutupAuth = document.getElementById('btnTutupModalAuth');
  if (btnTutupAuth) btnTutupAuth.addEventListener('click', tutupModalAuth);
  const modalAuth = document.getElementById('modalAuth');
  if (modalAuth) {
    modalAuth.addEventListener('click', (e) => {
      if (e.target === modalAuth) tutupModalAuth();
    });
  }

  // AJAX submit Login & Daftar
  const authErrorBox = document.getElementById('authErrorBox');
  [document.getElementById('formMasuk'), document.getElementById('formDaftar')].forEach(form => {
    if (!form) return;
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (authErrorBox) { authErrorBox.hidden = true; authErrorBox.textContent = ''; }
      const submitBtn = form.querySelector('button[type="submit"]');
      const origText = submitBtn ? submitBtn.textContent : '';
      if (submitBtn) { submitBtn.disabled = true; submitBtn.textContent = 'Memproses...'; }
      try {
        const resp = await fetch('komunitas_aksi.php', {
          method: 'POST',
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
          body: new FormData(form)
        });
        const res = await resp.json();
        if (res.sukses) {
          window.location.href = form.id === 'formDaftar'
            ? 'komunitas.php?pesan=daftar_sukses'
            : 'komunitas.php?pesan=login_sukses';
        } else {
          if (authErrorBox) {
            authErrorBox.textContent = res.pesan || 'Gagal memproses permintaan.';
            authErrorBox.hidden = false;
          }
        }
      } catch (err) {
        if (authErrorBox) {
          authErrorBox.textContent = 'Terjadi kendala koneksi. Coba lagi ya.';
          authErrorBox.hidden = false;
        }
      } finally {
        if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = origText; }
      }
    });
  });

  // Tombol Reaksi Komunitas via AJAX
  document.querySelectorAll('.btn-reaksi').forEach(btn => {
    btn.addEventListener('click', async () => {
      const parentGrup = btn.closest('.grup-reaksi');
      if (!parentGrup) return;
      const postId = parentGrup.dataset.postId;
      const tipe = btn.dataset.tipe;

      const formData = new FormData();
      formData.append('aksi', 'reaksi');
      formData.append('id_post', postId);
      formData.append('tipe', tipe);
      formData.append('csrf', csrfToken);

      try {
        const resp = await fetch('komunitas_aksi.php', {
          method: 'POST',
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
          body: formData
        });
        const res = await resp.json();
        if (res.sukses) {
          btn.classList.toggle('aktif', res.status === 'ditambah');
          const pBtn = parentGrup.querySelector('[data-tipe="peluk"] .hitung-reaksi');
          const sBtn = parentGrup.querySelector('[data-tipe="semangat"] .hitung-reaksi');
          const rBtn = parentGrup.querySelector('[data-tipe="relate"] .hitung-reaksi');
          if (pBtn) pBtn.textContent = res.peluk;
          if (sBtn) sBtn.textContent = res.semangat;
          if (rBtn) rBtn.textContent = res.relate;
        } else if (window.tampilToast) {
          tampilToast(res.pesan || 'Gagal mengirim reaksi.', 'salah');
        }
      } catch (err) {
        if (window.tampilToast) tampilToast('Kendala koneksi saat mengirim reaksi.', 'salah');
      }
    });
  });

  // Modal Edit Cerita
  const modalEdit = document.getElementById('modalEditPost');
  const formEdit = document.getElementById('formEditPost');
  const editIdInput = document.getElementById('edit_id_post');
  const editJudulInput = document.getElementById('edit_judul');
  const editIsiInput = document.getElementById('edit_isi');
  const editErrBox = document.getElementById('editPostErrorBox');

  function tutupModalEdit() {
    if (modalEdit) modalEdit.hidden = true;
  }

  document.querySelectorAll('.btn-edit-post').forEach(btn => {
    btn.addEventListener('click', () => {
      if (!modalEdit) return;
      editIdInput.value = btn.dataset.id || '';
      editJudulInput.value = btn.dataset.judul || '';
      editIsiInput.value = btn.dataset.isi || '';
      if (editErrBox) { editErrBox.hidden = true; editErrBox.textContent = ''; }
      modalEdit.hidden = false;
      editJudulInput.focus();
    });
  });

  ['btnTutupModalEdit', 'btnBatalEditPost'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.addEventListener('click', tutupModalEdit);
  });
  if (modalEdit) {
    modalEdit.addEventListener('click', (e) => {
      if (e.target === modalEdit) tutupModalEdit();
    });
  }

  if (formEdit) {
    formEdit.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (editErrBox) { editErrBox.hidden = true; editErrBox.textContent = ''; }
      const submitBtn = formEdit.querySelector('button[type="submit"]');
      if (submitBtn) submitBtn.disabled = true;

      try {
        const resp = await fetch('komunitas_aksi.php', {
          method: 'POST',
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
          body: new FormData(formEdit)
        });
        const res = await resp.json();
        if (res.sukses && res.post) {
          const postId = res.post.id;
          const judulEl = document.getElementById('judul-post-' + postId);
          const isiEl = document.getElementById('isi-post-' + postId);
          if (judulEl) judulEl.textContent = res.post.judul;
          if (isiEl) isiEl.innerHTML = '<p>' + formatTextWithBreaks(res.post.isi) + '</p>';
          const triggerBtn = document.querySelector(`.btn-edit-post[data-id="${postId}"]`);
          if (triggerBtn) {
            triggerBtn.dataset.judul = res.post.judul;
            triggerBtn.dataset.isi = res.post.isi;
          }
          tutupModalEdit();
          if (window.tampilToast) tampilToast('Cerita berhasil diperbarui.', 'sukses');
        } else if (editErrBox) {
          editErrBox.textContent = res.pesan || 'Gagal memperbarui cerita.';
          editErrBox.hidden = false;
        }
      } catch (err) {
        if (editErrBox) {
          editErrBox.textContent = 'Terjadi kendala koneksi.';
          editErrBox.hidden = false;
        }
      } finally {
        if (submitBtn) submitBtn.disabled = false;
      }
    });
  }

  // Modal Laporkan Postingan
  const modalLapor = document.getElementById('modalLaporkan');
  const formLapor = document.getElementById('formLaporkan');
  const laporIdInput = document.getElementById('lapor_id_post');
  const laporAlasanInput = document.getElementById('lapor_alasan');
  const laporErrBox = document.getElementById('laporErrorBox');

  function tutupModalLapor() {
    if (modalLapor) modalLapor.hidden = true;
  }

  document.querySelectorAll('.btn-laporkan-post').forEach(btn => {
    btn.addEventListener('click', () => {
      if (!modalLapor) return;
      laporIdInput.value = btn.dataset.id || '';
      laporAlasanInput.value = '';
      document.querySelectorAll('#alasanPresetGrup .chip').forEach(c => c.classList.remove('aktif'));
      if (laporErrBox) { laporErrBox.hidden = true; laporErrBox.textContent = ''; }
      modalLapor.hidden = false;
      laporAlasanInput.focus();
    });
  });

  document.querySelectorAll('#alasanPresetGrup .chip').forEach(chip => {
    chip.addEventListener('click', () => {
      document.querySelectorAll('#alasanPresetGrup .chip').forEach(c => c.classList.remove('aktif'));
      chip.classList.add('aktif');
      laporAlasanInput.value = chip.dataset.alasan || '';
      laporAlasanInput.focus();
    });
  });

  ['btnTutupModalLapor', 'btnBatalLapor'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.addEventListener('click', tutupModalLapor);
  });
  if (modalLapor) {
    modalLapor.addEventListener('click', (e) => {
      if (e.target === modalLapor) tutupModalLapor();
    });
  }

  if (formLapor) {
    formLapor.addEventListener('submit', async (e) => {
      e.preventDefault();
      const alasan = laporAlasanInput.value.trim();
      if (alasan.length < 3) {
        if (laporErrBox) {
          laporErrBox.textContent = 'Alasan laporan minimal 3 karakter.';
          laporErrBox.hidden = false;
        }
        return;
      }
      const submitBtn = formLapor.querySelector('button[type="submit"]');
      if (submitBtn) submitBtn.disabled = true;

      const data = new FormData();
      data.append('aksi', 'laporkan');
      data.append('id_post', laporIdInput.value);
      data.append('alasan', alasan);
      data.append('csrf', csrfToken);

      try {
        const resp = await fetch('komunitas_aksi.php', {
          method: 'POST',
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
          body: data
        });
        const res = await resp.json();
        if (res.sukses) {
          tutupModalLapor();
          if (window.tampilToast) tampilToast(res.pesan || 'Laporan diterima.', 'sukses');
        } else if (laporErrBox) {
          laporErrBox.textContent = res.pesan || 'Gagal mengirim laporan.';
          laporErrBox.hidden = false;
        }
      } catch (err) {
        if (laporErrBox) {
          laporErrBox.textContent = 'Terjadi kendala koneksi.';
          laporErrBox.hidden = false;
        }
      } finally {
        if (submitBtn) submitBtn.disabled = false;
      }
    });
  }

  // Modal Konfirmasi Hapus Cerita
  const modalHapus = document.getElementById('modalHapusPost');
  const hapusIdInput = document.getElementById('hapus_id_post');
  const btnKonfirmasiHapus = document.getElementById('btnKonfirmasiHapusPost');

  function tutupModalHapus() {
    if (modalHapus) modalHapus.hidden = true;
  }

  document.querySelectorAll('.btn-hapus-post').forEach(btn => {
    btn.addEventListener('click', () => {
      if (!modalHapus) return;
      hapusIdInput.value = btn.dataset.id || '';
      modalHapus.hidden = false;
      if (btnKonfirmasiHapus) btnKonfirmasiHapus.focus();
    });
  });

  ['btnTutupModalHapus', 'btnBatalHapusPost'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.addEventListener('click', tutupModalHapus);
  });
  if (modalHapus) {
    modalHapus.addEventListener('click', (e) => {
      if (e.target === modalHapus) tutupModalHapus();
    });
  }

  if (btnKonfirmasiHapus) {
    btnKonfirmasiHapus.addEventListener('click', async () => {
      const postId = hapusIdInput.value;
      if (!postId) return;
      btnKonfirmasiHapus.disabled = true;

      const data = new FormData();
      data.append('aksi', 'hapus_post');
      data.append('id_post', postId);
      data.append('csrf', csrfToken);

      try {
        const resp = await fetch('komunitas_aksi.php', {
          method: 'POST',
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
          body: data
        });
        const res = await resp.json();
        if (res.sukses) {
          const kartu = document.getElementById('post-' + postId);
          if (kartu) kartu.remove();
          tutupModalHapus();
          if (window.tampilToast) tampilToast('Cerita berhasil dihapus.', 'sukses');
        } else {
          tutupModalHapus();
          if (window.tampilToast) tampilToast(res.pesan || 'Gagal menghapus cerita.', 'salah');
        }
      } catch (err) {
        tutupModalHapus();
        if (window.tampilToast) tampilToast('Terjadi kendala koneksi.', 'salah');
      } finally {
        btnKonfirmasiHapus.disabled = false;
      }
    });
  }

  // Tutup semua modal dengan tombol Escape
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      tutupModalAuth();
      tutupModalEdit();
      tutupModalLapor();
      tutupModalHapus();
      tutupFormTulis();
    }
  });
});
