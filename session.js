/* Shows the "session expired" message after 5 idle minutes, without waiting for a click */
setTimeout(function () {
  var box = document.createElement('div');
  box.className = 'overlay';
  box.innerHTML = '<div class="box center"><h2>Session expired</h2><p>You were inactive for 5 minutes.</p><a class="btn" href="' + window.loginUrl + '">Sign in again</a></div>';
  document.body.appendChild(box);
}, (window.sessionLimit + 1) * 1000);
