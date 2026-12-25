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
 const initialConfig=<?= json_encode($configData, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) ?>;
 const workspaceStep=<?= json_encode($workspaceStep, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) ?>;
 const twoStepTypes=['datatable','chart','statistic','calendar','google_drive_album','faq','document_library','video_gallery','announcement','testimonial','card_collection'];
 let dirty=false,submitting=false;
 const schemas={
  cta_button:{fields:[['label','Label tombol'],['url','URL tujuan','url']]},
  datatable:{fields:[],repeaters:[{key:'columns',title:'Kolom tabel',fields:[['key','Kunci data'],['label','Judul kolom']]},{key:'rows',title:'Baris data',fields:[['__row','Data baris (pisahkan nilai dengan TAB)']]}]},
  chart:{fields:[['__labels','Label kategori (satu per baris','lines']],repeaters:[{key:'series',title:'Seri data',fields:[['name','Nama seri'],['__data','Nilai (satu per baris','lines']]}]},
  statistic:{repeaters:[{key:'items',title:'Metrik statistik',fields:[['value','Nilai'],['label','Label metrik']]}]},
  calendar:{repeaters:[{key:'items',title:'Agenda / event',fields:[['date','Tanggal atau waktu','date'],['title','Nama kegiatan'],['description','Deskripsi','textarea']]}]},
  google_drive_album:{fields:[['folder_url','URL folder Google Drive','url']],repeaters:[{key:'items',title:'Foto album',fields:[['image_url','URL gambar','url'],['caption','Keterangan']]}]},
  internal_embed:{fields:[['url','URL internal','url']]},
  html_embed:{fields:[['__html','HTML konten','textarea']]},
  faq:{repeaters:[{key:'items',title:'Pertanyaan dan jawaban',fields:[['question','Pertanyaan'],['answer','Jawaban','textarea']]}]},
  document_library:{repeaters:[{key:'items',title:'Dokumen',fields:[['title','Nama dokumen'],['description','Keterangan','textarea'],['url','URL dokumen','url']]}]},
  video_gallery:{repeaters:[{key:'items',title:'Video',fields:[['title','Judul video'],['description','Keterangan','textarea'],['video_url','URL video','url']]}]},
  announcement:{repeaters:[{key:'items',title:'Pengumuman',fields:[['title','Judul pengumuman'],['description','Isi pengumuman','textarea'],['url','URL terkait','url']]}]},
  testimonial:{repeaters:[{key:'items',title:'Testimoni',fields:[['title','Nama pemberi testimoni'],['description','Isi testimoni','textarea']]}]},
  card_collection:{repeaters:[{key:'items',title:'Kartu konten',fields:[['title','Judul kartu'],['description','Deskripsi','textarea'],['image_url','URL gambar','url'],['url','URL tujuan','url']]}]}
 };
 const common=[['title','Judul tampilan'],['description','Deskripsi','textarea']];
 const esc=s=>String(s??'');
 function field(parent,def,value='',full=false){
  const [key,label,kind]=def;
  const wrap=document.createElement('div');wrap.className='config-field'+(full?' full':'');
  const id='cfg-'+key+'-'+Math.random().toString(36).slice(2,8);
  const l=document.createElement('label');l.htmlFor=id;l.textContent=label;wrap.append(l);
  const el=document.createElement(kind==='textarea'||kind==='lines'?'textarea':'input');
  el.id=id;el.dataset.key=key;
  if(kind==='url')el.type='url';else if(kind==='date')el.type='text';else el.type='text';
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
  if(!twoStep||workspaceStep==='settings'){
   const base=section('Identitas dan tampilan');const grid=document.createElement('div');grid.className='config-grid';base.append(grid);
   common.forEach(d=>field(grid,d,config[d[0]]||'',d[0]==='description'));
   if(schema.fields?.length){const s=section('Pengaturan Object');const g=document.createElement('div');g.className='config-grid';s.append(g);schema.fields.forEach(d=>{let key=d[0],v=config[key];if(key==='__labels')v=(config.labels||[]).join('\n');if(key==='__html')v=config.html||'';field(g,d,v,true);});}
  }
  if(!twoStep||workspaceStep==='data')(schema.repeaters||[]).forEach(rep=>{
   const s=section(rep.title);const list=document.createElement('div');list.dataset.repeater=rep.key;s.append(list);
   const rows=Array.isArray(config[rep.key])?config[rep.key]:[];
   const add=(data={})=>{
    const item=document.createElement('div');item.className='repeat-item';const head=document.createElement('div');head.className='repeat-head';const strong=document.createElement('strong');strong.textContent=rep.title+' '+(list.children.length+1);const remove=document.createElement('button');remove.type='button';remove.textContent='Hapus';remove.addEventListener('click',()=>{dirty=true;item.remove();renumber(list,rep.title);});head.append(strong,remove);item.append(head);
    if(rep.key==='rows'){
      const cols=Array.isArray(config.columns)?config.columns:[];const label=document.createElement('label');label.textContent='Nilai kolom: '+cols.map(c=>c.label||c.key).join(' · ');const ta=document.createElement('textarea');ta.dataset.key='__row';ta.rows=2;ta.placeholder='Contoh: nilai 1[TAB]nilai 2';ta.value=Array.isArray(data)?data.join('\t'):(data&&typeof data==='object'?cols.map(c=>data[c.key]??'').join('\t'):'');item.append(label,ta);
    }else{
      const g=document.createElement('div');g.className='config-grid';item.append(g);rep.fields.forEach(d=>{let val=data[d[0]]??'';if(d[0]==='__data')val=Array.isArray(data.data)?data.data.join('\n'):'';field(g,d,val,d[2]==='textarea'||d[2]==='lines');});
    }
    list.append(item);
   };
   rows.forEach(add);
   const button=document.createElement('button');button.type='button';button.className='add-item';button.textContent='+ Tambah';button.addEventListener('click',()=>{dirty=true;add();});s.append(button);
  });
  if(type==='datatable'){const note=document.createElement('p');note.className='config-note';note.textContent='Buat kolom terlebih dahulu. Setiap baris data mengikuti urutan kolom dan dipisahkan tombol TAB.';host.append(note);}
 }
 function renumber(list,title){[...list.children].forEach((el,i)=>{const strong=el.querySelector('strong');if(strong)strong.textContent=title+' '+(i+1);});}
 function currentType(){const opt=typeSelect.options[typeSelect.selectedIndex];return opt?.dataset.code||initialType;}
 function collect(){
  const type=currentType(),schema=schemas[type];if(!schema)return {};
  const out=JSON.parse(JSON.stringify(initialConfig||{}));host.querySelectorAll('.config-section').forEach(sec=>{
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
  if(type==='datatable'&&Array.isArray(config.columns)&&config.columns.length&&Array.isArray(config.rows)&&config.rows.some(row=>Object.keys(row).length!==config.columns.length)){event.preventDefault();alert('Jumlah nilai pada setiap baris harus sama dengan jumlah kolom.');return;}
  hidden.value=JSON.stringify(config);
  submitting=true;
 });
 render(initialType,initialConfig);
})();
</script>
