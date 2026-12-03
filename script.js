(function () {
  'use strict';
  var $ = function (id) { return document.getElementById(id); };

  var forms = { login: $('login'), signup: $('signup') };
  var tabs = { login: $('tab-login'), signup: $('tab-signup') };

  function say(text, ok) {
    var m = $('msg');
    if (!text) { m.hidden = true; return; }
    m.textContent = text;
    m.className = 'msg' + (ok ? ' ok' : '');
    m.hidden = false;
  }

  function showForm(name) {
    say('');
    $('welcome').hidden = true;
    $('tabs').hidden = false;
    Object.keys(forms).forEach(function (k) {
      forms[k].hidden = k !== name;
      tabs[k].setAttribute('aria-selected', k === name ? 'true' : 'false');
    });
  }

  function showWelcome(user) {
    say('');
    $('tabs').hidden = true;
    forms.login.hidden = true;
    forms.signup.hidden = true;
    $('who').textContent = user.name;
    $('mail').textContent = user.email;
    $('welcome').hidden = false;
  }

  // Sends JSON to the PHP back end and always resolves with an object.
  function post(path, body) {
    return fetch(path, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify(body || {})
    }).then(function (r) {
      return r.json().catch(function () {
        return { ok: false, error: 'The server sent an unexpected reply. Open this page through http://localhost and make sure Apache is running.' };
      });
    }).catch(function () {
      return { ok: false, error: 'Cannot reach the server. Make sure Apache and MySQL are running.' };
    });
  }

  function submit(form, path, body, done) {
    var btn = form.querySelector('button[type="submit"]');
    btn.disabled = true;
    say('');
    post(path, body).then(function (res) {
      btn.disabled = false;
      if (res.ok) { form.reset(); done(res); } else { say(res.error || 'Something went wrong.'); }
    });
  }

  tabs.login.addEventListener('click', function () { showForm('login'); });
  tabs.signup.addEventListener('click', function () { showForm('signup'); });

  forms.login.addEventListener('submit', function (e) {
    e.preventDefault();
    submit(forms.login, 'login.php', { email: $('l-email').value, password: $('l-pass').value }, function (res) { showWelcome(res.user); });
  });

  forms.signup.addEventListener('submit', function (e) {
    e.preventDefault();
    if ($('s-pass').value !== $('s-pass2').value) { say('The two passwords do not match.'); return; }
    submit(forms.signup, 'signup.php', { name: $('s-name').value, email: $('s-email').value, password: $('s-pass').value }, function (res) { showWelcome(res.user); });
  });

  $('logout').addEventListener('click', function () {
    post('logout.php').then(function () { showForm('login'); say('You have been logged out.', true); });
  });

  // If the visitor already has a session, skip the forms.
  fetch('me.php', { credentials: 'same-origin' })
    .then(function (r) { return r.json(); })
    .then(function (res) { if (res.ok) showWelcome(res.user); })
    .catch(function () {});
})();
