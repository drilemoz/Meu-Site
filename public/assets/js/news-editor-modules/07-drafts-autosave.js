 // Um rascunho automático só guarda campos recuperáveis; arquivos locais nunca são enviados.
 function recoverableDraftName(name){
   return !['csrf','id','blocks_json'].includes(name)&&
     !['new_image_caption[]','new_image_credit[]','new_attachment_caption[]','new_attachment_credit[]'].includes(name);
 }
 function snapshot(){
   updateSource();syncInputs();const fields={};
   new FormData(form).forEach((value,name)=>{
     if(value instanceof File||!recoverableDraftName(name))return;
     if(name.endsWith('[]')){fields[name]??=[];fields[name].push(value);}
     else fields[name]=value;
   });
   return {fields,blocks};
 }
 const status=document.querySelector('#news-save-status');
 function restoreDraft(data){
   if(!data||!data.fields||typeof data.fields!=='object'||Array.isArray(data.fields))return;
   const groups=new Map();
   form.querySelectorAll('[name]').forEach(el=>{
     if(!recoverableDraftName(el.name)||el.type==='file')return;
     if(!groups.has(el.name))groups.set(el.name,[]);
     groups.get(el.name).push(el);
   });
   for(const [name,els] of groups){
     const exists=Object.hasOwn(data.fields,name),stored=exists?data.fields[name]:undefined;
     const values=Array.isArray(stored)?stored.filter(v=>typeof v==='string'||typeof v==='number').map(String):
       (typeof stored==='string'||typeof stored==='number'?[String(stored)]:[]);
     if(els[0].type==='checkbox'||els[0].type==='radio'){
       // A ausência de um checkbox no FormData significa desmarcado.
       els.forEach(el=>{el.checked=values.includes(String(el.value));});
     }else if(els[0].multiple&&els[0].options){
       if(exists)Array.from(els[0].options).forEach(opt=>{opt.selected=values.includes(String(opt.value));});
     }else if(exists){
       els.forEach((el,i)=>{
         if(Array.isArray(stored))el.value=values[i]??'';
         else if(i===0&&values.length)el.value=values[0];
       });
     }
   }
   // Rascunhos legados podem conter fonte manual que não existia no cadastro inicial.
   const sourceSelect=groups.get('source_id')?.[0];
   const manualOption=Array.from(sourceSelect?.options||[]).find(opt=>opt.value==='0');
   const manualName=groups.get('source_name')?.[0]?.value||'';
   const manualUrl=groups.get('source_url')?.[0]?.value||'';
   if(manualOption){manualOption.hidden=!manualName&&!manualUrl;manualOption.textContent=(manualName||manualUrl||'Fonte anterior')+' (manual)';if(sourceSelect.value==='0'&&manualOption.hidden)sourceSelect.value='-1';}
   const entry=groups.get('source_entry')?.[0];
   if(entry&&!Object.hasOwn(data.fields,'source_entry')){
     const option=sourceSelect?.selectedOptions?.[0];
     entry.value=sourceSelect?.value==='-1'?'':Number(sourceSelect?.value)>0?(option?.dataset.url||option?.textContent||manualUrl||manualName):(manualUrl||manualName);
   }
   if(typeof updateSourcePreview==='function')updateSourcePreview();
   if(typeof updateCoverVisibility==='function')updateCoverVisibility();
   if(Array.isArray(data.blocks))blocks=data.blocks;
   render();loadVisual();preview();categorySuggestion();updateCounters();updatePublication();if(typeof window!=='undefined')window.dispatchEvent(new Event('igua:seo-refresh'));
   status.textContent='Rascunho recuperado. Confira fotos, anexos e campos antes de publicar.';
 }
 const draftNotice=document.querySelector('#news-draft-notice');
 const draftSeenKey=draftNotice?'igua:news-draft-prompt:'+draftNotice.dataset.draftKey:'';
 const dismissDraft=()=>{if(!draftNotice)return;draftNotice.hidden=true;try{sessionStorage.setItem(draftSeenKey,'1');}catch(_){/* Navegação privada sem storage */}};
 if(draftNotice){try{if(sessionStorage.getItem(draftSeenKey)==='1')draftNotice.hidden=true;}catch(_){}}
 document.querySelector('#ignore-news-draft')?.addEventListener('click',dismissDraft);
 document.querySelector('#recover-news-draft')?.addEventListener('click',()=>{
   const el=document.querySelector('#news-draft-initial');
   if(el)try{restoreDraft(JSON.parse(el.textContent));dismissDraft();}catch(_){status.textContent='Não foi possível recuperar este rascunho.';}
 });
 async function autosave(){
   if(submitting||saving)return;
   const value=JSON.stringify(snapshot());if(value===lastJson)return;
   saving=true;status.textContent='Salvando rascunho…';
   try{
     const body=new URLSearchParams({csrf,id:articleId,payload:value});
     const r=await fetch('/admin.php?action=autosave_news',{method:'POST',body,credentials:'same-origin',headers:{'Accept':'application/json'}});
     if(!r.ok)throw Error('HTTP '+r.status);
     const result=await r.json();if(result.saved!==true)throw Error('Resposta inválida');
     lastJson=value;status.textContent='Rascunho salvo automaticamente às '+new Date().toLocaleTimeString('pt-BR',{hour:'2-digit',minute:'2-digit'});
   }catch(e){status.textContent='Sem conexão: tentaremos salvar de novo. Você também pode salvar manualmente.';}
   finally{saving=false;}
 }
 let saveTimer=setInterval(autosave,18000);window.addEventListener('beforeunload',()=>clearInterval(saveTimer));
