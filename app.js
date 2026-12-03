document.querySelectorAll('[data-confirm]').forEach(el=>el.addEventListener('click',e=>{if(!confirm(el.dataset.confirm||'Yakin ingin melanjutkan?'))e.preventDefault()}));
document.querySelectorAll('[data-search]').forEach(input=>input.addEventListener('input',()=>{
  const q=input.value.toLowerCase();
  const items=input.dataset.items?input.dataset.search+' '+input.dataset.items:input.dataset.search+' tbody tr';
  document.querySelectorAll(items).forEach(row=>row.hidden=!row.innerText.toLowerCase().includes(q));
}));

document.querySelectorAll('input[type=file][data-preview]').forEach(inp=>inp.addEventListener('change',()=>{
  const img=document.querySelector(inp.dataset.preview),f=inp.files[0];
  if(!img)return; if(!f){return;} img.src=URL.createObjectURL(f); img.hidden=false;
}));
