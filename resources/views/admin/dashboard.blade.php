<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SIPESMA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; font-family: 'Inter', sans-serif; }
        .navbar { background: linear-gradient(135deg, #A0522D 0%, #D2B48C 50%, #F5DEB3 100%); }
        .card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1); border-radius: 12px; }
        .stats-card { background: white; padding: 24px; transition: transform 0.2s; }
        .stats-card:hover { transform: translateY(-2px); }
        .table th { background: #F5DEB3; color: #8B4513; }
        .btn-action { margin: 2px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-mortarboard-fill me-2"></i>SIPESMA - Admin
            </a>
            <div class="d-flex align-items-center">
                <div class="dropdown me-3">
                    <a class="nav-link dropdown-toggle d-flex align-items-center position-relative text-white" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-bell me-2"></i>
                        @if(isset($notifications) && $notifications->where('is_read', false)->count() > 0)
                            <span class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                                {{ $notifications->where('is_read', false)->count() }}
                            </span>
                        @endif
                        Notifikasi
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" style="width: 300px;">
                        @if(isset($notifications) && $notifications->count() > 0)
                            @foreach($notifications as $notif)
                            <li>
                                <div class="dropdown-item-text {{ $notif->is_read ? '' : 'bg-light' }}">
                                    <div class="d-flex align-items-start">
                                        <i class="bi bi-info-circle text-info me-2 mt-1"></i>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1 fw-semibold">{{ $notif->title }}</h6>
                                            <p class="mb-1 small">{{ $notif->message }}</p>
                                            <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            @if(!$loop->last)<li><hr class="dropdown-divider"></li>@endif
                            @endforeach
                        @else
                            <li><div class="dropdown-item-text text-center py-3">Tidak ada notifikasi</div></li>
                        @endif
                    </ul>
                </div>
                <div class="dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center text-white" href="#" role="button" data-bs-toggle="dropdown">
                        <img src="{{ Auth::user()->photo ? asset('storage/'.Auth::user()->photo) : 'https://via.placeholder.com/32x32/ffffff/ff7e5f?text='.substr(Auth::user()->name, 0, 1) }}" 
                             class="rounded-circle me-2" width="32" height="32" style="object-fit: cover;">
                        <span>{{ Auth::user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('admin.profile.edit') }}"><i class="bi bi-person-gear me-2"></i>Edit Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('logout') }}"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="bi bi-file-earmark fs-1 text-primary mb-2"></i>
                    <h3 class="text-primary">{{ $totalRegistrations }}</h3>
                    <p class="text-muted">Total Pendaftaran</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="bi bi-clock fs-1 text-warning mb-2"></i>
                    <h3 class="text-warning">{{ $pendingAdmin }}</h3>
                    <p class="text-muted">Menunggu Review</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="bi bi-check-circle fs-1 text-success mb-2"></i>
                    <h3 class="text-success">{{ $approvedAdmin }}</h3>
                    <p class="text-muted">Disetujui Admin</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="bi bi-person-check fs-1 text-info mb-2"></i>
                    <h3 class="text-info">{{ $pendingPembimbing }}</h3>
                    <p class="text-muted">Menunggu Pembimbing</p>
                </div>
            </div>
        </div>

        <!-- Navigation Tabs -->
        <ul class="nav nav-tabs mb-4">
            <li class="nav-item">
                <a class="nav-link active" href="#verifikasi" data-bs-toggle="tab">
                    <i class="bi bi-check-square me-2"></i>Verifikasi Pendaftaran
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#dokumen" data-bs-toggle="tab">
                    <i class="bi bi-file-check me-2"></i>Review Dokumen
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#jadwal" data-bs-toggle="tab">
                    <i class="bi bi-calendar me-2"></i>Penjadwalan
                </a>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content">
            <!-- Verifikasi Tab -->
            <div class="tab-pane fade show active" id="verifikasi">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>Daftar Pendaftaran</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>NIM</th>
                                        <th>Nama</th>
                                        <th>Jenis Sidang</th>
                                        <th>Judul</th>
                                        <th>Status Admin</th>
                                        <th>Status Pembimbing</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($registrations as $reg)
                                    <tr>
                                        <td>{{ $reg->user->nim }}</td>
                                        <td>{{ $reg->user->name }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ ucwords(str_replace('_', ' ', $reg->jenis_sidang)) }}</span>
                                        </td>
                                        <td>{{ Str::limit($reg->judul, 30) }}</td>
                                        <td>
                                            @if($reg->admin_status == 'pending')
                                                <span class="badge bg-warning">Pending</span>
                                            @elseif($reg->admin_status == 'approved')
                                                <span class="badge bg-success">Approved</span>
                                            @else
                                                <span class="badge bg-danger">Rejected</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($reg->pembimbing_status == 'pending')
                                                <span class="badge bg-secondary">Pending</span>
                                            @elseif($reg->pembimbing_status == 'approved')
                                                <span class="badge bg-success">Approved</span>
                                            @else
                                                <span class="badge bg-danger">Rejected</span>
                                            @endif
                                        </td>
                                        <td>{{ $reg->created_at->format('d M Y') }}</td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <a href="{{ route('admin.detail.dokumen', $reg->id) }}" class="btn btn-sm btn-info btn-action">
                                                    <i class="bi bi-eye me-1"></i>Detail
                                                </a>
                                                @if($reg->admin_status == 'pending')
                                                    <button class="btn btn-sm btn-success btn-action" onclick="updateStatus({{ $reg->id }}, 'approved')">Setujui</button>
                                                    <button class="btn btn-sm btn-danger btn-action" onclick="updateStatus({{ $reg->id }}, 'rejected')">Tolak</button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dokumen Tab -->
            <div class="tab-pane fade" id="dokumen">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-file-earmark-check me-2"></i>Review Dokumen Mahasiswa</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $documents = \App\Models\DocumentVerification::with(['sidangRegistration.user'])
                                ->orderBy('created_at', 'desc')
                                ->get();
                        @endphp
                        
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Mahasiswa</th>
                                        <th>Jenis Sidang</th>
                                        <th>Dokumen</th>
                                        <th>Status</th>
                                        <th>Tanggal Upload</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($documents->count() > 0)
                                        @foreach($documents as $doc)
                                        <tr>
                                            <td>
                                                <div>
                                                    <strong>{{ $doc->sidangRegistration->user->name }}</strong><br>
                                                    <small class="text-muted">{{ $doc->sidangRegistration->user->nim }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ ucwords(str_replace('_', ' ', $doc->sidangRegistration->jenis_sidang)) }}</span>
                                            </td>
                                            <td>{{ $doc->document_name }}</td>
                                            <td>
                                                @if($doc->status == 'pending')
                                                    <span class="badge bg-warning">⏳ Review</span>
                                                @elseif($doc->status == 'approved')
                                                    <span class="badge bg-success">✅ Diterima</span>
                                                @else
                                                    <span class="badge bg-danger">❌ Ditolak</span>
                                                @endif
                                            </td>
                                            <td>{{ $doc->created_at->format('d M Y H:i') }}</td>
                                            <td>
                                                <div class="d-flex gap-1">
                                                    <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-eye me-1"></i>Lihat
                                                    </a>
                                                    @if($doc->status == 'pending')
                                                        <button class="btn btn-sm btn-success" onclick="updateDocumentStatus({{ $doc->id }}, 'approved', '{{ $doc->document_name }}', '{{ $doc->sidangRegistration->user->name }}')">Setujui</button>
                                                        <button class="btn btn-sm btn-danger" onclick="updateDocumentStatus({{ $doc->id }}, 'rejected', '{{ $doc->document_name }}', '{{ $doc->sidangRegistration->user->name }}')">Tolak</button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                                Belum ada dokumen yang diupload
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Jadwal Tab -->
            <div class="tab-pane fade" id="jadwal">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-calendar-plus me-2"></i>Penjadwalan Sidang</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Fitur penjadwalan akan ditampilkan di sini</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Document Review -->
    <div class="modal fade" id="documentModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Review Dokumen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="documentForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="documentStatus" name="status">
                        <div class="mb-3">
                            <label class="form-label">Nama Dokumen</label>
                            <input type="text" class="form-control" id="documentName" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mahasiswa</label>
                            <input type="text" class="form-control" id="studentName" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Catatan Review</label>
                            <textarea class="form-control" name="notes" rows="3" placeholder="Berikan catatan untuk mahasiswa..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="statusModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Status Pendaftaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="statusForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="statusValue" name="status">
                        <div class="mb-3">
                            <label class="form-label">Catatan (opsional)</label>
                            <textarea class="form-control" name="keterangan" rows="3" placeholder="Berikan catatan untuk mahasiswa..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateStatus(regId, status) {
            document.getElementById('statusForm').action = `/admin/verifikasi/${regId}`;
            document.getElementById('statusValue').value = status;
            new bootstrap.Modal(document.getElementById('statusModal')).show();
        }
        
        function viewDetails(regId) {
            alert('Detail untuk ID: ' + regId);
        }
        
        function updateDocumentStatus(docId, status, docName, studentName) {
            document.getElementById('documentForm').action = `/admin/document/${docId}/update`;
            document.getElementById('documentStatus').value = status;
            document.getElementById('documentName').value = docName;
            document.getElementById('studentName').value = studentName;
            new bootstrap.Modal(document.getElementById('documentModal')).show();
        }
    </script>
</body>
</html>