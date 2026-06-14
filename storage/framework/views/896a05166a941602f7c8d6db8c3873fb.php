<?php $__env->startSection('title', 'Kelola Permintaan Hapus Akun'); ?>

<?php $__env->startSection('content'); ?>
<div class="content-header">
    <h1>Kelola Permintaan Hapus Akun</h1>
    <p>Tinjau dan proses permintaan hapus akun dari mahasiswa</p>
</div>

<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>
                Daftar Permintaan
            </h5>
            <div class="btn-group">
                <button class="btn btn-sm btn-warning active" data-filter="pending">
                    <i class="fas fa-clock me-1"></i>
                    Pending
                </button>
                <button class="btn btn-sm btn-outline-success" data-filter="approved">
                    <i class="fas fa-check me-1"></i>
                    Approved
                </button>
                <button class="btn btn-sm btn-outline-danger" data-filter="rejected">
                    <i class="fas fa-times me-1"></i>
                    Rejected
                </button>
                <button class="btn btn-sm btn-outline-primary" data-filter="all">
                    <i class="fas fa-globe me-1"></i>
                    Semua
                </button>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <?php if($requests->isEmpty()): ?>
        <div class="text-center py-5">
            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
            <p class="text-muted">Tidak ada permintaan hapus akun</p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>User</th>
                        <th>Alasan</th>
                        <th>Tanggal Request</th>
                        <th>Status</th>
                        <th>Admin</th>
                        <th width="200">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr data-status="<?php echo e($req->status); ?>">
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                    <?php echo e(substr($req->user->name ?? 'U', 0, 1)); ?>

                                </div>
                                <div>
                                    <strong><?php echo e($req->user->name ?? 'Unknown'); ?></strong>
                                    <br>
                                    <small class="text-muted"><?php echo e($req->user->email ?? '-'); ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <?php if($req->reason): ?>
                                <span class="text-truncate d-inline-block" style="max-width: 200px;" 
                                      data-bs-toggle="tooltip" title="<?php echo e($req->reason); ?>">
                                    <?php echo e($req->reason); ?>

                                </span>
                            <?php else: ?>
                                <span class="text-muted fst-italic">Tidak ada alasan</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <small>
                                <?php echo e($req->created_at->format('d M Y H:i')); ?>

                                <br>
                                <span class="text-muted"><?php echo e($req->created_at->diffForHumans()); ?></span>
                            </small>
                        </td>
                        <td>
                            <?php if($req->status === 'pending'): ?>
                                <span class="badge bg-warning">
                                    <i class="fas fa-clock me-1"></i>
                                    Pending
                                </span>
                            <?php elseif($req->status === 'approved'): ?>
                                <span class="badge bg-success">
                                    <i class="fas fa-check me-1"></i>
                                    Approved
                                </span>
                            <?php else: ?>
                                <span class="badge bg-danger">
                                    <i class="fas fa-times me-1"></i>
                                    Rejected
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($req->approver): ?>
                                <small>
                                    <?php echo e($req->approver->name); ?>

                                    <br>
                                    <span class="text-muted"><?php echo e($req->approved_at?->format('d M Y H:i')); ?></span>
                                </small>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($req->status === 'pending'): ?>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-sm btn-success text-nowrap" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#approveModal<?php echo e($req->id); ?>">
                                        <i class="fas fa-check me-1"></i>
                                        Approve
                                    </button>
                                    <button class="btn btn-sm btn-danger text-nowrap" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#rejectModal<?php echo e($req->id); ?>">
                                        <i class="fas fa-times me-1"></i>
                                        Reject
                                    </button>
                                </div>
                            <?php else: ?>
                                <button class="btn btn-sm btn-info" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#detailModal<?php echo e($req->id); ?>">
                                    <i class="fas fa-eye me-1"></i>
                                    Detail
                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
    <?php if($requests->hasPages()): ?>
    <div class="card-footer">
        <?php echo e($requests->links()); ?>

    </div>
    <?php endif; ?>
</div>

<!-- Modals for each request -->
<?php $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<!-- Approve Modal -->
<div class="modal fade" id="approveModal<?php echo e($req->id); ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-check-circle me-2"></i>
                    Approve Permintaan Hapus Akun
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo e(route('admin.deletion-requests.approve', $req->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <strong>Peringatan!</strong> Akun user akan langsung dihapus permanen setelah approval.
                    </div>
                    <p>Anda yakin ingin menyetujui permintaan hapus akun dari:</p>
                    <div class="bg-light p-3 rounded mb-3">
                        <strong><?php echo e($req->user->name); ?></strong><br>
                        <small class="text-muted"><?php echo e($req->user->email); ?></small>
                    </div>
                    <?php if($req->reason): ?>
                    <div class="mb-3">
                        <label class="form-label"><strong>Alasan User:</strong></label>
                        <p class="text-muted"><?php echo e($req->reason); ?></p>
                    </div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label for="admin_notes_approve<?php echo e($req->id); ?>" class="form-label">
                            Catatan Admin (opsional):
                        </label>
                        <textarea 
                            class="form-control" 
                            id="admin_notes_approve<?php echo e($req->id); ?>" 
                            name="admin_notes" 
                            rows="3"
                            placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check me-2"></i>
                        Ya, Approve & Hapus Akun
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal<?php echo e($req->id); ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-times-circle me-2"></i>
                    Reject Permintaan Hapus Akun
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo e(route('admin.deletion-requests.reject', $req->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <p>Anda akan menolak permintaan hapus akun dari:</p>
                    <div class="bg-light p-3 rounded mb-3">
                        <strong><?php echo e($req->user->name); ?></strong><br>
                        <small class="text-muted"><?php echo e($req->user->email); ?></small>
                    </div>
                    <?php if($req->reason): ?>
                    <div class="mb-3">
                        <label class="form-label"><strong>Alasan User:</strong></label>
                        <p class="text-muted"><?php echo e($req->reason); ?></p>
                    </div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label for="admin_notes_reject<?php echo e($req->id); ?>" class="form-label">
                            Alasan Penolakan <span class="text-danger">*</span>
                        </label>
                        <textarea 
                            class="form-control" 
                            id="admin_notes_reject<?php echo e($req->id); ?>" 
                            name="admin_notes" 
                            rows="3"
                            required
                            placeholder="Jelaskan alasan penolakan (akan dikirim ke user)..."></textarea>
                        <small class="text-muted">User akan menerima notifikasi dengan alasan ini</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times me-2"></i>
                        Ya, Reject Permintaan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Detail Modal (for approved/rejected) -->
<div class="modal fade" id="detailModal<?php echo e($req->id); ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-info-circle me-2"></i>
                    Detail Permintaan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="40%">User</th>
                        <td><?php echo e($req->user->name ?? 'Deleted'); ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td><?php echo e($req->user->email ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <th>Alasan User</th>
                        <td><?php echo e($req->reason ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <?php if($req->status === 'approved'): ?>
                                <span class="badge bg-success">Approved</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Rejected</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Diproses oleh</th>
                        <td><?php echo e($req->approver->name ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <th>Tanggal Diproses</th>
                        <td><?php echo e($req->approved_at?->format('d M Y H:i') ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <th>Catatan Admin</th>
                        <td><?php echo e($req->admin_notes ?? '-'); ?></td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<style>
.avatar-sm {
    width: 40px;
    height: 40px;
    font-size: 1rem;
    font-weight: bold;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter buttons
    const filterButtons = document.querySelectorAll('[data-filter]');
    const tableRows = document.querySelectorAll('tbody tr[data-status]');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            
            // Update active button - remove active and convert to outline
            filterButtons.forEach(btn => {
                btn.classList.remove('active');
                const filterType = btn.getAttribute('data-filter');
                
                // Reset ke outline version
                if (filterType === 'pending') {
                    btn.className = 'btn btn-sm btn-outline-warning';
                } else if (filterType === 'approved') {
                    btn.className = 'btn btn-sm btn-outline-success';
                } else if (filterType === 'rejected') {
                    btn.className = 'btn btn-sm btn-outline-danger';
                } else if (filterType === 'all') {
                    btn.className = 'btn btn-sm btn-outline-primary';
                }
            });
            
            // Set active button to solid version
            if (filter === 'pending') {
                this.className = 'btn btn-sm btn-warning active';
            } else if (filter === 'approved') {
                this.className = 'btn btn-sm btn-success active';
            } else if (filter === 'rejected') {
                this.className = 'btn btn-sm btn-danger active';
            } else if (filter === 'all') {
                this.className = 'btn btn-sm btn-primary active';
            }
            
            // Filter rows
            tableRows.forEach(row => {
                const status = row.getAttribute('data-status');
                if (filter === 'all' || status === filter) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    });
    
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\tugas_akhir\resources\views/admin/account-deletion-requests.blade.php ENDPATH**/ ?>