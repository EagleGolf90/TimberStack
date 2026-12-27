{
document.getElementById('yr').textContent=new Date().getFullYear();

const f=document.getElementById('f'),er=document.getElementById('er'),done=document.getElementById('done'),ml=document.getElementById('mlink');
let text='';
f.addEventListener('submit',e=>{
 e.preventDefault();
 const v=id=>document.getElementById(id).value.trim();
 if(!v('nm')||!v('msg')){er.textContent='Please add your name and a few words about your project.';return}
 if(!/^\S+@\S+\.\S+$/.test(v('em'))){er.textContent='Please enter a valid email address so we can reply.';return}
 er.textContent='';
 text=`Name: ${v('nm')}\nEmail: ${v('em')}\nCompany: ${v('co')||'-'}\nInterested in: ${v('sv')}\n\n${v('msg')}`;
 ml.href='mailto:info@fulltimberstack.dev?subject='+encodeURIComponent('Project inquiry: '+v('sv'))+'&body='+encodeURIComponent(text);
 done.classList.add('on');
});
document.getElementById('cp').addEventListener('click',async e=>{
 try{await navigator.clipboard.writeText('To: info@fulltimberstack.dev\n\n'+text);e.target.textContent='Copied'}catch(x){e.target.textContent='Copy not available here'}
});
}
