@extends('layouts.app')

@section('content')
<div class="container">
  <div class="card shadow-sm border-0 p-4">
    <h5 class="mb-3"><i class="bi bi-eye"></i> Detail Proforma Invoice</h5>
    <table class="table table-bordered">
      <tr><th>Kode</th><td>{{ $pi->code ?? '-' }}</td></tr>
      <tr><th>Applicant</th><td>{{ $pi->customer->applicant ?? '-' }}</td></tr>
      <tr><th>Bank</th><td>{{ $pi->bankcv->bank_name ?? '-' }}</td></tr>
      <tr><th>Deposit</th><td>{{ $pi->deposit ? number_format($pi->deposit,2) : '-' }}</td></tr>
      <tr><th>Dibuat</th><td>{{ $pi->created_at?->format('d M Y H:i') }}</td></tr>
    </table>
    <a href="{{ route('pi.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left-short"></i> Kembali</a>
  </div>
</div>
@endsection
