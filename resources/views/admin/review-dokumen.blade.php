<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Mahasiswa</th>
                <th>Jenis Sidang</th>
                <th>Dokumen</th>
                <th>Status</th>
                <th>Upload Date</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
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
                        <span class="badge bg-warning">⏳ Pending</span>
                    @elseif($doc->status == 'approved')
                        <span class="badge bg-success">✅ Approved</span>
                    @else
                        <span class="badge bg-danger">❌ Rejected</span>
                    @endif
                </td>
                <td>{{ $doc->created_at->format('d M Y H:i') }}</td>
                <td>
                    <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary me-1">
                        <i class="bi bi-eye"></i> Lihat
                    </a>
                    @if($doc->status == 'pending')
                        <button class="btn btn-sm btn-success me-1" onclick="updateDocumentStatus({{ $doc->id }}, 'approved', '{{ $doc->document_name }}', '{{ $doc->sidangRegistration->user->name }}')">
                            <i class="bi bi-check"></i> Setujui
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="updateDocumentStatus({{ $doc->id }}, 'rejected', '{{ $doc->document_name }}', '{{ $doc->sidangRegistration->user->name }}')">
                            <i class="bi bi-x"></i> Tolak
                        </button>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@if($documents->count() == 0)
    <div class="text-center py-4">
        <i class="bi bi-file-earmark text-muted" style="font-size: 3rem;"></i>
        <p class="text-muted mt-2">Belum ada dokumen yang diupload</p>
    </div>
@endif