/* Plain PHP interface. localStorage is used only for the colour theme; accounts and entries live in SQL. */
(() => {
    'use strict';
    const $ = s => document.querySelector(s), $$ = s => [...document.querySelectorAll(s)];
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    let csrf = $('meta[name="csrf-token"]')?.content, user = null, areas = [];
    const messages = window.loghatMessages || {};
    const t = key => Object.hasOwn(messages, key) ? messages[key] : key;
    let unsaved = false;
    document.addEventListener('input', event => {
        if (event.target.closest('form[method="post"], #review-form')) unsaved = true;
    });
    document.querySelectorAll('.language-switch a').forEach(link => {
        link.hash = location.hash;
        link.addEventListener('click', event => {
            link.hash = location.hash;
            if (link.hasAttribute('aria-current') || (unsaved && !confirm(t('Switch languages and leave your unsaved changes?')))) event.preventDefault();
        });
    });
    const cache = new Map();
    let timer;
    function toast(message) { const el=$('#toast'); if(!el)return; el.textContent=message; el.style.display='block'; clearTimeout(timer); timer=setTimeout(()=>el.style.display='none',6000); }
    $$('form[method="post"] button[type="submit"]').forEach(b=>b.disabled=true);
    document.addEventListener('submit',event=>{
        if(event.target.method==='post'&&!event.target.dataset.connected){event.preventDefault();toast(t('Please wait for your session to finish loading.'));}
    },true);
    async function api(path, {method='GET',body}={}) {
        const headers = {'Accept':'application/json','X-CSRF-TOKEN':csrf};
        if(body && !(body instanceof FormData)) { headers['Content-Type']='application/json'; body=JSON.stringify(body); }
        const response=await fetch('api.php?route='+encodeURIComponent(path.split('?')[0])+(path.includes('?')?'&'+path.split('?')[1]:''),{method,headers,body,credentials:'same-origin'});
        const data=await response.json().catch(()=>({message:t('The server could not complete this request.')}));
        if(!response.ok) {
            if(response.status===401) location.href='account.php#login';
            if(response.status===429) throw new Error(t('Too many attempts. Please try again shortly.'));
            if(response.status===419) throw new Error(t('Your session expired. Reload the page and try again.'));
            throw new Error(data.errors ? Object.values(data.errors).flat().join(' ') : data.message||t('Request failed.'));
        }
        if(data.csrf_token) csrf=data.csrf_token;
        return data;
    }
    const values = form => Object.fromEntries(new FormData(form));
    function bindForm(form,action) {
        if(!form)return;
        form.dataset.connected='true';
        form.querySelectorAll('button[type="submit"]').forEach(b=>b.disabled=false);
        form?.addEventListener('submit',async event=>{
            event.preventDefault(); const buttons=[...form.querySelectorAll('button[type="submit"]')]; buttons.forEach(b=>b.disabled=true);
            try { await action(event); } catch(error) {
                const notice = document.querySelector('#account-message');
                if (notice) { notice.hidden=false; notice.textContent=error.message; notice.setAttribute('role','alert'); notice.focus(); }
                else toast(error.message);
            } finally { buttons.forEach(b=>b.disabled=false); }
        });
    }
    function setTheme(theme) {
        document.documentElement.dataset.theme=theme;
        if($('#theme')) { $('#theme').textContent=theme==='dark'?'☀':'☾'; $('#theme').setAttribute('aria-label',theme==='dark'?t('Switch to light mode'):t('Switch to night mode')); }
        try { localStorage.setItem('lk-theme',JSON.stringify(theme)); } catch {}
    }
    let savedTheme='light'; try {savedTheme=JSON.parse(localStorage.getItem('lk-theme'))||'light';} catch {}
    setTheme(document.body.classList.contains('expert-shell')?'dark':savedTheme);
    if($('#theme')) $('#theme').onclick=()=>setTheme(document.documentElement.dataset.theme==='dark'?'light':'dark');
    const dialog=$('#detail');
    $('.dialog-close')?.addEventListener('click',()=>dialog.close());
    dialog?.addEventListener('click',e=>{if(e.target===dialog)dialog.close();});
    function remember(entries) {entries.forEach(e=>cache.set(String(e.entry_id),e));return entries;}
    const recordings = e => (e.recordings||[]).map(a=>`<label>${a.audio_type==='WORD'?t('Word pronunciation'):t('Example-sentence pronunciation')}<audio controls preload="none" src="${esc(a.url)}"></audio></label>`).join('')||`<p class="muted">${t('No original audio recording is available.')}</p>`;
    function history(e) {
        return (e.reviews||[]).map(r=>{
            let note;try{note=JSON.parse(r.correction_notes);}catch{note={reason:r.correction_notes};}
            return `<details><summary>${esc(t(r.decision))} · ${esc(r.reviewed_at)}</summary><p>${esc(note.reason)}</p>${note.before?`<h3>${t('Text before review')}</h3><p>${t('Word:')} ${esc(note.before.word)}</p><p>${t('Meaning:')} ${esc(note.before.contextual_meaning)}</p><p>${t('Example:')} ${esc(note.before.example_sentence)}</p>`:''}</details>`;
        }).join('');
    }
    function details(e) {
        return `<h2 lang="ms">${esc(e.word)}</h2><span class="badge">${esc(t(e.verification_status))}</span><dl><dt>${t('Meaning')}</dt><dd>${esc(e.contextual_meaning)}</dd><dt>${t('Example')}</dt><dd>${esc(e.example_sentence)}</dd><dt>${t('Loghat area')}</dt><dd>${esc(e.area)}</dd><dt>${t('District')}</dt><dd>${esc(e.district)}</dd><dt>${t('Category')}</dt><dd>${esc(e.word_category||t('Not specified'))}</dd></dl>${recordings(e)}`;
    }
    function screening(e) {
        const s=e.screening;
        return s?`<section class="notice"><div><strong>${t('Preliminary text checks · rules only')}</strong><p>${esc(t(s.spelling_flags))}</p><p>${esc(t(s.completeness_flags))}</p><p style="white-space:pre-line">${esc(s.language_use_flags?.split('\n').map(t).join('\n'))}</p>${s.meaning_suggestion?`<p>${t('Meaning suggestion:')} ${esc(s.meaning_suggestion)}</p>`:''}${s.example_sentence_suggestion?`<p>${t('Example suggestion:')} ${esc(s.example_sentence_suggestion)}</p>`:''}</div></section>`:`<p>${t('Screening information is not yet available. An expert can still review this entry.')}</p>`;
    }
    function card(e) {
        return `<article class="word-card"><div class="word-body"><div class="word-title"><h3 lang="ms">${esc(e.word)}</h3><button type="button" class="audio-button" data-play="${e.entry_id}" aria-label="${t('Listen to')} ${esc(e.word)}">▷</button></div><p class="word-meaning" lang="ms">${esc(e.contextual_meaning)}</p><div class="word-bubble"><span class="bubble-label">${t('IN A SENTENCE')}</span><q lang="ms">${esc(e.example_sentence)}</q></div><div class="word-meta"><span class="district-chip">${esc(e.district)}</span><button type="button" data-detail="${e.entry_id}">${t('View entry →')}</button></div></div></article>`;
    }
    document.addEventListener('click',async event=>{
        const button=event.target.closest('[data-detail],[data-play]');if(!button)return;
        try {
            const id=button.dataset.detail||button.dataset.play;
            const e=await api('/entries/'+id); cache.set(String(id),e);
            if(button.dataset.detail && dialog) { $('#detail-content').innerHTML=details(e)+(e.screening?screening(e):'')+history(e);dialog.showModal(); }
            else { const a=e.recordings?.find(a=>a.audio_type==='WORD'); if(a)await new Audio(a.url).play();else toast(t('No original word recording is available.')); }
        } catch(error) {toast(error.message);}
    });
    function districtOptions(list,selected='') {return `<option value="">${t('Select a district')}</option>`+list.map(d=>`<option value="${d.district_id}" ${String(d.district_id)===String(selected)?'selected':''}>${esc(d.district_name)}</option>`).join('');}
    function fillGeography(form) {
        const area=form.elements.area_id,district=form.elements.district_id;
        area.innerHTML=`<option value="">${t('Select Hulu or Hilir')}</option>`+areas.map(a=>`<option value="${a.area_id}">${esc(a.area_name)}</option>`).join('');
        const update=()=>{const list=areas.find(a=>String(a.area_id)===area.value)?.districts||[];district.innerHTML=districtOptions(list);district.disabled=!list.length;
            if(area.value&&!list.length)toast(t('District assignments for this area are awaiting the approved grouping.'));};
        area.addEventListener('change',update);update();
    }
    async function accounts() {
        const tabs=$$('.account-tab'),panels=$$('.account-panel');
        const tab=name=>{if(name==='settings'&&!user)name='login';$('#account-message').hidden=true;tabs.forEach(t=>t.classList.toggle('active',t.dataset.tab===name));panels.forEach(p=>p.hidden=p.id!=='account-'+name);window.history.replaceState(null,'','#'+name);};
        function fill() { if(!user)return; $('#settings-username').value=user.full_name;$('#settings-email').value=user.email;$('#settings-role').textContent=user.role==='expert'?t('Language expert'):t('Community contributor'); }
        window.addEventListener('hashchange',()=>tab(['login','register','settings'].includes(location.hash.slice(1))?location.hash.slice(1):'login'));
        document.querySelectorAll('.account-helper a[href^="#"]').forEach(link=>link.onclick=event=>{event.preventDefault();tab(link.hash.slice(1));});
        tabs.forEach(t=>t.onclick=()=>tab(t.dataset.tab));fill();tab(user?'settings':location.hash==='#register'?'register':'login');
        bindForm($('#login-form'),async()=>{const result=await api('/login',{method:'POST',body:values($('#login-form'))});user=result.user;location.href=user.role==='expert'?'expert.php':'submissions.php';});
        bindForm($('#register-form'),async()=>{const result=await api('/register',{method:'POST',body:values($('#register-form'))});user=result.user;location.href='submissions.php';});
        bindForm($('#settings-form'),async()=>{user=(await api('/profile',{method:'PUT',body:values($('#settings-form'))})).user;$('#settings-form').elements.current_password.value='';fill();toast(t('Your profile has been saved.'));});
        if($('#logout'))$('#logout').onclick=async()=>{try{await api('/logout',{method:'POST'});location.href='account.php#login';}catch(e){toast(e.message);}};
    }
    function contribution() {
        const form=$('#contribution');fillGeography(form);
        const files={word_audio:null,sentence_audio:null}; let recorder=null,stream=null,recordingField=null,recordTimer;
        const preview=(field,file)=>{unsaved=true;files[field]=file;const audio=$(field==='word_audio'?'#audio-preview':'#sentence-preview');if(audio.src?.startsWith('blob:'))URL.revokeObjectURL(audio.src);audio.src=URL.createObjectURL(file);audio.hidden=false;$('#audio-status').textContent=t('Audio is ready to submit.');};
        Object.keys(files).forEach(field=>form.elements[field].onchange=()=>{files[field]=null;const file=form.elements[field].files[0];if(file)preview(field,file);});
        const record=async field=>{
            if(recorder?.state==='recording'){recorder.stop();return;}
            try {
                if(!navigator.mediaDevices?.getUserMedia||!window.MediaRecorder)throw new Error(t('Microphone recording is unavailable. Upload an audio file instead.'));
                stream=await navigator.mediaDevices.getUserMedia({audio:true});recordingField=field;const chunks=[];recorder=new MediaRecorder(stream);
                recorder.ondataavailable=e=>chunks.push(e.data);
                recorder.onstop=()=>{clearTimeout(recordTimer);stream.getTracks().forEach(t=>t.stop());const type=recorder.mimeType;const ext=type.includes('mp4')?'m4a':type.includes('ogg')?'ogg':'webm';preview(recordingField,new File(chunks,'recording.'+ext,{type}));$('#record').textContent=t('● Record word');$('#record-sentence').textContent=t('● Record example sentence');};
                unsaved=true;recorder.start();$(field==='word_audio'?'#record':'#record-sentence').textContent=t('■ Stop recording');$('#audio-status').textContent=t('Recording… maximum 60 seconds.');recordTimer=setTimeout(()=>{if(recorder.state==='recording')recorder.stop();},60000);
            }catch(error){stream?.getTracks().forEach(t=>t.stop());toast(error.name==='NotAllowedError'?t('Microphone access was denied. Allow microphone access or upload a recording.'):error.message);}
        };
        $('#record').onclick=()=>record('word_audio');$('#record-sentence').onclick=()=>record('sentence_audio');
        window.addEventListener('pagehide',()=>{clearTimeout(recordTimer);stream?.getTracks().forEach(t=>t.stop());});
        // Text-only draft lives in this tab, scoped to the authenticated account. Audio is never put in browser storage.
        const key='lk-draft-'+user.user_id;
        try {const draft=JSON.parse(sessionStorage.getItem(key)||'null');if(draft){for(const [k,v] of Object.entries(draft))if(form.elements[k]&&k!=='district_id')form.elements[k].value=v;form.elements.area_id.dispatchEvent(new Event('change'));form.elements.district_id.value=draft.district_id||'';}}catch{}
        $('#save-draft').onclick=()=>{try{const d=values(form);delete d.word_audio;delete d.sentence_audio;sessionStorage.setItem(key,JSON.stringify(d));toast(t('Text draft saved in this tab. Audio must be attached again after a reload.'));}catch{toast(t('Draft storage is unavailable.'));}};
        bindForm(form,async()=>{
            if(recorder?.state==='recording')throw new Error(t('Stop recording before submitting.'));
            const body=new FormData(form);for(const field of Object.keys(files)){body.delete(field);if(files[field])body.set(field,files[field]);}
            $('#audio-status').textContent=t('Uploading and checking your contribution…');
            const result=await api('/entries',{method:'POST',body});sessionStorage.removeItem(key);location.href='screening.php?entry='+result.entry_id;
        });
    }
    async function corpus() {
        const search=$('#corpus-search'),filter=$('#district-filter'),sort=$('#sort'); let page=1,table=false,sequence=0,debounce;
        filter.innerHTML=`<option value="">${t('All districts')}</option>`+areas.flatMap(a=>a.districts).map(d=>`<option value="${d.district_id}">${esc(d.district_name)}</option>`).join('');
        search.value=new URLSearchParams(location.search).get('q')||'';
        async function render() {
            const current=++sequence;
            try {
                const p=await api('/corpus?'+new URLSearchParams({q:search.value,district_id:filter.value,sort:sort.value,page}));if(current!==sequence)return;remember(p.data);
                $('#result-count').textContent=document.documentElement.lang==='ms' ? `${p.total} perkataan ditemui · Halaman ${p.current_page} daripada ${p.last_page}` : `${p.total} ${p.total===1?'word':'words'} found · Page ${p.current_page} of ${p.last_page}`;
                $('#corpus-results').innerHTML=!p.data.length?`<div class="empty">${t('No verified words found.')}</div>`:table?`<div class="table-wrap"><table><thead><tr><th>${t('Word')}</th><th>${t('Meaning')}</th><th>${t('District')}</th><th>${t('Details')}</th></tr></thead><tbody>${p.data.map(e=>`<tr><td>${esc(e.word)}</td><td>${esc(e.contextual_meaning)}</td><td>${esc(e.district)}</td><td><button type="button" class="outline" data-detail="${e.entry_id}">${t('View')}</button></td></tr>`).join('')}</tbody></table></div>`:p.data.map(card).join('');
                $('#pagination').innerHTML=`<button type="button" data-page="${page-1}" ${page<=1?'disabled':''}>${t('Previous')}</button><button type="button" data-page="${page+1}" ${page>=p.last_page?'disabled':''}>${t('Next')}</button>`;
            }catch(e){toast(e.message);}
        }
        search.oninput=()=>{clearTimeout(debounce);page=1;debounce=setTimeout(render,250);};filter.onchange=sort.onchange=()=>{page=1;render();};
        $('#corpus-form').onsubmit=e=>{e.preventDefault();page=1;render();};$('#view-toggle').type='button';$('#view-toggle').onclick=()=>{table=!table;$('#view-toggle').textContent=table?t('Card view'):t('Table view');render();};
        $('#pagination').onclick=e=>{const b=e.target.closest('[data-page]');if(b&&!b.disabled){page=Number(b.dataset.page);render();}};
        await render();
    }
    async function reviews() {
        let entries=remember(await api('/expert/entries')),selected=null;
        const filter=$('#review-filter');
        function render() {
            const list=entries.filter(e=>e.verification_status===filter.value);if(!list.some(e=>e.entry_id===selected))selected=list[0]?.entry_id;
            if($('#sidebar-pending'))$('#sidebar-pending').textContent=entries.filter(e=>e.verification_status==='pending').length;
            $('#review-stats').innerHTML=['pending','approved','rejected'].map(status=>`<div class="stat"><strong>${entries.filter(e=>e.verification_status===status).length}</strong><small>${t(status)}</small></div>`).join('');
            $('#review-list').innerHTML=list.map(e=>`<button type="button" class="review-item ${selected===e.entry_id?'selected':''}" data-select="${e.entry_id}"><strong>${esc(e.word)}</strong><small>${esc(e.district)}</small></button>`).join('')||`<p>${t('No entries in this category.')}</p>`;
            const e=list.find(e=>e.entry_id===selected);$('#review-detail').innerHTML=e?details(e)+screening(e)+`<form id="review-form"><label>${t('Word')}<input name="word" required maxlength="80" value="${esc(e.word)}"></label><label>${t('Contextual meaning')}<textarea name="contextual_meaning" required maxlength="1000">${esc(e.contextual_meaning)}</textarea></label><label>${t('Example sentence')}<textarea name="example_sentence" required maxlength="1000">${esc(e.example_sentence)}</textarea></label><label>${t('Word category')}<input name="word_category" maxlength="255" value="${esc(e.word_category)}"></label><label>${t('Reason for decision')}<textarea name="reason" required maxlength="1500"></textarea></label><div class="review-actions"><button class="button gold" type="submit" value="approved">${t('Approve')}</button><button class="outline danger" type="submit" value="rejected">${t('Reject')}</button></div></form><h3>${t('Review history')}</h3>${history(e)||`<p>${t('No previous decisions.')}</p>`}`:`<p>${t('Select a contribution to review.')}</p>`;
            bindForm($('#review-form'),async event=>{const body=values(event.target);body.decision=event.submitter.value;body.expected_review_id=Math.max(0,...(e.reviews||[]).map(r=>r.verification_id));await api('/expert/entries/'+e.entry_id+'/review',{method:'POST',body});entries=remember(await api('/expert/entries'));render();toast(t('Decision recorded.'));});
        }
        filter.onchange=render;$('#review-list').onclick=e=>{const b=e.target.closest('[data-select]');if(b){selected=Number(b.dataset.select);render();}};render();
    }
    async function home() {
        const p=await api('/corpus');remember(p.data);let offset=0;
        $('#home-stats').innerHTML=[[t('Corpus entries'),p.total],[t('Districts configured'),areas.flatMap(a=>a.districts).length],[t('Loghat areas'),areas.length],[t('Publication'),t('Expert approved')]].map(([label,n])=>`<div class="stat"><div><strong>${esc(n)}</strong><span class="stat-title">${label}</span></div></div>`).join('');
        const render=()=>{$('#featured').innerHTML=p.data.length?Array.from({length:Math.min(4,p.data.length)},(_,i)=>card(p.data[(i+offset)%p.data.length])).join(''):`<div class="empty">${t('The corpus will grow as experts approve contributions.')}</div>`;};
        $('#featured-previous').disabled=$('#featured-next').disabled=p.data.length<=4;
        $('#featured-previous').onclick=()=>{offset=(offset-1+p.data.length)%p.data.length;render();};$('#featured-next').onclick=()=>{offset=(offset+1)%p.data.length;render();};render();
    }
    async function dashboard() {
        const entries=await api('/expert/entries'),approved=entries.filter(e=>e.verification_status==='approved'),pending=entries.filter(e=>e.verification_status==='pending');
        $('#dashboard-expert-name').textContent=user.full_name;$('#metric-pending').textContent=pending.length;$('#metric-approved').textContent=approved.length;
        $('#metric-districts').textContent=new Set(entries.map(e=>e.district_id)).size;$('#metric-reviews').textContent=entries.reduce((n,e)=>n+e.reviews.length,0);
        $('#sidebar-pending').textContent=pending.length;$('#queue-count').textContent=pending.length+' '+t('pending');
        const percent=entries.length?Math.round(100*approved.length/entries.length):0;$('#metric-health').textContent=percent+'%';$('.health-bar span').style.width=percent+'%';
        $('#expert-words').innerHTML=approved.slice(-4).map(e=>`<article><div><strong>${esc(e.word)}</strong><small>${esc(e.district)}</small></div></article>`).join('')||`<p>${t('No approved entries yet.')}</p>`;
        $('#expert-queue').innerHTML=pending.slice(0,3).map(e=>`<div class="queue-item"><strong>${esc(e.word)}</strong><a href="expert-review.php">${t('Review →')}</a></div>`).join('')||`<p>${t('No pending entries.')}</p>`;
    }
    async function init() {
        const me=await api('/me');user=me.user;if($('#contribution')||$('#corpus-results')||$('#home-stats'))areas=await api('/geography');
        if($('#profile')) {$('#profile').textContent=user?user.full_name:t('Community login');$('#profile').onclick=()=>location.href='account.php'+(user?'#settings':'#login');}
        if($('#expert-name'))$('#expert-name').textContent=user?.full_name||t('Expert');
        if($('#account-login'))await accounts();
        else if($('#account-page'))bindForm($('#login-form'),async()=>{const result=await api('/login',{method:'POST',body:values($('#login-form'))});if(result.user.role!=='expert'){await api('/logout',{method:'POST'});throw new Error(t('Use an assigned expert account.'));}location.href='expert.php';});
        if($('#contribution'))contribution();
        if($('#corpus-results'))await corpus();
        if($('#home-stats'))await home();
        if($('#screening-content')) {const id=new URLSearchParams(location.search).get('entry');$('#screening-content').innerHTML=id?(()=>`<p>${t('Loading…')}</p>`)():`<p>${t('Select an entry from')} <a href="submissions.php">${t('My submissions')}</a>.</p>`;if(id){const e=await api('/entries/'+encodeURIComponent(id));$('#screening-content').innerHTML=`<section class="panel">`+details(e)+`</section><section class="panel">`+screening(e)+`<a class="button gold" href="submissions.php">${t('Track my submission →')}</a></section>`;}}
        if($('#submission-list')){const entries=remember(await api('/submissions'));$('#submission-list').innerHTML=entries.map(e=>`<section class="panel" style="margin-bottom:20px">${details(e)}${screening(e)}${history(e)}<a href="screening.php?entry=${e.entry_id}">${t('View screening')}</a></section>`).join('')||`<p>${t('No submissions yet.')} <a href="contribute.php">${t('Contribute a word →')}</a></p>`;}
        if($('#review-list'))await reviews();
        if($('#expert-dashboard'))await dashboard();
    }
    init().catch(e=>toast(e.message));
})();
