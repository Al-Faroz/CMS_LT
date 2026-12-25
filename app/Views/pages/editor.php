<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Page Editor · <?= esc($page['title']) ?> · CMS LT</title>
<link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/49.3.2/ckeditor5.css">
<style>
:root{font-family:Inter,ui-sans-serif,system-ui,sans-serif;color:#172033;background:#f3f6f8}*{box-sizing:border-box}body{margin:0;padding:22px}main{max-width:1120px;margin:22px auto;background:#fff;border:1px solid #dce6e2;border-radius:18px;padding:26px;box-shadow:0 18px 50px #163b2b0d}.head{display:flex;justify-content:space-between;gap:12px;align-items:center;flex-wrap:wrap}h1{margin:0}.muted{color:#64748b}.notice{padding:12px 14px;border-radius:9px;background:#edf8f1}.warn{background:#fff7e6;border:1px solid #ead7a8}.error{background:#fff0f0;color:#9b2525}.toolbar{display:flex;gap:9px;flex-wrap:wrap;margin:18px 0}button,a{font:inherit;text-decoration:none;border:1px solid #cbd5d1;border-radius:8px;padding:10px 14px;background:#fff;color:#183b2d;cursor:pointer}.primary{background:#176b4a;color:#fff;border-color:#176b4a}.editor-shell{border:1px solid #dce6e2;border-radius:12px;padding:18px;min-height:250px}.editor-actions{display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin:0 0 14px}.editor-status{padding:10px 12px;border-radius:8px;background:#f1f5f9;color:#475569}.editor-status.error{background:#fff0f0;color:#9b2525}.ce-toolbar{z-index:5}.ce-block__content,.ce-toolbar__content{max-width:100%}.codex-editor__redactor{padding-bottom:35px!important}.ce-block{margin-bottom:14px}.ce-toolbar__plus,.ce-toolbar__settings-btn{color:#176b4a}.ck-editor__editable{min-height:130px}.save-state{font-size:.9rem;color:#64748b;margin-left:auto}.object-reference-block{display:grid;gap:10px;padding:14px;border:1px solid #dce6e2;border-radius:10px;background:#fbfdfb}.object-reference-block label{font-weight:650}.object-reference-select{width:100%;padding:10px;border:1px solid #cbd5d1;border-radius:8px;background:#fff}.object-preview-panel{min-height:54px;padding:12px;border:1px dashed #cbd5d1;border-radius:8px;background:#fff}.object-preview-panel:empty{display:none}.object-preview-panel .public-object{margin:0;padding:12px}.object-preview-message{margin:0;color:#64748b;font-size:.9rem}.object-preview-panel .public-object h2{font-size:1.1rem}.object-preview-panel .public-object h3{font-size:1rem}@media(max-width:700px){body{padding:8px}main{padding:14px}.editor-shell{padding:8px}}
</style></head><body><main>
<div class="head"><div><h1><?= esc($page['title']) ?></h1><p class="muted">Slug: <code><?= esc($page['slug']) ?></code> · Status: <?= $page['status'] === 'published' ? 'Terbit' : 'Draft' ?></p></div><a href="<?= site_url('admin/pages') ?>">Kembali ke Manajemen Halaman</a></div>
<?php if ($message = session()->getFlashdata('success')): ?><p class="notice"><?= esc($message) ?></p><?php endif; ?>
<?php if ($message = session()->getFlashdata('error')): ?><p class="notice error"><?= esc($message) ?></p><?php endif; ?>
<?php if (! $schemaReady): ?>
<p class="notice warn"><strong>Schema Page Blocks belum tersedia.</strong> Jalankan <code>database/sql/004_page_blocks_schema.sql</code> pada database <code>cms_lt</code>, lalu muat ulang halaman.</p>
<?php else: ?>
<?php if (! $settingsReady): ?>
<p class="notice warn">Tabel pengaturan belum tersedia. Jalankan <code>database/sql/005_system_settings_schema.sql</code>, lalu atur license key melalui <a href="<?= site_url('admin/settings') ?>">Pengaturan Sistem</a>.</p>
<?php elseif ($ckeditorLicenseKey === ''): ?>
<p class="notice warn"><strong>CKEditor 5 belum diaktifkan.</strong> Konfigurasikan license key melalui <a href="<?= site_url('admin/settings') ?>">Pengaturan Sistem</a> terlebih dahulu.</p>
<?php endif; ?>
<form id="page-editor-form" method="post" action="<?= site_url('admin/pages/' . $page['id'] . '/editor') ?>">
<?= csrf_field() ?><input type="hidden" id="document_json" name="document_json">
<div class="toolbar"><button class="primary" id="save-editor" type="submit" <?= $ckeditorLicenseKey === '' ? 'disabled' : '' ?>>Simpan Konten</button><a href="<?= site_url('admin/pages/' . $page['id'] . '/edit') ?>">Ubah Metadata</a><span class="save-state" id="save-state">Belum ada perubahan.</span></div>
<div class="editor-actions"><button type="button" id="add-rich-text" <?= $ckeditorLicenseKey === '' ? 'disabled' : '' ?>>+ Tambah Rich Text</button><button type="button" id="add-object" <?= $ckeditorLicenseKey === '' || $objectInstances === [] ? 'disabled' : '' ?>>+ Pasang Object</button><?php if ($objectInstances === []): ?><span class="muted">Belum ada Object Aktif yang dapat dipasang. Buat Object di Object Library dan ubah statusnya menjadi Aktif.</span><?php endif; ?><span class="editor-status" id="editor-runtime-status">Memuat editor…</span></div><div class="editor-shell"><div id="editorjs"></div></div>
</form>
<?php endif; ?>
</main>
<?php if ($schemaReady && $ckeditorLicenseKey !== ''): ?>
<script src="https://cdn.jsdelivr.net/npm/@editorjs/editorjs@2.31.0"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/49.3.2/ckeditor5.umd.js"></script>
<script>
(() => {
    const initialData = <?= json_encode($document, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const licenseKey = <?= json_encode($ckeditorLicenseKey, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const state = document.getElementById('save-state');
    const runtimeStatus = document.getElementById('editor-runtime-status');
    const form = document.getElementById('page-editor-form');
    const hidden = document.getElementById('document_json');
    const saveButton = document.getElementById('save-editor');
    const addButton = document.getElementById('add-rich-text');
    const addObjectButton = document.getElementById('add-object');
    const objectInstances = <?= json_encode($objectInstances ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const objectPreviewUrl = <?= json_encode(site_url('admin/pages/object-preview'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;

    let dirty = false;
    let editorInstance = null;
    let editorReady = false;

    function showRuntimeError(message, error) {
        console.error(message, error || '');
        runtimeStatus.textContent = message;
        runtimeStatus.classList.add('error');
        saveButton.disabled = true;
        addButton.disabled = true;
        addObjectButton.disabled = true;
    }
    function markDirty() {
        dirty = true;
        state.textContent = 'Ada perubahan yang belum disimpan.';
    }

    if (typeof window.EditorJS !== 'function') {
        showRuntimeError('Editor.js gagal dimuat. Periksa koneksi CDN atau pemblokir konten.');
        return;
    }
    if (!window.CKEDITOR || !window.CKEDITOR.ClassicEditor) {
        showRuntimeError('CKEditor 5 gagal dimuat. Periksa koneksi CDN.');
        return;
    }

    class RichTextTool {
        static get toolbox() {
            return { title: 'Rich Text', icon: '<svg width="18" height="18" viewBox="0 0 18 18"><path d="M3 3h12M9 3v12M5 15h8" stroke="currentColor" stroke-width="1.5" fill="none"/></svg>' };
        }
        constructor({ data }) {
            this.data = data || { html: '<p></p>' };
            this.wrapper = document.createElement('div');
            this.wrapper.className = 'rich-text-block';
            this.editorPromise = null;
        }
        render() {
            this.wrapper.innerHTML = '';
            const mount = document.createElement('div');
            mount.innerHTML = this.data.html || '<p></p>';
            this.wrapper.appendChild(mount);
            const {
                ClassicEditor, Essentials, Paragraph, Heading,
                Bold, Italic, Link, List, BlockQuote
            } = CKEDITOR;

            const editorConfig = {
                attachTo: mount,
                licenseKey,
                plugins: [Essentials, Paragraph, Heading, Bold, Italic, Link, List, BlockQuote],
                toolbar: ['undo', 'redo', '|', 'heading', '|', 'bold', 'italic', '|', 'link', 'bulletedList', 'numberedList', 'blockQuote'],
                heading: { options: [
                    { model: 'paragraph', title: 'Paragraf', class: 'ck-heading_paragraph' },
                    { model: 'heading2', view: 'h2', title: 'Judul 2', class: 'ck-heading_heading2' },
                    { model: 'heading3', view: 'h3', title: 'Judul 3', class: 'ck-heading_heading3' },
                    { model: 'heading4', view: 'h4', title: 'Judul 4', class: 'ck-heading_heading4' }
                ]},
                root: { placeholder: 'Tulis konten halaman...' }
            };

            // Editor.js calls render() before attaching the returned element.
            // Wait one animation frame so CKEditor receives a connected source element.
            this.editorPromise = new Promise((resolve, reject) => {
                requestAnimationFrame(() => {
                    if (!mount.isConnected) {
                        reject(new Error('Elemen Rich Text belum terpasang pada halaman.'));
                        return;
                    }
                    ClassicEditor.create(editorConfig).then(resolve, reject);
                });
            });
            this.editorPromise.then((editor) => {
                editor.model.document.on('change:data', markDirty);
            }).catch((error) => {
                showRuntimeError('CKEditor gagal diinisialisasi: ' + (error && error.message ? error.message : 'periksa Console browser dan license key.'), error);
            });
            return this.wrapper;
        }
        async save() {
            const editor = await this.editorPromise;
            return { html: editor.getData() };
        }
        async destroy() {
            if (this.editorPromise) {
                const editor = await this.editorPromise;
                await editor.destroy();
            }
        }
    }

    class ObjectReferenceTool {
        static get toolbox() { return { title: 'Reusable Object', icon: '<svg width="18" height="18" viewBox="0 0 18 18"><rect x="2" y="2" width="14" height="14" rx="2" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>' }; }
        static validate(data) { return Number(data && data.objectInstanceId) > 0; }
        constructor({ data }) {
            this.data = data || { objectInstanceId: 0 };
            this.wrapper = document.createElement('div');
            this.abortController = null;
        }
        render() {
            const label = document.createElement('label');
            label.textContent = 'Reusable Object Instance';
            const select = document.createElement('select');
            select.className = 'object-reference-select';
            select.required = true;
            select.setAttribute('aria-label', 'Pilih reusable Object Instance aktif');
            const empty = document.createElement('option');
            empty.value = '';
            empty.textContent = 'Pilih Object Aktif';
            select.appendChild(empty);
            objectInstances.forEach((item) => {
                const option = document.createElement('option');
                option.value = String(item.id);
                option.textContent = item.name + ' · ' + item.type_name;
                select.appendChild(option);
            });
            select.value = String(this.data.objectInstanceId || '');

            const preview = document.createElement('div');
            preview.className = 'object-preview-panel';
            preview.setAttribute('aria-live', 'polite');
            preview.setAttribute('aria-label', 'Preview Object');
            this.select = select;
            this.preview = preview;
            select.addEventListener('change', () => {
                markDirty();
                this.loadPreview();
            });
            this.wrapper.className = 'object-reference-block';
            this.wrapper.append(label, select, preview);
            this.loadPreview();
            return this.wrapper;
        }
        async loadPreview() {
            const id = Number(this.select && this.select.value || 0);
            if (this.abortController) this.abortController.abort();
            if (!id) {
                this.preview.innerHTML = '<p class="object-preview-message">Pilih Object Aktif untuk melihat preview.</p>';
                return;
            }

            const controller = new AbortController();
            this.abortController = controller;
            this.preview.textContent = 'Memuat preview Object…';
            try {
                const response = await fetch(objectPreviewUrl + '/' + encodeURIComponent(String(id)), {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: { 'Accept': 'application/json' },
                    signal: controller.signal
                });
                const result = await response.json();
                if (!response.ok || result.status !== 'ok') {
                    throw new Error(result.message || 'Preview Object tidak dapat dimuat.');
                }
                if (this.abortController !== controller) return;
                this.preview.innerHTML = result.html || '<p class="object-preview-message">Object belum memiliki konten untuk ditampilkan.</p>';
            } catch (error) {
                if (error && error.name === 'AbortError') return;
                if (this.abortController !== controller) return;
                this.preview.textContent = error && error.message ? error.message : 'Preview Object gagal dimuat.';
            }
        }
        save() { return { objectInstanceId: Number(this.select.value || 0) }; }
        destroy() {
            if (this.abortController) this.abortController.abort();
        }
    }

    try {
        editorInstance = new EditorJS({
            holder: 'editorjs',
            data: initialData,
            tools: { richText: RichTextTool, objectReference: ObjectReferenceTool },
            minHeight: 180,
            autofocus: false,
            onChange: markDirty
        });

        editorInstance.isReady.then(async () => {
            editorReady = true;
            runtimeStatus.textContent = 'Editor siap. Klik “Tambah Rich Text” untuk mulai menulis.';
            if (editorInstance.blocks.getBlocksCount() === 0) {
                await editorInstance.blocks.insert('richText', { html: '<p></p>' });
            }
        }).catch((error) => {
            showRuntimeError('Editor.js gagal diinisialisasi. Periksa Console browser.', error);
        });
    } catch (error) {
        showRuntimeError('Editor.js gagal dijalankan. Periksa Console browser.', error);
    }

    addButton.addEventListener('click', async () => {
        if (!editorReady) return;
        try {
            await editorInstance.blocks.insert('richText', { html: '<p></p>' });
            markDirty();
        } catch (error) {
            showRuntimeError('Blok Rich Text gagal ditambahkan.', error);
        }
    });

    addObjectButton.addEventListener('click', async () => {
        if (!editorReady || objectInstances.length === 0) return;
        try { await editorInstance.blocks.insert('objectReference', { objectInstanceId: 0 }); markDirty(); }
        catch (error) { showRuntimeError('Placement Object gagal ditambahkan.', error); }
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!editorReady) return;
        const invalidPlacement = Array.from(document.querySelectorAll('.object-reference-select')).some((select) => !Number(select.value || 0));
        if (invalidPlacement) {
            state.textContent = 'Pilih Object Aktif pada setiap blok Object sebelum menyimpan.';
            const firstInvalid = document.querySelector('.object-reference-select:not(:valid)');
            if (firstInvalid) firstInvalid.focus();
            return;
        }
        saveButton.disabled = true;
        state.textContent = 'Menyimpan...';
        try {
            const output = await editorInstance.save();
            hidden.value = JSON.stringify(output);
            form.submit();
        } catch (error) {
            console.error(error);
            state.textContent = 'Konten gagal diproses. Perubahan belum disimpan.';
            saveButton.disabled = false;
        }
    });

    window.addEventListener('beforeunload', (event) => {
        if (!dirty) return;
        event.preventDefault();
        event.returnValue = '';
    });
})();
</script>
<?php endif; ?>
</body></html>
