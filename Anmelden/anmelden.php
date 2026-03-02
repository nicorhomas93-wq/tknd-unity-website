
<?php /* TKND – Anmeldung & Registrierung */ ?>
<!doctype html><html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Anmelden / Registrieren – TKND</title>
<link rel="stylesheet" href="../assets/site.css">
</head><body>
<div class="wrap">
  <h1>Anmelden</h1>
  <div class="card">
    <h2>Login</h2>
    <label>E‑Mail</label><input id="login_email" type="email" required>
    <label>Passwort</label><input id="login_pw" type="password" required>
    <div style="margin:10px 0">
      <button class="btn" onclick="doLogin()">Anmelden</button>
      <a class="btn" href="#passwort">Passwort vergessen</a>
    </div>
    <div id="login_msg" class="muted"></div>
  </div>

  <div class="card" id="reg_selector">
    <h2>Neu hier?</h2>
    <div class="grid">
      <div>
        <h3>Kunde werden</h3>
        <p class="muted">Projektanfragen & Status</p>
        <a class="btn orange" href="#kunde" onclick="selectRole('CUSTOMER')">Kunde werden</a>
      </div>
      <div>
        <h3>Techniker werden</h3>
        <p class="muted">CV hochladen & Zeiten erfassen</p>
        <a class="btn teal" href="#techniker" onclick="selectRole('TECHNICIAN')">Techniker werden</a>
      </div>
    </div>
  </div>

  <div class="card" id="reg_form" style="display:none">
    <h2>Registrieren</h2>
    <div class="grid">
      <div><label>Vor‑ & Nachname</label><input id="r_name" required></div>
      <div><label>E‑Mail</label><input id="r_email" type="email" required></div>
      <div><label>Passwort</label><input id="r_pw" type="password" required></div>
      <div><label>Rolle</label><input id="r_role" disabled></div>
    </div>
    <label><input id="r_ds" type="checkbox" required> Ich akzeptiere die <a href="../assets/datenschutz.html" target="_blank">Datenschutzhinweise</a>.</label>
    <div style="margin:10px 0"><button class="btn" onclick="doRegister()">Konto erstellen</button></div>
    <div id="reg_msg" class="muted"></div>
  </div>
</div>
<script>
const API = (localStorage.getItem('api')||'https://api.tknd-unity-gbr.com');
function selectRole(role){ document.getElementById('reg_form').style.display='block'; document.getElementById('r_role').value=role; document.getElementById('reg_msg').textContent=''; }
async function doRegister(){
  const name=r_name.value.trim(), email=r_email.value.trim(), password=r_pw.value, role=r_role.value, privacy=r_ds.checked;
  if(!privacy){ reg_msg.textContent='Bitte Datenschutzhinweise akzeptieren.'; reg_msg.className='error'; return; }
  const res = await fetch(API+'/auth/register',{method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({name,email,password,role,privacyConsent:true})});
  const data = await res.json();
  if(!res.ok){ reg_msg.textContent=data.error||'Registrierung fehlgeschlagen'; reg_msg.className='error'; return; }
  reg_msg.textContent='Registriert. Bitte 2FA abschließen und anmelden.'; reg_msg.className='ok';
}
async function doLogin(){
  const email=login_email.value.trim(); const password=login_pw.value;
  const step1 = await fetch(API+'/auth/login',{method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({email,password})});
  const d1 = await step1.json();
  if(!step1.ok){ login_msg.textContent=d1.error||'Login fehlgeschlagen'; login_msg.className='error'; return; }
  const code = prompt('2FA‑Code (TOTP)'); if(!code) return;
  const step2 = await fetch(API+'/auth/totp',{method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({email,code})});
  const d2 = await step2.json();
  if(!step2.ok){ login_msg.textContent=d2.error||'2FA fehlgeschlagen'; login_msg.className='error'; return; }
  const payload = JSON.parse(atob(d2.token.split('.')[1]));
  if(payload.role && payload.role.startsWith('ADMIN')) location.href='../admin/index.html#/dashboard';
  else if(payload.role==='CUSTOMER') location.href='../admin/index.html#/customer-home';
  else if(payload.role==='TECHNICIAN') location.href='../admin/index.html#/technician-home';
  else location.href='../admin/index.html#/dashboard';
}
// Deep links
if(location.hash==='#kunde') selectRole('CUSTOMER');
if(location.hash==='#techniker') selectRole('TECHNICIAN');
</script>
</body></html>
