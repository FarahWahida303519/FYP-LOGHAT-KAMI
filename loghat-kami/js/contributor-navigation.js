(() => {
 'use strict';
 const root=document.documentElement,sidebar=document.querySelector('.contributor-sidebar'),toggle=document.querySelector('[data-contributor-toggle]');if(!sidebar||!toggle)return;
 const mobile=matchMedia('(max-width:720px)');
 const isOpen=()=>mobile.matches?root.classList.contains('contributor-nav-open'):!root.classList.contains('contributor-nav-collapsed');
 const sync=()=>{const open=isOpen();sidebar.inert=!open;sidebar.setAttribute('aria-hidden',String(!open));toggle.setAttribute('aria-expanded',String(open));toggle.setAttribute('aria-label',open?toggle.dataset.hideLabel:toggle.dataset.showLabel);document.body.classList.toggle('nav-open',mobile.matches&&open);};
 const setOpen=open=>{if(mobile.matches){root.classList.toggle('contributor-nav-open',open);}else{root.classList.toggle('contributor-nav-collapsed',!open);try{localStorage.setItem('lk-contributor-sidebar',open?'visible':'hidden');}catch{}}sync();if(!open&&sidebar.contains(document.activeElement))toggle.focus();if(open&&mobile.matches)sidebar.querySelector('button,a')?.focus();};
 toggle.addEventListener('click',()=>setOpen(!isOpen()));sidebar.querySelector('.contributor-nav-close')?.addEventListener('click',()=>setOpen(false));document.querySelector('.contributor-nav-backdrop')?.addEventListener('click',()=>setOpen(false));
 document.addEventListener('keydown',event=>{if(event.key==='Escape'&&isOpen()){setOpen(false);return;}if(event.key==='Tab'&&mobile.matches&&isOpen()){const nodes=[...sidebar.querySelectorAll('a[href],button:not([disabled])')].filter(el=>el.getClientRects().length);const first=nodes[0],last=nodes.at(-1);if(event.shiftKey&&document.activeElement===first){event.preventDefault();last.focus();}else if(!event.shiftKey&&document.activeElement===last){event.preventDefault();first.focus();}}});
 mobile.addEventListener('change',()=>{root.classList.remove('contributor-nav-open');sync();});sync();
})();
