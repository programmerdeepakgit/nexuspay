document.querySelectorAll('.upi-btn').forEach((link) => {
  link.addEventListener('click', () => {
    const fallback = link.dataset.fallback;
    if (!fallback) return;
    // App-specific schemes may not be installed. The visible generic UPI option remains below in the page.
    window.setTimeout(() => {
      if (document.visibilityState === 'visible') {
        // Do not force-redirect: some browsers block chained custom-scheme navigation.
      }
    }, 900);
  });
});
function copyGenerated() {
  const input=document.getElementById('generatedUrl');
  if (!input) return;
  input.select(); input.setSelectionRange(0,99999);
  if (navigator.clipboard && window.isSecureContext) navigator.clipboard.writeText(input.value).then(()=>alert('Payment URL copied.')).catch(()=>document.execCommand('copy'));
  else { document.execCommand('copy'); alert('Payment URL copied.'); }
}
document.querySelectorAll('input[name="phone"]').forEach(el => {
  el.addEventListener('input', () => { el.value=el.value.replace(/\D/g,'').slice(0,10); });
});
