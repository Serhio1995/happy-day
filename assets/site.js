document.addEventListener('DOMContentLoaded',()=>{
  const toggle=document.querySelector('.mobile-toggle');
  const nav=document.querySelector('.site-nav');
  const mobile=()=>window.matchMedia('(max-width: 900px)').matches;

  if(toggle&&nav){
    const label=toggle.querySelector('.screen-reader-text');
    const setMenu=open=>{
      nav.classList.toggle('open',open);
      document.body.classList.toggle('hd-menu-open',open);
      toggle.setAttribute('aria-expanded',open?'true':'false');
      toggle.setAttribute('aria-label',open?'Close menu':'Open menu');
      if(label) label.textContent=open?'Close menu':'Open menu';
      if(open) setTimeout(()=>nav.querySelector('.menu>li>a')?.focus(),220);
    };

    toggle.addEventListener('click',()=>setMenu(!nav.classList.contains('open')));
    document.addEventListener('keydown',event=>{if(event.key==='Escape'&&nav.classList.contains('open')){setMenu(false);toggle.focus();}});
    window.addEventListener('resize',()=>{if(!mobile()&&nav.classList.contains('open'))setMenu(false);});

    nav.querySelectorAll('.menu-item-has-children').forEach(parentItem=>{
      const parentLink=parentItem.querySelector(':scope > a');
      if(!parentLink) return;
      parentLink.setAttribute('aria-expanded','false');
      parentLink.addEventListener('click',event=>{
        if(!mobile()) return;
        event.preventDefault();
        const expanded=parentItem.classList.toggle('services-open');
        parentLink.setAttribute('aria-expanded',expanded?'true':'false');
      });
    });

    nav.querySelectorAll('a').forEach(link=>link.addEventListener('click',()=>{
      if(mobile()&&!link.parentElement.classList.contains('menu-item-has-children'))setMenu(false);
    }));
  }

  // The service ribbon needs a second identical group for the seamless loop;
  // clone it at runtime so the markup carries each service link only once.
  const marqueeTrack=document.querySelector('.service-marquee-track');
  if(marqueeTrack&&marqueeTrack.children.length===1){
    const clone=marqueeTrack.firstElementChild.cloneNode(true);
    clone.setAttribute('aria-hidden','true');
    clone.querySelectorAll('a').forEach(link=>link.setAttribute('tabindex','-1'));
    marqueeTrack.appendChild(clone);
  }

  // Turnstile's challenge payload is ~1.7 MB, so the theme dequeues CF7's copy
  // and loads it only once a visitor nears or starts filling in a quote form.
  const turnstileForms=[...document.querySelectorAll('.cf-turnstile')].map(widget=>widget.closest('form')).filter(Boolean);
  if(turnstileForms.length){
    let turnstileRequested=false;
    const loadTurnstile=()=>{
      if(turnstileRequested) return;
      turnstileRequested=true;
      const script=document.createElement('script');
      script.src='https://challenges.cloudflare.com/turnstile/v0/api.js';
      script.async=true;
      document.head.appendChild(script);
    };
    turnstileForms.forEach(form=>['focusin','pointerdown'].forEach(type=>form.addEventListener(type,loadTurnstile,{once:true,passive:true})));
    if('IntersectionObserver' in window){
      const observer=new IntersectionObserver(entries=>{
        if(!entries.some(entry=>entry.isIntersecting)) return;
        observer.disconnect();
        loadTurnstile();
      },{rootMargin:'400px 0px'});
      turnstileForms.forEach(form=>observer.observe(form));
    }else{
      loadTurnstile();
    }
    // The server checks the fields before it spends the Turnstile token, so after
    // a field error the token is still good and the visitor can resend at once.
    document.addEventListener('wpcf7submit',event=>{
      if(event.detail?.status!=='validation_failed') window.turnstile?.reset();
    });
  }

  // Background videos sit below the fold; fetch and start them only when they come near the viewport.
  const lazyVideos=document.querySelectorAll('video[data-hd-lazy-video]');
  if(lazyVideos.length){
    const startVideo=video=>{
      video.querySelectorAll('source[data-src]').forEach(source=>{source.src=source.dataset.src;source.removeAttribute('data-src');});
      video.load();
      video.play()?.catch(()=>{});
    };
    if('IntersectionObserver' in window){
      const videoObserver=new IntersectionObserver(entries=>entries.forEach(entry=>{
        if(!entry.isIntersecting) return;
        videoObserver.unobserve(entry.target);
        startVideo(entry.target);
      }),{rootMargin:'300px 0px'});
      lazyVideos.forEach(video=>videoObserver.observe(video));
    }else{
      lazyVideos.forEach(startVideo);
    }
  }

  // Service pages share one CF7 form; keep the service's event type selected.
  const setQuoteEventTypes=()=>{
    document.querySelectorAll('.hd-cf7-shell[data-event-type]').forEach(shell=>{
      const requested=(shell.dataset.eventType||'').trim();
      const select=shell.querySelector('select[name="event-type"]');
      if(!requested||!select) return;
      const option=[...select.options].find(item=>item.value.toLowerCase()===requested.toLowerCase());
      if(option) select.value=option.value;
    });
  };
  setQuoteEventTypes();
  document.addEventListener('wpcf7reset',setQuoteEventTypes);

  // Article tables: keep the column names under the site header, but only when the
  // table is taller than the visible screen. Tables wider than the column are
  // skipped: they scroll sideways, and sticky cannot work inside that (style.css).
  const articleTables=document.querySelectorAll('.single-blog-content .wp-block-table');
  if(articleTables.length){
    const siteHeader=document.querySelector('.site-header');
    let checkedWidth=0;
    const markLongTables=()=>{
      checkedWidth=window.innerWidth;
      const headerHeight=siteHeader?Math.floor(siteHeader.getBoundingClientRect().bottom):0;
      document.documentElement.style.setProperty('--hd-header-height',headerHeight+'px');
      articleTables.forEach(figure=>{
        const table=figure.querySelector('table');
        if(!table) return;
        const fitsWidth=table.offsetWidth<=figure.clientWidth+1;
        const tallerThanScreen=table.offsetHeight>window.innerHeight-headerHeight;
        figure.classList.toggle('hd-table-long',fitsWidth&&tallerThanScreen);
      });
    };
    markLongTables();
    window.addEventListener('load',markLongTables);
    // Phones fire resize when the address bar hides; only a new width matters.
    window.addEventListener('resize',()=>{if(window.innerWidth!==checkedWidth) markLongTables();});
  }

  // Lazy images, reviews and the Instagram feed load while the page scrolls to an
  // anchor and push the target down, so "Request a Quote" links stopped short of
  // the form. Re-align once scrolling settles, until the visitor takes over.
  const settleOnTarget=hash=>{
    let target=null;
    try{target=hash.length>1?document.getElementById(decodeURIComponent(hash.slice(1))):null;}catch(error){}
    if(!target) return;
    const userEvents=['wheel','touchstart','keydown','pointerdown'];
    const deadline=Date.now()+8000;
    let lastY=-1;
    const stop=()=>{
      clearInterval(timer);
      userEvents.forEach(type=>window.removeEventListener(type,stop));
    };
    const timer=setInterval(()=>{
      if(Date.now()>deadline){stop();return;}
      const y=Math.round(window.scrollY);
      const offset=target.getBoundingClientRect().top-(parseFloat(getComputedStyle(target).scrollMarginTop)||0);
      if(y===lastY&&Math.abs(offset)>8) target.scrollIntoView({behavior:'instant',block:'start'});
      lastY=Math.round(window.scrollY);
    },200);
    userEvents.forEach(type=>window.addEventListener(type,stop,{passive:true}));
  };
  if(location.hash) settleOnTarget(location.hash);
  document.addEventListener('click',event=>{
    const link=event.target.closest('a[href*="#"]');
    if(link&&link.hash&&link.pathname===location.pathname&&link.host===location.host) settleOnTarget(link.hash);
  });

  // Quote form sending: wait for the spam check, block double sends, and show
  // a clear result instead of CF7's small line under the button.
  const CHECK_TIMEOUT=25000;
  const SEND_TIMEOUT=60000;
  document.querySelectorAll('.hd-cf7-shell').forEach(shell=>{
    const form=shell.querySelector('form.wpcf7-form');
    const button=form?.querySelector('.hd-cf7-submit');
    const help=shell.querySelector('.hd-quote-help');
    const thanks=shell.querySelector('.hd-quote-thanks');
    if(!form||!button||!help||!thanks) return;
    const buttonHtml=button.innerHTML;
    const calm=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let state='idle';
    let timer=0;

    const bringIntoView=element=>{
      element.focus({preventScroll:true});
      element.scrollIntoView({behavior:calm?'auto':'smooth',block:'center'});
    };
    const setState=(next,label)=>{
      clearInterval(timer);
      clearTimeout(timer);
      state=next;
      button.disabled=next!=='idle';
      if(label) button.textContent=label; else button.innerHTML=buttonHtml;
    };
    const showHelp=()=>{
      setState('idle');
      form.classList.add('hd-has-help');
      help.hidden=false;
      bringIntoView(help);
    };
    const tokenReady=()=>!form.querySelector('.cf-turnstile')||!!form.querySelector('[name="_wpcf7_turnstile_response"]')?.value;
    const requiredFilled=()=>[...form.querySelectorAll('[aria-required="true"]')].every(field=>field.value.trim()!=='');

    // Capture on the wrapper so this runs before CF7's own submit handler.
    shell.addEventListener('submit',event=>{
      if(!form.wpcf7) return;
      if(state!=='idle'){
        event.preventDefault();
        event.stopImmediatePropagation();
        return;
      }
      help.hidden=true;
      form.classList.remove('hd-has-help');
      // Empty required fields go straight to CF7, which marks them.
      if(tokenReady()||!requiredFilled()){
        setState('sending','Sending…');
        timer=setTimeout(showHelp,SEND_TIMEOUT);
        return;
      }
      event.preventDefault();
      event.stopImmediatePropagation();
      setState('checking','Checking…');
      const started=Date.now();
      timer=setInterval(()=>{
        if(tokenReady()){
          setState('idle');
          form.requestSubmit();
        }else if(Date.now()-started>CHECK_TIMEOUT){
          showHelp();
        }
      },250);
    },true);

    form.addEventListener('wpcf7submit',event=>{
      const status=event.detail?.status;
      setState('idle');
      if(status==='mail_sent'){
        form.hidden=true;
        help.hidden=true;
        form.classList.remove('hd-has-help');
        thanks.hidden=false;
        bringIntoView(thanks);
      }else if(status==='validation_failed'){
        // CF7 marks the fields right after this event.
        setTimeout(()=>{
          const field=form.querySelector('.wpcf7-not-valid');
          if(field) bringIntoView(field);
        },50);
      }else{
        showHelp();
      }
    });

    thanks.querySelector('.hd-quote-again').addEventListener('click',()=>{
      thanks.hidden=true;
      form.hidden=false;
      const first=form.querySelector('[name="your-name"]');
      if(first) bringIntoView(first);
    });
  });
});
