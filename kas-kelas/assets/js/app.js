const toggle=document.getElementById('menuToggle');
const sidebar=document.getElementById('sidebar');
if(toggle&&sidebar){toggle.addEventListener('click',()=>sidebar.classList.toggle('open'));}
document.querySelectorAll('.alert').forEach(el=>{setTimeout(()=>{el.classList.add('fade-out')},4500)});
const radios=document.querySelectorAll('input[name="method"]');
const qris=document.getElementById('qrisPanel');
function updateMethod(){if(!qris)return;const selected=document.querySelector('input[name="method"]:checked');qris.classList.toggle('hidden',!selected||selected.value!=='qris');}
radios.forEach(r=>r.addEventListener('change',updateMethod));updateMethod();
document.querySelectorAll('.stat-card,.bill-card,.panel').forEach((el,i)=>{el.style.setProperty('--delay',`${Math.min(i*55,330)}ms`);el.classList.add('animate-in')});
