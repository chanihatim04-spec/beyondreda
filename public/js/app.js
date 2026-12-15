document.addEventListener('DOMContentLoaded',()=>{
  const toggle=document.querySelector('[data-menu-toggle]'),nav=document.querySelector('[data-nav]');
  toggle?.addEventListener('click',()=>{const open=nav.classList.toggle('open');toggle.setAttribute('aria-expanded',String(open));});

  document.querySelectorAll('[data-accordion] .faq-item button').forEach(button=>button.addEventListener('click',()=>{const item=button.closest('.faq-item'),open=item.classList.toggle('open');button.setAttribute('aria-expanded',String(open));}));

  document.querySelectorAll('[data-pricing-card]').forEach(card=>{const prices=JSON.parse(card.dataset.prices);card.querySelectorAll('[data-device]').forEach(button=>button.addEventListener('click',()=>{const amount=Number(button.dataset.device);card.querySelectorAll('[data-device]').forEach(b=>b.classList.toggle('active',b===button));card.querySelector('[data-price]').textContent=Number(prices[amount]).toLocaleString('nl-NL',{minimumFractionDigits:2,maximumFractionDigits:2});card.querySelector('[data-selected-device]').textContent=`${amount} ${amount===1?'appareil':'appareils'}`;const order=card.querySelector('[data-order-link]');if(order){const priceText=card.querySelector('[data-price]').textContent,msg=['Bonjour Beyond Reda 👋','Je souhaite commander :','📺 Abonnement : '+order.dataset.plan,'📱 Appareils : '+amount,'💰 Prix : '+priceText+' DH','Merci !'].join('\n');order.href=order.href.split('?')[0]+'?text='+encodeURIComponent(msg);}}));});

  const tick=()=>{const now=new Date(),end=new Date(now);end.setHours(24,0,0,0);let s=Math.max(0,Math.floor((end-now)/1000)),h=Math.floor(s/3600),m=Math.floor((s%3600)/60),sec=s%60,stamp=[h,m,sec].map(v=>String(v).padStart(2,'0'));document.querySelectorAll('[data-countdown="daily"]').forEach(el=>el.textContent=stamp.join(':'));document.querySelectorAll('[data-countdown-boxes]').forEach(el=>{const boxes=el.querySelectorAll('b');boxes.forEach((box,i)=>{const small=box.querySelector('small');box.firstChild.textContent=stamp[i];if(small&&!box.contains(small))box.append(small);});});};tick();setInterval(tick,1000);

  const filters=document.querySelector('[data-install-filters]');filters?.querySelectorAll('button').forEach(button=>button.addEventListener('click',()=>{filters.querySelectorAll('button').forEach(b=>b.classList.toggle('active',b===button));document.querySelectorAll('[data-install-guide]').forEach(guide=>guide.hidden=button.dataset.filter!=='all'&&guide.dataset.installGuide!==button.dataset.filter);document.querySelector('.installation-content')?.scrollIntoView({behavior:'smooth'});}));

  // ---- Meta Pixel events (no-op if the pixel is disabled) ----
  const track=(ev,params)=>{try{if(typeof window.fbq==='function')window.fbq('track',ev,params||{});}catch(e){}};
  const cardOrder=card=>{try{const prices=JSON.parse(card.dataset.prices),active=card.querySelector('[data-device].active'),dev=active?active.dataset.device:Object.keys(prices)[0];return{value:Number(prices[dev])||0,devices:Number(dev)||1};}catch(e){return{value:0,devices:1};}};
  // Pricing page viewed
  if(location.pathname.replace(/\/+$/,'')==='/abonnement')track('ViewContent',{content_name:'Abonnements',content_category:'Abonnement',currency:'MAD'});
  // WhatsApp clicks: order buttons = InitiateCheckout, everything else = Contact
  document.addEventListener('click',e=>{
    const a=e.target.closest('a[href*="wa.me"],a[href*="whatsapp.com"]');if(!a)return;
    const card=a.closest('[data-pricing-card]');
    if(a.hasAttribute('data-order-link')&&card){const o=cardOrder(card);track('InitiateCheckout',{content_name:a.dataset.plan||'Abonnement',content_type:'product',num_items:o.devices,value:o.value,currency:'MAD'});return;}
    let text='';try{text=decodeURIComponent(a.href).toLowerCase();}catch(err){}
    if(text.includes('commander'))track('InitiateCheckout',{content_name:'Abonnement 12 mois',content_type:'product',currency:'MAD'});
    else track('Contact');
  });

  const search=document.querySelector('[data-blog-search]');search?.addEventListener('input',()=>{const q=search.value.trim().toLowerCase();let visible=0;document.querySelectorAll('[data-article]').forEach(article=>{const show=article.dataset.article.includes(q);article.hidden=!show;if(show)visible++;});const empty=document.querySelector('[data-empty-state]');if(empty)empty.style.display=visible?'none':'block';});
});
