// Premium JS: small helpers, smooth scroll, and sample interactions
document.addEventListener('DOMContentLoaded', ()=>{
  // smooth internal links
  document.querySelectorAll('a[href^="#"]').forEach(a=>{
    a.addEventListener('click', function(e){
      e.preventDefault();
      const id = this.getAttribute('href').slice(1);
      const el = document.getElementById(id);
      if(el) el.scrollIntoView({behavior:'smooth', block:'start'});
    });
  });

  // help button simple modal
  const helpBtn = document.querySelector('.help-btn');
  if(helpBtn){
    helpBtn.addEventListener('click', ()=>{
      alert('Para suporte, envie um email para projeto.letramento@ifsertao-pe.edu.br');
    });
  }
});