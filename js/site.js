function toggleDrawer(){
  document.getElementById('drawer').classList.contains('open') ? closeDrawer() : openDrawer();
}
function openDrawer(){
  const burger=document.getElementById('burger');
  document.getElementById('drawer').classList.add('open');
  document.getElementById('overlay').classList.add('open');
  burger.classList.add('open');
  burger.setAttribute('aria-expanded','true');
  burger.setAttribute('aria-label','Close menu');
  document.body.style.overflow='hidden';
  document.getElementById('dClose').focus();
}
function closeDrawer(){
  const drawer=document.getElementById('drawer');
  const wasOpen=drawer.classList.contains('open');
  const burger=document.getElementById('burger');
  drawer.classList.remove('open');
  document.getElementById('overlay').classList.remove('open');
  burger.classList.remove('open');
  burger.setAttribute('aria-expanded','false');
  burger.setAttribute('aria-label','Open menu');
  document.body.style.overflow='';
  if(wasOpen)burger.focus();
}
document.getElementById('drawer').addEventListener('keydown',(e)=>{
  if(e.key!=='Tab')return;
  const focusable=Array.from(document.getElementById('drawer').querySelectorAll('a[href], button:not([disabled])')).filter(el=>el.offsetParent!==null);
  if(!focusable.length)return;
  const first=focusable[0],last=focusable[focusable.length-1];
  if(e.shiftKey&&document.activeElement===first){e.preventDefault();last.focus();}
  else if(!e.shiftKey&&document.activeElement===last){e.preventDefault();first.focus();}
});

const LANG_FLAGS={en:'🇬🇧',lo:'🇱🇦',ja:'🇯🇵',ko:'🇰🇷',th:'🇹🇭',vi:'🇻🇳'};
const LANG_CODES={en:'EN',lo:'LO',ja:'JA',ko:'KO',th:'TH',vi:'VI'};
function setLang(code,el){
  if(!LANG_FLAGS[code])return;
  const nf=document.getElementById('navLangFlag'),nc=document.getElementById('navLangCode');
  if(nf)nf.textContent=LANG_FLAGS[code];
  if(nc)nc.textContent=LANG_CODES[code];
  document.querySelectorAll('.lang-option').forEach(o=>o.classList.toggle('active',o.dataset.lang===code));
  document.documentElement.lang=code;
  document.getElementById('langSwitcher')?.classList.remove('open');
  localStorage.setItem('indigoLang',code);
}
function toggleLangMenu(e){
  e.stopPropagation();
  document.getElementById('langSwitcher')?.classList.toggle('open');
}
document.addEventListener('click',(e)=>{
  if(!e.target.closest('#langSwitcher'))document.getElementById('langSwitcher')?.classList.remove('open');
});
const savedLang=localStorage.getItem('indigoLang');
if(savedLang&&LANG_FLAGS[savedLang]&&savedLang!=='en')setLang(savedLang);

function toggleFaq(btn){
  const item=btn.parentElement;
  const isOpen=item.classList.contains('open');
  document.querySelectorAll('.faq-item.open').forEach(i=>i.classList.remove('open'));
  if(!isOpen)item.classList.add('open');
}

const revealObserver=new IntersectionObserver(entries=>{
  entries.forEach(e=>{if(e.isIntersecting){e.target.classList.add('vis');revealObserver.unobserve(e.target)}});
},{threshold:0.08,rootMargin:'0px 0px -40px 0px'});
document.querySelectorAll('.reveal').forEach(el=>revealObserver.observe(el));
