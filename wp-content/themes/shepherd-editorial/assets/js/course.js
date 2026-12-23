/* Course progress. Kept in this browser only; nothing is sent anywhere. */
(function () {
  var root = document.querySelector('[data-course]');
  if (!root) return;
  var key = 'su_course_progress', id = root.dataset.course, all = {};
  try { all = JSON.parse(localStorage.getItem(key)) || {}; } catch (e) { all = {}; }
  var done = Array.isArray(all[id]) ? all[id] : [];
  var btn = root.querySelector('[data-done]'), next = root.querySelector('[data-next]');
  var start = root.querySelector('[data-course-start]'), bar = root.querySelector('[data-progress]');
  function save() { all[id] = done; try { localStorage.setItem(key, JSON.stringify(all)); } catch (e) {} }
  function draw() {
    var items = root.querySelectorAll('[data-lesson]'), first = null, n = 0;
    items.forEach(function (li) {
      var ok = done.indexOf(li.dataset.lesson) > -1;
      li.classList.toggle('is-done', ok);
      li.querySelector('.lessons__done').hidden = !ok;
      if (ok) n++; else if (!first) first = li;
    });
    if (bar && n) { bar.textContent = bar.dataset.text.replace('%1', n).replace('%2', items.length); bar.hidden = false; }
    if (start && n && first) { start.textContent = start.dataset.continue; start.href = first.querySelector('a').href; }
    if (btn) {
      var on = done.indexOf(btn.dataset.done) > -1;
      btn.hidden = false;
      btn.setAttribute('aria-pressed', on);
      btn.textContent = on ? '✓ ' + btn.dataset.on : btn.dataset.off;
    }
  }
  function mark(on) {
    var l = btn.dataset.done, i = done.indexOf(l);
    if (on && i < 0) done.push(l);
    if (!on && i > -1) done.splice(i, 1);
    save();
  }
  if (btn) btn.addEventListener('click', function () { mark(btn.getAttribute('aria-pressed') !== 'true'); draw(); });
  if (btn && next) next.addEventListener('click', function () { mark(true); });
  draw();
})();
