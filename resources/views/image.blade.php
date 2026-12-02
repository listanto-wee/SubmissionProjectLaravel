<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GPS Photo Metadata Editor</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
:root{--bg:#0c1017;--panel:#121925;--panel2:#182231;--line:#263346;--muted:#8b9bb0;--text:#eef4fb;--accent:#70a7ff;--green:#35c58a;--red:#f07178;--amber:#e8b45b}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--text);font:14px Inter,system-ui,sans-serif}button,input,select{font:inherit}button{cursor:pointer;border:1px solid var(--line);border-radius:9px;padding:9px 12px;background:#202c3d;color:var(--text);font-weight:600}button:hover{filter:brightness(1.15)}button.primary{background:#3478e5;border-color:#3478e5}button.ghost{background:transparent}button.danger{color:#ff9a9f}.top{height:64px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;padding:0 22px;background:#101722;position:sticky;top:0;z-index:20}.brand{display:flex;align-items:center;gap:11px;font-weight:800;font-size:16px}.logo{width:34px;height:34px;border-radius:10px;background:linear-gradient(135deg,#438ef5,#75c4ff);display:grid;place-items:center;color:#081321;font-size:18px}.topright{display:flex;gap:9px;align-items:center}.pill{border:1px solid var(--line);border-radius:30px;padding:7px 10px;color:var(--muted);font-size:12px}.app{display:grid;grid-template-columns:220px minmax(380px,1fr) 330px;min-height:calc(100vh - 64px)}aside{background:#101722;padding:18px 14px;border-right:1px solid var(--line)}aside.right{border-right:0;border-left:1px solid var(--line);background:#111925}.navlabel,.sectionlabel{font-size:10px;letter-spacing:1.2px;color:#718198;font-weight:800;margin:16px 8px 9px}.nav{display:flex;align-items:center;gap:10px;padding:11px 12px;border-radius:9px;color:#aab8ca;margin:3px 0;cursor:pointer}.nav.active{background:#1d3454;color:#dceaff}.nav .ico{width:19px;text-align:center}.sidecard{background:var(--panel);border:1px solid var(--line);border-radius:12px;padding:13px;margin-top:22px}.sidecard strong{display:block;margin-bottom:5px}.sidecard small{color:var(--muted);line-height:1.5}.main{padding:22px;min-width:0}.heading{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:18px}.heading h1{font-size:22px;margin:0 0 6px}.sub{color:var(--muted);font-size:12px}.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:16px}.stat{background:var(--panel);border:1px solid var(--line);border-radius:11px;padding:12px}.stat b{font-size:21px;display:block;margin-top:5px}.stat span{font-size:11px;color:var(--muted)}.upload{border:1px dashed #49617f;background:#111b29;border-radius:13px;padding:23px;text-align:center;margin-bottom:16px;transition:.2s}.upload.drag{border-color:var(--accent);background:#172a43}.upload .upicon{font-size:25px;margin-bottom:8px}.upload p{color:var(--muted);margin:6px 0 12px;font-size:12px}.toolbar{display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;margin:12px 0}.tools{display:flex;gap:7px;flex-wrap:wrap}.select{background:#111a27;color:var(--text);border:1px solid var(--line);padding:9px;border-radius:8px}.gallery{display:grid;grid-template-columns:repeat(auto-fill,minmax(145px,1fr));gap:11px}.photo{background:var(--panel);border:1px solid var(--line);border-radius:11px;overflow:hidden;cursor:pointer;position:relative}.photo.selected{border:2px solid var(--accent);box-shadow:0 0 0 2px #3478e533}.thumb{height:120px;background:#202b3a;display:grid;place-items:center;overflow:hidden}.thumb img{width:100%;height:100%;object-fit:cover}.photoInfo{padding:9px}.fname{font-size:11px;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-bottom:6px}.metaLine{font-size:10px;color:var(--muted);display:flex;justify-content:space-between;gap:5px}.status{font-size:9px;padding:4px 6px;border-radius:20px;background:#1b3a31;color:#70dfb0}.status.missing{background:#3b3020;color:#edc477}.check{position:absolute;top:8px;left:8px;background:#0b111bcc;border-radius:6px;padding:4px}.empty{border:1px dashed var(--line);border-radius:12px;padding:35px;text-align:center;color:var(--muted);grid-column:1/-1}.right h3{font-size:13px;margin:8px 0 12px}.previewwrap{background:#090d13;border:1px solid var(--line);border-radius:12px;padding:10px;min-height:190px;display:grid;place-items:center}.previewwrap canvas{max-width:100%;max-height:330px;object-fit:contain}.previewplaceholder{color:var(--muted);text-align:center;padding:35px 5px}.field{margin:10px 0}.field label{display:block;color:#9eacc0;font-size:11px;margin-bottom:6px}.field input,.field select{width:100%;background:#0d1520;border:1px solid var(--line);border-radius:8px;padding:9px;color:var(--text);outline:none}.field input:focus{border-color:var(--accent)}.twocol{display:grid;grid-template-columns:1fr 1fr;gap:8px}.map{height:190px;border-radius:10px;border:1px solid var(--line);overflow:hidden;background:#182231}.muted{color:var(--muted)}.divider{height:1px;background:var(--line);margin:15px 0}.checkrow{display:flex;align-items:center;gap:8px;margin:9px 0;color:#c4d0df;font-size:12px}.checkrow input{accent-color:#4d94ff}.actions{display:flex;gap:7px;flex-wrap:wrap}.small{font-size:11px}.hidden{display:none!important}.tabpane{display:none}.tabpane.active{display:block}.toast{position:fixed;bottom:20px;right:20px;background:#1c2a3b;border:1px solid #38516f;padding:12px 16px;border-radius:10px;z-index:99;box-shadow:0 10px 35px #0008}.progress{height:6px;background:#253246;border-radius:10px;overflow:hidden}.progress>div{height:100%;width:0;background:#4d9bff;transition:width .2s}.tag{font-size:10px;color:#a8caff;background:#1b3454;padding:4px 7px;border-radius:20px}
@media(max-width:1100px){.app{grid-template-columns:185px minmax(300px,1fr)}aside.right{grid-column:1/-1;border-left:0;border-top:1px solid var(--line);display:grid;grid-template-columns:1fr 1fr;gap:16px}.right .full{grid-column:1/-1}}
@media(max-width:700px){.app{display:block}aside.left{display:none}.main{padding:14px}.stats{grid-template-columns:repeat(2,1fr)}aside.right{display:block}.top{padding:0 12px}.brand{font-size:13px}.topright .pill{display:none}.heading{display:block}.heading .actions{margin-top:12px}}
</style>
</head>
<body>
<header class="top">
  <div class="brand"><div class="logo">⌖</div> GPS Photo Metadata Editor <span class="tag">BETA 1.0</span></div>
  <div class="topright"><span class="pill" id="topCount">0 foto dimuat</span><button class="ghost" id="clearBtn">Clear All</button><button class="primary" id="exportBtn">↓ Export ZIP</button></div>
</header>
<div class="app">
<aside class="left">
  <div class="navlabel">WORKSPACE</div>
  <div class="nav active" data-tab="manager"><span class="ico">▦</span> Photo Manager</div>
  <div class="nav" data-tab="watermark"><span class="ico">▧</span> Watermark Studio</div>
  <div class="nav" data-tab="export"><span class="ico">⇩</span> Export Center</div>
  <div class="navlabel">TOOLS</div>
  <div class="nav" data-tab="gps"><span class="ico">⌖</span> GPS Editor</div>
  <div class="sidecard"><strong>Hybrid Settings</strong><small>Atur satu template untuk semua foto. Foto tertentu tetap bisa memiliki pengaturan khusus.</small><div style="margin-top:12px"><span class="tag">GLOBAL + INDIVIDUAL</span></div></div>
  <div class="sidecard"><strong>Privacy first</strong><small>Foto diproses lokal di browser. Reverse geocoding hanya mengirim koordinat ke layanan alamat jika digunakan.</small></div>
</aside>

<main class="main">
  <section class="tabpane active" id="manager">
    <div class="heading"><div><h1>Photo Manager</h1><div class="sub">Kelola foto, baca EXIF, dan periksa lokasi GPS dalam satu tempat.</div></div><div class="actions"><button id="addMore">＋ Add Photos</button><button class="primary" id="applyAll">Apply Global to All</button></div></div>
    <div class="stats">
      <div class="stat"><span>TOTAL PHOTOS</span><b id="sTotal">0</b></div>
      <div class="stat"><span>GPS FOUND</span><b id="sGps" style="color:var(--green)">0</b></div>
      <div class="stat"><span>GPS MISSING</span><b id="sMissing" style="color:var(--amber)">0</b></div>
      <div class="stat"><span>SELECTED</span><b id="sSelected">0</b></div>
    </div>
    <div class="upload" id="dropzone"><div class="upicon">⇧</div><strong>Drop your photos here</strong><p>atau pilih beberapa foto sekaligus · JPG, JPEG, PNG, TIFF, HEIC* </p><button class="primary" id="browse">Browse Photos</button><input id="fileInput" type="file" accept="image/*,.heic,.heif,.tif,.tiff" multiple hidden><p class="small">*Dukungan HEIC/TIFF bergantung browser dan decoder.</p></div>
    <div class="toolbar"><div class="tools"><button id="selectAll">Select All</button><button id="deselectAll">Deselect</button><button class="danger" id="deleteSelected">Delete Selected</button></div><div class="tools"><select class="select" id="filter"><option value="all">All photos</option><option value="gps">GPS found</option><option value="missing">GPS missing</option><option value="custom">Custom settings</option></select><input class="select" id="search" placeholder="Search filename..." style="width:160px"></div></div>
    <div class="gallery" id="gallery"><div class="empty">Belum ada foto. Upload foto untuk mulai membaca metadata EXIF.</div></div>
  </section>

  <section class="tabpane" id="watermark">
    <div class="heading"><div><h1>Watermark Studio</h1><div class="sub">Atur template global yang akan digunakan oleh foto terpilih.</div></div></div>
    <div class="sidecard" style="margin:0">
      <div class="field"><label>WATERMARK TEMPLATE</label><select id="template"><option value="gps">GPS Map Camera — Map + Details</option><option value="compact">Compact — Minimal Footer</option><option value="document">Documentation — Formal</option></select></div>
      <div class="twocol"><div class="field"><label>POSITION</label><select id="position"><option value="bl">Bottom Left</option><option value="br">Bottom Right</option><option value="tl">Top Left</option><option value="tr">Top Right</option></select></div><div class="field"><label>SIZE</label><select id="scale"><option value="small">Small</option><option value="medium" selected>Medium</option><option value="large">Large</option></select></div></div>
      <div class="twocol"><div class="field"><label>BACKGROUND</label><input type="color" id="bgColor" value="#111820"></div><div class="field"><label>TEXT COLOR</label><input type="color" id="textColor" value="#ffffff"></div></div>
      <div class="field"><label>OPACITY <span id="opacityLabel">86%</span></label><input type="range" id="opacity" min="20" max="100" value="86" style="width:100%"></div>
      <div class="field"><label>ADDITIONAL NOTE</label><input id="globalNote" placeholder="Contoh: Dokumentasi monitoring lapangan"></div>
      <div class="divider"></div><strong class="small">WATERMARK GPS</strong><label class="checkrow"><input type="checkbox" id="showWatermark" checked> Tampilkan kotak GPS / watermark</label><div class="divider"></div><strong class="small">INFORMASI YANG DITAMPILKAN</strong>
      <div class="twocol">
        <label class="checkrow"><input type="checkbox" id="showMap" checked> Map thumbnail</label>
        <label class="checkrow"><input type="checkbox" id="showAddress" checked> Alamat</label>
        <label class="checkrow"><input type="checkbox" id="showCoords" checked> Koordinat</label>
        <label class="checkrow"><input type="checkbox" id="showDate" checked> Tanggal & waktu</label>
        <label class="checkrow"><input type="checkbox" id="showAltitude"> Altitude</label>
        <label class="checkrow"><input type="checkbox" id="showNote" checked> Additional note</label>
      </div>
      <div class="actions"><button class="primary" id="saveGlobal">Save Global Settings</button><button id="saveIndividual">Save as Individual Override</button><button id="applySelected">Apply to Selected</button><button id="resetGlobal">Reset Defaults</button></div>
    </div>
  </section>

  <section class="tabpane" id="gps">
    <div class="heading"><div><h1>GPS Editor</h1><div class="sub">Pilih foto dari galeri untuk mengedit titik lokasi dan metadata.</div></div></div>
    <div class="sidecard" style="margin:0">
      <div id="gpsEmpty" class="muted">Pilih salah satu foto dari Photo Manager.</div>
      <div id="gpsForm" class="hidden">
        <div class="field"><label>LOCATION NAME</label><input id="locName" placeholder="Nama lokasi"></div>
        <div class="field"><label>ADDRESS</label><input id="address" placeholder="Alamat lokasi"></div>
        <div class="twocol"><div class="field"><label>LATITUDE</label><input id="lat" type="number" step="any"></div><div class="field"><label>LONGITUDE</label><input id="lon" type="number" step="any"></div></div>
        <div class="twocol"><div class="field"><label>ALTITUDE (m)</label><input id="alt" type="number" step="any"></div><div class="field"><label>DATE & TIME</label><input id="dateTime" type="text" placeholder="YYYY:MM:DD HH:MM:SS"></div></div>
        <div class="map" id="map"></div>
        <div class="actions" style="margin-top:10px"><button id="lookupAddress">Find Address</button><button id="resetGps">Reset Original</button><button class="primary" id="saveGps">Save Photo Metadata</button></div>
        <p class="small muted">Memindahkan marker atau mengubah koordinat akan memperbarui titik lokasi. Reverse geocoding memerlukan koneksi internet.</p>
      </div>
    </div>
  </section>

  <section class="tabpane" id="export">
    <div class="heading"><div><h1>Export Center</h1><div class="sub">Ekspor foto dengan watermark atau metadata yang sudah diperbarui.</div></div></div>
    <div class="sidecard" style="margin:0">
      <strong>Export configuration</strong>
      <div class="field"><label>EXPORT TYPE</label><select id="exportType"><option value="watermark">Watermark only</option><option value="combined">Watermark + edited EXIF (JPEG)</option><option value="original">Original photos (copy)</option></select></div>
      <div class="field"><label>JPEG QUALITY</label><input type="range" id="quality" min="50" max="100" value="92" style="width:100%"></div>
      <div class="field"><label>FILE NAME SUFFIX</label><input id="suffix" value="_geotagged"></div>
      <div class="divider"></div>
      <div id="exportSummary" class="muted">Belum ada foto untuk diekspor.</div>
      <div class="progress" style="margin:14px 0"><div id="progressBar"></div></div>
      <div id="progressText" class="small muted">Menunggu ekspor</div>
      <button class="primary" id="startExport" style="width:100%;margin-top:12px">Start Export & Download ZIP</button>
      <p class="small muted">Catatan: ekspor watermark menghasilkan gambar baru. Penulisan ulang EXIF dilakukan pada mode Combined untuk JPEG dan perlu validasi ulang. Browser dapat membatasi memori untuk batch sangat besar.</p>
    </div>
  </section>
</main>

<aside class="right">
  <div class="full"><h3>PHOTO PREVIEW <span class="tag" id="previewTag">NO PHOTO</span></h3><div class="previewwrap" id="previewWrap"><div class="previewplaceholder">Pilih foto untuk melihat preview</div><canvas id="previewCanvas" class="hidden"></canvas></div></div>
  <div><h3>SELECTED PHOTO</h3><div id="selectedInfo" class="muted small">Belum ada foto dipilih.</div>
    <div class="divider"></div><h3>GPS LOCATION MAP</h3><div class="map" id="miniMap" style="height:175px;display:grid;place-items:center;color:var(--muted);font-size:11px">Peta lokasi foto terpilih</div>
    <div class="divider"></div><h3>QUICK ACTIONS</h3><div class="actions"><button id="editCurrent">Edit GPS</button><button id="customizeCurrent">Use Custom Settings</button><button id="globalCurrent">Reset to Global</button></div>
  </div>
</aside>
</div>
<div id="toast" class="toast hidden"></div>

<script src="https://cdn.jsdelivr.net/npm/exifr/dist/full.umd.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/piexifjs"></script>
<script src="https://cdn.jsdelivr.net/npm/jszip@3.10.1/dist/jszip.min.js"></script>
<script>
const $=id=>document.getElementById(id);
let photos=[], selectedId=null, map=null, marker=null, mapReady=false;
const defaults={showWatermark:true,template:'gps',position:'bl',scale:'medium',bgColor:'#111820',textColor:'#ffffff',opacity:86,note:'',showMap:true,showAddress:true,showCoords:true,showDate:true,showAltitude:false,showNote:true};
let globalSettings={...defaults};
const uid=()=>Math.random().toString(36).slice(2)+Date.now().toString(36);
function toast(msg){$('toast').textContent=msg;$('toast').classList.remove('hidden');setTimeout(()=>$('toast').classList.add('hidden'),2800)}
function esc(s=''){return String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]))}
function activeSettings(p){return p?.custom ? {...globalSettings,...p.settings} : globalSettings}
function selected(){return photos.find(p=>p.id===selectedId)}
function fmtCoord(n){return Number.isFinite(n)?Number(n).toFixed(6):'—'}
function exifDate(v){if(!v)return '';if(v instanceof Date)return `${v.getFullYear()}:${String(v.getMonth()+1).padStart(2,'0')}:${String(v.getDate()).padStart(2,'0')} ${String(v.getHours()).padStart(2,'0')}:${String(v.getMinutes()).padStart(2,'0')}:${String(v.getSeconds()).padStart(2,'0')}`;return String(v)}
function updateStats(){let gps=photos.filter(p=>Number.isFinite(p.gps.lat)&&Number.isFinite(p.gps.lon)).length;$('sTotal').textContent=photos.length;$('sGps').textContent=gps;$('sMissing').textContent=photos.length-gps;$('sSelected').textContent=photos.filter(p=>p.selected).length;$('topCount').textContent=photos.length+' foto dimuat';$('exportSummary').textContent=`${photos.length} foto tersedia · ${gps} memiliki GPS · ${photos.filter(p=>p.selected).length} dipilih`;}
function renderGallery(){
 let q=$('search').value.toLowerCase(),f=$('filter').value;
 let list=photos.filter(p=>(!q||p.file.name.toLowerCase().includes(q))&&(f==='all'||(f==='gps'&&Number.isFinite(p.gps.lat)&&Number.isFinite(p.gps.lon))||(f==='missing'&&(!Number.isFinite(p.gps.lat)||!Number.isFinite(p.gps.lon)))||(f==='custom'&&p.custom)));
 $('gallery').innerHTML=list.length?list.map(p=>`<div class="photo ${p.id===selectedId?'selected':''}" data-id="${p.id}"><div class="check"><input type="checkbox" ${p.selected?'checked':''} aria-label="select"></div><div class="thumb"><img src="${p.url}"></div><div class="photoInfo"><div class="fname" title="${esc(p.file.name)}">${esc(p.file.name)}</div><div class="metaLine"><span class="status ${Number.isFinite(p.gps.lat)&&Number.isFinite(p.gps.lon)?'':'missing'}">${Number.isFinite(p.gps.lat)&&Number.isFinite(p.gps.lon)?'GPS FOUND':'GPS MISSING'}</span><span>${p.custom?'CUSTOM':'GLOBAL'}</span></div></div></div>`).join(''):'<div class="empty">Tidak ada foto pada filter ini.</div>';
 [...$('gallery').querySelectorAll('.photo')].forEach(el=>{el.addEventListener('click',e=>{if(e.target.type==='checkbox'){let p=photos.find(x=>x.id===el.dataset.id);p.selected=e.target.checked;updateStats();return}selectPhoto(el.dataset.id)});});
 updateStats();
}
async function addFiles(files){
 for(const file of [...files]){
  if(!file.type.startsWith('image/')&&!/\.(jpe?g|png|tiff?|heic|heif)$/i.test(file.name)){toast('Format tidak didukung: '+file.name);continue}
  const url=URL.createObjectURL(file),p={id:uid(),file,url,selected:false,custom:false,settings:{},address:'',name:'',dateTime:'',alt:null,gps:{lat:null,lon:null},originalGps:{lat:null,lon:null},exif:{},status:'PROCESSING'};
  photos.push(p);renderGallery();
  try{
   if(window.exifr){let ex=await exifr.parse(file,{gps:true,exif:true,iptc:true, xmp:true});p.exif=ex||{};let lat=ex?.latitude,lon=ex?.longitude;
    if(Number.isFinite(lat)&&Number.isFinite(lon)){p.gps={lat,lon};p.originalGps={lat,lon};p.alt=ex.GPSAltitude??null;}
    p.dateTime=exifDate(ex?.DateTimeOriginal||ex?.CreateDate||ex?.DateTimeDigitized);
    p.camera=[ex?.Make,ex?.Model].filter(Boolean).join(' ');
   }
   p.status='READY';
  }catch(e){p.status='READY';p.readError=true}
  renderGallery();
 }
 if(!selectedId&&photos.length)selectPhoto(photos[0].id);
 toast('Selesai membaca '+files.length+' file');
}
function selectPhoto(id){selectedId=id;let p=selected();if(!p)return;renderGallery();$('previewTag').textContent=p.custom?'CUSTOM':'GLOBAL';$('selectedInfo').innerHTML=`<b>${esc(p.file.name)}</b><br>${(p.file.size/1024/1024).toFixed(2)} MB<br>${esc(p.camera||'Camera info unavailable')}<br><br>Lat: ${fmtCoord(p.gps.lat)}<br>Lon: ${fmtCoord(p.gps.lon)}<br>${p.dateTime?esc(p.dateTime):'Date unavailable'}`;drawPreview(p);updateGpsForm(p);updateMiniMap(p)}
function drawPreview(p){
 const img=new Image();img.onload=()=>{let c=$('previewCanvas'),ctx=c.getContext('2d'),maxW=900,maxH=650,s=Math.min(1,maxW/img.width,maxH/img.height);c.width=Math.round(img.width*s);c.height=Math.round(img.height*s);ctx.drawImage(img,0,0,c.width,c.height);drawWatermark(ctx,c.width,c.height,p,activeSettings(p));c.classList.remove('hidden');$('previewWrap').querySelector('.previewplaceholder')?.remove()};img.src=p.url;
}
function drawWatermark(ctx,w,h,p,s){
 if(!s.showWatermark)return;
 let hasGps=Number.isFinite(p.gps.lat)&&Number.isFinite(p.gps.lon),scale=s.scale==='small'?.75:s.scale==='large'?1.25:1;
 let pad=12*scale,boxH=(s.template==='compact'?54: s.template==='document'?90:100)*scale;
 let mapW=s.template==='compact'?0:100*scale,boxW=Math.min(w*.78,(s.template==='compact'?Math.max(230,w*.52):Math.max(330,w*.72))*scale);
 boxH=Math.min(boxH,h*.42);boxW=Math.min(boxW,w-16);
 let x=s.position.includes('r')?w-boxW-pad:pad,y=s.position.startsWith('t')?pad:h-boxH-pad;
 ctx.save();ctx.globalAlpha=s.opacity/100;ctx.fillStyle=s.bgColor;roundRect(ctx,x,y,boxW,boxH,8*scale);ctx.fill();ctx.globalAlpha=1;
 let tx=x+pad,ty=y+pad+12*scale;
 if(s.template!=='compact'&&s.showMap){
  let mw=Math.min(mapW,boxW*.29),mh=boxH-pad*2;ctx.fillStyle='#25364a';roundRect(ctx,tx,ty-10*scale,mw,mh,4*scale);ctx.fill();
  // Stylized map tile with coordinate grid and location pin; no fabricated satellite imagery.
  ctx.strokeStyle='#536b79';ctx.lineWidth=1;for(let i=1;i<4;i++){ctx.beginPath();ctx.moveTo(tx+mw*i/4,ty-10*scale);ctx.lineTo(tx+mw*i/4,ty-10*scale+mh);ctx.stroke();ctx.beginPath();ctx.moveTo(tx,ty-10*scale+mh*i/4);ctx.lineTo(tx+mw,ty-10*scale+mh*i/4);ctx.stroke()}
  ctx.fillStyle='#f04f5e';ctx.beginPath();ctx.arc(tx+mw/2,ty+mh*.37-10*scale,5*scale,0,Math.PI*2);ctx.fill();ctx.beginPath();ctx.moveTo(tx+mw/2,ty+mh*.37-4*scale);ctx.lineTo(tx+mw/2-4*scale,ty+mh*.37+5*scale);ctx.lineTo(tx+mw/2+4*scale,ty+mh*.37+5*scale);ctx.fill();
  tx+=mw+pad;
 }
 let maxText=boxW-(tx-x)-pad;ctx.fillStyle=s.textColor;ctx.font=`700 ${Math.max(10,13*scale)}px Inter, sans-serif`;
 let title=p.name||p.address||(hasGps?'GPS Location':'Location unavailable');ctx.fillText(title.slice(0,55),tx,ty,maxText);
 ctx.font=`${Math.max(8,9*scale)}px Inter, sans-serif`;ctx.globalAlpha=s.opacity/100*.9;
 let lines=[];if(s.showAddress&&p.address&&p.address!==title)lines.push(p.address);if(s.showCoords&&hasGps)lines.push(`Lat ${fmtCoord(p.gps.lat)}  Lon ${fmtCoord(p.gps.lon)}`);if(s.showDate&&p.dateTime)lines.push(p.dateTime);if(s.showAltitude&&p.alt!=null)lines.push(`Altitude: ${p.alt} m`);if(s.showNote&&s.note)lines.push(s.note);
 let yy=ty+17*scale;for(let line of lines.slice(0,4)){ctx.fillText(String(line).slice(0,85),tx,yy,maxText);yy+=13*scale}
 if(!hasGps){ctx.fillStyle='#f0c36d';ctx.fillText('GPS NOT AVAILABLE',tx,yy,maxText)}
 ctx.restore();
}
function roundRect(ctx,x,y,w,h,r){ctx.beginPath();ctx.moveTo(x+r,y);ctx.arcTo(x+w,y,x+w,y+h,r);ctx.arcTo(x+w,y+h,x,y+h,r);ctx.arcTo(x,y+h,x,y,r);ctx.arcTo(x,y,x+w,y,r);ctx.closePath()}
function updateMiniMap(p){let el=$('miniMap');if(!Number.isFinite(p.gps.lat)||!Number.isFinite(p.gps.lon)){el.innerHTML='GPS tidak tersedia';return}el.innerHTML=`<a target="_blank" rel="noopener" href="https://www.openstreetmap.org/?mlat=${p.gps.lat}&mlon=${p.gps.lon}#map=16/${p.gps.lat}/${p.gps.lon}" style="color:#9fc7ff">Buka lokasi di OpenStreetMap ↗</a><br><span style="font-size:10px">${fmtCoord(p.gps.lat)}, ${fmtCoord(p.gps.lon)}</span>`}
function updateGpsForm(p){$('gpsEmpty').classList.add('hidden');$('gpsForm').classList.remove('hidden');$('locName').value=p.name||'';$('address').value=p.address||'';$('lat').value=p.gps.lat??'';$('lon').value=p.gps.lon??'';$('alt').value=p.alt??'';$('dateTime').value=p.dateTime||'';setTimeout(()=>initMap(p),80)}
function initMap(p){if(!window.L)return;let lat=Number.isFinite(p.gps.lat)?p.gps.lat:-7.7,lon=Number.isFinite(p.gps.lon)?p.gps.lon:110.0;if(!map){map=L.map('map').setView([lat,lon],Number.isFinite(p.gps.lat)?14:5);L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'&copy; OpenStreetMap contributors'}).addTo(map);mapReady=true}else{map.setView([lat,lon],Number.isFinite(p.gps.lat)?14:5)}if(marker)marker.remove();marker=L.marker([lat,lon],{draggable:true}).addTo(map);marker.on('dragend',()=>{let ll=marker.getLatLng();$('lat').value=ll.lat.toFixed(7);$('lon').value=ll.lng.toFixed(7)}) ;map.invalidateSize()}
function getSettingsFromUI(){return {showWatermark:$('showWatermark').checked,template:$('template').value,position:$('position').value,scale:$('scale').value,bgColor:$('bgColor').value,textColor:$('textColor').value,opacity:+$('opacity').value,note:$('globalNote').value,showMap:$('showMap').checked,showAddress:$('showAddress').checked,showCoords:$('showCoords').checked,showDate:$('showDate').checked,showAltitude:$('showAltitude').checked,showNote:$('showNote').checked}}
function setSettingsUI(s){for(let k of ['template','position','scale','bgColor','textColor','opacity'])if($(k))$(k).value=s[k];$('globalNote').value=s.note||'';for(let k of ['showWatermark','showMap','showAddress','showCoords','showDate','showAltitude','showNote'])$(k).checked=!!s[k];$('opacityLabel').textContent=s.opacity+'%'}
function applySettings(list){list.forEach(p=>{p.custom=false;p.settings={}});if(selected())selectPhoto(selectedId);renderGallery();toast('Global settings diterapkan ke '+list.length+' foto')}
function readGpsInputs(){let p=selected();if(!p)return;p.name=$('locName').value;p.address=$('address').value;p.gps.lat=$('lat').value.trim()===''?null:Number($('lat').value);p.gps.lon=$('lon').value.trim()===''?null:Number($('lon').value);p.alt=$('alt').value===''?null:Number($('alt').value);p.dateTime=$('dateTime').value;if(Number.isFinite(p.gps.lat)&&Number.isFinite(p.gps.lon)&&marker)marker.setLatLng([p.gps.lat,p.gps.lon]);drawPreview(p);updateMiniMap(p);renderGallery()}
async function reverseLookup(){let p=selected(),lat=Number($('lat').value),lon=Number($('lon').value);if(!p||!Number.isFinite(lat)||!Number.isFinite(lon)){toast('Masukkan koordinat valid terlebih dahulu');return}toast('Mencari alamat…');try{let r=await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lon}`);if(!r.ok)throw Error('Request gagal');let d=await r.json();p.address=d.display_name||'';$('address').value=p.address;p.name=d.name||d.address?.village||d.address?.town||d.address?.city||p.name;drawPreview(p);$('selectedInfo').innerHTML=`<b>${esc(p.file.name)}</b><br>Lat: ${fmtCoord(lat)}<br>Lon: ${fmtCoord(lon)}<br>${esc(p.address)}`;toast('Alamat berhasil ditemukan')}catch(e){toast('Gagal mengambil alamat. Coba lagi nanti.')}}
async function exportOne(p,type,quality,suffix){
 if(type==='original')return p.file;
 let img=new Image();img.src=p.url;await img.decode();let c=document.createElement('canvas');c.width=img.naturalWidth;c.height=img.naturalHeight;let ctx=c.getContext('2d');ctx.drawImage(img,0,0);drawWatermark(ctx,c.width,c.height,p,activeSettings(p));
 let mime=(type==='combined'||p.file.type==='image/jpeg')?'image/jpeg':'image/png';
 let blob=await new Promise(resolve=>c.toBlob(resolve,mime,quality/100));if(!blob)throw Error('Canvas export gagal');
 if(type==='combined'&&mime==='image/jpeg'&&window.piexif){
  try{
   let data=await blobToDataURL(blob),ex=piexif.load(data);
   let lat=p.gps.lat,lon=p.gps.lon;
   if(Number.isFinite(lat)&&Number.isFinite(lon)){ex.GPS[piexif.GPSIFD.GPSLatitudeRef]=lat<0?'S':'N';ex.GPS[piexif.GPSIFD.GPSLatitude]=toDMS(Math.abs(lat));ex.GPS[piexif.GPSIFD.GPSLongitudeRef]=lon<0?'W':'E';ex.GPS[piexif.GPSIFD.GPSLongitude]=toDMS(Math.abs(lon));}
   if(p.dateTime)ex.Exif[piexif.ExifIFD.DateTimeOriginal]=p.dateTime;
   data=piexif.insert(piexif.dump(ex),data);blob=dataURLtoBlob(data);
   // Validate that written GPS can be parsed again.
   let check=piexif.load(await blobToDataURL(blob));if(Number.isFinite(lat)&&!check.GPS[piexif.GPSIFD.GPSLatitude])throw Error('Validasi GPS gagal');
  }catch(e){throw Error('EXIF write/validation failed: '+e.message)}
 }
 let ext=mime==='image/jpeg'?'.jpg':'.png',name=p.file.name.replace(/\.[^.]+$/,'')+suffix+ext;return new File([blob],name,{type:mime});
}
function toDMS(v){let d=Math.floor(v),m=Math.floor((v-d)*60),s=(v-d-m/60)*3600;return [[d,1],[m,1],[Math.round(s*10000),10000]]}
function blobToDataURL(blob){return new Promise((res,rej)=>{let r=new FileReader();r.onload=()=>res(r.result);r.onerror=rej;r.readAsDataURL(blob)})}
function dataURLtoBlob(data){let [h,b]=data.split(','),mime=h.match(/:(.*?);/)[1],bin=atob(b),arr=new Uint8Array(bin.length);for(let i=0;i<bin.length;i++)arr[i]=bin.charCodeAt(i);return new Blob([arr],{type:mime})}
async function startExport(){if(!photos.length){toast('Upload foto terlebih dahulu');return}if(!window.JSZip){toast('JSZip belum termuat. Periksa koneksi internet.');return}let list=photos.filter(p=>p.selected);if(!list.length)list=photos;let zip=new JSZip(),type=$('exportType').value,q=+$('quality').value,suffix=$('suffix').value||'_geotagged',ok=0,fail=0;$('startExport').disabled=true;
 for(let i=0;i<list.length;i++){let p=list[i];$('progressBar').style.width=((i)/list.length*100)+'%';$('progressText').textContent=`Memproses ${i+1}/${list.length}: ${p.file.name}`;try{let f=await exportOne(p,type,q,suffix);zip.file(f.name,f);ok++}catch(e){fail++;console.error(e);zip.file('EXPORT_ERRORS.txt',`${p.file.name}: ${e.message}\n`,{createFolders:false})}}
 $('progressBar').style.width='100%';$('progressText').textContent=`Selesai: ${ok} berhasil · ${fail} gagal. Membuat ZIP…`;try{let blob=await zip.generateAsync({type:'blob'});let a=document.createElement('a');a.href=URL.createObjectURL(blob);a.download='GPS_Photo_Export.zip';a.click();setTimeout(()=>URL.revokeObjectURL(a.href),3000);$('progressText').textContent=`ZIP siap · ${ok} berhasil · ${fail} gagal`;toast('Export selesai')}catch(e){toast('Gagal membuat ZIP')}finally{$('startExport').disabled=false}}
$('browse').onclick=()=>$('fileInput').click();$('addMore').onclick=()=>$('fileInput').click();$('fileInput').onchange=e=>addFiles(e.target.files);
$('dropzone').addEventListener('dragover',e=>{e.preventDefault();$('dropzone').classList.add('drag')});$('dropzone').addEventListener('dragleave',()=>$('dropzone').classList.remove('drag'));$('dropzone').addEventListener('drop',e=>{e.preventDefault();$('dropzone').classList.remove('drag');addFiles(e.dataTransfer.files)});
$('selectAll').onclick=()=>{photos.forEach(p=>p.selected=true);renderGallery()};$('deselectAll').onclick=()=>{photos.forEach(p=>p.selected=false);renderGallery()};$('deleteSelected').onclick=()=>{let gone=photos.filter(p=>p.selected);gone.forEach(p=>URL.revokeObjectURL(p.url));photos=photos.filter(p=>!p.selected);if(gone.some(p=>p.id===selectedId)){selectedId=null;$('previewCanvas').classList.add('hidden');$('selectedInfo').textContent='Belum ada foto dipilih.'}renderGallery()};
$('filter').onchange=renderGallery;$('search').oninput=renderGallery;
$('applyAll').onclick=()=>{let list=photos.filter(p=>!p.custom);applySettings(list);toast('Global settings diterapkan ke foto yang mengikuti Global. Override individual dipertahankan.')};$('applySelected').onclick=()=>{let list=photos.filter(p=>p.selected);if(!list.length){toast('Pilih foto terlebih dahulu');return}if(list.some(p=>p.custom)&&!confirm('Foto terpilih yang memiliki custom override akan dikembalikan ke Global Settings. Lanjutkan?'))return;applySettings(list)};
$('saveGlobal').onclick=()=>{globalSettings=getSettingsFromUI();if(selected()&&!selected().custom)drawPreview(selected());toast('Global settings tersimpan')};$('saveIndividual').onclick=()=>{let p=selected();if(!p){toast('Pilih foto terlebih dahulu');return}p.custom=true;p.settings=getSettingsFromUI();drawPreview(p);renderGallery();toast('Pengaturan individual disimpan untuk '+p.file.name)};
$('resetGlobal').onclick=()=>{globalSettings={...defaults};setSettingsUI(globalSettings);toast('Pengaturan global direset')};
$('opacity').oninput=()=>{$('opacityLabel').textContent=$('opacity').value+'%';let p=selected();if(p){let temp={...p};if(p.custom)temp.settings=getSettingsFromUI();else globalSettings=getSettingsFromUI();drawPreview(temp)}};
['showWatermark','template','position','scale','bgColor','textColor','globalNote','showMap','showAddress','showCoords','showDate','showAltitude','showNote'].forEach(id=>$(id).addEventListener('change',()=>{let p=selected();if(p){let temp={...p};if(p.custom)temp.settings=getSettingsFromUI();else globalSettings=getSettingsFromUI();drawPreview(temp)}}));
$('saveGps').onclick=()=>{readGpsInputs();toast('Metadata edit disimpan pada sesi ini')};$('lookupAddress').onclick=reverseLookup;
$('resetGps').onclick=()=>{let p=selected();if(!p)return;p.gps={...p.originalGps};p.address='';p.name='';$('lat').value=p.gps.lat??'';$('lon').value=p.gps.lon??'';$('address').value='';$('locName').value='';if(Number.isFinite(p.gps.lat))initMap(p);readGpsInputs();toast('GPS dikembalikan ke data asli')};
$('lat').onchange=$('lon').onchange=()=>{let lat=Number($('lat').value),lon=Number($('lon').value);if(Number.isFinite(lat)&&Number.isFinite(lon)&&map){marker.setLatLng([lat,lon]);map.setView([lat,lon],14)}};
$('editCurrent').onclick=()=>document.querySelector('[data-tab="gps"]').click();$('customizeCurrent').onclick=()=>{let p=selected();if(!p)return;p.custom=true;p.settings={...globalSettings};renderGallery();toast('Foto menggunakan custom settings')};$('globalCurrent').onclick=()=>{let p=selected();if(!p)return;p.custom=false;p.settings={};drawPreview(p);renderGallery();toast('Foto kembali mengikuti global settings')};
$('exportBtn').onclick=()=>document.querySelector('[data-tab="export"]').click();$('startExport').onclick=startExport;
$('clearBtn').onclick=()=>{if(!confirm('Hapus semua foto dari sesi ini?'))return;photos.forEach(p=>URL.revokeObjectURL(p.url));photos=[];selectedId=null;renderGallery();$('selectedInfo').textContent='Belum ada foto dipilih.';$('previewCanvas').classList.add('hidden');$('previewWrap').innerHTML='<div class="previewplaceholder">Pilih foto untuk melihat preview</div>';toast('Semua foto dihapus dari sesi')};
document.querySelectorAll('.nav').forEach(n=>n.onclick=()=>{document.querySelectorAll('.nav').forEach(x=>x.classList.remove('active'));n.classList.add('active');document.querySelectorAll('.tabpane').forEach(x=>x.classList.remove('active'));$(n.dataset.tab).classList.add('active');if(n.dataset.tab==='gps'&&selected())updateGpsForm(selected())});
setSettingsUI(globalSettings);updateStats();
</script>
</body>
</html>