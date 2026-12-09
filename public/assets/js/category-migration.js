(()=>{
 const form=document.querySelector('#category-migration-form');if(!form)return;
 const items=[...form.querySelectorAll('[data-item]')], status=document.querySelector('#migration-status'), filter=document.querySelector('#migration-filter'), ai=document.querySelector('#migration-ai'), submit=document.querySelector('#migration-submit');
 let pendingOnly=false,busy=false;
 const choice=item=>item.querySelector('[data-choice]');
 function refresh(){const pending=items.filter(x=>!choice(x).value).length;status.textContent=`${items.length-pending} de ${items.length} classificados · ${pending} pendentes. Revise também as sugestões.`;items.forEach(x=>x.hidden=pendingOnly&&!!choice(x).value);filter.setAttribute('aria-pressed',String(pendingOnly));filter.textContent=pendingOnly?'Mostrar todos':'Somente pendentes';submit.disabled=busy||pending>0;}
 filter.addEventListener('click',()=>{pendingOnly=!pendingOnly;refresh();});
 items.forEach(item=>choice(item).addEventListener('change',()=>{item.querySelector('[data-suggestion]').textContent='Seleção manual';item.dataset.manual='1';refresh();}));
 ai.addEventListener('click',async()=>{
  if(busy)return;const queue=items.filter(x=>x.dataset.known==='0'&&x.dataset.manual!=='1');if(!queue.length){status.textContent='Nenhum item ambíguo para sugerir.';return;}
  busy=true;ai.disabled=true;submit.disabled=true;let count=0,failures=0;
  for(const item of queue){if(item.dataset.manual==='1')continue;status.textContent=`Gemini: ${++count} de ${queue.length}…`;
   const body=new URLSearchParams({csrf:form.elements.csrf.value,fingerprint:form.elements.fingerprint.value,item:item.dataset.item});
   try{const response=await fetch('/admin.php?action=portal_migration_suggest',{method:'POST',body,credentials:'same-origin',headers:{Accept:'application/json'}});const result=await response.json();if(!response.ok||!result.ok)throw Error('Indisponível');if(item.dataset.manual!=='1'&&result.category&&[...choice(item).options].some(o=>o.value===result.category)){choice(item).value=result.category;item.querySelector('[data-suggestion]').textContent='Sugestão Gemini — revise';}else if(item.dataset.manual!=='1')item.querySelector('[data-suggestion]').textContent='Gemini sem classificação segura — revise';}
   catch(_){item.querySelector('[data-suggestion]').textContent='Gemini indisponível — revise manualmente';failures++;if(failures>=2)break;}
   await new Promise(resolve=>setTimeout(resolve,1100));
  }
  busy=false;ai.disabled=false;refresh();if(failures)status.textContent+=' Algumas sugestões falharam; confira a integração.';
 });
 form.addEventListener('submit',event=>{if(busy||items.some(x=>!choice(x).value)){event.preventDefault();pendingOnly=false;refresh();return;}const choices={};items.forEach(x=>choices[x.dataset.item]=choice(x).value);form.elements.choices_json.value=JSON.stringify(choices);items.forEach(x=>choice(x).disabled=true);submit.disabled=true;submit.textContent='Migrando com backup…';});
 refresh();
})();
