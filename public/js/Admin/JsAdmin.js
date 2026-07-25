  lucide.createIcons();

  function toggleSidebar(forceClose){
    const sb = document.getElementById('sidebar');
    const ov = document.getElementById('overlay');
    if(forceClose){ sb.classList.remove('open'); ov.classList.add('hidden'); return; }
    sb.classList.toggle('open');
    ov.classList.toggle('hidden');
  }
  function openModal(id){ document.getElementById(id).classList.add('open'); }
  function closeModal(id){ document.getElementById(id).classList.remove('open'); }
