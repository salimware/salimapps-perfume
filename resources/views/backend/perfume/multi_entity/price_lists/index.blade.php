@extends('backend.common.main')

@section('title', $title)

@section('content')
<div class="content-wrapper">
  <div class="page-heading">
    <h1 class="page-title">{{ $title }}</h1>
    <div class="card"><div class="card-body">
      <nav aria-label="breadcrumb"><ol class="breadcrumb">
        @foreach ($breadcrumbs as $breadcrumb)
          @if (!empty($breadcrumb['href']) && $breadcrumb['href'] !== '#')
            <li class="breadcrumb-item"><a href="{{ $breadcrumb['href'] }}"><i class="fa {{ $breadcrumb['icon'] }}"></i> {{ $breadcrumb['text'] }}</a></li>
          @else
            <li class="breadcrumb-item active">{{ $breadcrumb['text'] }}</li>
          @endif
        @endforeach
      </ol></nav>
    </div></div>
  </div>

  <div class="page-content fade-in-up">
    <div class="row mb-3">
      <div class="col-lg-3 col-md-6 mb-3"><div class="ibox bg-primary color-white widget-stat mb-0"><div class="ibox-body">
        <h2 class="m-b-5 font-strong" id="metric-total">{{ $metrics['total'] ?? 0 }}</h2><div>{{ __('perfume.metric_total_price_lists') }}</div><i class="fa fa-list widget-stat-icon"></i>
      </div></div></div>
      <div class="col-lg-3 col-md-6 mb-3"><div class="ibox bg-success color-white widget-stat mb-0"><div class="ibox-body">
        <h2 class="m-b-5 font-strong" id="metric-active">{{ $metrics['active'] ?? 0 }}</h2><div>{{ __('perfume.metric_active_price_lists') }}</div><i class="fa fa-check-circle widget-stat-icon"></i>
      </div></div></div>
      <div class="col-lg-3 col-md-6 mb-3"><div class="ibox bg-info color-white widget-stat mb-0"><div class="ibox-body">
        <h2 class="m-b-5 font-strong" id="metric-items">{{ $metrics['items'] ?? 0 }}</h2><div>{{ __('perfume.metric_price_items') }}</div><i class="fa fa-tags widget-stat-icon"></i>
      </div></div></div>
      <div class="col-lg-3 col-md-6 mb-3"><div class="ibox bg-warning color-white widget-stat mb-0"><div class="ibox-body">
        <h2 class="m-b-5 font-strong" id="metric-segments">{{ $metrics['segments'] ?? 0 }}</h2><div>{{ __('perfume.metric_segments_with_price') }}</div><i class="fa fa-users widget-stat-icon"></i>
      </div></div></div>
    </div>

    <div class="ibox">
      <div class="ibox-head">
        <div class="ibox-title">{{ $subtitle }}</div>
        <div class="ibox-tools">
          <a href="{{ route('price-lists.add') }}" class="btn btn-primary"><i class="fa fa-plus"></i> {{ __('perfume.text_price_list_add') }}</a>
          <button type="button" id="button-delete" class="btn btn-danger"><i class="fa fa-trash"></i> Hapus</button>
        </div>
      </div>
      <div class="ibox-body">
        <div class="filter-toolbar mb-3 p-3 rounded bg-light border"><div class="row align-items-end">
          <div class="col-lg-4 col-md-5 mb-2 mb-md-0">
            <label class="small font-weight-bold text-muted mb-1">{{ __('perfume.text_customer_segment') }}</label>
            <select id="input-segment" class="form-control">
              <option value="">{{ __('perfume.text_all') }}</option>
              @foreach (\App\Models\CustomerSegment::query()->orderBy('sort_order')->get() as $segment)
                <option value="{{ $segment->id }}">{{ $segment->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-lg-8 col-md-7">
            <label class="small font-weight-bold text-muted mb-1">Pencarian</label>
            <input type="text" id="input-search" class="form-control" placeholder="Cari kode atau nama price list..." autocomplete="off">
          </div>
        </div></div>

        <div class="table-responsive">
          <table id="table-price-lists" class="table table-striped table-bordered table-hover w-100">
            <thead><tr>
              <th width="30" class="text-center"><input type="checkbox" id="check-all" class="form-check-input"></th>
              <th>Kode</th><th>Nama</th><th>Segmen</th><th>Lokasi</th>
              <th class="text-center">Item</th><th class="text-center">Berlaku</th>
              <th class="text-center">Status</th><th class="text-center">Aksi</th>
            </tr></thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
$(document).ready(function () {
  const token = $('meta[name="csrf-token"]').attr('content');

  const table = $('#table-price-lists').DataTable({
    processing: true, serverSide: true, responsive: true, autoWidth: false, order: [[1, 'asc']],
    ajax: {
      url: "{{ route('price-lists.datatables') }}", type: 'GET',
      data: function (d) { d.segment_id = $('#input-segment').val(); d.search.value = $('#input-search').val(); }
    },
    columns: [
      { data: 'primary_key', orderable: false, searchable: false, className: 'text-center align-middle',
        render: function (data) { return '<input type="checkbox" class="form-check-input item-check" value="' + data + '">'; } },
      { data: 'code', className: 'align-middle' },
      { data: 'name', className: 'align-middle',
        render: function (data, type, row) { return '<a href="' + row.edit_url + '" class="font-weight-bold text-primary text-decoration-none">' + data + '</a>'; } },
      { data: 'segment_name', className: 'align-middle' },
      { data: 'location_name', className: 'align-middle' },
      { data: 'items_count', className: 'text-center align-middle' },
      { data: 'valid_from', orderable: false, className: 'text-center align-middle',
        render: function (data, type, row) { return data + ' s/d ' + row.valid_to; } },
      { data: 'is_active', className: 'text-center align-middle',
        render: function (data, type, row) {
          const cls = data ? 'btn-success' : 'btn-secondary';
          return '<button type="button" class="btn btn-xs ' + cls + ' btn-toggle-status" data-key="' + row.primary_key + '">' + (data ? 'Aktif' : 'Nonaktif') + '</button>';
        } },
      { data: 'edit_url', orderable: false, searchable: false, className: 'text-center align-middle',
        render: function (data) { return '<a href="' + data + '" class="btn btn-sm btn-outline-primary py-1 px-2"><i class="fa fa-pencil"></i> Ubah</a>'; } }
    ],
    language: {
      processing: 'Memuat data...', emptyTable: 'Belum ada price list.',
      info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data', zeroRecords: 'Tidak ada price list yang cocok.',
      lengthMenu: 'Tampilkan _MENU_ data', paginate: { first: 'Awal', previous: '&laquo;', next: '&raquo;', last: 'Akhir' }
    }
  });

  $('#input-segment').on('change', () => table.ajax.reload());
  let timer;
  $('#input-search').on('keyup input', function () { clearTimeout(timer); timer = setTimeout(() => table.ajax.reload(), 350); });
  $('#check-all').on('change', function () { $('.item-check').prop('checked', $(this).is(':checked')); });

  $(document).on('click', '.btn-toggle-status', function () {
    const btn = $(this);
    btn.prop('disabled', true);
    $.post("{{ route('price-lists.toggle.status') }}", { _token: token, primary_key: btn.data('key') })
      .done(function (res) {
        if (res.success) { table.ajax.reload(null, false); refreshMetrics(); }
        else swal('Gagal', res.error || 'Terjadi kesalahan.', 'error');
      })
      .fail(function () { swal('Error', 'Gagal menghubungi server.', 'error'); })
      .always(function () { btn.prop('disabled', false); });
  });

  $('#button-delete').on('click', function () {
    const selected = $('.item-check:checked').map(function () { return $(this).val(); }).get();
    if (!selected.length) { swal('Pemberitahuan', 'Pilih price list yang ingin dihapus.', 'info'); return; }
    swal({ title: 'Hapus Price List Terpilih?', text: 'Price list yang sudah dipakai transaksi akan dilewati.', type: 'warning', showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal' })
      .then(function (result) {
        if (!result.value) return;
        $.post("{{ route('price-lists.delete') }}", { _token: token, selected: selected })
          .done(function (res) {
            if (res.success) { swal('Berhasil!', res.success, 'success'); table.ajax.reload(null, false); refreshMetrics(); }
            else swal('Gagal', res.error || 'Terjadi kesalahan.', 'error');
          })
          .fail(function () { swal('Error', 'Gagal menghapus data.', 'error'); });
      });
  });

  function refreshMetrics() {
    $.get("{{ route('price-lists.metrics') }}", function (data) {
      $('#metric-total').text(data.total);
      $('#metric-active').text(data.active);
      $('#metric-items').text(data.items);
      $('#metric-segments').text(data.segments);
    });
  }
});
</script>
@endpush
