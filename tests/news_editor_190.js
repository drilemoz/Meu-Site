'use strict';
const assert=require('node:assert/strict'),fs=require('node:fs'),vm=require('node:vm'),path=require('node:path');
const read=p=>fs.readFileSync(path.join(__dirname,'..',p),'utf8');
const markup=read('app/news_admin_view/header.php')+read('app/news_admin_view/footer.php');
for(const id of ['news-prev','news-next','news-steps-toggle','news-save-status']){
 assert.equal((markup.match(new RegExp('id="'+id+'"','g'))||[]).length,1);
 assert(markup.indexOf('id="'+id+'"')<markup.indexOf('data-step="title"'));
}
const code=read('public/assets/js/news-editor-modules/02-steps.js');
const sourceEntry={value:'',dataset:{defaultSource:'Iguatama Online'},addEventListener(){},setCustomValidity(v){this.error=v;}};
const sourceName={value:'IBGE'},sourceUrl={value:'https://ibge.gov.br'},sourceSelect={selectedOptions:[{value:'0'}]};
const sourcePreview={textContent:''};
const form={querySelector(q){return {'[name=source_entry]':sourceEntry,'[name=source_name]':sourceName,'[name=source_url]':sourceUrl,'[name=source_id]':sourceSelect}[q];}};
const doc={querySelector(){return sourcePreview;}};
const api=vm.runInNewContext(code.slice(code.indexOf(' const sourceEntry='),code.indexOf(' const reviewTitle='))+';({sourceInfo,updateSourcePreview})',{form,document:doc,URL});
for(const [input,name,valid] of [['','Iguatama Online',true],['Prefeitura','Prefeitura',true],['https://ibge.gov.br','IBGE',true],['https://gov.br/noticia','gov.br',true],['http://gov.br','http://gov.br',false],['https://','https://',false],['x'.repeat(161),'x'.repeat(161),false]]){
 sourceEntry.value=input;api.updateSourcePreview();const actual=api.sourceInfo();
 assert.equal(actual.label,name);assert.equal(actual.valid,valid);assert.equal(!sourceEntry.error,valid);
}
sourceSelect.selectedOptions=[{value:'7',textContent:'Defesa Civil',dataset:{url:'https://defesa.example'}}];
sourceEntry.value='https://defesa.example';assert.equal(api.sourceInfo().label,'Defesa Civil');
const seo=read('public/assets/js/news-editor-modules/05-seo-navigation.js');
let summary='Resumo da notícia com uma frase completa.';
const seoForm={querySelector(q){return {value:q==='[name=summary]'?summary:q==='[name=title]'?'Manchete verificada':'Texto da notícia.'};}};
const proposal=vm.runInNewContext(seo.slice(seo.indexOf(' function proposeSeoDescription'),seo.indexOf(' window.IguaNewsSEOProposal'))+';proposeSeoDescription',{form:seoForm,blocks:[],syncInputs(){}});
assert.equal(proposal(),summary);summary='x'.repeat(200);assert.equal(proposal(),'Manchete verificada');
const coverCode=read('public/assets/js/news-editor-modules/04-cover-library.js'),clear={hidden:false},original={hidden:false},picked={value:''},remove={value:'0'},file={files:[]};
const coverForm={dataset:{hasCover:'0'},querySelector(q){return q==='#news-remove-cover'?remove:file;}};
const updateCover=vm.runInNewContext(coverCode.slice(coverCode.indexOf(' function updateCoverVisibility'),coverCode.indexOf(" picked.addEventListener"))+';updateCoverVisibility',{form:coverForm,document:{querySelector(q){return q==='#news-library-clear'?clear:original;}},picked});
updateCover();assert(clear.hidden);picked.value='foto.webp';updateCover();assert(!clear.hidden);picked.value='';file.files=[{}];updateCover();assert(!clear.hidden);file.files=[];coverForm.dataset.hasCover='1';updateCover();assert(!clear.hidden&&!original.hidden);remove.value='1';updateCover();assert(clear.hidden&&original.hidden);
assert(code.includes("button.addEventListener('click',()=>changeTab(step,{scroll:true}))"));
console.log('OK 1.0.190: navegação única, fonte livre, atribuição anterior, SEO e estados da capa.');
