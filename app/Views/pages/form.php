<section class="admin-module">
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
        slug.value = title.value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
    });
})();
</script>
</section>