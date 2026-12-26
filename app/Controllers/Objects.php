<?php
namespace App\Controllers;
use App\Libraries\Identity\AuditLogger;
use App\Libraries\Objects\ObjectConfigValidator;
use App\Libraries\Pages\RichTextSanitizer;
use CodeIgniter\HTTP\RedirectResponse;
class Objects extends BaseController
{
 public function index(): string {
  $db=db_connect(); $ready=$db->tableExists('object_types')&&$db->tableExists('object_instances'); $rows=[];
  if($ready) $rows=$db->table('object_instances oi')->select('oi.id,oi.name,oi.status,oi.updated_at,ot.name AS type_name')->join('object_types ot','ot.id=oi.object_type_id')->where('oi.deleted_at',null)->orderBy('oi.updated_at','DESC')->get()->getResultArray();
  return $this->renderAdmin('objects/index',['schemaReady'=>$ready,'objects'=>$rows,'trash'=>false],'Object Library','objects');
 }
 public function trash(): string {
  $db=db_connect(); $ready=$db->tableExists('object_types')&&$db->tableExists('object_instances'); $rows=[];
  if($ready) $rows=$db->table('object_instances oi')->select('oi.id,oi.name,oi.status,oi.deleted_at,ot.name AS type_name')->join('object_types ot','ot.id=oi.object_type_id')->where('oi.deleted_at IS NOT NULL',null,false)->orderBy('oi.deleted_at','DESC')->get()->getResultArray();
  return $this->renderAdmin('objects/index',['schemaReady'=>$ready,'objects'=>$rows,'trash'=>true],'Trash Object','objects');
 }
 public function createForm(): string|RedirectResponse {
  $db=db_connect(); if(!$db->tableExists('object_types')) return redirect()->to(site_url('admin/objects'))->with('error','Jalankan SQL 007 terlebih dahulu.');
  return $this->renderAdmin('objects/form',['object'=>null,'types'=>$db->table('object_types')->where('is_enabled',1)->orderBy('name')->get()->getResultArray(),'configData'=>[],'typeCode'=>'','affectedPages'=>[]],'Buat Object Instance','objects');
 }
 public function edit(int $id): string|RedirectResponse {
  $db=db_connect(); $o=$db->table('object_instances')->where('id',$id)->where('deleted_at',null)->get()->getRowArray();
  if(!$o) return redirect()->to(site_url('admin/objects'))->with('error','Object tidak ditemukan.');
  $type=$db->table('object_types')->where('id',$o['object_type_id'])->get()->getRowArray();
  $twoStep=!in_array($type['code'],['cta_button','internal_embed','html_embed'],true);
  $step=(string)$this->request->getGet('step');
  if(!$twoStep)$step='settings';
  if(!in_array($step,['settings','data'],true))$step='settings';
  return $this->renderAdmin('objects/form',['object'=>$o,'types'=>[$type],'configData'=>json_decode($o['config_json'],true) ?: [],'typeCode'=>$type['code'],'affectedPages'=>$this->affectedPages($id),'workspaceStep'=>$step,'configVersion'=>(int)$o['config_version']],'Ubah Object Instance','objects');
 }
 public function save(?int $id=null): RedirectResponse {
  $db=db_connect();
  if(!$db->tableExists('object_instances'))return redirect()->to(site_url('admin/objects'))->with('error','Schema Object Library belum tersedia. Jalankan SQL 007.');
  $name=trim((string)$this->request->getPost('name'));
  $typeId=(int)$this->request->getPost('object_type_id');
  $raw=trim((string)$this->request->getPost('config_json'));
  if($name===''||mb_strlen($name)>180||strlen($raw)>500000)return redirect()->back()->withInput()->with('error','Nama wajib diisi (maks. 180 karakter) dan konfigurasi maksimal 500 KB.');
  $config=json_decode($raw,true);
  if(!str_starts_with(ltrim($raw),'{')||!is_array($config)||json_last_error()!==JSON_ERROR_NONE||($config!==[]&&array_is_list($config)))return redirect()->back()->withInput()->with('error','Konfigurasi harus berupa JSON object yang valid.');
  $type=$db->table('object_types')->where('id',$typeId)->where('is_enabled',1)->get()->getRowArray();
  if(!$type)return redirect()->back()->withInput()->with('error','Jenis Object tidak valid.');
  $twoStep=!in_array($type['code'],['cta_button','internal_embed','html_embed'],true);
  $step=$twoStep?(string)$this->request->getPost('workspace_step'):'settings';
  if(!in_array($step,['settings','data'],true))return redirect()->back()->withInput()->with('error','Tahap workspace tidak valid.');
  $old=null;
  if($id!==null){
   $old=$db->table('object_instances')->where('id',$id)->where('deleted_at',null)->get()->getRowArray();
   if(!$old)return redirect()->to(site_url('admin/objects'))->with('error','Object tidak ditemukan.');
   if((int)$old['object_type_id']!==$typeId)return redirect()->back()->withInput()->with('error','Jenis Object tidak dapat diubah setelah instance dibuat.');
   $expectedVersion=(int)$this->request->getPost('config_version');
   if($expectedVersion<1||$expectedVersion!==(int)$old['config_version'])return redirect()->to(site_url('admin/objects/'.$id.'/edit?step='.$step))->with('error','Konfigurasi Object telah berubah sejak halaman dibuka. Data terbaru dimuat ulang; terapkan kembali perubahan Anda setelah meninjau versi terkini.');
   $stored=json_decode((string)$old['config_json'],true);
   if(!is_array($stored)||($stored!==[]&&array_is_list($stored)))return redirect()->back()->withInput()->with('error','Konfigurasi tersimpan tidak valid; penyimpanan dibatalkan.');
   // Merge only the submitted workspace fields with the latest stored config.
   $config=array_replace($stored,$config);
  }
  $checked=(new ObjectConfigValidator())->validate($type['code'],$config,$old!==null&&$old['status']==='active');
  if(!$checked['valid'])return redirect()->back()->withInput()->with('error','Konfigurasi tidak valid: '.implode(' ',array_values($checked['errors'])));
  $config=$checked['config'];
  if($type['code']==='html_embed'){
   $config['html']=(new RichTextSanitizer())->sanitize((string)($config['html']??''));
   if($old!==null&&$old['status']==='active'){
    $checked=(new ObjectConfigValidator())->validate($type['code'],$config,true);
    if(!$checked['valid'])return redirect()->back()->withInput()->with('error','Konten HTML tidak valid setelah sanitasi: '.implode(' ',array_values($checked['errors'])));
   }
  }
  $uid=(int)session()->get('auth_user_id');
  $data=['object_type_id'=>$typeId,'name'=>$name,'config_json'=>json_encode($config,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES),'updated_by'=>$uid];
  if($id===null){
   $data+=['status'=>'draft','created_by'=>$uid,'config_version'=>1];
   if(!$db->transBegin())return redirect()->back()->withInput()->with('error','Transaksi pembuatan Object tidak dapat dimulai.');
   try{
    if(!$db->table('object_instances')->insert($data))throw new \RuntimeException('Object Instance insert failed.');
    $id=(int)$db->insertID();
    if($id<1)throw new \RuntimeException('Object Instance ID was not generated.');
    (new AuditLogger())->record('object.created','object_instance',$id,'Object Instance Draft dibuat.',['type'=>$type['code']],throwOnFailure:true,connection:$db);
    if(!$db->transStatus())throw new \RuntimeException('Object create transaction failed.');
    if(!$db->transCommit())throw new \RuntimeException('Object create commit failed.');
   }catch(\Throwable $e){
    $db->transRollback();
    log_message('error','Object create failed: {message}',['message'=>$e->getMessage()]);
    return redirect()->back()->withInput()->with('error','Object gagal dibuat. Tidak ada perubahan yang disimpan.');
   }
   if($twoStep)return redirect()->to(site_url('admin/objects/'.$id.'/edit?step=data'))->with('success','Pengaturan Object tersimpan sebagai Draft. Lanjutkan ke Kelola Data.');
   return redirect()->to(site_url('admin/objects'))->with('success','Object Instance Draft berhasil dibuat.');
  }
  $impact=$this->affectedPages($id);
  if($old['status']==='active'&&$impact!==[]&&$this->request->getPost('confirm_impact')!=='1')return redirect()->back()->withInput()->with('error','Tinjau halaman terdampak dan centang konfirmasi sebelum menyimpan.');
  if(!$db->transBegin())return redirect()->back()->withInput()->with('error','Transaksi penyimpanan Object tidak dapat dimulai.');
  try{
   $db->table('object_instances')->where('id',$id)->where('deleted_at',null)->where('config_version',(int)$old['config_version'])->update($data+['config_version'=>(int)$old['config_version']+1]);
   if($db->affectedRows()!==1){$db->transRollback();return redirect()->back()->withInput()->with('error','Konfigurasi Object berubah bersamaan. Muat ulang sebelum mencoba lagi.');}
   (new AuditLogger())->record('object.updated','object_instance',$id,'Konfigurasi Object diperbarui.',['type'=>$type['code'],'step'=>$step,'affected_pages'=>count($impact)],throwOnFailure:true,connection:$db);
   if(!$db->transStatus())throw new \RuntimeException('Object update transaction failed.');
   if(!$db->transCommit())throw new \RuntimeException('Object update commit failed.');
  }catch(\Throwable $e){$db->transRollback();log_message('error','Object update failed: {message}',['message'=>$e->getMessage()]);return redirect()->back()->withInput()->with('error','Object gagal disimpan.');}
  if($twoStep)return redirect()->to(site_url('admin/objects/'.$id.'/edit?step=data'))->with('success',$step==='settings'?'Pengaturan tersimpan. Kelola Data siap dibuka.':'Data Object berhasil disimpan.');
  return redirect()->to(site_url('admin/objects'))->with('success','Object berhasil diperbarui.');
 }
 public function changeStatus(int $id): RedirectResponse {
  $db=db_connect();
  $o=$db->table('object_instances')->where('id',$id)->where('deleted_at',null)->get()->getRowArray();
  if(!$o)return redirect()->to(site_url('admin/objects'))->with('error','Object tidak ditemukan.');

  $next=$o['status']==='draft'?'active':($o['status']==='active'?'inactive':'active');
  $config=null;
  if($next==='active'){
   $type=$db->table('object_types')->where('id',$o['object_type_id'])->get()->getRowArray();
   if(!$type)return redirect()->to(site_url('admin/objects'))->with('error','Jenis Object tidak ditemukan.');
   $config=json_decode((string)$o['config_json'],true);
   if(!is_array($config)||($config!==[]&&array_is_list($config)))return redirect()->to(site_url('admin/objects'))->with('error','Konfigurasi tersimpan bukan JSON object yang valid.');
   $checked=(new ObjectConfigValidator())->validate((string)$type['code'],$config,true);
   if(!$checked['valid'])return redirect()->to(site_url('admin/objects'))->with('error','Object belum dapat diaktifkan: '.implode(' ',array_values($checked['errors'])));
   $config=$checked['config'];
   if($type['code']==='html_embed'){
    $config['html']=(new RichTextSanitizer())->sanitize((string)($config['html']??''));
    $checked=(new ObjectConfigValidator())->validate($type['code'],$config,true);
    if(!$checked['valid'])return redirect()->to(site_url('admin/objects'))->with('error','Konten HTML tidak valid setelah sanitasi: '.implode(' ',array_values($checked['errors'])));
   }
  }else{
   $published=array_filter($this->affectedPages($id),static fn($p)=>$p['status']==='published');
   if($published!==[])return redirect()->to(site_url('admin/objects'))->with('error','Object masih digunakan halaman Terbit: '.implode(', ',array_column($published,'title')));
  }

  $uid=(int)session()->get('auth_user_id');
  $update=['status'=>$next,'config_version'=>(int)$o['config_version']+1,'updated_by'=>$uid];
  if($next==='active')$update['config_json']=json_encode($config,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);

  if(!$db->transBegin())return redirect()->to(site_url('admin/objects'))->with('error','Transaksi perubahan status Object tidak dapat dimulai.');
  try{
   $db->table('object_instances')
    ->where('id',$id)
    ->where('deleted_at',null)
    ->where('status',$o['status'])
    ->where('config_version',(int)$o['config_version'])
    ->update($update);
   if($db->affectedRows()!==1){
    $db->transRollback();
    return redirect()->to(site_url('admin/objects'))->with('error','Status atau konfigurasi Object berubah bersamaan. Muat ulang sebelum mencoba lagi.');
   }
   (new AuditLogger())->record('object.status_changed','object_instance',$id,'Status Object diubah.',['from'=>$o['status'],'to'=>$next],throwOnFailure:true,connection:$db);
   if(!$db->transStatus())throw new \RuntimeException('Object status transaction failed.');
   if(!$db->transCommit())throw new \RuntimeException('Object status commit failed.');
  }catch(\Throwable $e){
   $db->transRollback();
   log_message('error','Object status transition failed: {message}',['message'=>$e->getMessage()]);
   return redirect()->to(site_url('admin/objects'))->with('error','Status Object gagal diubah.');
  }
  return redirect()->to(site_url('admin/objects'))->with('success',$next==='active'?'Object menjadi Aktif.':'Object menjadi Nonaktif.');
 }
 public function delete(int $id): RedirectResponse {
  $db=db_connect();
  $o=$db->table('object_instances')->where('id',$id)->where('deleted_at',null)->get()->getRowArray();
  if(!$o)return redirect()->to(site_url('admin/objects'))->with('error','Object tidak ditemukan.');
  if($this->affectedPages($id)!==[])return redirect()->to(site_url('admin/objects'))->with('error','Object masih dipasang pada halaman. Lepas placement terlebih dahulu.');

  $uid=(int)session()->get('auth_user_id');
  if(!$db->transBegin())return redirect()->to(site_url('admin/objects'))->with('error','Transaksi Trash Object tidak dapat dimulai.');
  try{
   $db->table('object_instances')
    ->where('id',$id)
    ->where('deleted_at',null)
    ->where('status',$o['status'])
    ->where('config_version',(int)$o['config_version'])
    ->update(['deleted_at'=>gmdate('Y-m-d H:i:s.v'),'deleted_by'=>$uid,'updated_by'=>$uid,'config_version'=>(int)$o['config_version']+1]);
   if($db->affectedRows()!==1){
    $db->transRollback();
    return redirect()->to(site_url('admin/objects'))->with('error','Object berubah bersamaan. Muat ulang sebelum mencoba lagi.');
   }
   (new AuditLogger())->record('object.trashed','object_instance',$id,'Object dipindahkan ke Trash.',throwOnFailure:true,connection:$db);
   if(!$db->transStatus())throw new \RuntimeException('Object trash transaction failed.');
   if(!$db->transCommit())throw new \RuntimeException('Object trash commit failed.');
  }catch(\Throwable $e){
   $db->transRollback();
   log_message('error','Object trash failed: {message}',['message'=>$e->getMessage()]);
   return redirect()->to(site_url('admin/objects'))->with('error','Object gagal dipindahkan ke Trash.');
  }
  return redirect()->to(site_url('admin/objects'))->with('success','Object dipindahkan ke Trash.');
 }
 public function restore(int $id): RedirectResponse {
  $db=db_connect();
  $o=$db->table('object_instances')->where('id',$id)->where('deleted_at IS NOT NULL',null,false)->get()->getRowArray();
  if(!$o)return redirect()->to(site_url('admin/objects/trash'))->with('error','Object tidak ditemukan.');

  $uid=(int)session()->get('auth_user_id');
  if(!$db->transBegin())return redirect()->to(site_url('admin/objects/trash'))->with('error','Transaksi pemulihan Object tidak dapat dimulai.');
  try{
   $db->table('object_instances')
    ->where('id',$id)
    ->where('deleted_at IS NOT NULL',null,false)
    ->where('status',$o['status'])
    ->where('config_version',(int)$o['config_version'])
    ->update(['deleted_at'=>null,'deleted_by'=>null,'updated_by'=>$uid,'config_version'=>(int)$o['config_version']+1]);
   if($db->affectedRows()!==1){
    $db->transRollback();
    return redirect()->to(site_url('admin/objects/trash'))->with('error','Object berubah bersamaan. Muat ulang sebelum mencoba lagi.');
   }
   (new AuditLogger())->record('object.restored','object_instance',$id,'Object dipulihkan dari Trash.',throwOnFailure:true,connection:$db);
   if(!$db->transStatus())throw new \RuntimeException('Object restore transaction failed.');
   if(!$db->transCommit())throw new \RuntimeException('Object restore commit failed.');
  }catch(\Throwable $e){
   $db->transRollback();
   log_message('error','Object restore failed: {message}',['message'=>$e->getMessage()]);
   return redirect()->to(site_url('admin/objects/trash'))->with('error','Object gagal dipulihkan.');
  }
  return redirect()->to(site_url('admin/objects/trash'))->with('success','Object berhasil dipulihkan.');
 }
 public function purge(int $id): RedirectResponse {
  $db=db_connect();
  $o=$db->table('object_instances')->where('id',$id)->where('deleted_at IS NOT NULL',null,false)->get()->getRowArray();
  if(!$o)return redirect()->to(site_url('admin/objects/trash'))->with('error','Object tidak ditemukan.');
  if($this->affectedPages($id)!==[])return redirect()->to(site_url('admin/objects/trash'))->with('error','Object masih memiliki placement.');
  if(!$db->transBegin())return redirect()->to(site_url('admin/objects/trash'))->with('error','Transaksi purge Object tidak dapat dimulai.');
  try{
   if(!$db->table('object_instances')->where('id',$id)->where('deleted_at IS NOT NULL',null,false)->where('status',$o['status'])->where('config_version',(int)$o['config_version'])->delete()||$db->affectedRows()!==1)throw new \RuntimeException('Object purge target changed or delete failed.');
   (new AuditLogger())->record('object.purged','object_instance',$id,'Object dihapus permanen.',['name'=>$o['name']],throwOnFailure:true,connection:$db);
   if(!$db->transStatus())throw new \RuntimeException('Object purge transaction failed.');
   if(!$db->transCommit())throw new \RuntimeException('Object purge commit failed.');
  }catch(\Throwable $e){
   $db->transRollback();
   log_message('error','Object purge failed: {message}',['message'=>$e->getMessage()]);
   return redirect()->to(site_url('admin/objects/trash'))->with('error','Purge gagal. Tidak ada perubahan yang disimpan.');
  }
  return redirect()->to(site_url('admin/objects/trash'))->with('success','Object dihapus permanen.');
 }
 private function affectedPages(int $id): array {
  $db=db_connect();if(!$db->tableExists('page_block_object_refs')||!$db->tableExists('page_blocks'))return [];
  return $db->table('page_block_object_refs r')->distinct()->select('p.id, p.title, p.slug, p.status')->join('page_blocks b','b.id=r.page_block_id')->join('pages p','p.id=b.page_id')->where('r.object_instance_id',$id)->where('p.deleted_at',null)->orderBy('p.title','ASC')->get()->getResultArray();
 }
}