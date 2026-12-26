<?php
$typeCode = (string) ($typeCode ?? '');
$configData = is_array($configData ?? null) ? $configData : [];
$oldConfigJson = old('config_json');
if (is_string($oldConfigJson) && $oldConfigJson !== '') {
    $decodedOldConfig = json_decode($oldConfigJson, true);
    if (is_array($decodedOldConfig) && ($decodedOldConfig === [] || ! array_is_list($decodedOldConfig))) {
        $configData = $decodedOldConfig;
    }
}
$selectedType = $typeCode !== '' ? $typeCode : (string) old('object_type_id', '');
$typesById = [];
foreach ($types as $type) $typesById[(string) $type['id']] = $type['code'];
$initialType = $typeCode !== '' ? $typeCode : ($typesById[$selectedType] ?? '');
$configData = (new \App\Libraries\Objects\ObjectConfigValidator())->normalize($initialType, $configData);
$workspaceStep = (string) ($workspaceStep ?? old('workspace_step', 'settings'));
if (! in_array($workspaceStep, ['settings', 'data'], true)) $workspaceStep = 'settings';
$isTwoStep = $object && ! in_array($typeCode, ['cta_button', 'internal_embed', 'html_embed'], true);
if (! $isTwoStep) $workspaceStep = 'settings';
?>
<section class="admin-module object-form" data-workspace-step="<?= esc($workspaceStep) ?>">
<div class="head"><div><h1><?= $object ? 'Workspace Object' : 'Buat Object Instance' ?></h1><p class="muted"><?= $object ? esc($object['name']) . ' · ' . esc($object['status']) : 'Simpan pengaturan awal untuk membuat Object Draft.' ?></p></div><a href="<?= site_url('admin/objects') ?>">Kembali ke Object Library</a></div>
<?php if ($isTwoStep): ?>
<nav class="object-workspace-nav" aria-label="Tahap authoring Object">
<a href="<?= site_url('admin/objects/' . $object['id'] . '/edit?step=settings') ?>" class="<?= $workspaceStep === 'settings' ? 'active' : '' ?>" <?= $workspaceStep === 'settings' ? 'aria-current="step"' : '' ?>><span>01</span> Pengaturan Object</a>
<a href="<?= site_url('admin/objects/' . $object['id'] . '/edit?step=data') ?>" class="<?= $workspaceStep === 'data' ? 'active' : '' ?>" <?= $workspaceStep === 'data' ? 'aria-current="step"' : '' ?>><span>02</span> Kelola Data</a>
</nav>
<?php endif; ?>
<?php if ($m = session()->getFlashdata('success')): ?><p class="notice"><?= esc($m) ?></p><?php endif; ?>
<?php if ($m = session()->getFlashdata('error')): ?><p class="error"><?= esc($m) ?></p><?php endif; ?>
<?php if ($object && $affectedPages): ?><div class="warning"><strong>Halaman terdampak:</strong><ul><?php foreach ($affectedPages as $p): ?><li><?= esc($p['title']) ?> — /<?= esc($p['slug']) ?> (<?= esc($p['status']) ?>)</li><?php endforeach; ?></ul>Perubahan instance reusable memengaruhi seluruh placement.</div><?php endif; ?>
<form id="object-config-form" method="post" action="<?= $object ? site_url('admin/objects/' . $object['id']) : site_url('admin/objects') ?>">
<?= csrf_field() ?>
<div id="object-settings-identity" class="<?= $workspaceStep === 'data' ? 'workspace-hidden' : '' ?>">
<div class="field"><label for="name">Nama Object</label><input id="name" name="name" maxlength="180" required value="<?= esc(old('name', $object['name'] ?? '')) ?>"></div>
<div class="field"><label for="object_type_id">Jenis Object</label><select id="object_type_id" name="object_type_id" required <?= $object ? 'disabled' : '' ?>><option value="">Pilih jenis</option><?php foreach ($types as $t): ?><option value="<?= $t['id'] ?>" data-code="<?= esc($t['code']) ?>" <?= (string) old('object_type_id', $object['object_type_id'] ?? '') === (string) $t['id'] ? 'selected' : '' ?>><?= esc($t['name']) ?></option><?php endforeach; ?></select><?php if ($object): ?><input type="hidden" name="object_type_id" value="<?= $object['object_type_id'] ?>"><p class="hint">Jenis tidak dapat diubah setelah instance dibuat.</p><?php endif; ?></div>
</div>
<input type="hidden" name="workspace_step" id="workspace_step" value="<?= esc($workspaceStep) ?>">
<?php if ($object): ?><input type="hidden" name="config_version" value="<?= (int) ($configVersion ?? $object['config_version']) ?>"><?php endif; ?>
<div id="object-config-fields" class="object-config-fields" aria-live="polite"></div>
<input type="hidden" id="config_json" name="config_json" value="">
<?php if ($object && $affectedPages): ?><label class="check"><input type="checkbox" name="confirm_impact" value="1"> Saya telah meninjau halaman terdampak.</label><?php endif; ?>
<div class="actions"><button class="primary" type="submit"><?= $workspaceStep === 'data' ? 'Simpan Data' : ($isTwoStep ? 'Simpan Pengaturan' : 'Simpan Object') ?></button><a href="<?= site_url('admin/objects') ?>">Tutup Workspace</a></div>
</form>
</section>
<style>
.object-form .object-config-fields{border-top:1px solid #e4ebe6;margin-top:20px;padding-top:4px}
.object-form .workspace-hidden{display:none!important}
.object-form .object-workspace-nav{display:flex;gap:10px;flex-wrap:wrap;margin:18px 0 22px;border-bottom:1px solid #dfe8e2;padding-bottom:12px}
.object-form .object-workspace-nav a{display:inline-flex;align-items:center;gap:9px;padding:10px 15px;border:1px solid #d9e4dc;border-radius:10px;text-decoration:none;color:#355344;background:#fff}
.object-form .object-workspace-nav a.active{border-color:#4c9472;background:#edf7f0;color:#14583f;font-weight:700}
.object-form .object-workspace-nav a span{display:inline-grid;place-items:center;width:24px;height:24px;border-radius:50%;background:#e4eee7;font-size:.75rem}
.object-form .datatable-grid-wrap{overflow-x:auto;max-width:100%}
.object-form .datatable-edit-grid{width:100%;border-collapse:collapse;min-width:520px}
.object-form .datatable-edit-grid th,.object-form .datatable-edit-grid td{padding:8px;border-bottom:1px solid #e1e9e4;text-align:left;vertical-align:middle}
.object-form .datatable-edit-grid input{min-width:120px;width:100%;box-sizing:border-box}
.object-form .datatable-column .repeat-head{justify-content:flex-end;flex-wrap:wrap}
.object-form .config-section{background:#fff;border:1px solid #e1e9e4;border-radius:12px;padding:16px;margin:16px 0}
.object-form .config-section h2{font-size:1rem;margin:0 0 12px}
.object-form .config-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.object-form .config-field{min-width:0}
.object-form .config-field.full{grid-column:1/-1}
.object-form .config-field label{margin:4px 0 6px}
.object-form .config-field textarea{min-height:92px}
.object-form .repeat-item{border:1px solid #e5ebe7;border-radius:9px;padding:12px;margin:10px 0;background:#fbfdfb}
.object-form .repeat-head{display:flex;align-items:center;justify-content:space-between;gap:10px}
.object-form .repeat-head strong{font-size:.88rem}
.object-form .repeat-head button,.object-form .add-item{border:1px solid #cbd8d0;background:#fff;border-radius:8px;padding:7px 10px;cursor:pointer}
.object-form .add-item{margin-top:8px;color:#14583f;font-weight:650}
.object-form .config-note{font-size:.82rem;color:#68786e;margin:6px 0 0}
@media(max-width:700px){.object-form .config-grid{grid-template-columns:1fr}.object-form .config-field.full{grid-column:auto}}
</style>
<script>
(() => {
 const form=document.getElementById('object-config-form');
 const host=document.getElementById('object-config-fields');
 const typeSelect=document.getElementById('object_type_id');
 const hidden=document.getElementById('config_json');
 if(!form||!host||!typeSelect||!hidden)return;
 const initialType=<?= json_encode($initialType, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) ?>;
 const initialConfig=<?= json_encode((object) $configData, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) ?>;
 const workspaceStep=<?= json_encode($workspaceStep, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) ?>;
 const twoStepTypes=['datatable','chart','statistic','calendar','google_drive_album','faq','document_library','video_gallery','announcement','testimonial','card_collection'];
 let dirty=false,submitting=false;
 const schemas={
  cta_button:{title:'Pengaturan tombol CTA',note:'Tombol publik memerlukan label yang jelas dan tujuan HTTPS atau path relatif satu-origin. Gunakan path internal untuk halaman dalam situs ini.',fields:[['label','Label tombol'],['url','URL tujuan','url']]},
  datatable:{fields:[],repeaters:[{key:'columns',title:'Kolom tabel',fields:[['key','Kunci data'],['label','Judul kolom']]},{key:'rows',title:'Baris data',fields:[['__row','Data baris (pisahkan nilai dengan TAB)']]}]},
  chart:{fields:[['chart_type','Tipe visualisasi','select',[['bar','Bar / Column'],['line','Line'],['pie','Pie'],['doughnut','Doughnut']]],['__labels','Label kategori (satu per baris','lines']],repeaters:[{key:'series',title:'Seri data',fields:[['name','Nama seri'],['__data','Nilai (satu per baris','lines']]}]},
  statistic:{fields:[['number_format','Format angka']],repeaters:[{key:'items',title:'Metrik statistik',fields:[['value','Nilai'],['label','Label metrik'],['unit','Satuan'],['source','Definisi / sumber metrik','textarea']]}]},
  calendar:{fields:[['timezone','Zona waktu (ID IANA)'],['date_format','Format tanggal']],repeaters:[{key:'items',title:'Agenda / event',fields:[['date','Tanggal atau waktu mulai','date'],['end','Tanggal/waktu selesai (opsional)','date'],['title','Nama kegiatan'],['description','Deskripsi','textarea']]}]},
  google_drive_album:{note:'URL gambar menampilkan foto; URL Google Drive Viewer opsional menentukan tujuan saat foto diklik. Folder tetap referensi, bukan sinkronisasi otomatis.',fields:[['folder_url','URL folder Google Drive','url']],repeaters:[{key:'items',title:'Foto album',fields:[['image_url','URL gambar','url'],['viewer_url','URL Google Drive Viewer (opsional)','url'],['caption','Keterangan']]}]},
  internal_embed:{title:'Pengaturan Embed Internal',note:'Gunakan path relatif satu-origin (misalnya /layanan) atau URL HTTPS tepercaya. Hindari URL protocol-relative dan skema selain HTTPS.',fields:[['url','URL atau path internal','url']]},
  html_embed:{title:'Konten Embed HTML',note:'HTML akan disanitasi di server sebelum disimpan. Script, event handler, dan atribut/URL berbahaya tidak akan dipertahankan. Jangan menempelkan kredensial atau kode rahasia.',fields:[['__html','Markup HTML','textarea']]},
  faq:{repeaters:[{key:'items',title:'Pertanyaan dan jawaban',fields:[['question','Pertanyaan'],['answer','Jawaban','textarea']]}]},
  document_library:{repeaters:[{key:'items',title:'Dokumen',fields:[['title','Nama dokumen'],['description','Keterangan','textarea'],['url','URL dokumen','url']]}]},
  video_gallery:{repeaters:[{key:'items',title:'Video',fields:[['title','Judul video'],['description','Keterangan','textarea'],['video_url','URL video','url'],['image_url','Thumbnail video (opsional)','url']]}]},
  announcement:{repeaters:[{key:'items',title:'Pengumuman',fields:[['title','Judul pengumuman'],['date','Tanggal pengumuman (YYYY-MM-DD)'],['description','Isi pengumuman','textarea'],['url','URL terkait','url']]}]},
  testimonial:{note:'Tampilkan testimoni hanya setelah pengelola memastikan izin publikasi identitas dan isi. Foto bersifat opsional dan hanya boleh dipublikasikan dengan izin.',repeaters:[{key:'items',title:'Testimoni',fields:[['title','Nama pemberi testimoni (opsional)'],['image_url','URL foto (opsional)','url'],['description','Isi testimoni','textarea'],['visibility','Status publikasi','select',[['visible','Ditampilkan'],['hidden','Disembunyikan']]]]}]},
  card_collection:{repeaters:[{key:'items',title:'Kartu konten',fields:[['title','Judul kartu'],['description','Deskripsi','textarea'],['image_url','URL gambar','url'],['url','URL tujuan','url']]}]}
 };
 const common=[['title','Judul tampilan'],['description','Deskripsi','textarea']];
 const esc=s=>String(s??'');
 function field(parent,def,value='',full=false){
  const [key,label,kind,choices]=def;
  const wrap=document.createElement('div');wrap.className='config-field'+(full?' full':'');
  const id='cfg-'+key+'-'+Math.random().toString(36).slice(2,8);
  const l=document.createElement('label');l.htmlFor=id;l.textContent=label;wrap.append(l);
  const el=document.createElement(kind==='textarea'||kind==='lines'?'textarea':(kind==='select'?'select':'input'));
  el.id=id;el.dataset.key=key;
  if(kind==='select'&&Array.isArray(choices)){choices.forEach(([value,text])=>{const option=document.createElement('option');option.value=value;option.textContent=text;el.append(option);});}
  if(kind==='url')el.type='url';else if(kind==='date')el.type='text';else if(kind!=='select')el.type='text';
  if(kind==='lines')el.placeholder='Satu nilai per baris';
  if(kind==='textarea')el.rows=4;
  el.value=Array.isArray(value)?value.join('\n'):esc(value);
  if(kind==='url')el.placeholder='https://… atau /path-internal';
  wrap.append(el);parent.append(wrap);
 }
 function section(title){const s=document.createElement('section');s.className='config-section';const h=document.createElement('h2');h.textContent=title;s.append(h);host.append(s);return s;}
 function render(type,config){
  host.replaceChildren();
  if(!schemas[type]){const p=document.createElement('p');p.className='hint';p.textContent='Pilih jenis Object untuk menampilkan konfigurasi.';host.append(p);return;}
  const schema=schemas[type],twoStep=twoStepTypes.includes(type);
  if(type==='chart' && workspaceStep==='data'){
   const labels=Array.isArray(config.labels)?[...config.labels]:[], series=Array.isArray(config.series)?config.series.map(x=>({name:x.name||'',data:Array.isArray(x.data)?[...x.data]:[]})):[];
   const a=section('Label kategori'),labelList=document.createElement('div');a.append(labelList);
   const b=section('Seri dan nilai grafik'),seriesList=document.createElement('div');b.append(seriesList);
   const draw=()=>{labelList.replaceChildren();labels.forEach((v,i)=>{const row=document.createElement('div');row.className='repeat-item';const input=document.createElement('input');input.value=v;input.setAttribute('aria-label','Label kategori '+(i+1));input.addEventListener('input',()=>{labels[i]=input.value;dirty=true;});const actions=document.createElement('div');actions.className='repeat-head';[['Naik',i>0,()=>{[labels[i-1],labels[i]]=[labels[i],labels[i-1]];dirty=true;draw();}],['Turun',i<labels.length-1,()=>{[labels[i+1],labels[i]]=[labels[i],labels[i+1]];dirty=true;draw();}],['Hapus',true,()=>{if(!confirm('Hapus label dan nilai pada posisi yang sama di seluruh seri?'))return;labels.splice(i,1);series.forEach(x=>x.data.splice(i,1));dirty=true;draw();}]].forEach(([t,enabled,fn])=>{const q=document.createElement('button');q.type='button';q.textContent=t;q.disabled=!enabled;q.onclick=fn;actions.append(q);});row.append(input,actions);labelList.append(row);});
   seriesList.replaceChildren();series.forEach((item,i)=>{const card=document.createElement('div');card.className='repeat-item';const name=document.createElement('input');name.value=item.name;name.placeholder='Nama seri';name.addEventListener('input',()=>{item.name=name.value;dirty=true;});const values=document.createElement('textarea');values.rows=3;values.value=item.data.join('\n');values.placeholder='Satu angka per label kategori';values.addEventListener('input',()=>{item.data=values.value.split(/\r?\n/).map(x=>x.trim()).filter(x=>x!=='').map(Number);dirty=true;});const actions=document.createElement('div');actions.className='repeat-head';[['Naik',i>0,()=>{[series[i-1],series[i]]=[series[i],series[i-1]];dirty=true;draw();}],['Turun',i<series.length-1,()=>{[series[i+1],series[i]]=[series[i],series[i+1]];dirty=true;draw();}],['Hapus',true,()=>{if(!confirm('Hapus seri ini?'))return;series.splice(i,1);dirty=true;draw();}]].forEach(([t,enabled,fn])=>{const q=document.createElement('button');q.type='button';q.textContent=t;q.disabled=!enabled;q.onclick=fn;actions.append(q);});card.append(name,values,actions);seriesList.append(card);});if(!labels.length){const p=document.createElement('p');p.className='empty';p.textContent='Belum ada label kategori.';labelList.append(p);}if(!series.length){const p=document.createElement('p');p.className='empty';p.textContent='Belum ada seri grafik.';seriesList.append(p);}};
   draw();const addLabel=document.createElement('button');addLabel.type='button';addLabel.className='add-item';addLabel.textContent='+ Tambah Label';addLabel.onclick=()=>{labels.push('');series.forEach(x=>x.data.push(''));dirty=true;draw();};a.append(addLabel);const addSeries=document.createElement('button');addSeries.type='button';addSeries.className='add-item';addSeries.textContent='+ Tambah Seri';addSeries.onclick=()=>{series.push({name:'',data:labels.map(()=> '')});dirty=true;draw();};b.append(addSeries);host._chartGet=()=>({labels,series});
  }else if(['statistic','calendar','faq','announcement','testimonial','card_collection','google_drive_album','document_library','video_gallery'].includes(type) && workspaceStep==='data'){
   const defs={statistic:{title:'Metrik statistik',fields:[['label','Label metrik'],['value','Nilai metrik'],['unit','Satuan'],['source','Definisi / sumber metrik','textarea']]},calendar:{title:'Agenda kalender',fields:[['date','Tanggal/waktu mulai (YYYY-MM-DD atau ISO)'],['end','Tanggal/waktu selesai (opsional)'],['title','Nama kegiatan'],['description','Deskripsi','textarea']]},faq:{title:'Pertanyaan dan jawaban',fields:[['question','Pertanyaan'],['answer','Jawaban','textarea']]},announcement:{title:'Pengumuman',fields:[['title','Judul pengumuman'],['date','Tanggal pengumuman (YYYY-MM-DD)'],['description','Isi pengumuman','textarea'],['url','URL terkait','url']]},testimonial:{title:'Testimoni',note:'Pastikan izin publikasi identitas, foto, dan isi sebelum memilih Ditampilkan. Foto opsional menggunakan URL aman.',fields:[['title','Nama pemberi testimoni (opsional)'],['image_url','URL foto (opsional)','url'],['description','Isi testimoni','textarea'],['visibility','Status publikasi','select',[['visible','Ditampilkan'],['hidden','Disembunyikan']]] ]},card_collection:{title:'Kartu konten',fields:[['title','Judul kartu'],['description','Deskripsi','textarea'],['image_url','URL gambar (opsional)','url'],['url','URL tujuan (opsional)','url']]},google_drive_album:{title:'Daftar foto manual',note:'Tambahkan URL gambar. Isi URL Google Drive Viewer agar klik foto membuka viewer Drive; folder tidak disinkronkan otomatis.',fields:[['image_url','URL gambar','url'],['viewer_url','URL Google Drive Viewer (opsional)','url'],['caption','Keterangan foto']]},document_library:{title:'Daftar dokumen',note:'Tambahkan tautan HTTPS atau path internal untuk setiap dokumen. File tidak diunggah atau disalin ke Media Library oleh formulir ini.',fields:[['title','Nama dokumen'],['description','Keterangan','textarea'],['url','URL dokumen','url']]},video_gallery:{title:'Daftar video',note:'YouTube dan Google Drive ditampilkan melalui embed provider; URL eksternal tetap berupa tautan. Thumbnail opsional menggunakan URL HTTPS aman.',fields:[['title','Judul video'],['description','Keterangan','textarea'],['provider','Provider','select',[['youtube','YouTube'],['google_drive','Google Drive'],['external','URL eksternal']]],['video_url','URL video','url'],['image_url','Thumbnail video (opsional)','url']]}};
   const def=defs[type],sec=section(def.title),list=document.createElement('div');sec.append(list);if(def.note){const note=document.createElement('p');note.className='config-note';note.textContent=def.note;sec.append(note);}let items=Array.isArray(config.items)?config.items.map(x=>({...x})):[];
   const draw=()=>{list.replaceChildren();items.forEach((item,i)=>{const card=document.createElement('div');card.className='repeat-item';const head=document.createElement('div');head.className='repeat-head';const title=document.createElement('strong');title.textContent=def.title+' '+(i+1);head.append(title);const actions=document.createElement('div');actions.className='repeat-head';[['Naik',i>0,()=>{[items[i-1],items[i]]=[items[i],items[i-1]];dirty=true;draw();}],['Turun',i<items.length-1,()=>{[items[i+1],items[i]]=[items[i],items[i+1]];dirty=true;draw();}],['Hapus',true,()=>{if(!confirm('Hapus item ini?'))return;items.splice(i,1);dirty=true;draw();}]].forEach(([t,enabled,fn])=>{const q=document.createElement('button');q.type='button';q.textContent=t;q.disabled=!enabled;q.onclick=fn;actions.append(q);});head.append(actions);card.append(head);const g=document.createElement('div');g.className='config-grid';def.fields.forEach(d=>{const value=item[d[0]]??(d[0]==='provider'?'external':(d[0]==='visibility'?'visible':''));field(g,d,value,d[2]==='textarea');});g.querySelectorAll('[data-key]').forEach(el=>el.addEventListener('input',()=>{item[el.dataset.key]=el.value;dirty=true;}));card.append(g);list.append(card);});if(!items.length){const p=document.createElement('p');p.className='empty';p.textContent='Belum ada item.';list.append(p);}};
   draw();const add=document.createElement('button');add.type='button';add.className='add-item';add.textContent='+ Tambah Item';add.onclick=()=>{items.push({});dirty=true;draw();};sec.append(add);host._collectionGet=()=>items;
  }else if(type==='datatable'){
   if(workspaceStep==='settings'){
    const base=section('Identitas dan tampilan'),grid=document.createElement('div');grid.className='config-grid';base.append(grid);
    common.forEach(d=>field(grid,d,config[d[0]]||'',d[0]==='description'));
    const sec=section('Definisi kolom Datatable');
    const list=document.createElement('div');list.className='datatable-columns';sec.append(list);
    let columns=Array.isArray(config.columns)?config.columns.map(x=>({...x})):[], rows=Array.isArray(config.rows)?config.rows.map(x=>({...x})):[], changed=false;
    const keyify=(label)=>{let key=String(label||'kolom').normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().replace(/[^a-z0-9]+/g,'_').replace(/^_+|_+$/g,'').slice(0,45)||'kolom';let n=2,base=key;while(columns.some(x=>x.key===key))key=base+'_'+n++;return key;};
    const paint=()=>{
     list.replaceChildren();
     columns.forEach((col,i)=>{
      const item=document.createElement('div');item.className='repeat-item datatable-column';
      const g=document.createElement('div');g.className='config-grid';
      const label=document.createElement('label');label.textContent='Judul kolom';
      const input=document.createElement('input');input.value=col.label||'';input.maxLength=120;label.append(input);
      const keyLabel=document.createElement('label');keyLabel.textContent='Stable key';
      const key=document.createElement('input');key.value=col.key||'';key.readOnly=true;keyLabel.append(key);
      const typeLabel=document.createElement('label');typeLabel.textContent='Tipe kolom';
      const type=document.createElement('select');
      [['text','Text'],['long_text','Long Text'],['integer','Integer'],['decimal','Decimal'],['currency','Currency'],['date','Date'],['datetime','DateTime'],['boolean','Boolean'],['email','Email'],['url','URL'],['select','Select']].forEach(([value,text])=>{const option=document.createElement('option');option.value=value;option.textContent=text;type.append(option);});
      type.value=col.type||'text';
      const optionsLabel=document.createElement('label');optionsLabel.textContent='Pilihan Select (satu pilihan per baris)';optionsLabel.className='full';
      const options=document.createElement('textarea');options.rows=3;options.value=Array.isArray(col.options)?col.options.join('\n'):'';optionsLabel.append(options);optionsLabel.hidden=type.value!=='select';
      type.addEventListener('change',()=>{col.type=type.value;changed=true;optionsLabel.hidden=type.value!=='select';});
      options.addEventListener('input',()=>{col.options=options.value.split(/\r?\n/).map(x=>x.trim()).filter(Boolean);changed=true;});
      g.append(label,keyLabel,typeLabel,optionsLabel);item.append(g);
      const actions=document.createElement('div');actions.className='repeat-head';
      const up=document.createElement('button');up.type='button';up.textContent='Naik';up.disabled=i===0;
      up.addEventListener('click',()=>{[columns[i-1],columns[i]]=[columns[i],columns[i-1]];changed=true;paint();});
      const down=document.createElement('button');down.type='button';down.textContent='Turun';down.disabled=i===columns.length-1;
      down.addEventListener('click',()=>{[columns[i+1],columns[i]]=[columns[i],columns[i+1]];changed=true;paint();});
      const rename=document.createElement('button');rename.type='button';rename.textContent='Ubah key';
      rename.addEventListener('click',()=>{
       const next=window.prompt('Stable key baru (huruf kecil, angka, garis bawah):',col.key);
       if(next===null||next===col.key)return;
       if(!/^[a-z][a-z0-9_]{0,49}$/.test(next)||columns.some((x,j)=>j!==i&&x.key===next)){window.alert('Key tidak valid atau sudah digunakan.');return;}
       const used=rows.some(row=>Object.prototype.hasOwnProperty.call(row,col.key));
       if(used&&!window.confirm('Key ini telah digunakan oleh baris. Ubah key dan pindahkan seluruh nilainya ke key baru?'))return;
       rows=rows.map(row=>{if(!Object.prototype.hasOwnProperty.call(row,col.key))return row;const copy={...row,[next]:row[col.key]};delete copy[col.key];return copy;});
       col.key=next;changed=true;paint();
      });
      const remove=document.createElement('button');remove.type='button';remove.textContent='Hapus';
      remove.addEventListener('click',()=>{
       const used=rows.some(row=>Object.prototype.hasOwnProperty.call(row,col.key));
       if(used&&!window.confirm('Kolom ini memiliki nilai pada baris. Hapus kolom dan seluruh nilai terkait dari semua baris? Tindakan ini tidak dapat dibatalkan setelah disimpan.'))return;
       rows=rows.map(row=>{const copy={...row};delete copy[col.key];return copy;});columns.splice(i,1);changed=true;paint();
      });
      input.addEventListener('input',()=>{col.label=input.value;changed=true;});
      actions.append(up,down,rename,remove);item.append(actions);list.append(item);
     });
    };
    paint();
    const add=document.createElement('button');add.type='button';add.className='add-item';add.textContent='+ Tambah Kolom';
    add.addEventListener('click',()=>{const label=window.prompt('Judul kolom baru:');if(label===null||!label.trim())return;columns.push({key:keyify(label),label:label.trim()});changed=true;paint();});
    sec.append(add);
    host.dataset.datatableState='settings';
    host._datatableGet=()=>({columns,rows});
   }else{
    const sec=section('Kelola baris Datatable');
    const columns=Array.isArray(config.columns)?config.columns:[];
    let rows=Array.isArray(config.rows)?config.rows.map(x=>({...x})):[];
    const tableWrap=document.createElement('div');tableWrap.className='datatable-grid-wrap';
    const table=document.createElement('table');table.className='datatable-edit-grid';
    const head=document.createElement('thead'),hr=document.createElement('tr');
    columns.forEach(col=>{const th=document.createElement('th');th.textContent=col.label||col.key;hr.append(th);});const act=document.createElement('th');act.textContent='Aksi';hr.append(act);head.append(hr);table.append(head);
    const body=document.createElement('tbody');
    const draw=()=>{
     body.replaceChildren();
     rows.forEach((row,index)=>{
      const tr=document.createElement('tr');
      columns.forEach(col=>{
       const td=document.createElement('td'),columnType=col.type||'text';let input;
       if(columnType==='long_text'){input=document.createElement('textarea');input.rows=2;input.maxLength=5000;input.value=row[col.key]??'';}
       else if(columnType==='select'){input=document.createElement('select');const placeholder=document.createElement('option');placeholder.value='';placeholder.textContent='Pilih...';input.append(placeholder);(Array.isArray(col.options)?col.options:[]).forEach(value=>{const option=document.createElement('option');option.value=String(value);option.textContent=String(value);input.append(option);});input.value=row[col.key]??'';}
       else if(columnType==='boolean'){input=document.createElement('input');input.type='checkbox';input.checked=row[col.key]===true||row[col.key]===1||row[col.key]==='1'||row[col.key]==='true';}
       else{input=document.createElement('input');input.type=({integer:'number',decimal:'number',currency:'number',date:'date',datetime:'datetime-local',email:'email',url:'url'})[columnType]||'text';if(['integer','decimal','currency'].includes(columnType)){input.step=columnType==='integer'?'1':'any';}input.maxLength=1000;input.value=row[col.key]??'';}
       input.setAttribute('aria-label',(col.label||col.key)+' baris '+(index+1));
       const update=()=>{row[col.key]=columnType==='boolean'?input.checked:input.value;dirty=true;};
       input.addEventListener(columnType==='boolean'||columnType==='select'?'change':'input',update);
       td.append(input);tr.append(td);
      });
      const td=document.createElement('td');
      const up=document.createElement('button');up.type='button';up.textContent='Naik';up.disabled=index===0;up.setAttribute('aria-label','Pindahkan baris '+(index+1)+' ke atas');up.addEventListener('click',()=>{[rows[index-1],rows[index]]=[rows[index],rows[index-1]];dirty=true;draw();});
      const down=document.createElement('button');down.type='button';down.textContent='Turun';down.disabled=index===rows.length-1;down.setAttribute('aria-label','Pindahkan baris '+(index+1)+' ke bawah');down.addEventListener('click',()=>{[rows[index+1],rows[index]]=[rows[index],rows[index+1]];dirty=true;draw();});
      const remove=document.createElement('button');remove.type='button';remove.textContent='Hapus';remove.addEventListener('click',()=>{if(!window.confirm('Hapus baris ini? Data pada seluruh sel di baris ini akan dihapus.'))return;rows.splice(index,1);dirty=true;draw();});
      td.append(up,down,remove);tr.append(td);body.append(tr);
     });
     if(rows.length===0){const tr=document.createElement('tr'),td=document.createElement('td');td.colSpan=Math.max(1,columns.length+1);td.className='empty';td.textContent='Belum ada baris data.';tr.append(td);body.append(tr);}
    };
    table.append(body);tableWrap.append(table);sec.append(tableWrap);
    const add=document.createElement('button');add.type='button';add.className='add-item';add.textContent='+ Tambah Baris';
    add.addEventListener('click',()=>{const row={};columns.forEach(col=>row[col.key]='');rows.push(row);dirty=true;draw();});
    sec.append(add);draw();
    host.dataset.datatableState='data';
    host._datatableGet=()=>({columns,rows});
    if(columns.length===0){const note=document.createElement('p');note.className='config-note';note.textContent='Belum ada kolom. Kembali ke Pengaturan Object untuk menambahkan kolom.';host.append(note);}
   }
  }else{
   if(!twoStep||workspaceStep==='settings'){
    const base=section('Identitas dan tampilan');const grid=document.createElement('div');grid.className='config-grid';base.append(grid);
    common.forEach(d=>field(grid,d,config[d[0]]||'',d[0]==='description'));
    if(schema.fields?.length){const s=section(schema.title||'Pengaturan Object');if(schema.note){const note=document.createElement('p');note.className='config-note';note.textContent=schema.note;s.append(note);}const g=document.createElement('div');g.className='config-grid';s.append(g);schema.fields.forEach(d=>{let key=d[0],v=config[key];if(key==='chart_type'&&v==null)v='bar';if(key==='__labels')v=(config.labels||[]).join('\n');if(key==='__html')v=config.html||'';field(g,d,v,true);});}
   }
   if(!twoStep||workspaceStep==='data')(schema.repeaters||[]).forEach(rep=>{
    const s=section(rep.title);const list=document.createElement('div');list.dataset.repeater=rep.key;s.append(list);
    const rows=Array.isArray(config[rep.key])?config[rep.key]:[];
    const add=(data={})=>{
     const item=document.createElement('div');item.className='repeat-item';const head=document.createElement('div');head.className='repeat-head';const strong=document.createElement('strong');strong.textContent=rep.title+' '+(list.children.length+1);const remove=document.createElement('button');remove.type='button';remove.textContent='Hapus';remove.addEventListener('click',()=>{if(!window.confirm('Hapus item '+(list.children.length)+'?'))return;dirty=true;item.remove();renumber(list,rep.title);});head.append(strong,remove);item.append(head);
     const g=document.createElement('div');g.className='config-grid';item.append(g);rep.fields.forEach(d=>{let val=data[d[0]]??'';if(d[0]==='__data')val=Array.isArray(data.data)?data.data.join('\n'):'';field(g,d,val,d[2]==='textarea'||d[2]==='lines');});
     list.append(item);
    };
    rows.forEach(add);
    const button=document.createElement('button');button.type='button';button.className='add-item';button.textContent='+ Tambah';button.addEventListener('click',()=>{dirty=true;add();});s.append(button);
   });
  }
 }
 function renumber(list,title){[...list.children].forEach((el,i)=>{const strong=el.querySelector('strong');if(strong)strong.textContent=title+' '+(i+1);});}
 function currentType(){const opt=typeSelect.options[typeSelect.selectedIndex];return opt?.dataset.code||initialType;}
 function collect(){
  const type=currentType(),schema=schemas[type];if(!schema)return {};
  const out={...(initialConfig||{})};
  if(type==='chart'&&typeof host._chartGet==='function'){const st=host._chartGet();out.labels=st.labels;out.series=st.series;return out;}
  if(['statistic','calendar','faq','announcement','testimonial','card_collection','google_drive_album','document_library','video_gallery'].includes(type)&&typeof host._collectionGet==='function'){out.items=host._collectionGet();return out;}
  if(type==='datatable'&&typeof host._datatableGet==='function'){const state=host._datatableGet();out.columns=state.columns;out.rows=state.rows;host.querySelectorAll('.config-section').forEach(sec=>sec.querySelectorAll('[data-key]').forEach(el=>{const k=el.dataset.key;if(k==='title'||k==='description')out[k]=el.value.trim();}));return out;}
  host.querySelectorAll('.config-section').forEach(sec=>{
   const repeater=sec.querySelector('[data-repeater]');
   if(repeater){
    const key=repeater.dataset.repeater;out[key]=[...repeater.children].map(item=>{
     if(key==='rows'){const raw=item.querySelector('[data-key="__row"]')?.value||'';return raw.split('\t').reduce((o,v,i)=>{const col=(out.columns||[])[i];if(col)o[col.key]=v;return o;},{});}
     const row={};item.querySelectorAll('[data-key]').forEach(el=>{const k=el.dataset.key;if(k==='__data')row.data=el.value.split(/\r?\n/).map(v=>v.trim()).filter(Boolean).map(v=>Number.isFinite(Number(v))?Number(v):v);else row[k]=el.value.trim();});return row;
    }).filter(row=>Object.values(row).some(v=>v!==''&&v!==null));
   }else sec.querySelectorAll('[data-key]').forEach(el=>{const k=el.dataset.key;if(k==='__labels')out.labels=el.value.split(/\r?\n/).map(v=>v.trim()).filter(Boolean);else if(k==='__html')out.html=el.value;else out[k]=el.value.trim();});
  });
  return out;
 }
 typeSelect.addEventListener('change',()=>render(currentType(),{}));
 form.addEventListener('input',()=>{dirty=true;});
 form.addEventListener('change',()=>{dirty=true;});
 window.addEventListener('beforeunload',event=>{if(dirty&&!submitting){event.preventDefault();event.returnValue='';}});
 document.querySelectorAll('.object-workspace-nav a').forEach(link=>link.addEventListener('click',event=>{
  if(dirty){if(!window.confirm('Perubahan pada tahap ini belum disimpan. Tinggalkan tahap dan buang perubahan tersebut?'))event.preventDefault();else dirty=false;}
 }));
 form.addEventListener('submit',event=>{
  const type=currentType(),config=collect();
  if(type==='cta_button'&&(!String(config.label||'').trim()||!String(config.url||'').trim())){event.preventDefault();alert('Label tombol dan URL tujuan wajib diisi.');return;}
  if(type==='internal_embed'&&!String(config.url||'').trim()){event.preventDefault();alert('URL atau path internal wajib diisi.');return;}
  if(type==='html_embed'&&!String(config.html||'').replace(/<[^>]*>/g,'').trim()){event.preventDefault();alert('Konten HTML wajib memiliki teks sebelum disimpan atau diaktifkan.');return;}
  if(type==='datatable'){
   const keys=config.columns.map(col=>col.key);
   if(new Set(keys).size!==keys.length||config.columns.some(col=>! /^[a-z][a-z0-9_]{0,49}$/.test(col.key)||!String(col.label||'').trim())){event.preventDefault();alert('Setiap kolom harus memiliki stable key unik dan judul.');return;}
   if(config.rows.some(row=>keys.some(key=>!Object.prototype.hasOwnProperty.call(row,key)))){event.preventDefault();alert('Setiap baris harus memiliki nilai untuk seluruh kolom.');return;}
  }
  hidden.value=JSON.stringify(config);
  submitting=true;
 });
 render(initialType,initialConfig);
})();
</script>
