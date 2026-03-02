<?php
$currentPage = 'anmelden';
$pageTitle = 'Anmelden';
$metaDescription = 'Anmelden oder Konto erstellen – Zugriff auf Projektstatus, Dokumente und Termine. Kunde oder Techniker werden.';
require __DIR__ . '/inc/header.php';
$apiUrl = isset($tknd_api_url) ? $tknd_api_url : 'https://api.tknd-unity-gbr.com';
?>
<section class="hero">
  <div class="container">
    <h1>Anmelden</h1>
    <p>Zugriff auf Projektstatus, Dokumente und Termine.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="grid">
      <div class="card" style="max-width: 420px;">
        <h2>Login</h2>
        <div class="grid">
          <div class="field">
            <label for="login_email">E‑Mail oder Benutzername</label>
            <input id="login_email" type="email" placeholder="name@example.com" autocomplete="email">
          </div>
          <div class="field">
            <label for="login_pw">Passwort</label>
            <input id="login_pw" type="password" placeholder="••••••••" autocomplete="current-password">
          </div>
        </div>
        <div class="cta" style="margin-top: 1rem;">
          <button type="button" class="btn primary" id="btn-login">Anmelden</button>
          <a class="btn ghost" href="<?= htmlspecialchars($tknd_base ?? '', ENT_QUOTES, 'UTF-8') ?>anmelden.php#passwort">Passwort vergessen</a>
        </div>
        <div id="login_msg" class="notice" role="status" style="margin-top: 1rem; display: none;"></div>
      </div>
    </div>

    <hr style="margin: 2rem 0; border: 0; border-top: 1px solid #1b222c;">

    <h2>Registrieren</h2>
    <p class="muted">Neu hier? Wählen Sie Ihre Rolle und legen Sie ein Konto an.</p>
    <div class="cards" id="reg_selector" style="margin-bottom: 1.5rem;">
      <article class="card" style="cursor: pointer;" onclick="selectRole('CUSTOMER')" role="button" tabindex="0">
        <h3>Kunde werden</h3>
        <p>Projektanfragen, Status und Dokumente.</p>
        <span class="btn ghost">Kunde werden</span>
      </article>
      <article class="card" style="cursor: pointer;" onclick="selectRole('TECHNICIAN')" role="button" tabindex="0">
        <h3>Techniker werden</h3>
        <p>CV hochladen, Zeiten erfassen, Einsätze.</p>
        <span class="btn ghost">Techniker werden</span>
      </article>
    </div>

    <div id="reg_form" style="display: none; max-width: 420px;">
      <div class="grid">
        <div class="field">
          <label for="r_name">Name</label>
          <input id="r_name" type="text" placeholder="Ihr Name" autocomplete="name">
        </div>
        <div class="field">
          <label for="r_email">E‑Mail</label>
          <input id="r_email" type="email" placeholder="name@example.com" autocomplete="email">
        </div>
        <div class="field">
          <label for="r_pw">Passwort</label>
          <input id="r_pw" type="password" placeholder="mind. 8 Zeichen" autocomplete="new-password">
        </div>
        <div class="field">
          <label for="r_role">Rolle</label>
          <input id="r_role" type="text" disabled>
        </div>
      </div>
      <label style="display: flex; align-items: center; gap: 0.5rem; margin: 1rem 0;">
        <input id="r_ds" type="checkbox" required>
        Ich akzeptiere die <a href="<?= htmlspecialchars($tknd_base ?? '', ENT_QUOTES, 'UTF-8') ?>datenschutz.php" target="_blank" rel="noopener">Datenschutzhinweise</a>.
      </label>
      <button type="button" class="btn primary" id="btn-register">Konto erstellen</button>
      <div id="reg_msg" class="notice" role="status" style="margin-top: 1rem; display: none;"></div>
    </div>

    <div id="reset_request" style="display: none; max-width: 420px; margin-top: 2rem;">
      <h2>Passwort vergessen</h2>
      <div class="field">
        <label for="reset_email">E‑Mail</label>
        <input id="reset_email" type="email" placeholder="dein@email.de" autocomplete="email">
      </div>
      <button type="button" class="btn primary" id="btn-reset-request" style="margin-top: 0.5rem;">Reset‑Link senden</button>
      <div id="reset_req_msg" class="notice" role="status" style="margin-top: 1rem; display: none;"></div>
    </div>
  </div>
</section>
<script>
(function() {
  const API = <?= json_encode(rtrim($apiUrl, '/'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
  const base = <?= json_encode($tknd_base ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

  function showMsg(el, text, type) {
    el.textContent = text;
    el.style.display = 'block';
    el.className = 'notice ' + (type === 'error' ? 'error' : 'ok');
    if (type === 'error') el.style.borderColor = '#ff5a5a';
  }
  function parseJwt(token) {
    try {
      const b = token.split('.')[1];
      const s = b.replace(/-/g, '+').replace(/_/g, '/');
      const j = decodeURIComponent(atob(s).split('').map(function(c) {
        return '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2);
      }).join(''));
      return JSON.parse(j);
    } catch (e) { return {}; }
  }
  function redirectByRole(role) {
    const admin = base + 'admin/index.html';
    if (role && String(role).indexOf('ADMIN') === 0) location.href = admin + '#/dashboard';
    else if (role === 'CUSTOMER') location.href = admin + '#/customer-home';
    else if (role === 'TECHNICIAN') location.href = admin + '#/technician-home';
    else location.href = admin + '#/dashboard';
  }

  function selectRole(role) {
    document.getElementById('reg_form').style.display = 'block';
    document.getElementById('r_role').value = role;
    var m = document.getElementById('reg_msg');
    m.style.display = 'none';
  }

  document.getElementById('btn-register').addEventListener('click', async function() {
    var name = document.getElementById('r_name').value.trim();
    var email = document.getElementById('r_email').value.trim();
    var password = document.getElementById('r_pw').value;
    var role = document.getElementById('r_role').value;
    var privacy = document.getElementById('r_ds').checked;
    var regMsg = document.getElementById('reg_msg');
    if (!privacy) {
      showMsg(regMsg, 'Bitte Datenschutzhinweise akzeptieren.', 'error');
      return;
    }
    try {
      var res = await fetch(API + '/auth/register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'include',
        body: JSON.stringify({ name: name, email: email, password: password, role: role, privacyConsent: true })
      });
      var data = await res.json();
      if (!res.ok) {
        showMsg(regMsg, data.error || 'Registrierung fehlgeschlagen.', 'error');
        return;
      }
      showMsg(regMsg, 'Registriert. Bitte 2FA einrichten und anmelden.', 'ok');
    } catch (e) {
      showMsg(regMsg, 'Netzwerkfehler. Bitte später erneut versuchen.', 'error');
    }
  });

  document.getElementById('btn-login').addEventListener('click', async function() {
    var email = document.getElementById('login_email').value.trim();
    var password = document.getElementById('login_pw').value;
    var loginMsg = document.getElementById('login_msg');
    if (!email || !password) {
      showMsg(loginMsg, 'Bitte E‑Mail und Passwort eingeben.', 'error');
      return;
    }
    try {
      var step1 = await fetch(API + '/auth/login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'include',
        body: JSON.stringify({ email: email, password: password })
      });
      var d1 = await step1.json();
      if (!step1.ok) {
        showMsg(loginMsg, d1.error || 'Login fehlgeschlagen.', 'error');
        return;
      }
      var code = prompt('2FA‑Code (TOTP)');
      if (!code) return;
      var step2 = await fetch(API + '/auth/totp', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'include',
        body: JSON.stringify({ email: email, code: code })
      });
      var d2 = await step2.json();
      if (!step2.ok) {
        showMsg(loginMsg, d2.error || '2FA fehlgeschlagen.', 'error');
        return;
      }
      try {
        var me = await fetch(API + '/auth/me', { credentials: 'include' });
        var u = await me.json();
        redirectByRole(u && u.user ? u.user.role : null);
      } catch (e) {
        var payload = (d2.token ? parseJwt(d2.token) : {});
        redirectByRole(payload.role);
      }
    } catch (e) {
      showMsg(loginMsg, 'Netzwerkfehler. Ist die API erreichbar?', 'error');
    }
  });

  document.getElementById('btn-reset-request').addEventListener('click', async function() {
    var email = document.getElementById('reset_email').value.trim();
    var resetReqMsg = document.getElementById('reset_req_msg');
    if (!email) {
      showMsg(resetReqMsg, 'Bitte E‑Mail eingeben.', 'error');
      return;
    }
    try {
      var res = await fetch(API + '/auth/request-reset', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'include',
        body: JSON.stringify({ email: email })
      });
      var data = await res.json();
      if (!res.ok) {
        showMsg(resetReqMsg, data.error || 'Fehler beim Senden.', 'error');
        return;
      }
      if (data.resetUrl) resetReqMsg.innerHTML = 'DEV: <a href="' + data.resetUrl + '">Reset‑Link</a>';
      else resetReqMsg.textContent = 'Falls die E‑Mail existiert, wurde ein Reset‑Link gesendet.';
      resetReqMsg.className = 'notice ok';
      resetReqMsg.style.display = 'block';
    } catch (e) {
      showMsg(resetReqMsg, 'Netzwerkfehler.', 'error');
    }
  });

  if (location.hash === '#passwort') {
    document.getElementById('reset_request').style.display = 'block';
  }
})();
</script>
<?php require __DIR__ . '/inc/footer.php'; ?>
