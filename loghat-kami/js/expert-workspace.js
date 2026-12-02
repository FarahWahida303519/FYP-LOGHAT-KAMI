(() => {
    'use strict';
    const menu = document.querySelector('.menu-toggle:not([data-contributor-toggle])');
    menu?.addEventListener('click', () => { const open=document.body.classList.toggle('nav-open'); menu.setAttribute('aria-expanded',String(open)); });
    document.querySelectorAll('[data-open-dialog]').forEach(button=>button.addEventListener('click',()=>document.getElementById(button.dataset.openDialog)?.showModal()));
    document.querySelectorAll('[data-close-dialog]').forEach(button=>button.addEventListener('click',()=>button.closest('dialog').close()));
    document.querySelectorAll('dialog').forEach(dialog=>{if(dialog.hasAttribute('data-auto-open'))dialog.showModal();dialog.addEventListener('click',event=>{if(event.target===dialog){const r=dialog.getBoundingClientRect();if(event.clientX<r.left||event.clientX>r.right||event.clientY<r.top||event.clientY>r.bottom)dialog.close();}});});
    document.querySelectorAll('[data-confirm]').forEach(form=>form.addEventListener('submit',event=>{if(!confirm(form.dataset.confirm))event.preventDefault();}));
    document.querySelector('[data-print]')?.addEventListener('click',()=>window.print());
    document.querySelectorAll('[data-counter]').forEach(input=>{const counter=input.parentElement.querySelector('.character-counter');const update=()=>{counter.textContent=`${input.value.length} / ${input.maxLength}`;};input.addEventListener('input',update);update();});
    document.querySelectorAll('input[type=password]').forEach((input,index)=>{
        input.id ||= 'expert-password-'+index;
        const wrap=document.createElement('span');wrap.className='password-wrap';input.before(wrap);wrap.append(input);
        const button=document.createElement('button');button.type='button';button.className='password-reveal';button.textContent='Show';button.setAttribute('aria-controls',input.id);button.setAttribute('aria-label','Show password');button.setAttribute('aria-pressed','false');
        button.onclick=()=>{const visible=input.type==='password';input.type=visible?'text':'password';button.textContent=visible?'Hide':'Show';button.setAttribute('aria-label',visible?'Hide password':'Show password');button.setAttribute('aria-pressed',String(visible));};wrap.append(button);
    });
    let dirty=false;
    document.querySelectorAll('[data-unsaved]').forEach(form=>{form.addEventListener('input',()=>dirty=true);form.addEventListener('change',()=>dirty=true);});
    document.querySelectorAll('form').forEach(form=>form.addEventListener('submit',event=>{if(!event.defaultPrevented)dirty=false;}));
    window.addEventListener('beforeunload',event=>{if(dirty){event.preventDefault();event.returnValue='';}});
})();
