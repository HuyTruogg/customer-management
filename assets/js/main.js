$(document).ready(function() {

    // ==================== AJAX TÌM KIẾM KHÁCH HÀNG ====================
    let searchTimer;
    $('#searchCustomer').on('keyup', function() {
        clearTimeout(searchTimer);
        let keyword = $(this).val();
        let groupId = $('#filterGroup').val();
        searchTimer = setTimeout(function() {
            loadCustomers(1, keyword, groupId);
        }, 300); // Đợi 300ms sau khi ngừng gõ mới gửi request
    });

    $('#filterGroup').on('change', function() {
        let keyword = $('#searchCustomer').val();
        let groupId = $(this).val();
        loadCustomers(1, keyword, groupId);
    });

    // ==================== AJAX LOAD DANH SÁCH KHÁCH HÀNG ====================
    function loadCustomers(page, search, groupId) {
        search = search || $('#searchCustomer').val() || '';
        groupId = groupId || $('#filterGroup').val() || '';

        $.ajax({
            url: 'ajax/load_customers.php',
            type: 'GET',
            data: { page: page, search: search, group_id: groupId },
            beforeSend: function() {
                $('#customerTableBody').css('opacity', '0.5');
            },
            success: function(response) {
                let res = JSON.parse(response);
                $('#customerTableBody').html(res.html).css('opacity', '1');
                $('#paginationArea').html(res.pagination);
                $('#totalCount').text(res.total);
            },
            error: function() {
                alert('Có lỗi xảy ra khi tải dữ liệu!');
                $('#customerTableBody').css('opacity', '1');
            }
        });
    }

    // Click phân trang AJAX
    $(document).on('click', '.ajax-page', function(e) {
        e.preventDefault();
        let page = $(this).data('page');
        let search = $('#searchCustomer').val();
        let groupId = $('#filterGroup').val();
        loadCustomers(page, search, groupId);
    });

    // ==================== AJAX XÓA KHÁCH HÀNG ====================
    $(document).on('click', '.btn-delete-customer', function() {
        let id = $(this).data('id');
        let name = $(this).data('name');
        let row = $(this).closest('tr');

        if (confirm('Bạn có chắc muốn xóa khách hàng "' + name + '"?\nTất cả lịch sử tương tác cũng sẽ bị xóa!')) {
            $.ajax({
                url: 'ajax/delete_customer.php',
                type: 'POST',
                data: { id: id },
                success: function(response) {
                    let res = JSON.parse(response);
                    if (res.success) {
                        row.addClass('fade-out');
                        setTimeout(function() {
                            row.remove();
                            $('#totalCount').text(res.total);
                            // Nếu bảng trống thì reload
                            if ($('#customerTableBody tr').length === 0) {
                                loadCustomers(1);
                            }
                        }, 500);
                    } else {
                        alert('Lỗi: ' + res.message);
                    }
                },
                error: function() {
                    alert('Có lỗi xảy ra!');
                }
            });
        }
    });

    // ==================== AJAX LOAD TƯƠNG TÁC CỦA KHÁCH HÀNG ====================
    $(document).on('click', '.btn-view-interactions', function() {
        let customerId = $(this).data('id');
        let customerName = $(this).data('name');
        $('#interactionModalLabel').text('Lịch sử tương tác - ' + customerName);

        $.ajax({
            url: 'ajax/load_interactions.php',
            type: 'GET',
            data: { customer_id: customerId },
            success: function(response) {
                let res = JSON.parse(response);
                $('#interactionModalBody').html(res.html);
                let modal = new bootstrap.Modal(document.getElementById('interactionModal'));
                modal.show();
            },
            error: function() {
                alert('Có lỗi xảy ra!');
            }
        });
    });

    // ==================== AJAX XÓA NHÓM KHÁCH HÀNG ====================
    $(document).on('click', '.btn-delete-group', function() {
        let id = $(this).data('id');
        let name = $(this).data('name');
        let row = $(this).closest('tr');

        if (confirm('Bạn có chắc muốn xóa nhóm "' + name + '"?\nKhách hàng trong nhóm này sẽ không còn nhóm.')) {
            $.ajax({
                url: 'ajax/delete_group.php',
                type: 'POST',
                data: { id: id },
                success: function(response) {
                    let res = JSON.parse(response);
                    if (res.success) {
                        row.addClass('fade-out');
                        setTimeout(function() { row.remove(); }, 500);
                    } else {
                        alert('Lỗi: ' + res.message);
                    }
                }
            });
        }
    });

    // ==================== AJAX XÓA TƯƠNG TÁC ====================
    $(document).on('click', '.btn-delete-interaction', function() {
        let id = $(this).data('id');
        let row = $(this).closest('tr');

        if (confirm('Bạn có chắc muốn xóa tương tác này?')) {
            $.ajax({
                url: 'ajax/delete_interaction.php',
                type: 'POST',
                data: { id: id },
                success: function(response) {
                    let res = JSON.parse(response);
                    if (res.success) {
                        row.addClass('fade-out');
                        setTimeout(function() { row.remove(); }, 500);
                    } else {
                        alert('Lỗi: ' + res.message);
                    }
                }
            });
        }
    });

    // ==================== VALIDATE FORM ====================
    $('form.needs-validation').on('submit', function(e) {
        if (!this.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        $(this).addClass('was-validated');
    });
});
