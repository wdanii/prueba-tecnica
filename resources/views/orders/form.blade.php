@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>{{ isset($id) ? 'Editar Pedido' : 'Nuevo Pedido' }}</h2>
    </div>
    <div class="card-body">
        <form id="orderForm">
            <div class="mb-3">
                <label for="customerId" class="form-label">Cliente</label>
                <select class="form-control" id="customerId" required>
                    <option value="">Seleccione un cliente</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="orderNumber" class="form-label">Número de pedido</label>
                <input type="text" class="form-control" id="orderNumber" required>
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Estado</label>
                <select class="form-control" id="status" required>
                    <option value="CREATED">CREATED</option>
                    <option value="PAID">PAID</option>
                    <option value="CANCELLED">CANCELLED</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="totalAmount" class="form-label">Total</label>
                <input type="number" step="0.01" class="form-control" id="totalAmount" required>
            </div>
            <div class="mb-3">
                <label for="notes" class="form-label">Notas</label>
                <textarea class="form-control" id="notes"></textarea>
            </div>
            <button type="submit" class="btn btn-success">Guardar</button>
            <a href="{{ route('orders.list') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('orderForm');
        const customerSelect = document.getElementById('customerId');
        const id = {{ $id ?? 'null' }};

        axios.get('/api/customers')
            .then(response => {
                response.data.forEach(customer => {
                    const option = document.createElement('option');
                    option.value = customer.id;
                    option.textContent = customer.fullName;
                    customerSelect.appendChild(option);
                });

                if (id) {
                    axios.get(`/api/orders/${id}`)
                        .then(resp => {
                            document.getElementById('customerId').value = resp.data.customerId;
                            document.getElementById('orderNumber').value = resp.data.orderNumber;
                            document.getElementById('status').value = resp.data.status;
                            document.getElementById('totalAmount').value = resp.data.totalAmount;
                            document.getElementById('notes').value = resp.data.notes || '';
                        })
                        .catch(error => console.error(error));
                }
            })
            .catch(error => console.error('Error al cargar clientes', error));

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const data = {
                customerId: document.getElementById('customerId').value,
                orderNumber: document.getElementById('orderNumber').value,
                status: document.getElementById('status').value,
                totalAmount: parseFloat(document.getElementById('totalAmount').value),
                notes: document.getElementById('notes').value || null
            };

            const request = id
                ? axios.put(`/api/orders/${id}`, data)
                : axios.post('/api/orders', data);

            request
                .then(() => window.location.href = '{{ route("orders.list") }}')
                .catch(error => {
                    if (error.response && error.response.status === 422) {
                        alert('Error de validación: ' + JSON.stringify(error.response.data.errors));
                    } else {
                        alert('Error al guardar');
                    }
                });
        });
    });
</script>
@endpush