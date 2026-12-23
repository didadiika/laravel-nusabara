{{-- Token CSRF untuk semua AJAX, dan pengiriman link aksi (<a data-post>) sebagai POST. Dipasang setelah jQuery. --}}
<meta name="csrf-token" content="{{ csrf_token() }}">
<script type="text/javascript">
(function ($) {
  var token = '{{ csrf_token() }}';

  $(document).ajaxSend(function (event, xhr, setting) {
    if (!setting.crossDomain) { xhr.setRequestHeader('X-CSRF-TOKEN', token); }
  });

  $(document).on('click', 'a[data-post]', function (event) {
    event.preventDefault();
    var pesan = this.getAttribute('data-confirm');
    if (pesan && !confirm(pesan)) { return; }
    $('<form method="post"></form>')
      .attr('action', this.href)
      .append($('<input type="hidden" name="_token">').val(token))
      .appendTo('body')
      .submit();
  });
})(jQuery);
</script>
