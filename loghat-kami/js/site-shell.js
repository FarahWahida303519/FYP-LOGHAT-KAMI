(() => {
    'use strict';
    const header=document.querySelector('.site-header'),menu=document.querySelector('.site-menu-toggle'),theme=document.querySelector('.site-theme');
    const updateHeight=()=>{if(header)document.documentElement.style.setProperty('--site-header-height',`${header.getBoundingClientRect().height}px`);};
    menu?.addEventListener('click',()=>{const open=document.body.classList.toggle('site-nav-open');menu.setAttribute('aria-expanded',String(open));updateHeight();});
    document.addEventListener('keydown',event=>{if(event.key==='Escape'){document.body.classList.remove('site-nav-open');menu?.setAttribute('aria-expanded','false');updateHeight();}});
    if(header){new ResizeObserver(updateHeight).observe(header);updateHeight();}
    const moon='<path d="M20 15A9 9 0 0 1 9 4a9 9 0 1 0 11 11Z"/>',sun='<circle cx="12" cy="12" r="4"/><path d="M12 1v2m0 18v2M1 12h2m18 0h2M4 4l2 2m12 12 2 2M4 20l2-2M18 6l2-2"/>';
    const updateTheme=()=>{if(!theme)return;const dark=document.documentElement.dataset.theme==='dark';theme.innerHTML=`<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${dark?sun:moon}</svg>`;theme.setAttribute('aria-label',dark?theme.dataset.labelLight:theme.dataset.labelDark);theme.setAttribute('aria-pressed',String(dark));};
    theme?.addEventListener('click',()=>{const next=document.documentElement.dataset.theme==='dark'?'light':'dark';document.documentElement.dataset.theme=next;try{localStorage.setItem('lk-theme',JSON.stringify(next));}catch{}updateTheme();});
    updateTheme();
    new MutationObserver(updateTheme).observe(document.documentElement,{attributes:true,attributeFilter:['data-theme']});
    window.addEventListener('storage',event=>{if(event.key==='lk-theme'){try{const next=JSON.parse(event.newValue);if(['light','dark'].includes(next))document.documentElement.dataset.theme=next;}catch{}}});
})();
