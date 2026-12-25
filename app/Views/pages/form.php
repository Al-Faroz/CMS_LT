<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title><?= $page ? 'Ubah' : 'Tambah' ?> Halaman · CMS LT</title>
<style>
:root{font-family:Inter,ui-sans-serif,system-ui,sans-serif;color:#172033;background:#f3f6f8}*{box-sizing:border-box}body{margin:0;padding:26px}main{max-width:900px;margin:28px auto;background:#fff;border:1px solid #dce6e2;border-radius:18px;padding:28px;box-shadow:0 18px 50px #163b2b0d}h1{margin:0}.muted{color:#64748b}.field{margin:18px 0}label{display:block;font-weight:650;margin-bottom:7px}input,textarea{width:100%;padding:11px 12px;border:1px solid #cbd5d1;border-radius:8px;font:inherit;color:#172033}textarea{min-height:100px;resize:vertical}.hint{font-size:.86rem;color:#64748b;margin-top:5px}.actions{display:flex;gap:9px;flex-wrap:wrap;margin-top:22px}button,a{font:inherit;text-decoration:none;border:1px solid #cbd5d1;border-radius:8px;padding:10px 14px;background:#fff;color:#183b2d;cursor:pointer}.primary{background:#176b4a;color:#fff;border-color:#176b4a}.error{padding:12px;background:#fff0f0;color:#9b2525;border-radius:8px}
</style></head><body><main>
<p class="muted">LematTeles · CMS LT / Area Pengelola</p><h1><?= $page ? 'Ubah Metadata Halaman' : 'Tambah Halaman' ?></h1><p class="muted">Halaman baru dibuat sebagai Draft. Page Editor dan blok konten akan menjadi tahap implementasi berikutnya.</p>
<?php if ($message = session()->getFlashdata('error')): ?><p class="error"><?= esc($message) ?></p><?php endif; ?>
<form method="post" action="<?= $page ? site_url('admin/pages/' . $page['id']) : site_url('admin/pages') ?>"><?= csrf_field() ?>
<div class="field"><label for="title">Judul halaman</label><input id="title" name="title" maxlength="180" required value="<?= esc(old('title', $page['title'] ?? '')) ?>"></div>
<div class="field"><label for="slug">Slug</label><input id="slug" name="slug" maxlength="190" required value="<?= esc(old('slug', $page['slug'] ?? '')) ?>"><p class="hint">Dibuat dari judul saat halaman baru dibuat. Setelah tersimpan, perubahan judul tidak mengubah slug secara otomatis.</p></div>
<div class="field"><label for="summary">Ringkasan</label><textarea id="summary" name="summary"><?= esc(old('summary', $page['summary'] ?? '')) ?></textarea></div>
<div class="field"><label for="seo_title">SEO Title (opsional)</label><input id="seo_title" name="seo_title" maxlength="70" value="<?= esc(old('seo_title', $page['seo_title'] ?? '')) ?>"><p class="hint">Kosong berarti mengikuti judul halaman.</p></div>
<div class="field"><label for="meta_description">Meta Description (opsional)</label><textarea id="meta_description" name="meta_description" maxlength="320"><?= esc(old('meta_description', $page['meta_description'] ?? '')) ?></textarea><p class="hint">Kosong berarti memakai ringkasan; jika ringkasan kosong, sistem akan mengambil teks awal konten setelah Page Editor tersedia.</p></div>
<div class="actions"><button class="primary" type="submit">Simpan Draft</button><a href="<?= site_url('admin/pages') ?>">Batal</a></div>
</form>
<script>
(() => {
    const title = document.getElementById('title');
    const slug = document.getElementById('slug');
    if (!title || !slug || slug.value !== '') return;
    let manuallyEdited = false;
    slug.addEventListener('input', () => { manuallyEdited = true; });
    title.addEventListener('input', () => {
        if (manuallyEdited) return;
        slug.value = title.value.toLowerCase().normalize('NFD').replace(/[\\u0300-\\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
    });
})();
</script>
</main></body></html>
