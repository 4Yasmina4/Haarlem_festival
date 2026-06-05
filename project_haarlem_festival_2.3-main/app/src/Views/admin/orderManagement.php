<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<div class="container mt-4">

<div class="row mb-3">
    <div class="col-md-4">
        <a href="/admin" class="btn btn-secondary shadow-sm d-flex align-items-center justify-content-center gap-2">
            <i class="bi bi-arrow-left"></i>&larr; Back to admin panel
        </a>
    </div>
    <div class="col-md-4">
        <input 
            type="text" 
            id="searchInput" 
            class="form-control"
            placeholder="Search order ID...">        
    </div>
    
</div>

<div class="tab-content mt-3">
    <form method="POST" action="/admin/orders/export">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th><input type="checkbox" id="selectAll"> Select all</th>
                    <th>Order ID</th>
                    <th>Order Date</th>
                    <th>Customer</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr class="orderRow">
                        <td>
                            <input type="checkbox" name="orderIds[]" value="<?= $order->getOrderId() ?>">
                        </td>
                        <td class="orderId">
                            <?= $order->getOrderId() ?>
                        </td>
                        <td>
                            <?= $order->getOrderDate()->format('Y-m-d H:i') ?>
                        </td>
                        <td>
                            <?= $order->getUserName() ?>
                        </td>
                        <td>
                            €<?= number_format($order->getTotalPrice(), 2) ?>
                        </td>
                        <td>
                            <a href="/admin/orders/<?= $order->getOrderId() ?>" class="btn btn-primary">
                                View Details
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>

            </tbody>
        </table>
        <div class="mb-3">
            <label><strong>Select columns:</strong></label><br>
            <input type="checkbox" name="columns[]" value="orderId" checked> Order ID<br>
            <input type="checkbox" name="columns[]" value="totalPrice" checked> Total Price<br>
            <input type="checkbox" name="columns[]" value="orderDate" checked> Order Date<br>
            <input type="checkbox" name="columns[]" value="paymentStatus" checked> Payment Status<br>
            <input type="checkbox" name="columns[]" value="paymentMethod" checked> Payment Method<br>
            <input type="checkbox" name="columns[]" value="userName" checked> User Name<br>
            <input type="checkbox" name="columns[]" value="ticketCount" checked> Number of Tickets<br>
        </div>
        <button id="exportBtn" type="submit" class="btn btn-success">Export Selected Orders to CSV</button>
    </form>
</div>

<script>
    document.getElementById("searchInput").addEventListener("input", function(){

        const value = this.value.toLowerCase();

        document.querySelectorAll(".orderRow").forEach(row => {

            const name = row.querySelector(".orderId")
            .textContent
            .toLowerCase();

            row.style.display = name.includes(value) ? "" : "none";
        });
    });

    document.getElementById('selectAll').addEventListener('change', function(){
        document.querySelectorAll('input[name="orderIds[]"]').forEach(cb => cb.checked = this.checked);
    });

    const exportBtn = document.getElementById('exportBtn');

    function updateExportButton() {
        const selectedOrders = document.querySelectorAll('input[name="orderIds[]"]:checked').length;
        const selectedColumns = document.querySelectorAll('input[name="columns[]"]:checked').length;

        exportBtn.disabled = !(selectedOrders > 0 && selectedColumns > 0);
    }

    document.querySelectorAll('input[type="checkbox"]').forEach(cb => {
        cb.addEventListener('change', updateExportButton);
    });

</script>
