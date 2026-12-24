// Apply the saved theme before the first paint to avoid a flash.
try {
  var t = localStorage.getItem('shiftly.theme');
  if (t === 'dark' || t === 'light') document.documentElement.dataset.theme = t;
} catch (e) {}
