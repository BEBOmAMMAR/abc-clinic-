<!-- Footer -->
<footer class="bg-light text-center text-lg-start mt-4 shadow-sm">
    <div class="text-center p-3">
        &copy; <?= date('Y') ?> عيادة الأسنان | جميع الحقوق محفوظة
    </div>
</footer>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- سكربتات ديناميكية -->
<script>
    $(document).ready(function() {
        // إظهار alert ديناميكي عند وجود رسالة GET ?msg=...
        const urlParams = new URLSearchParams(window.location.search);
        const msg = urlParams.get('msg');

        if(msg){
            let alertClass = 'alert-success';
            let alertText = '';

            if(msg === 'deleted') alertText = 'تم الحذف بنجاح!';
            else if(msg === 'added') alertText = 'تمت الإضافة بنجاح!';
            else if(msg === 'updated') alertText = 'تم التعديل بنجاح!';
            else if(msg === 'error') {
                alertText = 'حدث خطأ، حاول مرة أخرى!';
                alertClass = 'alert-danger';
            }

            const alertBox = `<div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                                ${alertText}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                              </div>`;
            $('.container').prepend(alertBox);
        }

        // مثال للتعامل مع Modals (يمكن استخدامه لاحقًا)
        $('#exampleModal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const recipient = button.data('whatever'); // أي بيانات تمررها
            const modal = $(this);
            modal.find('.modal-body input').val(recipient);
        });
    });
</script>

</body>
</html>
