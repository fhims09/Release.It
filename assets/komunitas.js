function laporkanPost(postId) {
  const alasan = prompt('Mengapa postingan ini perlu ditinjau moderator?');
  if (!alasan || alasan.trim().length < 3) return;
  const csrf = document.querySelector('meta[name="csrf"]')?.content || '';
  const data = new FormData();
  data.append('aksi', 'laporkan');
  data.append('id_post', postId);
  data.append('alasan', alasan.trim());
  data.append('csrf', csrf);
  fetch('komunitas_aksi.php', {
    method: 'POST',
    headers: { 'X-Requested-With': 'XMLHttpRequest' },
    body: data
  }).then(r => r.json()).then(res => alert(res.pesan)).catch(() => alert('Gagal mengirim laporan.'));
}

function ubahPost(postId, judulAwal, isiAwal) {
  const judul = prompt('Judul cerita', judulAwal);
  if (judul === null) return;
  const isi = prompt('Isi cerita', isiAwal);
  if (isi === null) return;
  const form = document.createElement('form');
  form.method = 'post';
  form.action = 'komunitas_aksi.php';
  const fields = {
    aksi: 'ubah_post',
    id_post: postId,
    judul,
    isi,
    csrf: document.querySelector('meta[name="csrf"]')?.content || ''
  };
  Object.entries(fields).forEach(([name, value]) => {
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = name;
    input.value = value;
    form.appendChild(input);
  });
  document.body.appendChild(form);
  form.submit();
}
