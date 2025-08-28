@props([
    'id' => 'confirmDialog'
])

@once
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.showConfirmDialog = function({ title='Konfirmasi', text='', icon='warning', confirmText='Ya', cancelText='Batal', onConfirm=null }) {
            Swal.fire({
                title: title,
                text: text,
                icon: icon,
                showCancelButton: true,
                confirmButtonText: confirmText,
                cancelButtonText: cancelText,
                reverseButtons: true,
            }).then(result => {
                if(result.isConfirmed && typeof onConfirm === 'function') {
                    onConfirm();
                }
            });
        }
    </script>
@endonce
