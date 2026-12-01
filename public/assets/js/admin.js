(function () {
  'use strict';
  var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

  // Confirm destructive actions
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (!window.confirm(form.getAttribute('data-confirm'))) e.preventDefault();
    });
  });

  // Rich text editor for article bodies (TinyMCE 6, MIT licensed, loaded from cdnjs)
  function initEditor() {
    if (!window.tinymce || !document.querySelector('[data-richtext]')) return;
    window.tinymce.init({
      selector: 'textarea[data-richtext]',
      promotion: false,
      branding: false,
      menubar: false,
      height: 640,
      plugins: 'lists link image table code autoresize wordcount',
      toolbar: 'blocks | bold italic | bullist numlist blockquote | link image table | removeformat code',
      block_formats: 'Paragraph=p; Heading 2=h2; Heading 3=h3; Heading 4=h4',
      content_style: 'body{font-family:Inter,system-ui,sans-serif;font-size:17px;line-height:1.7;color:#172B50;max-width:760px;margin:1rem auto} img{max-width:100%;height:auto}',
      relative_urls: false,
      remove_script_host: true,
      convert_urls: true,
      image_caption: false,
      image_dimensions: false,
      link_default_target: '',
      images_upload_handler: function (blobInfo) {
        var fd = new FormData();
        fd.append('file', blobInfo.blob(), blobInfo.filename());
        fd.append('_csrf', csrf);
        return fetch('/admin/upload', { method: 'POST', body: fd, credentials: 'same-origin', headers: { 'X-CSRF-Token': csrf } })
          .then(function (r) { return r.json(); })
          .then(function (json) {
            if (!json.location) throw new Error((json.error && json.error.message) || 'Upload failed');
            return json.location;
          });
      },
      setup: function (ed) { ed.on('change', function () { ed.save(); }); }
    });
  }
  if (document.readyState === 'complete') initEditor(); else window.addEventListener('load', initEditor);
})();
