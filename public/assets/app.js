// public/assets/app.js
(function(){
  function q(sel){return document.querySelector(sel);} function qa(sel){return document.querySelectorAll(sel);} 
  const uploadModal = new bootstrap.Modal(q('#uploadModal'));
  const campaignModal = new bootstrap.Modal(q('#campaignModal'));
  q('#btn-upload').addEventListener('click', ()=> uploadModal.show());
  q('#btn-new-campaign').addEventListener('click', ()=>{
    // load templates and contacts
    fetch('/api.php?act=templates_list').then(r=>r.json()).then(data=>{
      const sel = q('#template_select'); sel.innerHTML=''; data.forEach(t=>{ sel.innerHTML += `<option value="${t.id}">${t.name} (${t.language})</option>` });
    });
    fetch('/api.php?act=contacts_list').then(r=>r.json()).then(data=>{
      const cs = q('#contacts_select'); cs.innerHTML=''; data.forEach(c=>{ cs.innerHTML += `<option value="${c.id}">${c.name} - ${c.phone}</option>` });
    });
    campaignModal.show();
  });
  q('#uploadForm').addEventListener('submit', function(e){ e.preventDefault(); var fd=new FormData(this); fetch('/upload_contacts.php', {method:'POST', body:fd}).then(r=>r.json()).then(js=>{ alert('Added: '+js.added+' Skipped:'+js.skipped); uploadModal.hide(); loadContacts(); }); });
  q('#campaignForm').addEventListener('submit', function(e){ e.preventDefault(); var fd=new FormData(this); fetch('/api.php?act=enqueue_campaign', {method:'POST', body:fd}).then(r=>r.json()).then(js=>{ if(js.ok) { alert('Campaña encolada'); campaignModal.hide(); } else alert('Error'); }); });

  function loadContacts(){ fetch('/api.php?act=contacts_list').then(r=>r.json()).then(data=>{ const el=q('#contacts-list'); el.innerHTML=''; data.forEach(c=>{ const a=document.createElement('a'); a.href='#'; a.className='list-group-item list-group-item-action'; a.textContent=(c.name?c.name+' - ':'')+c.phone; a.dataset.phone=c.phone; a.addEventListener('click', ()=> loadChat(c.phone)); el.appendChild(a); }); }); }
  function loadChat(phone){ q('#messages').innerHTML='Loading...'; fetch('/api.php?act=messages_for&phone='+encodeURIComponent(phone)).then(r=>r.json()).then(data=>{ const el=q('#messages'); el.innerHTML=''; data.forEach(m=>{ const div=document.createElement('div'); div.className = m.direction==='in' ? 'mb-2 text-start' : 'mb-2 text-end'; div.innerHTML = `<div class="p-2" style="display:inline-block;background:#fff;border-radius:8px;">${escapeHtml(m.body)}</div>`; el.appendChild(div); }); q('#send-btn').onclick = function(){ const text = q('#message-input').value.trim(); if(!text) return; // enqueue using a test template or quick path (this is for demo)
        fetch('/api.php?act=send_now', {method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:'to='+encodeURIComponent(phone)+'&template=test_template'}).then(r=>r.json()).then(js=>{ if(js.ok) alert('Enqueued (demo)'); else alert('Error queuing'); }); } }); }
  function escapeHtml(s){ return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
  loadContacts();
  // simple poll to refresh contacts/messages
  setInterval(loadContacts, 5000);
})();
